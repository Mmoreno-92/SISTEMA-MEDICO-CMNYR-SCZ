<head>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="bg-indigo-700 px-8 py-5">

            <h1 class="text-2xl font-bold text-white">

                Configuración Operativa

            </h1>

        </div>

        {{-- MENSAJES --}}
        @if(session('success'))

            <div class="bg-green-100 text-green-800 px-6 py-4">

                {{ session('success') }}

            </div>

        @endif

        <div class="p-8">

            {{-- SELECCIONAR RECURSO --}}
            <form method="GET"
                  action="{{ route('recurso_prestacion.index') }}"
                  class="mb-8">

                <label class="block text-sm font-semibold text-gray-700 mb-2">

                    Seleccione Recurso

                </label>

                <div class="flex gap-3">

                    <select name="recurso_id"
                            required
                            class="w-full border border-gray-300 rounded-xl px-4 py-3">

                        <option value="">

                            Seleccione

                        </option>

                        @foreach($recursos as $recurso)

                            <option value="{{ $recurso->id }}"
                                {{ request('recurso_id') == $recurso->id ? 'selected' : '' }}>

                                {{ $recurso->nombre }}
                                -
                                {{ $recurso->servicio->nombre ?? '' }}

                            </option>

                        @endforeach

                    </select>

                    <button type="submit"
                            class="bg-indigo-700 hover:bg-indigo-800 text-white px-6 py-3 rounded-xl font-semibold">

                        Cargar

                    </button>

                </div>

            </form>

            {{-- CONFIGURACION --}}
            @if($recursoSeleccionado)

                <div class="mb-6">

                    <h2 class="text-xl font-bold text-gray-800">

                        Recurso:
                        {{ $recursoSeleccionado->nombre }}

                    </h2>

                    <p class="text-gray-500">

                        Servicio:
                        {{ $recursoSeleccionado->servicio->nombre ?? '-' }}

                    </p>

                </div>

                <form method="POST"
                      action="{{ route('recurso_prestacion.update') }}">

                    @csrf

                    <input type="hidden"
                           name="recurso_id"
                           value="{{ $recursoSeleccionado->id }}">

                    <div class="space-y-3">

                        @forelse($prestaciones as $prestacion)

                            <label class="flex items-center gap-3 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl px-4 py-3 cursor-pointer">

                                <input type="checkbox"
                                       name="prestaciones[]"
                                       value="{{ $prestacion->id }}"

                                       {{ $recursoSeleccionado->prestaciones->contains($prestacion->id) ? 'checked' : '' }}

                                       class="w-5 h-5 text-indigo-600 rounded">

                                <div>

                                    <div class="font-semibold text-gray-800">

                                        {{ $prestacion->nombre }}

                                    </div>

                                    <div class="text-sm text-gray-500">

                                        {{ $prestacion->duracion_estimada_minutos }} min
                                        |
                                        Bs. {{ number_format($prestacion->precio, 2) }}

                                    </div>

                                </div>

                            </label>

                        @empty

                            <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded-xl">

                                No existen prestaciones para este servicio.

                            </div>

                        @endforelse

                    </div>

                    {{-- BOTON --}}
                    <div class="mt-8 flex justify-end">

                        <button type="submit"
                                class="bg-indigo-700 hover:bg-indigo-800 text-white px-6 py-3 rounded-xl font-semibold">

                            Guardar Configuración

                        </button>

                    </div>

                </form>

            @endif

        </div>

    </div>

</div>