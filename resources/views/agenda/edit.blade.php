<head>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="bg-yellow-600 px-8 py-5 flex justify-between items-center">

            <h1 class="text-2xl font-bold text-white">

                Editar Agenda

            </h1>

            <a href="{{ route('agenda.index') }}"
               class="bg-white text-yellow-700 px-5 py-2 rounded-xl font-semibold hover:bg-gray-100">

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

        {{-- FORM --}}
        <form method="POST"
              action="{{ route('agenda.update', $agenda->id) }}"
              class="p-8 space-y-8">

            @csrf
            @method('PUT')

            {{-- PACIENTE --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- CI --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        CARNET / CI

                    </label>

                    <input type="text"
                           value="{{ $agenda->carnet }}"
                           class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                           readonly>

                </div>

                {{-- NOMBRE --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        NOMBRE COMPLETO

                    </label>

                    <input type="text"
                           value="{{ $agenda->nombre_completo }}"
                           class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                           readonly>

                </div>

                {{-- SEGURO --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        SEGURO

                    </label>

                    <input type="text"
                           value="{{ $agenda->seguro }}"
                           class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                           readonly>

                </div>

                {{-- EDAD --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        EDAD

                    </label>

                    <input type="text"
                           value="{{ $agenda->edad }}"
                           class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                           readonly>

                </div>

                {{-- SEXO --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        SEXO

                    </label>

                    <input type="text"
                           value="{{ $agenda->sexo }}"
                           class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                           readonly>

                </div>

                {{-- HIS --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        HIS

                    </label>

                    <input type="text"
                           value="{{ $agenda->his }}"
                           class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                           readonly>

                </div>

            </div>

            {{-- PERSONAL --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    PERSONAL RESPONSABLE

                </label>

                <select class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                        disabled>

                    @foreach($personales as $personal)

                        <option value="{{ $personal->id }}"
                            {{ $agenda->personal_id == $personal->id ? 'selected' : '' }}>

                            {{ $personal->nombres }}
                            {{ $personal->apellido_paterno }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- SERVICIO --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    SERVICIO

                </label>

                <input type="text"
                       value="{{ $agenda->servicio->nombre ?? '-' }}"
                       class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                       readonly>

            </div>

            {{-- RECURSO --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    RECURSO

                </label>

                <input type="text"
                       value="{{ $agenda->recurso->nombre ?? '-' }}"
                       class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                       readonly>

            </div>

            {{-- PRESTACION --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    PRESTACIÓN

                </label>

                <input type="text"
                       value="{{ $agenda->prestacion->nombre ?? '-' }}"
                       class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                       readonly>

            </div>

            {{-- FECHA --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    FECHA DE ATENCIÓN

                </label>

                <input type="date"
                       value="{{ $agenda->fecha_atencion }}"
                       class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                       readonly>

            </div>

            {{-- HORA INICIO --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    HORA DE INICIO

                </label>

                <input type="time"
                       value="{{ $agenda->hora_inicio }}"
                       class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                       readonly>

            </div>

            {{-- HORA FIN PROGRAMADA --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    HORA FIN PROGRAMADA

                </label>

                <input type="time"
                       value="{{ $agenda->hora_fin_programada }}"
                       class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                       readonly>

            </div>

            {{-- HORA FIN REAL --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    HORA FIN REAL

                </label>

                <input type="time"
                       name="hora_fin_real"
                       value="{{ $agenda->hora_fin_real }}"
                       class="w-full border rounded-xl px-4 py-3">

            </div>

            {{-- ESTADO --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    ESTADO

                </label>

                <select name="estado"
                        class="w-full border rounded-xl px-4 py-3"
                        required>

                    <option value="PROGRAMADO"
                        {{ $agenda->estado == 'PROGRAMADO' ? 'selected' : '' }}>

                        PROGRAMADO

                    </option>

                    <option value="RECEPTADO"
                        {{ $agenda->estado == 'RECEPTADO' ? 'selected' : '' }}>

                        RECEPTADO

                    </option>

                    <option value="EN_ATENCION"
                        {{ $agenda->estado == 'EN_ATENCION' ? 'selected' : '' }}>

                        EN ATENCION

                    </option>

                    <option value="FINALIZADO"
                        {{ $agenda->estado == 'FINALIZADO' ? 'selected' : '' }}>

                        FINALIZADO

                    </option>

                    <option value="REPROGRAMADO"
                        {{ $agenda->estado == 'REPROGRAMADO' ? 'selected' : '' }}>

                        REPROGRAMADO

                    </option>

                    <option value="AUSENTE"
                        {{ $agenda->estado == 'AUSENTE' ? 'selected' : '' }}>

                        AUSENTE

                    </option>

                    <option value="CANCELADO"
                        {{ $agenda->estado == 'CANCELADO' ? 'selected' : '' }}>

                        CANCELADO

                    </option>

                </select>

            </div>

            {{-- DETALLE --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    DETALLE

                </label>

                <textarea name="detalle"
                          rows="3"
                          class="w-full border rounded-xl px-4 py-3">{{ $agenda->detalle }}</textarea>

            </div>

            {{-- OBSERVACIONES --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    OBSERVACIONES

                </label>

                <textarea name="observaciones"
                          rows="3"
                          class="w-full border rounded-xl px-4 py-3">{{ $agenda->observaciones }}</textarea>

            </div>

            {{-- BOTONES --}}
            <div class="flex justify-end gap-4 pt-6 border-t">

                <a href="{{ route('agenda.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl">

                    Cancelar

                </a>

                <button type="submit"
                        class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-xl">

                    Actualizar Agenda

                </button>

            </div>

        </form>

    </div>

</div>