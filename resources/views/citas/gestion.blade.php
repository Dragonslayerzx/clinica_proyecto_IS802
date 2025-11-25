<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestión de Citas
        </h2>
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
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Paciente</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Hora</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Expediente</th>
                        <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($citas as $cita)
                        <tr>
                            <td class="px-3 py-2 text-gray-700">{{ optional($cita->paciente)->user->name ?? 'Sin paciente' }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ optional($cita->doctor)->name }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ $cita->fecha->format('d/m/Y') }}</td>
                            <td class="px-3 py-2 text-gray-700">
                                {{ $cita->hora->format('H:i') }} - {{ $cita->hora_fin ? \Carbon\Carbon::parse($cita->hora_fin)->format('H:i') : 'N/A' }}
                            </td>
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
                            <td class="px-3 py-2 text-left">
                                @if(in_array($cita->estado, ['pendiente', 'en_curso', 'finalizada', 'cancelada']))
                                    @if ($cita->paciente && $cita->paciente->expedienteMedico)
                                        <a href="{{ route('preclinica.ver', $cita->paciente) }}" class="text-blue-600 hover:underline text-xs block">
                                            Ver expediente
                                        </a>
                                    @else
                                        <a href="{{ route('preclinica.crear', $cita) }}" class="text-green-600 hover:underline text-xs block">
                                            Crear expediente
                                        </a>
                                    @endif
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                                
                                {{-- Diagnóstico --}}
                                @if ($cita->diagnostico)
                                    <a href="{{ route('diagnosticos.historial', $cita->paciente) }}" class="text-purple-600 hover:underline text-xs block mt-1">
                                        Ver diagnóstico
                                    </a>
                                @elseif (in_array($cita->estado, ['en_curso', 'finalizada']) && Auth::user()->role === 'doctor')
                                    <a href="{{ route('diagnosticos.crear', $cita) }}" class="text-green-600 hover:underline text-xs block mt-1">
                                        Crear diagnóstico
                                    </a>
                                @endif
                            </td>

                            <td class="px-3 py-2 text-right space-x-2">
                                @if(in_array($cita->estado, ['pendiente', 'cancelada']))
                                    <a href="{{ route('citas.reagendar', $cita) }}" class="text-primary-600 hover:underline text-xs">
                                        Reagendar
                                    </a>
                                    <span class="text-gray-300">|</span>
                                @endif
                                @if($cita->estado === 'pendiente')
                                    <form method="POST" action="{{ route('citas.cancelar', $cita) }}" onsubmit="return confirm('¿Cancelar esta cita?');" class="inline">
                                        @csrf
                                        <button type="submit" class="text-red-600 hover:underline text-xs">Cancelar</button>
                                    </form>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-4 text-center text-gray-500 text-sm">
                                No hay citas registradas.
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
