<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel de Enfermería
        </h2>
    </x-slot>

    <div class="py-1">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 lg:p-8 text-gray-900">
                    <!-- Encabezado de bienvenida mejorado -->
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-800">
                            Bienvenida, <span class="text-blue-600">{{ Auth::user()->name }}</span>
                        </h3>
                        <p class="mt-2 text-gray-600">Gestión de pacientes, citas y horarios.</p>
                    </div>

                    <!-- Grid de tarjetas mejorado -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Citas del Día -->
                        <a href="{{ route('citas.gestion') }}" 
                           class="group relative bg-gradient-to-br from-pink-50 to-pink-100 border-2 border-pink-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-pink-700 transition-colors">
                                        Citas del Día
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Ver y gestionar citas</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <svg class="w-8 h-8 text-pink-600 group-hover:text-pink-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-pink-700 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                Ver citas
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>

                        <!-- Pacientes -->
                        <a href="{{ route('pacientes.index') }}" 
                           class="group relative bg-gradient-to-br from-teal-50 to-teal-100 border-2 border-teal-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-teal-700 transition-colors">
                                        Pacientes
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Ver y gestionar pacientes</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <svg class="w-8 h-8 text-teal-600 group-hover:text-teal-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-teal-700 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                Gestionar pacientes
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>

                        <!-- Horarios -->
                        <a href="{{ route('horarios.index') }}" 
                           class="group relative bg-gradient-to-br from-indigo-50 to-indigo-100 border-2 border-indigo-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-indigo-700 transition-colors">
                                        Horarios
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Ver y administrar horarios</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <svg class="w-8 h-8 text-indigo-600 group-hover:text-indigo-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-indigo-700 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                Ver horarios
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
