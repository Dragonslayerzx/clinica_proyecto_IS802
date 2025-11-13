<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel de Administración
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <p class="text-lg">Bienvenido, <span class="font-semibold">{{ Auth::user()->name }}</span></p>
                <p class="mt-2 text-gray-600">Administración del sistema.</p>
                
                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-700">Usuarios</h3>
                        <p class="text-sm text-gray-500 mt-2">Próximamente (Fase 8)</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-700">Horarios</h3>
                        <p class="text-sm text-gray-500 mt-2">Próximamente (Fase 3)</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-700">Reportes</h3>
                        <p class="text-sm text-gray-500 mt-2">Próximamente (Fase 8)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
