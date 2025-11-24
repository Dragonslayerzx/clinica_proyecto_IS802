<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Historial de Diagnósticos - {{ $paciente->user->name ?? 'Paciente' }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">
                {{ session('status') }}
            </div>
        @endif

        <!-- Información del paciente -->
        <div class="mb-6 bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Información del Paciente</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Nombre</p>
                    <p class="text-gray-900 font-medium">{{ $paciente->user->name ?? 'No disponible' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">DNI</p>
                    <p class="text-gray-900 font-medium">{{ $paciente->dni }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Teléfono</p>
                    <p class="text-gray-900 font-medium">{{ $paciente->telefono ?? 'No registrado' }}</p>
                </div>
            </div>
            
            @if($paciente->expedienteMedico)
                <div class="mt-4 pt-4 border-t">
                    <a href="{{ route('preclinica.ver', $paciente) }}" class="text-blue-600 hover:underline text-sm">
                        Ver Expediente Clínico Completo
                    </a>
                </div>
            @endif
        </div>

        <!-- Historial de diagnósticos -->
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Historial de Diagnósticos</h3>
            
            @forelse ($diagnosticos as $diagnostico)
                <div class="mb-6 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                    <!-- Encabezado del diagnóstico -->
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="text-sm text-gray-600">
                                <strong>Fecha:</strong> {{ $diagnostico->created_at->format('d/m/Y H:i') }}
                            </p>
                            <p class="text-sm text-gray-600">
                                <strong>Doctor:</strong> {{ $diagnostico->doctor->name }}
                            </p>
                            @if($diagnostico->cita)
                                <p class="text-sm text-gray-600">
                                    <strong>Cita:</strong> {{ $diagnostico->cita->fecha->format('d/m/Y') }} - 
                                    {{ $diagnostico->cita->hora->format('H:i') }}
                                </p>
                            @endif
                        </div>
                        @if(Auth::user()->role === 'doctor')
                            <a href="{{ route('diagnosticos.editar', $diagnostico) }}" 
                               class="text-primary-600 hover:underline text-xs">
                                Editar
                            </a>
                        @endif
                    </div>

                    <!-- Contenido del diagnóstico -->
                    <div class="space-y-3">
                        <div>
                            <h4 class="text-sm font-semibold text-gray-700">Padecimiento / Diagnóstico</h4>
                            <p class="text-sm text-gray-900 mt-1">{{ $diagnostico->padecimiento }}</p>
                        </div>

                        @if($diagnostico->receta)
                            <div>
                                <h4 class="text-sm font-semibold text-gray-700">Receta / Medicamentos</h4>
                                <p class="text-sm text-gray-900 mt-1 whitespace-pre-line">{{ $diagnostico->receta }}</p>
                            </div>
                        @endif

                        @if($diagnostico->dosis)
                            <div>
                                <h4 class="text-sm font-semibold text-gray-700">Dosis e Indicaciones</h4>
                                <p class="text-sm text-gray-900 mt-1 whitespace-pre-line">{{ $diagnostico->dosis }}</p>
                            </div>
                        @endif

                        @if($diagnostico->recomendaciones)
                            <div>
                                <h4 class="text-sm font-semibold text-gray-700">Recomendaciones</h4>
                                <p class="text-sm text-gray-900 mt-1 whitespace-pre-line">{{ $diagnostico->recomendaciones }}</p>
                            </div>
                        @endif

                        @if($diagnostico->observaciones)
                            <div>
                                <h4 class="text-sm font-semibold text-gray-700">Observaciones</h4>
                                <p class="text-sm text-gray-900 mt-1 whitespace-pre-line">{{ $diagnostico->observaciones }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <p class="text-gray-500 text-sm">Este paciente no tiene diagnósticos registrados.</p>
                </div>
            @endforelse

            <div class="mt-4">
                {{ $diagnosticos->links() }}
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('citas.gestion') }}" class="text-sm text-gray-600 hover:underline">
                ← Volver a Gestión de Citas
            </a>
        </div>
    </div>
</x-app-layout>
