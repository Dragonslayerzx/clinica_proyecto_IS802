<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis Citas Médicas
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Paciente</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Hora</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Expediente</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($citas as $cita)
                        <tr>
                            <td class="px-3 py-2 text-gray-700">{{ optional($cita->paciente)->user->name ?? 'Sin paciente' }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ $cita->fecha->format('d/m/Y') }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ $cita->hora->format('H:i') }}</td>
                            <td class="px-3 py-2 text-gray-700 capitalize">{{ str_replace('_', ' ', $cita->estado) }}</td>
                            <td class="px-3 py-2 text-left">
                                @if ($cita->expedienteMedico)
                                    <a href="{{ route('preclinica.ver', $cita->paciente) }}" class="text-blue-600 hover:underline text-xs">
                                        Ver expediente
                                    </a>
                                @elseif ($cita->estado === 'en_curso')
                                    <a href="{{ route('preclinica.crear', $cita) }}" class="text-green-600 hover:underline text-xs">
                                        Crear expediente
                                    </a>
                                @else
                                    <span class="text-gray-400 text-xs">Sin expediente</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-4 text-center text-gray-500 text-sm">
                                No tienes citas asignadas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $citas->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
