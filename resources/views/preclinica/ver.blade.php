<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Expediente Clínico de {{ $paciente->user->name ?? 'Nombre no disponible' }}
            </h2>
            <a href="{{ route('preclinica.editar', $paciente) }}"
               class="inline-flex items-center px-3 py-2 bg-primary-600 text-white text-sm rounded-md hover:bg-primary-700">
               Editar Expediente
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if(session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if(session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Información Médica</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Presión Arterial</label>
                    <p class="text-gray-900">{{ $expediente->presion_arterial ?? 'No registrado' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Sangre</label>
                    <p class="text-gray-900">{{ $expediente->tipo_sangre ?? 'No registrado' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Peso</label>
                    <p class="text-gray-900">{{ $expediente->peso ?? 'No registrado' }} kg</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Altura</label>
                    <p class="text-gray-900">{{ $expediente->altura ?? 'No registrado' }} cm</p>
                </div>
            </div>
            <div class="mt-6 border-t pt-6">
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alergias</label>
                    @if($expediente->alergias && count($expediente->alergias))
                        <ul class="list-disc ml-5 space-y-1">
                            @foreach($expediente->alergias as $alergia)
                                <li class="text-gray-900">{{ $alergia }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 italic">No registradas</p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Condiciones Médicas</label>
                    @if($expediente->condiciones_medicas && count($expediente->condiciones_medicas))
                        <ul class="list-disc ml-5 space-y-1">
                            @foreach($expediente->condiciones_medicas as $condicion)
                                <li class="text-gray-900">{{ $condicion }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 italic">No registradas</p>
                    @endif
                </div>
            </div>
            <div class="mt-6 pt-6 border-t">
                <a href="{{ route('diagnosticos.historial', $paciente) }}" 
                   class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-sm rounded-md hover:bg-purple-700">
                    Ver Historial de Diagnósticos
                </a>
            </div>

            <div class="mt-6 pt-6 border-t flex justify-end">
                <a href="{{ url()->previous() }}" class="text-sm text-gray-600 hover:underline">
                    Volver
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
