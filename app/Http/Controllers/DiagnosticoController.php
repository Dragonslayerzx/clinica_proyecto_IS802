<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiagnosticoController extends Controller
{
    // Mostrar formulario de diagnóstico para una cita en curso o finalizada
    public function crear(Cita $cita)
    {
        // Verificar que el usuario sea doctor
        if (Auth::user()->role !== 'doctor') {
            return redirect()->route('citas.gestion')
                ->with('error', 'Solo los doctores pueden crear diagnósticos.');
        }

        // Verificar que la cita esté en curso o finalizada
        if (!in_array($cita->estado, ['en_curso', 'finalizada'])) {
            return redirect()->route('citas.gestion')
                ->with('error', 'Solo se pueden crear diagnósticos para citas en curso o finalizadas.');
        }

        // Verificar que no exista ya un diagnóstico
        if ($cita->diagnostico) {
            return redirect()->route('diagnosticos.editar', $cita->diagnostico)
                ->with('status', 'Esta cita ya tiene un diagnóstico. Puedes editarlo.');
        }

        return view('diagnosticos.crear', compact('cita'));
    }

    // Guardar el diagnóstico
    public function guardar(Request $request, Cita $cita)
    {
        // Verificar que el usuario sea doctor
        if (Auth::user()->role !== 'doctor') {
            return redirect()->route('citas.gestion')
                ->with('error', 'Solo los doctores pueden crear diagnósticos.');
        }

        // Verificar que la cita esté en curso o finalizada
        if (!in_array($cita->estado, ['en_curso', 'finalizada'])) {
            return redirect()->route('citas.gestion')
                ->with('error', 'Solo se pueden crear diagnósticos para citas en curso o finalizadas.');
        }

        $validated = $request->validate([
            'padecimiento' => ['required', 'string'],
            'receta' => ['nullable', 'string'],
            'dosis' => ['nullable', 'string'],
            'recomendaciones' => ['nullable', 'string'],
            'observaciones' => ['nullable', 'string'],
        ]);

        Diagnostico::create([
            'cita_id' => $cita->id,
            'paciente_id' => $cita->paciente_id,
            'doctor_id' => Auth::id(),
            'padecimiento' => $validated['padecimiento'],
            'receta' => $validated['receta'],
            'dosis' => $validated['dosis'],
            'recomendaciones' => $validated['recomendaciones'],
            'observaciones' => $validated['observaciones'],
        ]);

        // Solo cambiar el estado a finalizada si estaba en curso
        if ($cita->estado === 'en_curso') {
            $cita->update(['estado' => 'finalizada']);
        }

        return redirect()->route('citas.gestion')
            ->with('status', 'Diagnóstico guardado correctamente.');
    }

    // Editar diagnóstico existente
    public function editar(Diagnostico $diagnostico)
    {
        // Verificar que el usuario sea doctor
        if (Auth::user()->role !== 'doctor') {
            return redirect()->route('diagnosticos.historial', $diagnostico->paciente)
                ->with('error', 'Solo los doctores pueden editar diagnósticos.');
        }

        $cita = $diagnostico->cita;
        return view('diagnosticos.editar', compact('diagnostico', 'cita'));
    }

    // Actualizar diagnóstico
    public function actualizar(Request $request, Diagnostico $diagnostico)
    {
        // Verificar que el usuario sea doctor
        if (Auth::user()->role !== 'doctor') {
            return redirect()->route('diagnosticos.historial', $diagnostico->paciente)
                ->with('error', 'Solo los doctores pueden editar diagnósticos.');
        }

        $validated = $request->validate([
            'padecimiento' => ['required', 'string'],
            'receta' => ['nullable', 'string'],
            'dosis' => ['nullable', 'string'],
            'recomendaciones' => ['nullable', 'string'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $diagnostico->update($validated);

        return redirect()->route('diagnosticos.historial', $diagnostico->paciente)
            ->with('status', 'Diagnóstico actualizado correctamente.');
    }

    // Ver historial de diagnósticos de un paciente
    public function historial(Paciente $paciente)
    {
        $diagnosticos = Diagnostico::with(['cita', 'doctor'])
            ->where('paciente_id', $paciente->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('diagnosticos.historial', compact('paciente', 'diagnosticos'));
    }

    // Ver diagnóstico individual para paciente
    public function verPaciente(Cita $cita)
    {
        $user = Auth::user();
        
        // Verificar que el usuario sea paciente y sea dueño de la cita
        if ($user->role === 'paciente') {
            $paciente = Paciente::where('user_id', $user->id)->first();
            
            if (!$paciente || $paciente->id !== $cita->paciente_id) {
                abort(403, 'No tienes permiso para ver este diagnóstico.');
            }
        }
        
        $diagnostico = $cita->diagnostico;
        
        if (!$diagnostico) {
            return redirect()->route('citas.index')
                ->with('error', 'Esta cita no tiene un diagnóstico registrado.');
        }
        
        return view('diagnosticos.ver-paciente', compact('diagnostico', 'cita'));
    }
}
