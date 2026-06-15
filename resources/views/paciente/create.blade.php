<head>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-xl">

        <form id="formulario_paciente"
              method="POST"
              action="{{ route('paciente.store') }}"
              class="p-8 space-y-10">

            @csrf

            {{-- ===================================================== --}}
            {{-- DATOS PERSONALES --}}
            {{-- ===================================================== --}}

            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6">
                    Datos Personales
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div>
                        <label>Carnet</label>

                        <input type="text"
                               id="carnet"
                               name="carnet"
                               class="w-full border rounded-lg px-3 py-2"
                               required>
                    </div>

                    <div>
                        <label>Extensión</label>

                        <select name="extension"
                                class="w-full border rounded-lg px-3 py-2"
                                required>

                            <option value="">Seleccione</option>

                            <option value="QR">QR</option>
                            <option value="SC">SC</option>
                            <option value="BE">BE</option>
                            <option value="PD">PD</option>
                            <option value="TJ">TJ</option>
                            <option value="PT">PT</option>
                            <option value="OR">OR</option>
                            <option value="CBBA">CBBA</option>
                            <option value="LP">LP</option>
                            <option value="CH">CH</option>
                            <option value="EXT">EXT</option>

                        </select>
                    </div>

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- NOMBRES --}}
            {{-- ===================================================== --}}

            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6">
                    Nombres
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <input type="text"
                           id="nombre1"
                           name="nombre1"
                           placeholder="Primer Nombre"
                           class="border rounded-lg px-3 py-2"
                           required>

                    <input type="text"
                           id="nombre2"
                           name="nombre2"
                           placeholder="Segundo Nombre"
                           class="border rounded-lg px-3 py-2">

                    <input type="text"
                           id="nombre3"
                           name="nombre3"
                           placeholder="Tercer Nombre"
                           class="border rounded-lg px-3 py-2">

                    <input type="text"
                           id="apellido_paterno"
                           name="apellido_paterno"
                           placeholder="Apellido Paterno"
                           class="border rounded-lg px-3 py-2">

                    <input type="text"
                           id="apellido_materno"
                           name="apellido_materno"
                           placeholder="Apellido Materno"
                           class="border rounded-lg px-3 py-2">

                    <input type="text"
                           id="casada"
                           name="casada"
                           placeholder="Casada"
                           class="border rounded-lg px-3 py-2">

                    <input type="text"
                           id="viuda"
                           name="viuda"
                           placeholder="Viuda"
                           class="border rounded-lg px-3 py-2">

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- DATOS CLÍNICOS --}}
            {{-- ===================================================== --}}

            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6">
                    Datos Clínicos
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div>
                        <label>Fecha Nacimiento</label>

                        <input type="date"
                               id="fecha_nacimiento"
                               name="fecha_nacimiento"
                               class="w-full border rounded-lg px-3 py-2"
                               required>
                    </div>

                    <div>
                        <label>Edad</label>

                        <input type="text"
                               id="edad"
                               class="w-full border rounded-lg px-3 py-2 bg-gray-100"
                               readonly>
                    </div>

                    <div>
                        <label>Sexo</label>

                        <select name="sexo"
                                class="w-full border rounded-lg px-3 py-2"
                                required>

                            <option value="">Seleccione</option>
                            <option value="MASCULINO">MASCULINO</option>
                            <option value="FEMENINO">FEMENINO</option>

                        </select>
                    </div>

                    <div>
                        <label>Historia Clínica</label>

                        <input type="text"
                               id="hc"
                               name="hc"
                               class="w-full border rounded-lg px-3 py-2"
                               readonly>
                    </div>

                    <div>
                        <label>Código HIS</label>

                        <input type="text"
                               name="codigo_his"
                               class="w-full border rounded-lg px-3 py-2">
                    </div>

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- UBICACIÓN --}}
            {{-- ===================================================== --}}

            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6">
                    Ubicación
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <input type="text"
                           name="departamento"
                           placeholder="Departamento"
                           class="border rounded-lg px-3 py-2">

                    <input type="text"
                           name="localidad"
                           placeholder="Localidad"
                           class="border rounded-lg px-3 py-2">

                    <select name="zona"
                            class="border rounded-lg px-3 py-2">

                        <option value="">Zona</option>
                        <option value="URBANO">URBANO</option>
                        <option value="RURAL">RURAL</option>

                    </select>

                    <input type="text"
                           name="telefono"
                           placeholder="Teléfono"
                           class="border rounded-lg px-3 py-2">

                    <div class="md:col-span-4">

                        <input type="text"
                               name="direccion"
                               placeholder="Dirección"
                               class="w-full border rounded-lg px-3 py-2">

                    </div>

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- REFERENCIA --}}
            {{-- ===================================================== --}}

            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6">
                    Referencia
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text"
                           name="centro_referencia"
                           placeholder="Centro de Referencia"
                           class="border rounded-lg px-3 py-2">

                    <textarea name="diagnostico_referencia"
                              placeholder="Diagnóstico de Referencia"
                              class="border rounded-lg px-3 py-2"></textarea>

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- RELACIONES --}}
            {{-- ===================================================== --}}

            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6">
                    Relaciones
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <select name="seguro_id"
                            class="border rounded-lg px-3 py-2">

                        <option value="">Seleccione Seguro</option>

                        @foreach($seguros as $seguro)

                            <option value="{{ $seguro->id }}">
                                {{ $seguro->nombre }}
                            </option>

                        @endforeach

                    </select>

                    <select name="medico_id"
                            class="border rounded-lg px-3 py-2">

                        <option value="">Seleccione Médico</option>

                        @foreach($medicos as $medico)

                            <option value="{{ $medico->id }}">
                                {{ $medico->nombres }}
                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- SERVICIO --}}
            {{-- ===================================================== --}}

            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6">
                    Servicio
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <select name="servicio_prestado"
                            class="border rounded-lg px-3 py-2">

                        <option value="">Seleccione Servicio</option>

                        <option value="MEDICINA_NUCLEAR">
                            MEDICINA NUCLEAR
                        </option>

                        <option value="RADIOTERAPIA_EXTERNA">
                            RADIOTERAPIA EXTERNA
                        </option>

                        <option value="RADIOTERAPIA_INTERNA">
                            RADIOTERAPIA INTERNA
                        </option>

                        <option value="ONCOLOGIA_CLINICA">
                            ONCOLOGÍA CLÍNICA
                        </option>

                    </select>

                    <select name="estado_actual"
                            class="border rounded-lg px-3 py-2">

                        <option value="PRIMERA_CONSULTA">
                            PRIMERA CONSULTA
                        </option>

                        <option value="EN_TRATAMIENTO">
                            EN TRATAMIENTO
                        </option>

                        <option value="TRATAMIENTO_FINALIZADO">
                            TRATAMIENTO FINALIZADO
                        </option>

                        <option value="ABANDONO">
                            ABANDONO
                        </option>

                        <option value="FALLECIO">
                            FALLECIÓ
                        </option>

                    </select>

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- OTROS --}}
            {{-- ===================================================== --}}

            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6">
                    Otros
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text"
                           name="ocupacion"
                           placeholder="Ocupación"
                           class="border rounded-lg px-3 py-2">

                </div>

            </div>

            {{-- BOTONES --}}

            <div class="flex justify-end border-t pt-6">

                <button type="submit" id="guardar_paciente"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">

                    Guardar Paciente

                </button>

            </div>

        </form>

    </div>

</div>