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

                Recursos

            </h1>

            <a href="{{ route('recurso.create') }}"
               class="bg-white text-blue-700 px-5 py-2 rounded-xl font-semibold hover:bg-gray-100">

                Nuevo Recurso

            </a>

        </div>

        {{-- MENSAJES --}}
        @if(session('success'))

            <div class="bg-green-100 text-green-800 px-6 py-4">

                {{ session('success') }}

            </div>

        @endif

        {{-- TABLA --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-200 text-gray-700 uppercase">

                    <tr>

                        <th class="px-6 py-4">
                            ID
                        </th>

                        <th class="px-6 py-4">
                            CÓDIGO
                        </th>

                        <th class="px-6 py-4">
                            NOMBRE
                        </th>

                        <th class="px-6 py-4">
                            SERVICIO
                        </th>

                        <th class="px-6 py-4">
                            TIPO
                        </th>

                        <th class="px-6 py-4">
                            DESCRIPCIÓN
                        </th>

                        <th class="px-6 py-4">
                            ESTADO
                        </th>

                        <th class="px-6 py-4 text-center">
                            ACCIONES
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($recursos as $recurso)

                        <tr class="hover:bg-gray-50">

                            {{-- ID --}}
                            <td class="px-6 py-4">

                                {{ $recurso->id }}

                            </td>

                            {{-- CODIGO --}}
                            <td class="px-6 py-4 font-semibold">

                                {{ $recurso->codigo }}

                            </td>

                            {{-- NOMBRE --}}
                            <td class="px-6 py-4">

                                {{ $recurso->nombre }}

                            </td>

                            {{-- SERVICIO --}}
                            <td class="px-6 py-4">

                                {{ $recurso->servicio->nombre ?? '-' }}

                            </td>

                            {{-- TIPO --}}
                            <td class="px-6 py-4">

                                @if($recurso->tipo == 'EQUIPO')

                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">

                                        EQUIPO

                                    </span>

                                @else

                                    <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">

                                        INFRAESTRUCTURA

                                    </span>

                                @endif

                            </td>

                            {{-- DESCRIPCION --}}
                            <td class="px-6 py-4">

                                {{ $recurso->descripcion ?? '-' }}

                            </td>

                            {{-- ESTADO --}}
                            <td class="px-6 py-4">

                                @if($recurso->estado == 'ACTIVO')

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">

                                        ACTIVO

                                    </span>

                                @else

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">

                                        INACTIVO

                                    </span>

                                @endif

                            </td>

                            {{-- ACCIONES --}}
                            <td class="px-6 py-4">

                                <div class="flex justify-center gap-2">

                                    {{-- EDITAR --}}
                                    <a href="{{ route('recurso.edit', $recurso->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm">

                                        Editar

                                    </a>

                                    {{-- ACTIVAR / DESACTIVAR --}}
                                    <form method="POST"
                                          action="{{ route('recurso.destroy', $recurso->id) }}"
                                          onsubmit="return confirm('¿Desea cambiar el estado del recurso?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">

                                            {{ $recurso->estado == 'ACTIVO' ? 'Desactivar' : 'Activar' }}

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="px-6 py-8 text-center text-gray-500">

                                No existen registros.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>