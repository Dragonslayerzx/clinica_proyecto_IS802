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

                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Mis Citas -->
                    <a href="{{ route('citas.index') }}" class="block border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <h3 class="font-semibold text-gray-700">Mis Citas</h3>
                        <p class="text-sm text-gray-500 mt-2">Ver mis citas médicas agendadas</p>
                    </a>
                
                    <!-- Agendar Cita -->
                    <a href="{{ route('citas.create') }}" class="block border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <h3 class="font-semibold text-gray-700">Agendar Cita</h3>
                        <p class="text-sm text-gray-500 mt-2">Agendar una nueva cita médica</p>
                    </a>
                
                    <!-- Mi Expediente -->
                    <a href="{{ route('pacientes.mi-perfil') }}" class="block border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <h3 class="font-semibold text-gray-700">Mi Expediente</h3>
                        <p class="text-sm text-gray-500 mt-2">Ver mi expediente médico y datos personales</p>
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
