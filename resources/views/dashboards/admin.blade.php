<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard - Administrador
        </h2>
    </x-slot>

    <div class="py-1">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 lg:p-8 text-gray-900">
                    <!-- Encabezado de bienvenida mejorado -->
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-800">
                            Bienvenido, <span class="text-blue-600">{{ Auth::user()->name }}</span>
                        </h3>
                        <p class="mt-2 text-gray-600">Panel de administración del sistema.</p>
                    </div>

                    <!-- Grid de tarjetas mejorado -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Gestión de Usuarios -->
                        <a href="{{ route('usuarios.index') }}" 
                           class="group relative bg-gradient-to-br from-red-50 to-red-100 border-2 border-red-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-red-700 transition-colors">
                                        Gestión de Usuarios
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Crear, editar y eliminar usuarios del sistema</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <svg class="w-8 h-8 text-red-600 group-hover:text-red-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-red-700 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                Gestionar usuarios
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>

                        <!-- Gestión de Citas -->
                        <a href="{{ route('citas.gestion') }}" 
                           class="group relative bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-blue-700 transition-colors">
                                        Gestión de Citas
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Ver y administrar todas las citas médicas</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <svg class="w-8 h-8 text-blue-600 group-hover:text-blue-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-blue-700 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                Ver citas
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>

                        <!-- Pacientes -->
                        <a href="{{ route('pacientes.index') }}" 
                           class="group relative bg-gradient-to-br from-green-50 to-green-100 border-2 border-green-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-green-700 transition-colors">
                                        Pacientes
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Gestionar pacientes del sistema</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <svg class="w-8 h-8 text-green-600 group-hover:text-green-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-green-700 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                Gestionar pacientes
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>

                        <!-- Horarios -->
                        <a href="{{ route('horarios.index') }}" 
                           class="group relative bg-gradient-to-br from-purple-50 to-purple-100 border-2 border-purple-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-purple-700 transition-colors">
                                        Horarios
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Gestionar horarios de disponibilidad</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <svg class="w-8 h-8 text-purple-600 group-hover:text-purple-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-purple-700 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                Ver horarios
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>

                        <!-- Expedientes Clínicos -->
                        <a href="{{ route('citas.gestion') }}" 
                           class="group relative bg-gradient-to-br from-amber-50 to-amber-100 border-2 border-amber-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-amber-700 transition-colors">
                                        Expedientes Clínicos
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Ver expedientes desde gestión de citas</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <svg class="w-8 h-8 text-amber-600 group-hover:text-amber-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-amber-700 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                Ver expedientes
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
