<head>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="bg-blue-600 px-8 py-5 flex justify-between items-center">

            <h1 class="text-2xl font-bold text-white">
                Servicios
            </h1>

            <a href="{{ route('servicio.create') }}"
               class="bg-white text-blue-600 px-5 py-2 rounded-lg font-semibold hover:bg-gray-100">

                Nuevo Servicio

            </a>

        </div>

        {{-- TABLA --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-200 text-gray-700 uppercase">

                    <tr>

                        <th class="px-6 py-4">
                            ID
                        </th>

                        <th class="px-6 py-4">
                            Código
                        </th>

                        <th class="px-6 py-4">
                            Nombre
                        </th>

                        <th class="px-6 py-4">
                            Descripción
                        </th>

                        <th class="px-6 py-4">
                            Estado
                        </th>

                        <th class="px-6 py-4 text-center">
                            Acciones
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-200 bg-white">

                    @forelse($servicios as $servicio)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4">
                                {{ $servicio->id }}
                            </td>

                            <td class="px-6 py-4 font-semibold">
                                {{ $servicio->codigo }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $servicio->nombre }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $servicio->descripcion }}
                            </td>

                            <td class="px-6 py-4">

                                @if($servicio->estado == 'ACTIVO')

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        ACTIVO
                                    </span>

                                @else

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        INACTIVO
                                    </span>

                                @endif

                            </td>

                            <td class="px-6 py-4">

                                <div class="flex justify-center gap-2">

                                    {{-- EDITAR --}}
                                    <a href="{{ route('servicio.edit', $servicio->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-xs font-semibold">

                                        Editar

                                    </a>

                                    {{-- ELIMINAR --}}
                                    <form action="{{ route('servicio.destroy', $servicio->id) }}"
                                         
                                         
                                         
                                          method="POST"
                                          onsubmit="return confirm('¿Desactivar servicio?')">

                                        @csrf
                                        @method('DELETE')

                                       @if($servicio->estado == 'ACTIVO')

                                                <button type="submit"
                                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-xs font-semibold">

                                                    Desactivar

                                                </button>

                                            @else

                                                <button type="submit"
                                                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-xs font-semibold">

                                                    Activar

                                                </button>

                                            @endif

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center px-6 py-10 text-gray-500">

                                No existen servicios registrados

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>