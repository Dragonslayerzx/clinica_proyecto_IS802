<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Pacientes
            </h2>
            <a href="{{ route('pacientes.create') }}"
               class="inline-flex items-center px-3 py-2 bg-primary-600 text-white text-sm rounded-md hover:bg-primary-700">
               Nuevo paciente
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form method="GET" class="mb-4 flex gap-2">
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Buscar por DNI o nombre"
                       class="flex-1 rounded-md border-gray-300 text-sm">
                <button class="px-3 py-2 bg-gray-800 text-white text-sm rounded-md">
                    Buscar
                </button>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">DNI</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Edad</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Teléfono</th>
                            <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($pacientes as $paciente)
                            <tr>
                                <td class="px-3 py-2 text-gray-700">{{ $paciente->dni }}</td>
                                <td class="px-3 py-2 text-gray-700">
                                    {{ optional($paciente->user)->name ?? 'Sin usuario' }}
                                </td>
                                <td class="px-3 py-2 text-gray-700">
                                    {{ $paciente->edad ?? '-' }}
                                </td>
                                <td class="px-3 py-2 text-gray-700">
                                    {{ $paciente->telefono ?? '-' }}
                                </td>
                                <td class="px-3 py-2 text-right space-x-2">
                                    <a href="{{ route('pacientes.edit', $paciente) }}"
                                       class="text-primary-600 hover:underline text-xs">
                                        Editar
                                    </a>
                                    <span class="text-gray-300">|</span>
                                    <a href="{{ route('citas.agendar-para-paciente', $paciente) }}"
                                       class="text-green-600 hover:underline text-xs">
                                        Agendar Cita
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-4 text-center text-gray-500 text-sm">
                                    No se encontraron pacientes.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $pacientes->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
