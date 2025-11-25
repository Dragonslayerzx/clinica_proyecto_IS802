<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Completar Perfil de Paciente
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <!-- Mensaje informativo -->
        <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-blue-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="ml-3">
                    <h3 class="text-sm font-semibold text-blue-800">Completa tu perfil</h3>
                    <p class="mt-1 text-sm text-blue-700">
                        Para poder agendar citas médicas, necesitas completar tu información de paciente.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form method="POST" action="{{ route('pacientes.guardar-perfil') }}" class="space-y-4">
                @csrf

                <!-- Nombre (solo lectura) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                    <input type="text" value="{{ $user->name }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 text-sm">
                    <p class="mt-1 text-xs text-gray-500">Este es tu nombre registrado</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">DNI / Cédula <span class="text-red-500">*</span></label>
                        <input type="text" name="dni" value="{{ old('dni') }}" required
                               placeholder="Ingresa tu número de identificación"
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        @error('dni')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fecha de Nacimiento <span class="text-red-500">*</span></label>
                        <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" 
                               max="{{ date('Y-m-d') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        @error('fecha_nacimiento')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Sexo</label>
                    <select name="sexo" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">Seleccione una opción</option>
                        <option value="masculino" @selected(old('sexo') == 'masculino')>Masculino</option>
                        <option value="femenino" @selected(old('sexo') == 'femenino')>Femenino</option>
                        <option value="otro" @selected(old('sexo') == 'otro')>Otro</option>
                    </select>
                    @error('sexo')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Teléfono</label>
                        <input type="text" name="telefono" value="{{ old('telefono') }}"
                               placeholder="Ej: +1234567890"
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        @error('telefono')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Teléfono de Emergencia</label>
                        <input type="text" name="telefono_emergencia" value="{{ old('telefono_emergencia') }}"
                               placeholder="Ej: +1234567890"
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        @error('telefono_emergencia')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Contacto de Emergencia</label>
                    <input type="text" name="contacto_emergencia" value="{{ old('contacto_emergencia') }}"
                           placeholder="Nombre del contacto de emergencia"
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    @error('contacto_emergencia')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Dirección</label>
                    <textarea name="direccion" rows="2"
                              placeholder="Ingresa tu dirección completa"
                              class="mt-1 block w-full rounded-md border-gray-300 text-sm">{{ old('direccion') }}</textarea>
                    @error('direccion')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t">
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:underline">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-primary-600 text-white text-sm rounded-md hover:bg-primary-700">
                        Guardar Perfil
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
