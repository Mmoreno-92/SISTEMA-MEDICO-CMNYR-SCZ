<head>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="bg-yellow-500 px-8 py-5">

            <h1 class="text-2xl font-bold text-white">
                Editar Paciente
            </h1>

        </div>

        {{-- FORMULARIO --}}
        <form method="POST"
              action="{{ route('paciente.update', $paciente->id) }}"
              class="p-8 space-y-10">

            @csrf
            @method('PUT')

            {{-- ===================================================== --}}
            {{-- DATOS PERSONALES --}}
            {{-- ===================================================== --}}

            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6 text-gray-700">
                    Datos Personales
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div>
                        <label class="text-sm font-medium text-gray-600">
                            Carnet
                        </label>

                        <input type="text"
                               name="carnet"
                               value="{{ $paciente->carnet }}"
                               class="w-full border rounded-lg px-3 py-2 text-sm"
                               required>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-600">
                            Extensión
                        </label>

                        <select name="extension"
                                class="w-full border rounded-lg px-3 py-2 text-sm"
                                required>

                            @foreach([
                                'QR','SC','BE','PD','TJ',
                                'PT','OR','CBBA','LP',
                                'CH','EXT'
                            ] as $ext)

                                <option value="{{ $ext }}"
                                    {{ $paciente->extension == $ext ? 'selected' : '' }}>

                                    {{ $ext }}

                                </option>

                            @endforeach

                        </select>
                    </div>

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- NOMBRES --}}
            {{-- ===================================================== --}}

            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6 text-gray-700">
                    Nombres
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <input type="text"
                           name="nombre1"
                           value="{{ $paciente->nombre1 }}"
                           placeholder="Primer Nombre"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                    <input type="text"
                           name="nombre2"
                           value="{{ $paciente->nombre2 }}"
                           placeholder="Segundo Nombre"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                    <input type="text"
                           name="nombre3"
                           value="{{ $paciente->nombre3 }}"
                           placeholder="Tercer Nombre"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                    <input type="text"
                           name="apellido_paterno"
                           value="{{ $paciente->apellido_paterno }}"
                           placeholder="Apellido Paterno"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                    <input type="text"
                           name="apellido_materno"
                           value="{{ $paciente->apellido_materno }}"
                           placeholder="Apellido Materno"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                    <input type="text"
                           name="casada"
                           value="{{ $paciente->casada }}"
                           placeholder="Casada"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                    <input type="text"
                           name="viuda"
                           value="{{ $paciente->viuda }}"
                           placeholder="Viuda"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- DATOS CLÍNICOS --}}
            {{-- ===================================================== --}}

            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6 text-gray-700">
                    Datos Clínicos
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div>
                        <label>Fecha Nacimiento</label>

                        <input type="date"
                               id="fecha_nacimiento"
                               name="fecha_nacimiento"
                               value="{{ $paciente->fecha_nacimiento }}"
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label>Edad</label>

                        <input type="text"
                               id="edad"
                               value="{{ \Carbon\Carbon::parse($paciente->fecha_nacimiento)->age }} años"
                               class="w-full border rounded-lg px-3 py-2 text-sm bg-gray-100"
                               readonly>
                    </div>

                    <div>
                        <label>Sexo</label>

                        <select name="sexo"
                                class="w-full border rounded-lg px-3 py-2 text-sm">

                            <option value="MASCULINO"
                                {{ $paciente->sexo == 'MASCULINO' ? 'selected' : '' }}>
                                MASCULINO
                            </option>

                            <option value="FEMENINO"
                                {{ $paciente->sexo == 'FEMENINO' ? 'selected' : '' }}>
                                FEMENINO
                            </option>

                        </select>
                    </div>

                    <div>
                        <label>Historia Clínica</label>

                        <input type="text"
                               name="hc"
                               value="{{ $paciente->hc }}"
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label>Código HIS</label>

                        <input type="text"
                               name="codigo_his"
                               value="{{ $paciente->codigo_his }}"
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>

                </div>

            </div>

            {{-- UBICACIÓN --}}
            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6 text-gray-700">
                    Ubicación
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <input type="text"
                           name="departamento"
                           value="{{ $paciente->departamento }}"
                           placeholder="Departamento"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                    <input type="text"
                           name="localidad"
                           value="{{ $paciente->localidad }}"
                           placeholder="Localidad"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                    <select name="zona"
                            class="w-full border rounded-lg px-3 py-2 text-sm">

                        <option value="URBANO"
                            {{ $paciente->zona == 'URBANO' ? 'selected' : '' }}>
                            URBANO
                        </option>

                        <option value="RURAL"
                            {{ $paciente->zona == 'RURAL' ? 'selected' : '' }}>
                            RURAL
                        </option>

                    </select>

                    <input type="text"
                           name="telefono"
                           value="{{ $paciente->telefono }}"
                           placeholder="Teléfono"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>

                <div class="mt-4">

                    <input type="text"
                           name="direccion"
                           value="{{ $paciente->direccion }}"
                           placeholder="Dirección"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>

            </div>

            {{-- REFERENCIA --}}
            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6 text-gray-700">
                    Referencia
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text"
                           name="centro_referencia"
                           value="{{ $paciente->centro_referencia }}"
                           placeholder="Centro Referencia"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                    <textarea name="diagnostico_referencia"
                              rows="3"
                              class="w-full border rounded-lg px-3 py-2 text-sm">{{ $paciente->diagnostico_referencia }}</textarea>

                </div>

            </div>

            {{-- RELACIONES --}}
            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6 text-gray-700">
                    Relaciones
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <select name="seguro_id"
                            class="w-full border rounded-lg px-3 py-2 text-sm">

                        <option value="">
                            Seleccione Seguro
                        </option>

                        @foreach($seguros as $seguro)

                            <option value="{{ $seguro->id }}"
                                {{ $paciente->seguro_id == $seguro->id ? 'selected' : '' }}>

                                {{ $seguro->nombre }}

                            </option>

                        @endforeach

                    </select>

                    <select name="medico_id"
                            class="w-full border rounded-lg px-3 py-2 text-sm">

                        <option value="">
                            Seleccione Médico
                        </option>

                        @foreach($medicos as $medico)

                            <option value="{{ $medico->id }}"
                                {{ $paciente->medico_id == $medico->id ? 'selected' : '' }}>

                                {{ $medico->nombres }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            {{-- SERVICIO --}}
            <div>

                <h2 class="text-lg font-bold border-b pb-2 mb-6 text-gray-700">
                    Servicio y Estado
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <select name="servicio_prestado"
                            class="w-full border rounded-lg px-3 py-2 text-sm">

                        @foreach([
                            'MEDICINA_NUCLEAR',
                            'RADIOTERAPIA_EXTERNA',
                            'RADIOTERAPIA_INTERNA',
                            'ONCOLOGIA_CLINICA'
                        ] as $servicio)

                            <option value="{{ $servicio }}"
                                {{ $paciente->servicio_prestado == $servicio ? 'selected' : '' }}>

                                {{ $servicio }}

                            </option>

                        @endforeach

                    </select>

                    <select name="estado_actual"
                            class="w-full border rounded-lg px-3 py-2 text-sm">

                        @foreach([
                            'PRIMERA_CONSULTA',
                            'EN_TRATAMIENTO',
                            'TRATAMIENTO_FINALIZADO',
                            'ABANDONO',
                            'FALLECIO'
                        ] as $estado)

                            <option value="{{ $estado }}"
                                {{ $paciente->estado_actual == $estado ? 'selected' : '' }}>

                                {{ $estado }}

                            </option>

                        @endforeach

                    </select>

                    <input type="text"
                           name="ocupacion"
                           value="{{ $paciente->ocupacion }}"
                           placeholder="Ocupación"
                           class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>

            </div>

            {{-- BOTONES --}}
            <div class="flex justify-end gap-4 pt-6 border-t">

                <a href="{{ route('paciente.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">

                    Cancelar

                </a>

                <button type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg shadow">

                    Actualizar Paciente

                </button>

            </div>

        </form>

    </div>

</div>