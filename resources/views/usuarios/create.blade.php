<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Nuevo Usuario
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form method="POST" action="{{ route('usuarios.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombre Completo <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Rol <span class="text-red-500">*</span></label>
                    <select name="role" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">Seleccione un rol</option>
                        <option value="admin" @selected(old('role') == 'admin')>Administrador</option>
                        <option value="doctor" @selected(old('role') == 'doctor')>Doctor</option>
                        <option value="enfermera" @selected(old('role') == 'enfermera')>Enfermera</option>
                        <option value="paciente" @selected(old('role') == 'paciente')>Paciente</option>
                    </select>
                    @error('role')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Contraseña <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirmar Contraseña <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" required
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t">
                    <a href="{{ route('usuarios.index') }}" class="text-sm text-gray-500 hover:underline">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-primary-600 text-white text-sm rounded-md hover:bg-primary-700">
                        Crear Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
