<head>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="bg-yellow-600 px-8 py-5">

            <h1 class="text-2xl font-bold text-white">

                Editar Personal

            </h1>

        </div>

        {{-- ERRORES --}}
        @if ($errors->any())

            <div class="bg-red-100 border border-red-300 text-red-700 px-6 py-4 m-6 rounded-xl">

                <ul class="list-disc pl-5">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- FORMULARIO --}}
        <form action="{{ route('personal.update', $personal->id) }}"
              method="POST"
              class="p-8 space-y-8">

            @csrf
            @method('PUT')

            {{-- GRID --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- CI --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">

                        CI

                    </label>

                    <input type="text"
                           name="carnet"
                           value="{{ old('carnet', $personal->carnet) }}"
                           required
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:ring focus:ring-yellow-200">

                </div>

                {{-- NOMBRES --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">

                        Nombres

                    </label>

                    <input type="text"
                           name="nombres"
                           value="{{ old('nombres', $personal->nombres) }}"
                           required
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:ring focus:ring-yellow-200">

                </div>

                {{-- APELLIDO PATERNO --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">

                        Apellido Paterno

                    </label>

                    <input type="text"
                           name="apellido_paterno"
                           value="{{ old('apellido_paterno', $personal->apellido_paterno) }}"
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:ring focus:ring-yellow-200">

                </div>

                {{-- APELLIDO MATERNO --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">

                        Apellido Materno

                    </label>

                    <input type="text"
                           name="apellido_materno"
                           value="{{ old('apellido_materno', $personal->apellido_materno) }}"
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:ring focus:ring-yellow-200">

                </div>

                {{-- ESTADO CIVIL --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">

                        Estado Civil

                    </label>

                    <select name="estado_civil"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:ring focus:ring-yellow-200">

                        <option value="">
                            Seleccione
                        </option>

                        <option value="SOLTERO"
                            {{ old('estado_civil', $personal->estado_civil) == 'SOLTERO' ? 'selected' : '' }}>

                            SOLTERO

                        </option>

                        <option value="CASADO"
                            {{ old('estado_civil', $personal->estado_civil) == 'CASADO' ? 'selected' : '' }}>

                            CASADO

                        </option>

                        <option value="DIVORCIADO"
                            {{ old('estado_civil', $personal->estado_civil) == 'DIVORCIADO' ? 'selected' : '' }}>

                            DIVORCIADO

                        </option>

                        <option value="VIUDO"
                            {{ old('estado_civil', $personal->estado_civil) == 'VIUDO' ? 'selected' : '' }}>

                            VIUDO

                        </option>

                    </select>

                </div>

                {{-- TIPO PERSONAL --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">

                        Tipo Personal

                    </label>

                    <select name="tipo_personal"
                            required
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:ring focus:ring-yellow-200">

                        <option value="">
                            Seleccione
                        </option>

                        <option value="MEDICO"
                            {{ old('tipo_personal', $personal->tipo_personal) == 'MEDICO' ? 'selected' : '' }}>

                            MEDICO

                        </option>

                        <option value="FISICO"
                            {{ old('tipo_personal', $personal->tipo_personal) == 'FISICO' ? 'selected' : '' }}>

                            FISICO

                        </option>

                        <option value="TECNOLOGO"
                            {{ old('tipo_personal', $personal->tipo_personal) == 'TECNOLOGO' ? 'selected' : '' }}>

                            TECNOLOGO

                        </option>

                        <option value="ENFERMERIA"
                            {{ old('tipo_personal', $personal->tipo_personal) == 'ENFERMERIA' ? 'selected' : '' }}>

                            ENFERMERIA

                        </option>

                        <option value="ADMINISTRATIVO"
                            {{ old('tipo_personal', $personal->tipo_personal) == 'ADMINISTRATIVO' ? 'selected' : '' }}>

                            ADMINISTRATIVO

                        </option>

                    </select>

                </div>

                {{-- ESPECIALIDAD --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">

                        Especialidad

                    </label>

                    <input type="text"
                           name="especialidad"
                           value="{{ old('especialidad', $personal->especialidad) }}"
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:ring focus:ring-yellow-200">

                </div>

                {{-- TELEFONO --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">

                        Teléfono

                    </label>

                    <input type="text"
                           name="telefono"
                           value="{{ old('telefono', $personal->telefono) }}"
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:ring focus:ring-yellow-200">

                </div>

            </div>

            {{-- DIRECCION --}}
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">

                    Dirección

                </label>

                <textarea name="direccion"
                          rows="3"
                          class="w-full rounded-xl border-gray-300 shadow-sm focus:ring focus:ring-yellow-200">{{ old('direccion', $personal->direccion) }}</textarea>

            </div>

            {{-- SERVICIOS --}}
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-3">

                    Servicios Asignados

                </label>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

                    @foreach($servicios as $servicio)

                        <label class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 hover:bg-yellow-50">

                            <input type="checkbox"
                                   name="servicios[]"
                                   value="{{ $servicio->id }}"

                                   {{ in_array($servicio->id, old('servicios', $personal->servicios->pluck('id')->toArray())) ? 'checked' : '' }}

                                   class="rounded border-gray-300 text-yellow-600 shadow-sm">

                            <span class="text-sm font-medium text-gray-700">

                                {{ $servicio->nombre }}

                            </span>

                        </label>

                    @endforeach

                </div>

            </div>

            {{-- BOTONES --}}
            <div class="flex justify-end gap-4">

                <a href="{{ route('personal.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold">

                    Cancelar

                </a>

                <button type="submit"
                        class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-xl font-semibold">

                    Actualizar Personal

                </button>

            </div>

        </form>

    </div>

</div>