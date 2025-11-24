<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Diagnóstico de Cita
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Información de la cita -->
        <div class="mb-6 bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Información de la Cita</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Fecha</p>
                    <p class="text-gray-900 font-medium">{{ $cita->fecha->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Hora</p>
                    <p class="text-gray-900 font-medium">{{ $cita->hora->format('H:i') }} - {{ $cita->hora_fin ? \Carbon\Carbon::parse($cita->hora_fin)->format('H:i') : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Doctor</p>
                    <p class="text-gray-900 font-medium">{{ $diagnostico->doctor->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Fecha del Diagnóstico</p>
                    <p class="text-gray-900 font-medium">{{ $diagnostico->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Diagnóstico -->
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Diagnóstico Médico</h3>
            
            <div class="space-y-4">
                <div class="pb-4 border-b">
                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Padecimiento / Diagnóstico</h4>
                    <p class="text-gray-900 whitespace-pre-line">{{ $diagnostico->padecimiento }}</p>
                </div>

                @if($diagnostico->receta)
                    <div class="pb-4 border-b">
                        <h4 class="text-sm font-semibold text-gray-700 mb-2">Receta / Medicamentos</h4>
                        <p class="text-gray-900 whitespace-pre-line">{{ $diagnostico->receta }}</p>
                    </div>
                @endif

                @if($diagnostico->dosis)
                    <div class="pb-4 border-b">
                        <h4 class="text-sm font-semibold text-gray-700 mb-2">Dosis e Indicaciones</h4>
                        <p class="text-gray-900 whitespace-pre-line">{{ $diagnostico->dosis }}</p>
                    </div>
                @endif

                @if($diagnostico->recomendaciones)
                    <div class="pb-4 border-b">
                        <h4 class="text-sm font-semibold text-gray-700 mb-2">Recomendaciones</h4>
                        <p class="text-gray-900 whitespace-pre-line">{{ $diagnostico->recomendaciones }}</p>
                    </div>
                @endif

                @if($diagnostico->observaciones)
                    <div>
                        <h4 class="text-sm font-semibold text-gray-700 mb-2">Observaciones</h4>
                        <p class="text-gray-900 whitespace-pre-line">{{ $diagnostico->observaciones }}</p>
                    </div>
                @endif
            </div>

            <div class="mt-6 pt-6 border-t flex justify-between">
                <a href="{{ route('citas.index') }}" class="text-sm text-gray-600 hover:underline">
                    ← Volver a Mis Citas
                </a>
                <button onclick="window.print()" class="text-sm text-blue-600 hover:underline">
                    Imprimir Diagnóstico
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
