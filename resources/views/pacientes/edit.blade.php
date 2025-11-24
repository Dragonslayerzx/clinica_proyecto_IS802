<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nuevo paciente
        </h2>
    </x-slot> 

    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 space-y-4">
                <form method="POST" action="{{ route('pacientes.update', $paciente) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre completo</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $paciente->user->name ?? '') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        @error('nombre')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">DNI</label>
                        <input type="text" name="dni" value="{{ old('dni', $paciente->dni ?? '') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        @error('dni')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha de nacimiento</label>
                            <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $paciente->fecha_nacimiento ? $paciente->fecha_nacimiento->format('Y-m-d') : '') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            @error('fecha_nacimiento')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Sexo</label>
                            <select name="sexo" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                <option value="">Seleccionar</option>
                                <option value="masculino" @selected(old('sexo', $paciente->sexo) === 'masculino')>Masculino</option>
                                <option value="femenino" @selected(old('sexo', $paciente->sexo) === 'femenino')>Femenino</option>
                                <option value="otro" @selected(old('sexo', $paciente->sexo) === 'otro')>Otro</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Teléfono</label>
                            <input type="text" name="telefono" value="{{ old('telefono', $paciente->telefono ?? '') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Teléfono de emergencia</label>
                            <input type="text" name="telefono_emergencia" value="{{ old('telefono_emergencia', $paciente->telefono_emergencia ?? '') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Contacto de emergencia</label>
                        <input type="text" name="contacto_emergencia" value="{{ old('contacto_emergencia', $paciente->contacto_emergencia ?? '') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Dirección</label>
                        <textarea name="direccion" rows="3" class="mt-1 block w-full rounded-md border-gray-300 text-sm">{{ old('direccion', $paciente->direccion ?? '') }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('pacientes.index') }}" class="mr-2 text-sm text-gray-500 hover:underline">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>