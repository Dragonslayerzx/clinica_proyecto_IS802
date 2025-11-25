<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PacienteController extends Controller
{
    // Mostrar formulario para crear perfil de paciente (primera vez)
    public function crearPerfil()
    {
        $user = Auth::user();
        
        // Verificar si ya tiene perfil
        $paciente = Paciente::where('user_id', $user->id)->first();
        
        if ($paciente) {
            return redirect()->route('pacientes.mi-perfil')
                ->with('status', 'Ya tienes un perfil de paciente creado.');
        }
        return view('pacientes.crear-perfil', compact('user'));
    }

    // Guardar el perfil de paciente (primera vez)
    public function guardarPerfil(Request $request)
    {
        $user = Auth::user();
        
        // Verificar si ya tiene perfil
        $pacienteExistente = Paciente::where('user_id', $user->id)->first();
        
        if ($pacienteExistente) {
            return redirect()->route('pacientes.mi-perfil')
                ->with('status', 'Ya tienes un perfil de paciente creado.');
        }
        
        $validated = $request->validate([
            'dni' => ['required', 'string', 'max:20', 'unique:pacientes,dni'],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'sexo' => ['nullable', Rule::in(['masculino', 'femenino', 'otro'])],
            'telefono' => ['nullable', 'string', 'max:20'],
            'telefono_emergencia' => ['nullable', 'string', 'max:20'],
            'contacto_emergencia' => ['nullable', 'string', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ]);
        
        Paciente::create([
            'user_id' => $user->id,
            'dni' => $validated['dni'],
            'fecha_nacimiento' => $validated['fecha_nacimiento'],
            'sexo' => $validated['sexo'] ?? null,
            'telefono' => $validated['telefono'],
            'telefono_emergencia' => $validated['telefono_emergencia'],
            'contacto_emergencia' => $validated['contacto_emergencia'],
            'direccion' => $validated['direccion'],
        ]);
        
        return redirect()->route('dashboard')
            ->with('status', 'Perfil de paciente creado correctamente. Ahora puedes agendar citas.');
    }

    // Ver el perfil completo del paciente (expediente + datos personales)
    public function miPerfil()
    {
        $user = Auth::user();
        $paciente = Paciente::where('user_id', $user->id)->first();

        // Si no tiene perfil de paciente, redirigir a crear
        if (!$paciente) {
            return redirect()->route('pacientes.crear-perfil')
                ->with('error', 'Debes completar tu perfil de paciente primero.');
        }

        $expediente = $paciente->expedienteMedico;

        return view('pacientes.mi-perfil', compact('paciente', 'expediente'));
    }

    // Actualizar datos personales del paciente
    public function actualizarPerfil(Request $request)
    {
        $user = Auth::user();
        $paciente = Paciente::where('user_id', $user->id)->first();
        
        if (!$paciente) {
            return redirect()->route('pacientes.mi-perfil')
                ->with('error', 'No tienes un perfil de paciente.');
        }
        
        $validated = $request->validate([
            'dni' => ['required', 'string', 'max:20', 'unique:pacientes,dni,' . $paciente->id],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'sexo' => ['nullable', Rule::in(['masculino', 'femenino', 'otro'])],
            'telefono' => ['nullable', 'string', 'max:20'],
            'telefono_emergencia' => ['nullable', 'string', 'max:20'],
            'contacto_emergencia' => ['nullable', 'string', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ]);
        
        $paciente->update($validated);
        
        return redirect()->route('pacientes.mi-perfil')
            ->with('status', 'Datos personales actualizados correctamente.');
    }

    // Listado de pacientes (para enfermera/admin)
    public function index(Request $request)
    {
        $query = Paciente::with('user');

        if ($search = $request->get('search')) {
            $query->where('dni', 'like', "%{$search}%")
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        }

        $pacientes = $query->orderBy('id', 'desc')->paginate(15);

        return view('pacientes.index', compact('pacientes', 'search'));
    }

    // Formulario para crear paciente sin cuenta de usuario (enfermera)
    public function create()
    {
        return view('pacientes.create');
    }

    // Guardar paciente creado por enfermera (sin cuenta o con cuenta opcional)
    public function store(Request $request)
    {
        $request->validate([
            'dni' => ['required', 'string', 'max:20', 'unique:pacientes,dni'],
            'nombre' => ['required', 'string', 'max:255'],
            'fecha_nacimiento' => ['required', 'date'],
            'sexo' => ['nullable', Rule::in(['masculino', 'femenino', 'otro'])],
            'telefono' => ['nullable', 'string', 'max:20'],
            'telefono_emergencia' => ['nullable', 'string', 'max:20'],
            'contacto_emergencia' => ['nullable', 'string', 'max:255'],
            'direccion' => ['nullable', 'string'],
        ]);

        // Crear un user "fantasma" o genérico
        $user = User::create([
            'name' => $request->nombre,
            'email' => 'paciente_' . uniqid() . '@clinica.com',
            'password' => bcrypt('password_temporal'),
            'role' => 'paciente',
        ]);

        Paciente::create([
            'user_id' => $user->id,
            'dni' => $request->dni,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'sexo' => $request->sexo,
            'telefono' => $request->telefono,
            'telefono_emergencia' => $request->telefono_emergencia,
            'contacto_emergencia' => $request->contacto_emergencia,
            'direccion' => $request->direccion,
        ]);

        return redirect()
            ->route('pacientes.index')
            ->with('status', 'Paciente creado correctamente.');
    }

    public function edit(Paciente $paciente)
    {
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(Request $request, Paciente $paciente)
    {
        $request->validate([
            'dni' => [
                'required',
                'string',
                'max:20',
                Rule::unique('pacientes', 'dni')->ignore($paciente->id),
            ],
            'fecha_nacimiento' => ['required', 'date'],
            'sexo' => ['nullable', Rule::in(['masculino', 'femenino', 'otro'])],
            'telefono' => ['nullable', 'string', 'max:20'],
            'telefono_emergencia' => ['nullable', 'string', 'max:20'],
            'contacto_emergencia' => ['nullable', 'string', 'max:255'],
            'direccion' => ['nullable', 'string'],
        ]);

        $paciente->update($request->only([
            'dni',
            'fecha_nacimiento',
            'sexo',
            'telefono',
            'telefono_emergencia',
            'contacto_emergencia',
            'direccion',
        ]));

        return redirect()
            ->route('pacientes.index')
            ->with('status', 'Paciente actualizado correctamente.');
    }
}
