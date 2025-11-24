<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestión de Usuarios
            </h2>
            <a href="{{ route('usuarios.create') }}"
               class="inline-flex items-center px-3 py-2 bg-primary-600 text-white text-sm rounded-md hover:bg-primary-700">
               Nuevo Usuario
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
            <form method="GET" class="mb-4 flex gap-2">
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Buscar por nombre o email"
                       class="flex-1 rounded-md border-gray-300 text-sm">
                <button class="px-3 py-2 bg-gray-800 text-white text-sm rounded-md">
                    Buscar
                </button>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Rol</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Registrado</th>
                            <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($usuarios as $usuario)
                            <tr>
                                <td class="px-3 py-2 text-gray-700">{{ $usuario->name }}</td>
                                <td class="px-3 py-2 text-gray-700">{{ $usuario->email }}</td>
                                <td class="px-3 py-2 text-gray-700">
                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                        @if($usuario->role === 'admin') bg-red-100 text-red-800
                                        @elseif($usuario->role === 'doctor') bg-blue-100 text-blue-800
                                        @elseif($usuario->role === 'enfermera') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($usuario->role) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-gray-700">{{ $usuario->created_at->format('d/m/Y') }}</td>
                                <td class="px-3 py-2 text-right space-x-2">
                                    <a href="{{ route('usuarios.edit', $usuario) }}"
                                       class="text-primary-600 hover:underline text-xs">
                                        Editar
                                    </a>
                                    @if($usuario->id !== Auth::id())
                                        <span class="text-gray-300">|</span>
                                        <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" 
                                              onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');" 
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline text-xs">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-4 text-center text-gray-500 text-sm">
                                    No se encontraron usuarios.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $usuarios->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
