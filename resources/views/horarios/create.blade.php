<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nuevo Horario
        </h2>
    </x-slot>

    <div class="py-1">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 lg:p-8 text-gray-900">
                    <form method="POST" action="{{ route('horarios.store') }}" class="space-y-6" 
                          x-data="{
                              horaInicio: '{{ old('hora_inicio', '08:00') }}',
                              horaFin: '{{ old('hora_fin', '17:00') }}',
                              duracionSesion: {{ old('duracion_sesion', 30) }},
                              totalSesiones: 0,
                              calcularSesiones() {
                                  if (!this.horaInicio || !this.horaFin) {
                                      this.totalSesiones = 0;
                                      return;
                                  }
                                  const inicio = this.horaInicio.split(':');
                                  const fin = this.horaFin.split(':');
                                  const minutosInicio = parseInt(inicio[0]) * 60 + parseInt(inicio[1]);
                                  const minutosFin = parseInt(fin[0]) * 60 + parseInt(fin[1]);
                                  const totalMinutos = minutosFin - minutosInicio;
                                  if (totalMinutos > 0) {
                                      this.totalSesiones = Math.floor(totalMinutos / this.duracionSesion);
                                  } else {
                                      this.totalSesiones = 0;
                                  }
                              }
                          }"
                          x-init="calcularSesiones()">
                        @csrf

                        <!-- Selector de Doctor -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Doctor</label>
                            <select name="doctor_id" required
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Seleccionar doctor</option>
                                @foreach ($doctores as $doctor)
                                    <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>
                                        {{ $doctor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('doctor_id')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jornada Laboral -->
                        <div class="border-2 border-gray-200 rounded-xl p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Jornada Laboral
                            </h3>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Hora Inicio Jornada</label>
                                    <input type="time" name="hora_inicio" required
                                           value="{{ old('hora_inicio', '08:00') }}"
                                           x-model="horaInicio"
                                           @change="calcularSesiones()"
                                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('hora_inicio')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Hora Fin Jornada</label>
                                    <input type="time" name="hora_fin" required
                                           value="{{ old('hora_fin', '17:00') }}"
                                           x-model="horaFin"
                                           @change="calcularSesiones()"
                                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('hora_fin')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Duración de Sesión -->
                        <div class="border-2 border-gray-200 rounded-xl p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Duración de Cada Sesión
                            </h3>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Duración (minutos)</label>
                                <select name="duracion_sesion" required
                                        x-model.number="duracionSesion"
                                        @change="calcularSesiones()"
                                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="15">15 minutos</option>
                                    <option value="30" selected>30 minutos</option>
                                    <option value="45">45 minutos</option>
                                    <option value="60">1 hora</option>
                                    <option value="90">1 hora 30 minutos</option>
                                    <option value="120">2 horas</option>
                                </select>
                                @error('duracion_sesion')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Vista previa de sesiones -->
                            <div x-show="totalSesiones > 0" class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-300">
                                <p class="text-sm text-gray-700">
                                    <span class="font-semibold">Total de sesiones por día:</span>
                                    <span x-text="totalSesiones" class="text-gray-900 font-bold text-lg"></span>
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Cada sesión tendrá una duración de <span x-text="duracionSesion"></span> minutos
                                </p>
                            </div>
                        </div>

                        <!-- Días de la Semana -->
                        <div class="border-2 border-gray-200 rounded-xl p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Días de la Semana
                            </h3>
                            
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                @php
                                    $dias = [
                                        'lunes' => 'Lunes',
                                        'martes' => 'Martes',
                                        'miercoles' => 'Miércoles',
                                        'jueves' => 'Jueves',
                                        'viernes' => 'Viernes',
                                        'sabado' => 'Sábado',
                                        'domingo' => 'Domingo'
                                    ];
                                @endphp
                                
                                @foreach ($dias as $key => $nombre)
                                    <label class="flex items-center space-x-3 p-3 bg-white rounded-lg border-2 border-gray-200 hover:border-gray-400 cursor-pointer transition">
                                        <input type="checkbox" name="dias[]" value="{{ $key }}"
                                               @checked(is_array(old('dias')) && in_array($key, old('dias')))
                                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="text-sm font-medium text-gray-700">{{ $nombre }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('dias')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Rango de Fechas -->
                        <div class="border-2 border-gray-200 rounded-xl p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Rango de Fechas
                            </h3>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Inicio</label>
                                    <input type="date" name="fecha_inicio" required
                                           value="{{ old('fecha_inicio') }}"
                                           min="{{ date('Y-m-d') }}"
                                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('fecha_inicio')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Fin</label>
                                    <input type="date" name="fecha_fin" required
                                           value="{{ old('fecha_fin') }}"
                                           min="{{ date('Y-m-d') }}"
                                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('fecha_fin')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">
                                Los horarios se crearán solo en los días seleccionados dentro de este rango
                            </p>
                        </div>

                        <!-- Errores generales -->
                        @error('overlap')
                            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
                                <p class="text-red-700 text-sm">{{ $message }}</p>
                            </div>
                        @enderror

                        <!-- Botones -->
                        <div class="flex justify-end gap-3 pt-4">
                            <a href="{{ route('horarios.index') }}"
                               class="px-6 py-3 border-2 border-gray-300 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="px-6 py-3 bg-blue-600 border-2 border-blue-600 rounded-lg font-semibold text-sm text-white hover:bg-blue-700 transition">
                                Crear Horarios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
