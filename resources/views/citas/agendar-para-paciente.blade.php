<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Agendar Cita para {{ $paciente->user->name ?? 'Paciente' }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            
            <!-- Información del paciente -->
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <h3 class="text-md font-semibold text-blue-800 mb-2">Información del Paciente</h3>
                <p class="text-sm text-gray-700"><strong>Nombre:</strong> {{ $paciente->user->name ?? 'No disponible' }}</p>
                <p class="text-sm text-gray-700"><strong>DNI:</strong> {{ $paciente->dni }}</p>
                <p class="text-sm text-gray-700"><strong>Teléfono:</strong> {{ $paciente->telefono ?? 'No registrado' }}</p>
            </div>

            <!-- Formulario para seleccionar doctor y fecha (GET) -->
            <form method="GET" action="{{ route('citas.agendar-para-paciente', $paciente) }}" id="formSeleccion" class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Doctor</label>
                    <select name="doctor_id" id="doctor_id"
                            class="mt-1 block w-full rounded-md border-gray-300 text-sm"
                            onchange="document.getElementById('formSeleccion').submit()">
                        <option value="">Seleccione un doctor</option>
                        @foreach($doctores as $doctor)
                            <option value="{{ $doctor->id }}" @selected($selectedDoctor == $doctor->id)>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha</label>
                    <input type="date" name="fecha" value="{{ $selectedFecha }}"
                           min="{{ date('Y-m-d') }}"
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm"
                           onchange="document.getElementById('formSeleccion').submit()">
                </div>
            </form>

            <!-- Formulario para agendar la cita (POST) -->
            @if($selectedDoctor && $selectedFecha)
                <div class="border-t pt-4">
                    @if($horarios->count() > 0)
                        <form method="POST" action="{{ route('citas.guardar-para-paciente', $paciente) }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $selectedDoctor }}">
                            <input type="hidden" name="fecha" value="{{ $selectedFecha }}">

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Horario Disponible</label>
                                    <select name="hora" required class="mt-1 block w-full rounded-md border-gray-300 text-sm" onchange="actualizarHoraFin()">
                                        <option value="">Seleccione un horario</option>
                                        @foreach($horarios as $horario)
                                            @php
                                                $horaInicio = is_string($horario->hora_inicio) ? $horario->hora_inicio : $horario->hora_inicio->format('H:i');
                                                $horaFin = is_string($horario->hora_fin) ? $horario->hora_fin : $horario->hora_fin->format('H:i');
                                            @endphp
                                            <option value="{{ $horaInicio }}" data-hora-fin="{{ $horaFin }}">
                                                {{ \Carbon\Carbon::parse($horaInicio)->format('H:i') }} - 
                                                {{ \Carbon\Carbon::parse($horaFin)->format('H:i') }}
                                            </option>
                                        @endforeach
                                    </select>

                                <input type="hidden" name="hora_fin" id="hora_fin">
                                @error('hora')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                                @error('cita')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end gap-2">
                                <a href="{{ route('pacientes.index') }}" class="text-sm text-gray-500 hover:underline">
                                    Cancelar
                                </a>
                                <button type="submit"
                                        class="px-4 py-2 bg-primary-600 text-white text-sm rounded-md hover:bg-primary-700">
                                    Agendar Cita
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <p class="text-sm text-yellow-800">No hay horarios disponibles para esta fecha.</p>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <a href="{{ route('pacientes.index') }}" class="text-sm text-gray-500 hover:underline">
                                Volver
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            <script>
                function actualizarHoraFin() {
                    const select = document.querySelector('select[name="hora"]');
                    const selectedOption = select.options[select.selectedIndex];
                    const horaFin = selectedOption.getAttribute('data-hora-fin');
                    document.getElementById('hora_fin').value = horaFin;
                }
            </script>
        </div>
    </div>
</x-app-layout>
