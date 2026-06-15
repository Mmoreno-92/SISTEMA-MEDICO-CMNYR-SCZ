<head>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="bg-blue-700 px-8 py-5 flex justify-between items-center">

            <h1 class="text-2xl font-bold text-white">

                Nueva Agenda

            </h1>

            <a href="{{ route('agenda.index') }}"
               class="bg-white text-blue-700 px-5 py-2 rounded-xl font-semibold hover:bg-gray-100">

                Volver

            </a>

        </div>

        {{-- ERRORES --}}
        @if ($errors->any())

            <div class="bg-red-100 text-red-800 px-6 py-4">

                <ul class="list-disc pl-5">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- MENSAJES --}}
        @if(session('error'))

            <div class="bg-red-100 text-red-800 px-6 py-4">

                {{ session('error') }}

            </div>

        @endif

        {{-- FORMULARIO --}}
        <form method="POST"
              action="{{ route('agenda.store') }}"
              class="p-8 space-y-10">

            @csrf

            {{-- ====================================================== --}}
            {{-- BUSQUEDA PACIENTE --}}
            {{-- ====================================================== --}}

            <div>

                <h2 class="text-xl font-bold text-gray-700 mb-6">

                    Datos del Paciente

                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                    {{-- BUSCAR CI --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            CI DEL PACIENTE

                        </label>

                        <input type="text"
                               id="buscar_carnet"
                               class="w-full border rounded-xl px-4 py-3">

                    </div>

                    {{-- BOTON --}}
                    <div class="flex items-end">

                        <button type="button"
                                id="btnBuscarPaciente"
                                class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl w-full">

                            Buscar Paciente

                        </button>

                    </div>

                </div>

            </div>

            {{-- ====================================================== --}}
            {{-- DATOS PACIENTE --}}
            {{-- ====================================================== --}}

            <div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <input type="hidden"
                           name="paciente_id"
                           id="paciente_id">

                    {{-- CARNET --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            CARNET

                        </label>

                        <input type="text"
                               name="carnet"
                               id="carnet"
                               readonly
                               class="w-full border rounded-xl px-4 py-3 bg-gray-100">

                    </div>

                    {{-- NOMBRE --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            NOMBRE COMPLETO

                        </label>

                        <input type="text"
                               name="nombre_completo"
                               id="nombre_completo"
                               readonly
                               class="w-full border rounded-xl px-4 py-3 bg-gray-100">

                    </div>

                    {{-- SEGURO --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            SEGURO

                        </label>

                        <input type="text"
                               name="seguro"
                               id="seguro"
                               readonly
                               class="w-full border rounded-xl px-4 py-3 bg-gray-100">

                    </div>

                    {{-- EDAD --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            EDAD

                        </label>

                        <input type="text"
                               name="edad"
                               id="edad"
                               readonly
                               class="w-full border rounded-xl px-4 py-3 bg-gray-100">

                    </div>

                    {{-- SEXO --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            SEXO

                        </label>

                        <input type="text"
                               name="sexo"
                               id="sexo"
                               readonly
                               class="w-full border rounded-xl px-4 py-3 bg-gray-100">

                    </div>

                    {{-- HIS --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            HIS

                        </label>

                        <input type="text"
                               name="his"
                               id="his"
                               readonly
                               class="w-full border rounded-xl px-4 py-3 bg-gray-100">

                    </div>

                </div>

            </div>

            {{-- ====================================================== --}}
            {{-- INFORMACION AGENDA --}}
            {{-- ====================================================== --}}

            <div>

                <h2 class="text-xl font-bold text-gray-700 mb-6">

                    Información de Agenda

                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    {{-- SERVICIO --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            SERVICIO

                        </label>

                        <select name="servicio_id"
                                id="servicio_id"
                                required
                                class="w-full border rounded-xl px-4 py-3">

                            <option value="">
                                Seleccione
                            </option>

                            @foreach($servicios as $servicio)

                                <option value="{{ $servicio->id }}">

                                    {{ $servicio->nombre }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- RECURSO --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            RECURSO

                        </label>

                        <select name="recurso_id"
                                id="recurso_id"
                                required
                                class="w-full border rounded-xl px-4 py-3">

                            <option value="">
                                Seleccione
                            </option>

                        </select>

                    </div>

                    {{-- PRESTACION --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            PRESTACIÓN

                        </label>

                        <select name="prestacion_id"
                                id="prestacion_id"
                                required
                                class="w-full border rounded-xl px-4 py-3">

                            <option value="">
                                Seleccione
                            </option>

                        </select>

                    </div>

                    {{-- PERSONAL --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            PERSONAL

                        </label>

                        <select name="personal_id"
                                id="personal_id"
                                class="w-full border rounded-xl px-4 py-3">

                            <option value="">
                                Seleccione
                            </option>

                        </select>

                    </div>

                    {{-- FECHA --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            FECHA DE ATENCIÓN

                        </label>

                        <input type="date"
                               name="fecha_atencion"
                               required
                               class="w-full border rounded-xl px-4 py-3">

                    </div>

                    {{-- HORA --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            HORA INICIO

                        </label>

                        <input type="time"
                               name="hora_inicio"
                               required
                               class="w-full border rounded-xl px-4 py-3">

                    </div>

                </div>

            </div>

            {{-- ====================================================== --}}
            {{-- OBSERVACIONES --}}
            {{-- ====================================================== --}}

            <div>

                <div class="grid grid-cols-1 gap-6">

                    {{-- DETALLE --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            DETALLE

                        </label>

                        <textarea name="detalle"
                                  rows="3"
                                  class="w-full border rounded-xl px-4 py-3"></textarea>

                    </div>

                    {{-- OBSERVACIONES --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            OBSERVACIONES

                        </label>

                        <textarea name="observaciones"
                                  rows="3"
                                  class="w-full border rounded-xl px-4 py-3"></textarea>

                    </div>

                </div>

            </div>

            {{-- BOTONES --}}
            <div class="flex justify-end gap-4 pt-6 border-t">

                <a href="{{ route('agenda.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl">

                    Cancelar

                </a>

                <button type="submit"
                        class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl">

                    Registrar Agenda

                </button>

            </div>

        </form>

    </div>

</div>