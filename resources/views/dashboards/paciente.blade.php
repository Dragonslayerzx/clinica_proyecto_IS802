<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis Citas
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <p class="text-lg">Bienvenido, <span class="font-semibold">{{ Auth::user()->name }}</span></p>
                <p class="mt-2 text-gray-600">Aquí podrás gestionar tus citas médicas.</p>
                
                <div class="mt-6">
                    <p class="text-sm text-gray-500">Módulo de citas en desarrollo (Fase 4)</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
