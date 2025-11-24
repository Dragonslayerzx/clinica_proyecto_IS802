<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nuevo Horario
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <form method="POST" action="{{ route('horarios.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Doctor</label>
                        <select name="doctor_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            <option value="">Seleccionar doctor</option>
                            @foreach ($doctores as $doctor)
                                <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>{{ $doctor->name }}</option>
                            @endforeach
                        </select>
                        @error('doctor_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fecha</label>
                        <input type="date" name="fecha" required
                               value="{{ old('fecha') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm" min="{{ date('Y-m-d') }}">
                        @error('fecha')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Hora Inicio</label>
                            <input type="time" name="hora_inicio" required
                                   value="{{ old('hora_inicio') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            @error('hora_inicio')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Hora Fin</label>
                            <input type="time" name="hora_fin" required
                                   value="{{ old('hora_fin') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            @error('hora_fin')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        @error('overlap')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('horarios.index') }}"
                           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm hover:bg-gray-100">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </x-app-layout>
