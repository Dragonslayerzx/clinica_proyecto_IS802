<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Gestión Clínica</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col justify-center items-center">
    <div class="bg-white px-8 py-10 rounded-xl shadow-lg max-w-md w-full">
        <div class="flex flex-col items-center">
            <img src="https://img.icons8.com/?size=100&id=40369&format=png&color=000000" alt="Clínica" class="mb-4" width="64" height="64">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Bienvenido al Sistema de Gestión Clínica</h1>
            <p class="text-gray-500 mb-6 text-center">
                Gestión moderna y segura para pacientes, consultas y personal clínico.
            </p>
            <div class="flex space-x-4">
                <a href="{{ route('login') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-5 rounded-lg shadow text-sm font-semibold transition">
                    Iniciar Sesión
                </a>
                <a href="{{ route('register') }}"
                   class="bg-green-500 hover:bg-green-600 text-white py-2 px-5 rounded-lg shadow text-sm font-semibold transition">
                    Registrarse
                </a>
            </div>
        </div>
    </div>
    <footer class="mt-8 text-gray-400 text-xs">
        &copy; {{ date('Y') }} Clínica Salud Integral
    </footer>
</body>
</html>
