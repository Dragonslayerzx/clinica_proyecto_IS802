<?php

namespace App\Http\Controllers;

use App\Models\ExpedienteMedico;
use App\Models\Cita;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreclinicaController extends Controller
{
    public function crear(Cita $cita)
    {
        // Solo permitir si la cita está en curso
        //if ($cita->estado !== 'en_curso') {
        //    abort(403, 'No está permitido crear expediente para citas no en curso');
        //}

        $expediente = ExpedienteMedico::where('paciente_id', $cita->paciente_id)->first();

        return view('preclinica.crear', compact('cita', 'expediente'));
    }

    public function guardar(Request $request, Cita $cita)
    {
        $validated = $request->validate([
            'presion_arterial' => 'nullable|string|max:20',
            'tipo_sangre' => 'nullable|string|max:5',
            'peso' => 'nullable|numeric|min:0',
            'altura' => 'nullable|numeric|min:0',
            'alergias' => 'nullable|array',
            'otra_alergia' => 'nullable|string|max:100',
            'condiciones_medicas' => 'nullable|array',
            'otra_condicion' => 'nullable|string|max:100',
        ]);

        // Procesar alergias
        $alergias = $validated['alergias'] ?? [];
        if (!empty($validated['otra_alergia'])) {
            $alergias[] = $validated['otra_alergia'];
        }

        // Procesar condiciones médicas
        $condiciones = $validated['condiciones_medicas'] ?? [];
        if (!empty($validated['otra_condicion'])) {
            $condiciones[] = $validated['otra_condicion'];
        }

        ExpedienteMedico::create([
            'paciente_id' => $cita->paciente_id,
            'presion_arterial' => $validated['presion_arterial'],
            'tipo_sangre' => $validated['tipo_sangre'],
            'peso' => $validated['peso'],
            'altura' => $validated['altura'],
            'alergias' => $alergias,
            'condiciones_medicas' => $condiciones,
        ]);

        return redirect()->route('preclinica.ver', $cita->paciente)
            ->with('status', 'Expediente médico creado correctamente.');
    }


    public function ver(Paciente $paciente)
    {
        $paciente->load('user');
        $expediente = $paciente->expedienteMedico;

        if (!$expediente) {
            return redirect()->back()->with('error', 'El paciente aún no tiene expediente médico.');
        }

        return view('preclinica.ver', compact('paciente', 'expediente'));
    }

    public function editar(Paciente $paciente)
    {
        // Obtener el expediente médico del paciente
        $expediente = $paciente->expedienteMedico;
        
        if (!$expediente) {
            return redirect()->route('preclinica.ver', $paciente)
                ->with('error', 'Este paciente no tiene un expediente médico creado.');
        }

        // Reutilizar la vista de crear pero pasando el expediente existente
        return view('preclinica.crear', compact('paciente', 'expediente'));
    }

    public function actualizar(Request $request, Paciente $paciente)
    {
        $expediente = $paciente->expedienteMedico;
        
        if (!$expediente) {
            return redirect()->route('preclinica.ver', $paciente)
                ->with('error', 'Este paciente no tiene un expediente médico.');
        }
        
        $validated = $request->validate([
            'presion_arterial' => 'nullable|string|max:20',
            'tipo_sangre' => 'nullable|string|max:5',
            'peso' => 'nullable|numeric|min:0',
            'altura' => 'nullable|numeric|min:0',
            'alergias' => 'nullable|array',
            'otra_alergia' => 'nullable|string|max:100',
            'condiciones_medicas' => 'nullable|array',
            'otra_condicion' => 'nullable|string|max:100',
        ]);
        
        // Procesar alergias
        $alergias = $validated['alergias'] ?? [];
        if (!empty($validated['otra_alergia'])) {
            $alergias[] = $validated['otra_alergia'];
        }
        
        // Procesar condiciones médicas
        $condiciones = $validated['condiciones_medicas'] ?? [];
        if (!empty($validated['otra_condicion'])) {
            $condiciones[] = $validated['otra_condicion'];
        }
        
        // Actualizar el expediente
        $expediente->update([
            'presion_arterial' => $validated['presion_arterial'],
            'tipo_sangre' => $validated['tipo_sangre'],
            'peso' => $validated['peso'],
            'altura' => $validated['altura'],
            'alergias' => $alergias,
            'condiciones_medicas' => $condiciones,
        ]);
        
        return redirect()->route('preclinica.ver', $paciente)
            ->with('status', 'Expediente médico actualizado correctamente.');
    }



}
