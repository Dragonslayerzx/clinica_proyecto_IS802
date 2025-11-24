<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Diagnóstico
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            
            <!-- Información de la cita -->
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <h3 class="text-md font-semibold text-blue-800 mb-2">Información de la Cita</h3>
                <p class="text-sm text-gray-700"><strong>Paciente:</strong> {{ $cita->paciente->user->name ?? 'No disponible' }}</p>
                <p class="text-sm text-gray-700"><strong>Fecha:</strong> {{ $cita->fecha->format('d/m/Y') }}</p>
                <p class="text-sm text-gray-700"><strong>Hora:</strong> {{ $cita->hora->format('H:i') }} - {{ $cita->hora_fin ? \Carbon\Carbon::parse($cita->hora_fin)->format('H:i') : 'N/A' }}</p>
            </div>

            <!-- Formulario de diagnóstico -->
            <form method="POST" action="{{ route('diagnosticos.guardar', $cita) }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Padecimiento / Diagnóstico <span class="text-red-500">*</span></label>
                    <textarea name="padecimiento" rows="3" required
                              placeholder="Describa el padecimiento o diagnóstico del paciente"
                              class="mt-1 block w-full rounded-md border-gray-300 text-sm">{{ old('padecimiento') }}</textarea>
                    @error('padecimiento')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Receta / Medicamentos</label>
                    <textarea name="receta" rows="4"
                              placeholder="Liste los medicamentos recetados"
                              class="mt-1 block w-full rounded-md border-gray-300 text-sm">{{ old('receta') }}</textarea>
                    @error('receta')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Dosis e Indicaciones</label>
                    <textarea name="dosis" rows="3"
                              placeholder="Especifique dosis y frecuencia de los medicamentos"
                              class="mt-1 block w-full rounded-md border-gray-300 text-sm">{{ old('dosis') }}</textarea>
                    @error('dosis')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Recomendaciones</label>
                    <textarea name="recomendaciones" rows="3"
                              placeholder="Recomendaciones médicas generales para el paciente"
                              class="mt-1 block w-full rounded-md border-gray-300 text-sm">{{ old('recomendaciones') }}</textarea>
                    @error('recomendaciones')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Observaciones Adicionales</label>
                    <textarea name="observaciones" rows="2"
                              placeholder="Notas u observaciones adicionales"
                              class="mt-1 block w-full rounded-md border-gray-300 text-sm">{{ old('observaciones') }}</textarea>
                    @error('observaciones')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t">
                    <a href="{{ route('citas.gestion') }}" class="text-sm text-gray-500 hover:underline">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-primary-600 text-white text-sm rounded-md hover:bg-primary-700">
                        Guardar Diagnóstico
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
