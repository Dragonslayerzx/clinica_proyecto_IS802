<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Paciente;
use App\Models\Horario;
use Carbon\Carbon;


class CitaController extends Controller
{
    public function index()
    {
        $this->actualizarEstadosCitas();

        $usuario = Auth::user();

        // Obtener el paciente asociado al usuario autenticado
        $paciente = Paciente::where('user_id', $usuario->id)->first();

        // Si no existe el paciente, redirigir con mensaje
        if (!$paciente) {
            return redirect()->route('pacientes.mi-perfil')
                ->with('error', 'Debes completar tu perfil de paciente antes de ver tus citas.');
        }

        // Obtener solo las citas del paciente autenticado
        $citas = Cita::with(['doctor', 'paciente.user'])
            ->where('paciente_id', $paciente->id)
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc')
            ->paginate(10);

        return view('citas.index', compact('citas'));
    }


    public function create(Request $request)
    {
        $usuario = Auth::user();

        // Validar que el usuario tenga un perfil de paciente
        $paciente = Paciente::where('user_id', $usuario->id)->first();

        if (!$paciente) {
            return redirect()->route('pacientes.mi-perfil')
                ->with('error', 'Debes completar tu perfil de paciente antes de agendar una cita.');
        }

        $doctores = User::where('role', 'doctor')->get();

        $horarios = collect();
        $selectedDoctor = $request->doctor_id ?? null;
        $selectedFecha = $request->fecha ?? null;

        if ($selectedDoctor && $selectedFecha) {
            $fechaActual = now()->toDateString();
            $horaActual = now()->format('H:i');

            // Obtener horarios que YA tienen citas activas
            $horariosOcupados = Cita::where('doctor_id', $selectedDoctor)
                ->where('fecha', $selectedFecha)
                ->whereIn('estado', ['pendiente', 'en_curso'])
                ->get()
                ->map(function($cita) {
                    return $cita->hora instanceof Carbon 
                        ? $cita->hora->format('H:i') 
                        : $cita->hora;
                })
                ->toArray();
        
            // Obtener solo horarios disponibles
            $horarios = Horario::where('doctor_id', $selectedDoctor)
                ->where('fecha', $selectedFecha)
                ->get()
                ->filter(function($horario) use ($horariosOcupados, $selectedFecha, $fechaActual, $horaActual) {
                    $horaInicio = $horario->hora_inicio instanceof Carbon 
                        ? $horario->hora_inicio->format('H:i') 
                        : $horario->hora_inicio;

                    // Excluir horarios ocupados
                    if (in_array($horaInicio, $horariosOcupados)) {
                        return false;
                    }

                    // Si es hoy, filtrar horarios que ya pasaron
                    if ($selectedFecha === $fechaActual) {
                        return $horaInicio > $horaActual;
                    }

                    return true;
                })
                ->sortBy('hora_inicio')
                ->values();
        }

        return view('citas.create', compact('doctores', 'horarios', 'selectedDoctor', 'selectedFecha'));
    }

