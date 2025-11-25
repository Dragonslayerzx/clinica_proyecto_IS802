<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class HorarioController extends Controller
{
    public function index(Request $request)
    {
        //$this->authorize('viewAny', Horario::class);

        $doctores = User::where('role', 'doctor')->get();

        $query = Horario::with('doctor')->orderBy('fecha');

        // Filtro por doctor
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $horarios = $query->paginate(10);

        return view('horarios.index', compact('horarios', 'doctores'));
    }

    public function create()
    {
        $doctores = User::where('role', 'doctor')->get();

        return view('horarios.create', compact('doctores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => ['required', Rule::exists('users', 'id')->where('role', 'doctor')],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'duracion_sesion' => ['required', 'integer', 'min:15', 'max:240'],
            'dias' => ['required', 'array', 'min:1'],
            'dias.*' => ['required', 'string', 'in:lunes,martes,miercoles,jueves,viernes,sabado,domingo'],
            'fecha_inicio' => ['required', 'date', 'after_or_equal:today'],
            'fecha_fin' => ['required', 'date', 'after_or_equal:fecha_inicio'],
        ], [
            'dias.required' => 'Debe seleccionar al menos un día de la semana',
            'dias.min' => 'Debe seleccionar al menos un día de la semana',
        ]);

        // Mapeo de días en español a números (1 = lunes, 7 = domingo)
        $diasMap = [
            'lunes' => 1,
            'martes' => 2,
            'miercoles' => 3,
            'jueves' => 4,
            'viernes' => 5,
            'sabado' => 6,
            'domingo' => 7,
        ];

        // Convertir días seleccionados a números
        $diasSeleccionados = array_map(fn($dia) => $diasMap[$dia], $request->dias);

        // Convertir duración a entero explícitamente
        $duracionSesion = (int) $request->duracion_sesion;

        // Generar sesiones
        $horariosCreados = 0;
        $horariosConflicto = 0;

        $fechaActual = Carbon::parse($request->fecha_inicio);
        $fechaFin = Carbon::parse($request->fecha_fin);

        while ($fechaActual <= $fechaFin) {
            // Verificar si el día actual está en los días seleccionados
            if (in_array($fechaActual->dayOfWeekIso, $diasSeleccionados)) {
                
                // Generar sesiones para este día
                $horaInicio = Carbon::parse($fechaActual->format('Y-m-d') . ' ' . $request->hora_inicio);
                $horaFin = Carbon::parse($fechaActual->format('Y-m-d') . ' ' . $request->hora_fin);
                
                $sesionInicio = $horaInicio->copy();
                
                while ($sesionInicio->copy()->addMinutes($duracionSesion) <= $horaFin) {
                    $sesionFin = $sesionInicio->copy()->addMinutes($duracionSesion);
                    
                    // Verificar si ya existe un horario superpuesto
                    // Cambio clave: usar < y > en lugar de BETWEEN para excluir límites exactos
                    $existe = Horario::where('doctor_id', $request->doctor_id)
                        ->where('fecha', $fechaActual->format('Y-m-d'))
                        ->where(function ($query) use ($sesionInicio, $sesionFin) {
                            $query->where(function ($q) use ($sesionInicio, $sesionFin) {
                                // El nuevo horario empieza dentro de un horario existente
                                $q->where('hora_inicio', '<', $sesionFin->format('H:i'))
                                ->where('hora_fin', '>', $sesionInicio->format('H:i'));
                            });
                        })
                        ->exists();
                    
                    if (!$existe) {
                        Horario::create([
                            'doctor_id' => $request->doctor_id,
                            'fecha' => $fechaActual->format('Y-m-d'),
                            'hora_inicio' => $sesionInicio->format('H:i'),
                            'hora_fin' => $sesionFin->format('H:i'),
                        ]);
                        
                        $horariosCreados++;
                    } else {
                        $horariosConflicto++;
                    }
                    
                    $sesionInicio = $sesionFin;
                }
            }
            
            $fechaActual->addDay();
        }

        if ($horariosCreados === 0) {
            return back()->withErrors([
                'overlap' => 'No se pudo crear ningún horario. Todos los horarios solicitados ya existen o están en conflicto.'
            ])->withInput();
        }

        $mensaje = "Se crearon {$horariosCreados} horario(s) exitosamente.";
        if ($horariosConflicto > 0) {
            $mensaje .= " {$horariosConflicto} horario(s) no se crearon porque ya existían.";
        }

        return redirect()->route('horarios.index')
            ->with('status', $mensaje);
    }


    public function destroy(Horario $horario)
    {
        $horario->delete();

        return redirect()->route('horarios.index')
            ->with('status', 'Horario eliminado correctamente.');
    }

    public function destroyAll()
    {
        //$this->authorize('deleteAny', Horario::class);

        $count = Horario::count();
        Horario::truncate();

        return redirect()->route('horarios.index')
            ->with('status', "Se eliminaron {$count} horario(s) exitosamente.");
    }

    public function horariosDisponibles(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'fecha' => 'required|date',
        ]);
    
        $horarios = Horario::where('doctor_id', $request->doctor_id)
            ->where('fecha', $request->fecha)
            ->get(['hora_inicio', 'hora_fin']);
    
        // Aquí se podría agregar lógica para filtrar horarios ya ocupados con citas
    
        return response()->json($horarios);
    }
}
