<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HorarioController extends Controller
{
    public function index()
    {
        //$this->authorize('viewAny', Horario::class);

        $horarios = Horario::with('doctor')->orderBy('fecha')->paginate(10);

        return view('horarios.index', compact('horarios'));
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
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
        ]);

        // Validar que no haya horarios duplicados o superpuestos para el mismo doctor
        $existe = Horario::where('doctor_id', $request->doctor_id)
            ->where('fecha', $request->fecha)
            ->where(function ($query) use ($request) {
                $query->whereBetween('hora_inicio', [$request->hora_inicio, $request->hora_fin])
                      ->orWhereBetween('hora_fin', [$request->hora_inicio, $request->hora_fin])
                      ->orWhereRaw('? BETWEEN hora_inicio AND hora_fin', [$request->hora_inicio])
                      ->orWhereRaw('? BETWEEN hora_inicio AND hora_fin', [$request->hora_fin]);
            })
            ->exists();

        if ($existe) {
            return back()->withErrors(['overlap' => 'El horario se superpone con uno existente para este doctor.'])->withInput();
        }

        Horario::create($request->only(['doctor_id', 'fecha', 'hora_inicio', 'hora_fin']));

        return redirect()->route('horarios.index')
            ->with('status', 'Horario añadido correctamente.');
    }

    public function destroy(Horario $horario)
    {
        $horario->delete();

        return redirect()->route('horarios.index')
            ->with('status', 'Horario eliminado correctamente.');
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