    public function store(Request $request)
    {
        $usuario = Auth::user();

        $paciente = Paciente::where('user_id', $usuario->id)->first();

        if (!$paciente) {
            return redirect()->route('pacientes.mi-perfil')
                ->with('error', 'Debes completar tu perfil de paciente antes de agendar una cita.');
        }

        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora'],
        ]);

        // Validar que el horario exista para ese doctor en esa fecha
        $horarioExiste = Horario::where('doctor_id', $validated['doctor_id'])
            ->where('fecha', $validated['fecha'])
            ->where('hora_inicio', $validated['hora'])
            ->where('hora_fin', $validated['hora_fin'])
            ->exists();

        if (!$horarioExiste) {
            return back()->withErrors(['hora' => 'El horario seleccionado no existe o no está disponible.'])->withInput();
        }

        // Validar que el horario NO esté ocupado por otra cita activa
        $horarioOcupado = Cita::where('doctor_id', $validated['doctor_id'])
            ->where('fecha', $validated['fecha'])
            ->where('hora', $validated['hora'])
            ->whereIn('estado', ['pendiente', 'en_curso'])
            ->exists();

        if ($horarioOcupado) {
            return back()->withErrors(['hora' => 'Este horario ya está ocupado. Por favor selecciona otro.'])->withInput();
        }

        // Validar superposición de citas activas del paciente
        $tieneCitaActiva = Cita::where('paciente_id', $paciente->id)
            ->where('fecha', $validated['fecha'])
            ->where(function ($query) use ($validated) {
                $query->where(function ($q) use ($validated) {
                    $q->where('hora', '<', $validated['hora_fin'])
                    ->where('hora_fin', '>', $validated['hora']);
                });
            })
            ->whereIn('estado', ['pendiente', 'en_curso'])
            ->exists();

        if ($tieneCitaActiva) {
            return back()->withErrors(['cita' => 'Ya tienes una cita activa en este horario.'])->withInput();
        }

        Cita::create([
            'doctor_id' => $validated['doctor_id'],
            'paciente_id' => $paciente->id,
            'fecha' => $validated['fecha'],
            'hora' => $validated['hora'],
            'hora_fin' => $validated['hora_fin'],
            'estado' => 'pendiente',
        ]);

        return redirect()->route('citas.index')->with('status', 'Cita agendada correctamente.');
    }


    public function misCitas()
    {
        $usuario = Auth::user();

        $citas = Cita::with('expedienteMedico', 'paciente.user')
            ->where('doctor_id', $usuario->id)
            ->orderBy('fecha', 'desc')
            ->paginate(10);

        return view('citas.mis', compact('citas'));
    }

    // Listado y gestión para enfermería/admin (similar a index pero con opción a editar, cancelar)
    public function gestion()
    {
        // Actualizar estados antes de mostrar
        $this->actualizarEstadosCitas();
        
        $user = Auth::user();
        
        // Si es doctor, solo mostrar sus propias citas
        if ($user->role === 'doctor') {
            $citas = Cita::with(['doctor', 'paciente.user', 'paciente.expedienteMedico'])
                ->where('doctor_id', $user->id)
                ->orderBy('fecha')
                ->orderBy('hora')
                ->paginate(15);
        } 
        // Si es enfermera, admin u otro rol, mostrar todas las citas
        else {
            $citas = Cita::with(['doctor', 'paciente.user', 'paciente.expedienteMedico'])
                ->orderBy('fecha')
                ->orderBy('hora')
                ->paginate(15);
        }

        return view('citas.gestion', compact('citas'));
    }



    // Cancelar cita
    public function cancelar(Cita $cita)
    {
        $user = Auth::user();

        // Si es paciente, verificar que sea el dueño de la cita
        if ($user->role === 'paciente') {
            $paciente = Paciente::where('user_id', $user->id)->first();

            if (!$paciente || $paciente->id !== $cita->paciente_id) {
                abort(403, 'No tienes permiso para cancelar esta cita.');
            }
        }

        // Verificar que la cita pueda ser cancelada (solo si está pendiente o en_curso)
        if (!in_array($cita->estado, ['pendiente', 'en_curso'])) {
            return back()->with('error', 'Esta cita no puede ser cancelada porque ya fue ' . $cita->estado . '.');
        }

        $cita->estado = 'cancelada';
        $cita->save();

        return back()->with('status', 'Cita cancelada correctamente.');
    }


    // Reagendar cita (mostrar formulario)
    public function editar(Cita $cita)
    {
        // Similar validaciones para permisos
        $doctores = User::where('role', 'doctor')->get();

        return view('citas.editar', compact('cita', 'doctores'));
    }

    // Guardar cambios de reagendamiento
    public function actualizar(Request $request, Cita $cita)
    {
        //$this->authorize('update', $cita); // Verificación de permisos

        $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
        ]);

        // Validaciones similares a store para disponibilidad y conflictos

        $existeCita = Cita::where('doctor_id', $request->doctor_id)
            ->where('fecha', $request->fecha)
            ->where('hora', $request->hora)
            ->where('id', '!=', $cita->id)
            ->exists();

        if ($existeCita) {
            return back()->withErrors(['hora' => 'El doctor ya tiene una cita en esa hora'])->withInput();
        }

        $disponible = Horario::where('doctor_id', $request->doctor_id)
            ->where('fecha', $request->fecha)
            ->where('hora_inicio', '<=', $request->hora)
            ->where('hora_fin', '>', $request->hora)
            ->exists();

        if (!$disponible) {
            return back()->withErrors(['hora' => 'La hora seleccionada no está disponible para el doctor'])->withInput();
        }

        $cita->update($request->only(['doctor_id', 'fecha', 'hora']));

        return redirect()->route('citas.gestion')->with('status', 'Cita actualizada correctamente.');
    }

    private function actualizarEstadosCitas()
    {
        $ahora = now();
        
        // Actualizar citas pendientes a "en_curso" cuando llega la hora de inicio
        Cita::where('estado', 'pendiente')
            ->where('fecha', $ahora->toDateString())
            ->whereRaw("CONCAT(fecha, ' ', hora) <= ?", [$ahora])
            ->whereRaw("CONCAT(fecha, ' ', hora_fin) > ?", [$ahora])
            ->update(['estado' => 'en_curso']);
        
        // Actualizar citas "en_curso" a "finalizada" cuando pasa la hora fin
        Cita::where('estado', 'en_curso')
            ->where(function($query) use ($ahora) {
                $query->where('fecha', '<', $ahora->toDateString())
                      ->orWhere(function($q) use ($ahora) {
                          $q->where('fecha', $ahora->toDateString())
                            ->whereRaw("CONCAT(fecha, ' ', hora_fin) < ?", [$ahora]);
                      });
            })
            ->update(['estado' => 'finalizada']);
        
        // Actualizar citas pendientes que ya expiraron
        Cita::where('estado', 'pendiente')
            ->where(function($query) use ($ahora) {
                $query->where('fecha', '<', $ahora->toDateString())
                      ->orWhere(function($q) use ($ahora) {
                          $q->where('fecha', $ahora->toDateString())
                            ->whereRaw("CONCAT(fecha, ' ', hora_fin) < ?", [$ahora]);
                      });
            })
            ->update(['estado' => 'finalizada']);
    }


    public function agendarParaPaciente(Request $request, Paciente $paciente)
    {
        $doctores = User::where('role', 'doctor')->get();
        $horarios = collect();
        $selectedDoctor = $request->doctor_id ?? null;
        $selectedFecha = $request->fecha ?? null;

        if ($selectedDoctor && $selectedFecha) {
            $fechaActual = now()->toDateString();
            $horaActual = now()->format('H:i');

            // Obtener horas ocupadas
            $horariosOcupados = Cita::where('doctor_id', $selectedDoctor)
                ->where('fecha', $selectedFecha)
                ->whereIn('estado', ['pendiente', 'en_curso'])
                ->get()
                ->map(function($cita) {
                    return is_string($cita->hora) ? $cita->hora : $cita->hora->format('H:i');
                })
                ->toArray();

            // Obtener horarios disponibles
            $horarios = Horario::where('doctor_id', $selectedDoctor)
                ->where('fecha', $selectedFecha)
                ->get()
                ->filter(function($horario) use ($horariosOcupados, $selectedFecha, $fechaActual, $horaActual) {
                    $horaInicio = is_string($horario->hora_inicio) ? $horario->hora_inicio : $horario->hora_inicio->format('H:i');

                    // Verificar que no esté ocupado
                    if (in_array($horaInicio, $horariosOcupados)) {
                        return false;
                    }

                    // Si es hoy, filtrar horarios que ya pasaron
                    if ($selectedFecha === $fechaActual) {
                        return $horaInicio > $horaActual;
                    }

                    return true;
                })
                ->sortBy('hora_inicio')
                ->values();
        }

        return view('citas.agendar-para-paciente', compact('paciente', 'doctores', 'horarios', 'selectedDoctor', 'selectedFecha'));
    }



    public function guardarCitaParaPaciente(Request $request, Paciente $paciente)
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora'],
        ]);

        // Validar que el paciente no tenga cita en ese horario
        $tieneCitaActiva = Cita::where('paciente_id', $paciente->id)
            ->where('fecha', $validated['fecha'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('hora', [$validated['hora'], $validated['hora_fin']])
                      ->orWhereBetween('hora_fin', [$validated['hora'], $validated['hora_fin']])
                      ->orWhereRaw('? BETWEEN hora AND hora_fin', [$validated['hora']])
                      ->orWhereRaw('? BETWEEN hora AND hora_fin', [$validated['hora_fin']]);
            })
            ->whereIn('estado', ['pendiente', 'en_curso'])
            ->exists();

        if ($tieneCitaActiva) {
            return back()->withErrors(['cita' => 'El paciente ya tiene una cita activa en este horario.'])->withInput();
        }

        Cita::create([
            'doctor_id' => $validated['doctor_id'],
            'paciente_id' => $paciente->id,
            'fecha' => $validated['fecha'],
            'hora' => $validated['hora'],
            'hora_fin' => $validated['hora_fin'],
            'estado' => 'pendiente',
        ]);

        return redirect()->route('pacientes.index')->with('status', 'Cita agendada correctamente para ' . $paciente->user->name);
    }

    public function reagendar(Request $request, Cita $cita)
    {
        $this->actualizarEstadosCitas();

        $doctores = User::where('role', 'doctor')->get();
        $horarios = collect();
        $selectedDoctor = $request->doctor_id ?? $cita->doctor_id;
        $selectedFecha = $request->fecha ?? null;

        if ($selectedDoctor && $selectedFecha) {
            $fechaActual = now()->toDateString();
            $horaActual = now()->format('H:i');

            // Obtener horas ocupadas (excluyendo la cita actual)
            $horariosOcupados = Cita::where('doctor_id', $selectedDoctor)
                ->where('fecha', $selectedFecha)
                ->where('id', '!=', $cita->id) // Excluir la cita actual
                ->whereIn('estado', ['pendiente', 'en_curso'])
                ->get()
                ->map(function($c) {
                    return is_string($c->hora) ? $c->hora : $c->hora->format('H:i');
                })
                ->toArray();

            // Obtener horarios disponibles
            $horarios = Horario::where('doctor_id', $selectedDoctor)
                ->where('fecha', $selectedFecha)
                ->get()
                ->filter(function($horario) use ($horariosOcupados, $selectedFecha, $fechaActual, $horaActual) {
                    $horaInicio = is_string($horario->hora_inicio) ? $horario->hora_inicio : $horario->hora_inicio->format('H:i');

                    // Verificar que no esté ocupado
                    if (in_array($horaInicio, $horariosOcupados)) {
                        return false;
                    }

                    // Si es hoy, filtrar horarios que ya pasaron
                    if ($selectedFecha === $fechaActual) {
                        return $horaInicio > $horaActual;
                    }

                    return true;
                })
                ->sortBy('hora_inicio')
                ->values();
        }

        return view('citas.reagendar', compact('cita', 'doctores', 'horarios', 'selectedDoctor', 'selectedFecha'));
    }

    public function guardarReagendamiento(Request $request, Cita $cita)
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required'],
            'hora_fin' => ['required', 'after:hora'],
        ]);

        // Asegurar formato H:i
        $hora = Carbon::parse($validated['hora'])->format('H:i');
        $horaFin = Carbon::parse($validated['hora_fin'])->format('H:i');

        // Validar que el paciente no tenga otra cita en ese horario
        $tieneCitaActiva = Cita::where('paciente_id', $cita->paciente_id)
            ->where('id', '!=', $cita->id) // Excluir la cita actual
            ->where('fecha', $validated['fecha'])
            ->where(function ($query) use ($hora, $horaFin) {
                $query->whereBetween('hora', [$hora, $horaFin])
                      ->orWhereBetween('hora_fin', [$hora, $horaFin])
                      ->orWhereRaw('? BETWEEN hora AND hora_fin', [$hora])
                      ->orWhereRaw('? BETWEEN hora AND hora_fin', [$horaFin]);
            })
            ->whereIn('estado', ['pendiente', 'en_curso'])
            ->exists();

        if ($tieneCitaActiva) {
            return back()->withErrors(['cita' => 'El paciente ya tiene otra cita activa en este horario.'])->withInput();
        }

        // Actualizar la cita
        $cita->update([
            'doctor_id' => $validated['doctor_id'],
            'fecha' => $validated['fecha'],
            'hora' => $hora,
            'hora_fin' => $horaFin,
            'estado' => 'pendiente', // Cambiar a pendiente si estaba cancelada
        ]);

        return redirect()->route('citas.gestion')->with('status', 'Cita reagendada correctamente.');
    }

    // Otros métodos para actualizar estado, cancelar, reagendar, mostrar etc.
}
