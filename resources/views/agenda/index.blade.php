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

                Agenda Institucional

            </h1>

            <a href="{{ route('agenda.create') }}"
               class="bg-white text-blue-700 px-5 py-2 rounded-xl font-semibold hover:bg-gray-100">

                Nueva Agenda

            </a>

        </div>

        {{-- MENSAJES --}}
        @if(session('success'))

            <div class="bg-green-100 text-green-800 px-6 py-4">

                {{ session('success') }}

            </div>

        @endif

        @if(session('error'))

            <div class="bg-red-100 text-red-800 px-6 py-4">

                {{ session('error') }}

            </div>

        @endif

        {{-- TABLA --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-200 text-gray-700">

                    <tr>

                        <th class="px-4 py-3 text-left">
                            Fecha
                        </th>

                        <th class="px-4 py-3 text-left">
                            Hora Inicio
                        </th>

                        <th class="px-4 py-3 text-left">
                            Hora Fin Prog.
                        </th>

                        <th class="px-4 py-3 text-left">
                            Hora Fin Real
                        </th>

                        <th class="px-4 py-3 text-left">
                            Carnet
                        </th>

                        <th class="px-4 py-3 text-left">
                            Paciente
                        </th>

                        <th class="px-4 py-3 text-left">
                            Seguro
                        </th>

                        <th class="px-4 py-3 text-left">
                            Sexo
                        </th>

                        <th class="px-4 py-3 text-left">
                            Edad
                        </th>

                        <th class="px-4 py-3 text-left">
                            HIS
                        </th>

                        <th class="px-4 py-3 text-left">
                            Servicio
                        </th>

                        <th class="px-4 py-3 text-left">
                            Recurso
                        </th>

                        <th class="px-4 py-3 text-left">
                            Prestación
                        </th>

                        <th class="px-4 py-3 text-left">
                            Personal
                        </th>

                        <th class="px-4 py-3 text-left">
                            Estado
                        </th>

                        <th class="px-4 py-3 text-center">
                            Acciones
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($agendas as $agenda)

                        <tr class="border-b hover:bg-gray-50">

                            {{-- FECHA --}}
                            <td class="px-4 py-3">

                                {{ $agenda->fecha_atencion }}

                            </td>

                            {{-- HORA INICIO --}}
                            <td class="px-4 py-3">

                                {{ $agenda->hora_inicio }}

                            </td>

                            {{-- HORA FIN PROGRAMADA --}}
                            <td class="px-4 py-3">

                                {{ $agenda->hora_fin_programada }}

                            </td>

                            {{-- HORA FIN REAL --}}
                            <td class="px-4 py-3">

                                {{ $agenda->hora_fin_real ?? '-' }}

                            </td>

                            {{-- CARNET --}}
                            <td class="px-4 py-3">

                                {{ $agenda->carnet }}

                            </td>

                            {{-- PACIENTE --}}
                            <td class="px-4 py-3">

                                {{ $agenda->nombre_completo }}

                            </td>

                            {{-- SEGURO --}}
                            <td class="px-4 py-3">

                                {{ $agenda->seguro }}

                            </td>

                            {{-- SEXO --}}
                            <td class="px-4 py-3">

                                {{ $agenda->sexo }}

                            </td>

                            {{-- EDAD --}}
                            <td class="px-4 py-3">

                                {{ $agenda->edad }}

                            </td>

                            {{-- HIS --}}
                            <td class="px-4 py-3">

                                {{ $agenda->his }}

                            </td>

                            {{-- SERVICIO --}}
                            <td class="px-4 py-3">

                                {{ $agenda->servicio->nombre ?? '-' }}

                            </td>

                            {{-- RECURSO --}}
                            <td class="px-4 py-3">

                                {{ $agenda->recurso->nombre ?? '-' }}

                            </td>

                            {{-- PRESTACION --}}
                            <td class="px-4 py-3">

                                {{ $agenda->prestacion->nombre ?? '-' }}

                            </td>

                            {{-- PERSONAL --}}
                            <td class="px-4 py-3">

                                {{ $agenda->personal->nombres ?? '-' }}
                                {{ $agenda->personal->apellido_paterno ?? '' }}

                            </td>

                            {{-- ESTADO --}}
                            <td class="px-4 py-3">

                                @if($agenda->estado == 'PROGRAMADO')

                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs">

                                        PROGRAMADO

                                    </span>

                                @elseif($agenda->estado == 'RECEPTADO')

                                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-xs">

                                        RECEPTADO

                                    </span>

                                @elseif($agenda->estado == 'EN_ATENCION')

                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs">

                                        EN ATENCIÓN

                                    </span>

                                @elseif($agenda->estado == 'FINALIZADO')

                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs">

                                        FINALIZADO

                                    </span>

                                @elseif($agenda->estado == 'CANCELADO')

                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs">

                                        CANCELADO

                                    </span>

                                @elseif($agenda->estado == 'REPROGRAMADO')

                                    <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-xs">

                                        REPROGRAMADO

                                    </span>

                                @elseif($agenda->estado == 'AUSENTE')

                                    <span class="bg-gray-200 text-gray-800 px-3 py-1 rounded-full text-xs">

                                        AUSENTE

                                    </span>

                                @endif

                            </td>

                            {{-- ACCIONES --}}
                            <td class="px-4 py-3 text-center">

                                <div class="flex justify-center gap-2">

                                    {{-- EDITAR --}}
                                    <a href="{{ route('agenda.edit', $agenda->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg">

                                        Editar

                                    </a>

                                    {{-- CANCELAR --}}
                                    <form action="{{ route('agenda.destroy', $agenda->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Cancelar agenda?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg">

                                            Cancelar

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="16"
                                class="text-center py-10 text-gray-500">

                                No existen agendas registradas

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>