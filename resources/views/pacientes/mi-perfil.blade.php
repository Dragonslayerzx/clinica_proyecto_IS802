<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mi Expediente Médico
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- EXPEDIENTE MÉDICO (Solo visualización) -->
        @if($expediente)
            <div class="mb-6 bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Información Médica</h3>
                    <span class="text-xs text-gray-500">Solo lectura - Contacte a su médico para modificar</span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-3 bg-gray-50 rounded">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Presión Arterial</label>
                        <p class="text-gray-900">{{ $expediente->presion_arterial ?? 'No registrado' }}</p>
                    </div>

                    <div class="p-3 bg-gray-50 rounded">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Tipo de Sangre</label>
                        <p class="text-gray-900 font-semibold text-red-600">{{ $expediente->tipo_sangre ?? 'No registrado' }}</p>
                    </div>

                    <div class="p-3 bg-gray-50 rounded">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Peso</label>
                        <p class="text-gray-900">{{ $expediente->peso ? $expediente->peso . ' kg' : 'No registrado' }}</p>
                    </div>

                    <div class="p-3 bg-gray-50 rounded">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Altura</label>
                        <p class="text-gray-900">{{ $expediente->altura ? $expediente->altura . ' cm' : 'No registrado' }}</p>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t">
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alergias</label>
                        @if($expediente->alergias && count($expediente->alergias))
                            <div class="flex flex-wrap gap-2">
                                @foreach($expediente->alergias as $alergia)
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">
                                        {{ $alergia }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 italic text-sm">No registradas</p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Condiciones Médicas</label>
                        @if($expediente->condiciones_medicas && count($expediente->condiciones_medicas))
                            <div class="flex flex-wrap gap-2">
                                @foreach($expediente->condiciones_medicas as $condicion)
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                        {{ $condicion }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 italic text-sm">No registradas</p>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-yellow-800 text-sm">
                    <strong>Expediente médico no creado.</strong> Tu expediente será creado por el personal médico durante tu primera consulta.
                </p>
            </div>
        @endif

        <!-- DATOS PERSONALES (Editables) -->
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Mis Datos Personales</h3>
            
            <form method="POST" action="{{ route('pacientes.actualizar-perfil') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                        <input type="text" value="{{ $paciente->user->name }}" disabled
                               class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 text-sm">
                        <p class="mt-1 text-xs text-gray-500">Para cambiar tu nombre, edita tu perfil de usuario</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">DNI <span class="text-red-500">*</span></label>
                        <input type="text" name="dni" value="{{ old('dni', $paciente->dni) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        @error('dni')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fecha de Nacimiento <span class="text-red-500">*</span></label>
                        <input type="date" name="fecha_nacimiento" 
                               value="{{ old('fecha_nacimiento', $paciente->fecha_nacimiento) }}" 
                               max="{{ date('Y-m-d') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        @error('fecha_nacimiento')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Teléfono</label>
                        <input type="text" name="telefono" value="{{ old('telefono', $paciente->telefono) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        @error('telefono')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Dirección</label>
                    <input type="text" name="direccion" value="{{ old('direccion', $paciente->direccion) }}"
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    @error('direccion')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-between items-center pt-4 border-t">
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:underline">
                        ← Volver al Dashboard
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-primary-600 text-white text-sm rounded-md hover:bg-primary-700">
                        Actualizar Datos Personales
                    </button>
                </div>
            </form>
        </div>

        <!-- Información adicional -->
        <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <p class="text-sm text-blue-800">
                <strong>Nota:</strong> La información médica (presión arterial, tipo de sangre, alergias, condiciones médicas) 
                solo puede ser modificada por el personal médico autorizado durante tus consultas.
            </p>
        </div>
    </div>
</x-app-layout>
