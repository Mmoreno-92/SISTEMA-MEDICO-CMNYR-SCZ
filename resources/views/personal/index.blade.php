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

                Personal

            </h1>

            <a href="{{ route('personal.create') }}"
               class="bg-white text-blue-700 px-5 py-2 rounded-xl font-semibold hover:bg-gray-100">

                Nuevo Personal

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
                            CI
                        </th>

                        <th class="px-6 py-4">
                            NOMBRES
                        </th>

                        <th class="px-6 py-4">
                            APELLIDOS
                        </th>

                        <th class="px-6 py-4">
                            TIPO PERSONAL
                        </th>

                        <th class="px-6 py-4">
                            ESPECIALIDAD
                        </th>

                        <th class="px-6 py-4">
                            SERVICIOS ASIGNADOS
                        </th>

                        <th class="px-6 py-4">
                            TELÉFONO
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

                    @forelse($personales as $personal)

                        <tr class="hover:bg-gray-50">

                            {{-- ID --}}
                            <td class="px-6 py-4">

                                {{ $personal->id }}

                            </td>

                            {{-- CI --}}
                            <td class="px-6 py-4">

                                {{ $personal->carnet }}

                            </td>

                            {{-- NOMBRES --}}
                            <td class="px-6 py-4 font-semibold">

                                {{ $personal->nombres }}

                            </td>

                            {{-- APELLIDOS --}}
                            <td class="px-6 py-4">

                                {{ $personal->apellido_paterno }}
                                {{ $personal->apellido_materno }}

                            </td>

                            {{-- TIPO PERSONAL --}}
                            <td class="px-6 py-4">

                                {{ $personal->tipo_personal }}

                            </td>

                            {{-- ESPECIALIDAD --}}
                            <td class="px-6 py-4">

                                {{ $personal->especialidad ?? '-' }}

                            </td>

                            {{-- SERVICIOS --}}
                            <td class="px-6 py-4">

                                <div class="flex flex-wrap gap-2">

                                    @forelse($personal->servicios as $servicio)

                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">

                                            {{ $servicio->nombre }}

                                        </span>

                                    @empty

                                        <span class="text-gray-400">

                                            Sin servicios

                                        </span>

                                    @endforelse

                                </div>

                            </td>

                            {{-- TELÉFONO --}}
                            <td class="px-6 py-4">

                                {{ $personal->telefono ?? '-' }}

                            </td>

                            {{-- ESTADO --}}
                            <td class="px-6 py-4">

                                @if($personal->activo)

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
                                    <a href="{{ route('personal.edit', $personal->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm">

                                        Editar

                                    </a>

                                    {{-- DESACTIVAR --}}
                                    <form method="POST"
                                          action="{{ route('personal.destroy', $personal->id) }}"
                                          onsubmit="return confirm('¿Desea desactivar este personal?')">

                                        @csrf
                                        @method('DELETE')

<button type="submit"

    class="{{ $personal->activo
        ? 'bg-red-600 hover:bg-red-700'
        : 'bg-green-600 hover:bg-green-700' }}

    text-white px-4 py-2 rounded-lg text-sm">

    {{ $personal->activo ? 'Desactivar' : 'Activar' }}

</button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="10"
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