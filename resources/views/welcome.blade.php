<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Gestión Clínica</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-green-50 min-h-screen">
    <!-- Header -->
    <header class="absolute top-0 w-full py-6 px-8 z-10">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="https://img.icons8.com/?size=100&id=40369&format=png&color=000000" alt="Clínica" width="48" height="48">
                <span class="text-xl font-bold text-gray-800">Clínica Salud Integral</span>
            </div>
            <nav class="hidden md:flex space-x-6">
                <a href="#nosotros" class="text-gray-600 hover:text-blue-600 transition font-medium">Nosotros</a>
                <a href="#contacto" class="text-gray-600 hover:text-blue-600 transition font-medium">Contáctanos</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="min-h-screen flex items-center justify-center px-4 py-20">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="space-y-6">
                <div class="inline-block bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">
                    Sistema de Gestión Médica
                </div>
                <h1 class="text-5xl md:text-6xl font-bold text-gray-900 leading-tight">
                    Cuidamos tu <span class="text-blue-600">salud</span> con tecnología
                </h1>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Plataforma moderna y segura para la gestión integral de pacientes, consultas médicas y personal clínico. Tu salud, nuestra prioridad.
                </p>
                
                <!-- Features -->
                <div class="grid grid-cols-2 gap-4 pt-4">
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-gray-800">Citas en línea</p>
                            <p class="text-sm text-gray-500">Agenda fácilmente</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-gray-800">Expediente digital</p>
                            <p class="text-sm text-gray-500">Historial completo</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-gray-800">100% seguro</p>
                            <p class="text-sm text-gray-500">Datos protegidos</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-gray-800">24/7 Acceso</p>
                            <p class="text-sm text-gray-500">Siempre disponible</p>
                        </div>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    <a href="{{ route('login') }}"
                       class="group bg-blue-600 hover:bg-blue-700 text-white py-4 px-8 rounded-xl shadow-lg text-base font-semibold transition-all transform hover:scale-105 flex items-center justify-center">
                        Iniciar Sesión
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <a href="{{ route('register') }}"
                       class="group bg-white hover:bg-gray-50 text-gray-800 py-4 px-8 rounded-xl shadow-lg border-2 border-gray-200 text-base font-semibold transition-all transform hover:scale-105 flex items-center justify-center">
                        Registrarse
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Right Content - Card -->
            <div class="hidden md:block">
                <div class="bg-white rounded-3xl shadow-2xl p-8 space-y-6 transform hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-center bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8">
                        <img src="https://img.icons8.com/?size=100&id=40369&format=png&color=FFFFFF" alt="Clínica" width="120" height="120">
                    </div>
                    
                    <div class="space-y-4">
                        <h3 class="text-2xl font-bold text-gray-800 text-center">Portal del Paciente</h3>
                        <p class="text-gray-600 text-center">Accede a todos los servicios de la clínica desde un solo lugar</p>
                        
                        <div class="space-y-3 pt-4">
                            <div class="flex items-center space-x-3 bg-blue-50 p-3 rounded-lg">
                                <div class="bg-blue-600 rounded-full p-2">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <span class="text-gray-700 font-medium">Gestiona tus citas</span>
                            </div>
                            <div class="flex items-center space-x-3 bg-green-50 p-3 rounded-lg">
                                <div class="bg-green-600 rounded-full p-2">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <span class="text-gray-700 font-medium">Consulta tu expediente</span>
                            </div>
                            <div class="flex items-center space-x-3 bg-purple-50 p-3 rounded-lg">
                                <div class="bg-purple-600 rounded-full p-2">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <span class="text-gray-700 font-medium">Actualiza tu perfil</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer id="contacto" class="bg-white border-t border-gray-200 py-12">
        <div class="max-w-7xl mx-auto px-8">
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Nosotros -->
                <div id="nosotros">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Nosotros</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Clínica Salud Integral es un centro médico comprometido con la excelencia en la atención de nuestros pacientes. Contamos con profesionales altamente capacitados y tecnología de vanguardia.
                    </p>
                </div>

                <!-- Contacto -->
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Contáctanos</h3>
                    <div class="space-y-3 text-gray-600">
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Colonia 3 de mayo, 2 cuadras arriba pasando la cancha</span>
                        </div>
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>+504-8744-5450</span>
                        </div>
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>contacto@clinica.com</span>
                        </div>
                    </div>
                </div>

                <!-- Horarios -->
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Horarios de Atención</h3>
                    <div class="space-y-2 text-gray-600">
                        <p><span class="font-semibold">Lunes - Viernes:</span> 8:00 AM - 8:00 PM</p>
                        <p><span class="font-semibold">Sábados:</span> 9:00 AM - 2:00 PM</p>
                        <p><span class="font-semibold">Domingos:</span> Cerrado</p>
                        <p class="text-sm text-blue-600 font-medium mt-4">Emergencias 24/7</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-200 mt-8 pt-8 text-center">
                <p class="text-gray-500 text-sm">
                    &copy; {{ date('Y') }} Clínica Salud Integral. Todos los derechos reservados.
                </p>
                <p class="text-gray-400 text-xs mt-2">
                    Sistema de gestión médica seguro y confiable
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
