<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel Médico
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <p class="text-lg">Bienvenido, Dr./Dra. <span class="font-semibold">{{ Auth::user()->name }}</span></p>
                <p class="mt-2 text-gray-600">Consultas y expedientes médicos.</p>
                
                <div class="mt-6">
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-700">Mis Consultas</h3>
                        <p class="text-sm text-gray-500 mt-2">Próximamente (Fase 4 y 6)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
