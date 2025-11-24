<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Mis Citas Médicas
            </h2>
            <a href="{{ route('pacientes.mi-perfil') }}"
               class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
               Mi Expediente
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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

        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Hora Inicio</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Hora Fin</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                        <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($citas as $cita)
                        <tr>
                            <td class="px-3 py-2 text-gray-700">{{ optional($cita->doctor)->name }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ $cita->fecha->format('d/m/Y') }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ $cita->hora->format('H:i') }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ $cita->hora_fin ? \Carbon\Carbon::parse($cita->hora_fin)->format('H:i') : 'N/A' }}</td>
                            <td class="px-3 py-2 text-gray-700">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    @if($cita->estado === 'pendiente') bg-yellow-100 text-yellow-800
                                    @elseif($cita->estado === 'en_curso') bg-green-100 text-green-800
                                    @elseif($cita->estado === 'finalizada') bg-blue-100 text-blue-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ str_replace('_', ' ', ucfirst($cita->estado)) }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-right">
                                @if($cita->estado === 'pendiente')
                                    <form method="POST" action="{{ route('citas.cancelar', $cita) }}" 
                                          onsubmit="return confirm('¿Estás seguro de que deseas cancelar esta cita?');" 
                                          class="inline">
                                        @csrf
                                        <button type="submit" class="text-red-600 hover:underline text-xs">
                                            Cancelar
                                        </button>
                                    </form>
                                @elseif($cita->estado === 'cancelada')
                                    <a href="{{ route('citas.create') }}" class="text-blue-600 hover:underline text-xs">
                                        Reagendar
                                    </a>
                                @elseif($cita->estado === 'finalizada' && $cita->diagnostico)
                                    <a href="{{ route('diagnosticos.ver-paciente', $cita) }}" class="text-purple-600 hover:underline text-xs">
                                        Ver Diagnóstico
                                    </a>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-4 text-center text-gray-500 text-sm">
                                No tienes citas agendadas.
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
