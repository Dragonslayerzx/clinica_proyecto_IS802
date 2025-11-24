<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($expediente) ? 'Editar' : 'Crear' }} Expediente Clínico
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 space-y-4">
                <div class="mb-4">
                    <p class="text-sm text-gray-600">
                        <strong>Paciente:</strong> {{ $paciente->user->name ?? 'No disponible' }}
                    </p>
                </div>

                <form method="POST" action="{{ isset($expediente) ? route('preclinica.actualizar', $paciente) : route('preclinica.guardar', $cita ?? $paciente) }}" class="space-y-4">
                    @csrf
                    @if(isset($expediente))
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Presión Arterial</label>
                            <input type="text" name="presion_arterial" 
                                   value="{{ old('presion_arterial', $expediente->presion_arterial ?? '') }}"
                                   placeholder="120/80"
                                   class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            @error('presion_arterial')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipo de Sangre</label>
                            <select name="tipo_sangre" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                <option value="">Seleccione tipo de sangre</option>
                                @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $tipo)
                                    <option value="{{ $tipo }}" @selected(old('tipo_sangre', $expediente->tipo_sangre ?? '') == $tipo)>
                                        {{ $tipo }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tipo_sangre')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Peso (kg)</label>
                            <input type="number" step="0.1" name="peso" 
                                   value="{{ old('peso', $expediente->peso ?? '') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            @error('peso')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Altura (cm)</label>
                            <input type="number" step="0.1" name="altura" 
                                   value="{{ old('altura', $expediente->altura ?? '') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            @error('altura')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alergias</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @php
                                $alergiasComunes = [
                                    'Penicilina',
                                    'Aspirina',
                                    'Ibuprofeno',
                                    'Mariscos',
                                    'Nueces',
                                    'Lácteos',
                                    'Polen',
                                    'Polvo',
                                    'Ácaros',
                                    'Picadura de insectos'
                                ];
                                $alergiasSeleccionadas = old('alergias', isset($expediente) && $expediente->alergias ? $expediente->alergias : []);
                            @endphp
                            @foreach($alergiasComunes as $alergia)
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" name="alergias[]" value="{{ $alergia }}"
                                           @checked(in_array($alergia, $alergiasSeleccionadas))
                                           class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <span class="text-sm text-gray-700">{{ $alergia }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div class="mt-2">
                            <input type="text" name="otra_alergia" placeholder="Otra alergia (especificar)"
                                   class="block w-full rounded-md border-gray-300 text-sm">
                            <p class="mt-1 text-xs text-gray-500">Si tiene otra alergia, especifíquela aquí</p>
                        </div>
                        @error('alergias')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Condiciones Médicas</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @php
                                $condicionesComunes = [
                                    'Diabetes',
                                    'Hipertensión',
                                    'Asma',
                                    'Epilepsia',
                                    'Enfermedad cardíaca',
                                    'Artritis',
                                    'Tiroides',
                                    'Colesterol alto',
                                    'Anemia',
                                    'Migraña'
                                ];
                                $condicionesSeleccionadas = old('condiciones_medicas', isset($expediente) && $expediente->condiciones_medicas ? $expediente->condiciones_medicas : []);
                            @endphp
                            @foreach($condicionesComunes as $condicion)
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" name="condiciones_medicas[]" value="{{ $condicion }}"
                                           @checked(in_array($condicion, $condicionesSeleccionadas))
                                           class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <span class="text-sm text-gray-700">{{ $condicion }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div class="mt-2">
                            <input type="text" name="otra_condicion" placeholder="Otra condición médica (especificar)"
                                   class="block w-full rounded-md border-gray-300 text-sm">
                            <p class="mt-1 text-xs text-gray-500">Si tiene otra condición médica, especifíquela aquí</p>
                        </div>
                        @error('condiciones_medicas')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ isset($expediente) ? route('preclinica.ver', $paciente) : url()->previous() }}" 
                           class="text-sm text-gray-500 hover:underline">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700">
                            {{ isset($expediente) ? 'Actualizar' : 'Guardar' }} Expediente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
