<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis Citas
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
                        <p class="mt-2 text-gray-600">Aquí podrás gestionar tus citas médicas y expediente clínico.</p>
                    </div>

                    <!-- Grid de tarjetas mejorado -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Mis Citas -->
                        <a href="{{ route('citas.index') }}" 
                           class="group relative bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-blue-700 transition-colors">
                                        Mis Citas
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Ver mis citas médicas agendadas</p>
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
                    
                        <!-- Agendar Cita -->
                        <a href="{{ route('citas.create') }}" 
                           class="group relative bg-gradient-to-br from-green-50 to-green-100 border-2 border-green-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-green-700 transition-colors">
                                        Agendar Cita
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Agendar una nueva cita médica</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <svg class="w-8 h-8 text-green-600 group-hover:text-green-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-green-700 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                Agendar ahora
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                    
                        <!-- Mi Expediente -->
                        <a href="{{ route('pacientes.mi-perfil') }}" 
                           class="group relative bg-gradient-to-br from-purple-50 to-purple-100 border-2 border-purple-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-purple-700 transition-colors">
                                        Mi Expediente
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Ver mi expediente médico y datos personales</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <svg class="w-8 h-8 text-purple-600 group-hover:text-purple-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-purple-700 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                Ver expediente
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                    
                        <!-- Mi Perfil -->
                        <a href="{{ route('profile.edit') }}" 
                           class="group relative bg-gradient-to-br from-amber-50 to-amber-100 border-2 border-amber-200 rounded-xl p-6 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-amber-700 transition-colors">
                                        Mi Perfil
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-2">Actualizar información personal</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <svg class="w-8 h-8 text-amber-600 group-hover:text-amber-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-amber-700 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                Editar perfil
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
