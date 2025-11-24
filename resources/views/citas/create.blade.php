<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Agendar Cita Médica
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded text-sm">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>- {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulario para seleccionar doctor y fecha --}}
            <form method="GET" action="{{ route('citas.create') }}" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Doctor</label>
                    <select name="doctor_id" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">Seleccione un doctor</option>
                        @foreach ($doctores as $doctor)
                            <option value="{{ $doctor->id }}" @selected($selectedDoctor == $doctor->id)>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha</label>
                    <input type="date" name="fecha" required min="{{ date('Y-m-d') }}"
                        value="{{ $selectedFecha ?? '' }}"
                        class="mt-1 block w-full rounded-md border-gray-300 text-sm" />
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Mostrar horarios
                    </button>
                </div>
            </form>

            @if ($horarios->count() > 0)
                <hr class="my-6" />

                {{-- Formulario para seleccionar hora definitiva y agendar cita --}}
                <form method="POST" action="{{ route('citas.store') }}" class="space-y-4">
                    @csrf

                    <input type="hidden" name="doctor_id" value="{{ $selectedDoctor }}" />
                    <input type="hidden" name="fecha" value="{{ $selectedFecha }}" />

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Seleccione horario disponible</label>
                            <select name="hora" required class="mt-1 block w-full rounded-md border-gray-300 text-sm" onchange="document.getElementById('hora_fin').value=this.options[this.selectedIndex].dataset.horafin">
                                <option value="">Seleccione una hora</option>
                                @foreach ($horarios as $horario)
                                    <option value="{{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }}" data-horafin="{{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}">
                                        {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}
                                    </option>
                                @endforeach
                            </select>
                    </div>

                    <input type="hidden" name="hora_fin" id="hora_fin" />

                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700">
                            Agendar Cita
                        </button>
                    </div>
                </form>
            @elseif ($selectedDoctor && $selectedFecha)
                <p class="mt-4 text-red-600">No hay horarios disponibles para este doctor en la fecha seleccionada.</p>
            @endif
        </div>
    </div>
</x-app-layout>
