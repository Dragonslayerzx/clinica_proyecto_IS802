<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Horarios Disponibles
            </h2>
            <a href="{{ route('horarios.create') }}"
               class="inline-flex items-center px-3 py-2 bg-primary-600 text-white text-sm rounded-md hover:bg-primary-700">
               Nuevo horario
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">
                {{ session('status') }}
            </div>
        @endif

        @error('overlap')
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">
                {{ $message }}
            </div>
        @enderror

        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <!-- Filtros y Acciones -->
            <div class="mb-4 flex flex-col sm:flex-row gap-3 justify-between items-start sm:items-center">
                <!-- Filtro por Doctor -->
                <form method="GET" action="{{ route('horarios.index') }}" class="flex gap-2 flex-1">
                    <select name="doctor_id" 
                            class="rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            onchange="this.form.submit()">
                        <option value="">Todos los doctores</option>
                        @foreach ($doctores as $doctor)
                            <option value="{{ $doctor->id }}" @selected(request('doctor_id') == $doctor->id)>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                    
                    @if(request('doctor_id'))
                        <a href="{{ route('horarios.index') }}" 
                           class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
                            Limpiar
                        </a>
                    @endif
                </form>

                <!-- Botón Borrar Todos -->
                @if($horarios->total() > 0)
                    <form method="POST" action="{{ route('horarios.destroyAll') }}" 
                          onsubmit="return confirm('¿Está seguro de eliminar TODOS los horarios? Esta acción no se puede deshacer.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                            Borrar Todos
                        </button>
                    </form>
                @endif
            </div>

            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Hora inicio</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Hora fin</th>
                        <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($horarios as $horario)
                        <tr>
                            <td class="px-3 py-2 text-gray-700">{{ optional($horario->doctor)->name }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ $horario->fecha->format('d/m/Y') }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ $horario->hora_inicio->format('H:i') }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ $horario->hora_fin->format('H:i') }}</td>
                            <td class="px-3 py-2 text-right">
                                <form method="POST" action="{{ route('horarios.destroy', $horario) }}" onsubmit="return confirm('¿Eliminar este horario?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:underline text-xs">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-4 text-center text-gray-500 text-sm">
                                No hay horarios registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $horarios->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
