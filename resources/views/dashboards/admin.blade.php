<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard - Administrador
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <p class="text-lg">Bienvenido, <span class="font-semibold">{{ Auth::user()->name }}</span></p>
                <p class="mt-2 text-gray-600">Panel de administración del sistema.</p>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Gestión de Usuarios -->
                    <a href="{{ route('usuarios.index') }}" class="block border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <h3 class="font-semibold text-gray-700">Gestión de Usuarios</h3>
                        <p class="text-sm text-gray-500 mt-2">Crear, editar y eliminar usuarios del sistema</p>
                    </a>

                    <!-- Gestión de Citas -->
                    <a href="{{ route('citas.gestion') }}" class="block border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <h3 class="font-semibold text-gray-700">Gestión de Citas</h3>
                        <p class="text-sm text-gray-500 mt-2">Ver y administrar todas las citas médicas</p>
                    </a>

                    <!-- Pacientes -->
                    <a href="{{ route('pacientes.index') }}" class="block border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <h3 class="font-semibold text-gray-700">Pacientes</h3>
                        <p class="text-sm text-gray-500 mt-2">Gestionar pacientes del sistema</p>
                    </a>

                    <!-- Horarios -->
                    <a href="{{ route('horarios.index') }}" class="block border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <h3 class="font-semibold text-gray-700">Horarios</h3>
                        <p class="text-sm text-gray-500 mt-2">Gestionar horarios de disponibilidad</p>
                    </a>

                    <!-- Expedientes Clínicos -->
                    <a href="{{ route('citas.gestion') }}" class="block border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <h3 class="font-semibold text-gray-700">Expedientes Clínicos</h3>
                        <p class="text-sm text-gray-500 mt-2">Ver expedientes desde gestión de citas</p>
                    </a>

                    <!-- Mi Perfil -->
                    <a href="{{ route('profile.edit') }}" class="block border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <h3 class="font-semibold text-gray-700">Mi Perfil</h3>
                        <p class="text-sm text-gray-500 mt-2">Actualizar información personal</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
