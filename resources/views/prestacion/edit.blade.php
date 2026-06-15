<head>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="bg-yellow-500 px-8 py-5">

            <h1 class="text-2xl font-bold text-white">

                Editar Prestación

            </h1>

        </div>

        {{-- ERRORES --}}
        @if ($errors->any())

            <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 m-6 rounded-xl">

                <ul class="list-disc pl-5 space-y-1">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- FORMULARIO --}}
        <form action="{{ route('prestacion.update', $prestacion->id) }}"
              method="POST"
              class="p-8 space-y-6">

            @csrf
            @method('PUT')

            {{-- SERVICIO --}}
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">

                    Servicio

                </label>

                <select name="servicio_id"
                        required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500">

                    <option value="">

                        Seleccione

                    </option>

                    @foreach($servicios as $servicio)

                        <option value="{{ $servicio->id }}"
                            {{ old('servicio_id', $prestacion->servicio_id) == $servicio->id ? 'selected' : '' }}>

                            {{ $servicio->nombre }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- CODIGO --}}
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">

                    Código

                </label>

                <input type="text"
                       name="codigo"
                       value="{{ old('codigo', $prestacion->codigo) }}"
                       required
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500">

            </div>

            {{-- NOMBRE --}}
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">

                    Nombre

                </label>

                <input type="text"
                       name="nombre"
                       value="{{ old('nombre', $prestacion->nombre) }}"
                       required
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500">

            </div>

            {{-- DESCRIPCION --}}
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">

                    Descripción

                </label>

                <textarea name="descripcion"
                          rows="4"
                          class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500">{{ old('descripcion', $prestacion->descripcion) }}</textarea>

            </div>

            {{-- DURACION --}}
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">

                    Duración Estimada (Minutos)

                </label>

                <input type="number"
                       name="duracion_estimada_minutos"
                       value="{{ old('duracion_estimada_minutos', $prestacion->duracion_estimada_minutos) }}"
                       min="1"
                       required
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500">

            </div>

            {{-- PRECIO --}}
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">

                    Precio

                </label>

                <input type="number"
                       step="0.01"
                       min="0"
                       name="precio"
                       value="{{ old('precio', $prestacion->precio) }}"
                       required
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500">

            </div>

            {{-- ESTADO --}}
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">

                    Estado

                </label>

                <select name="estado"
                        required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500">

                    <option value="ACTIVO"
                        {{ old('estado', $prestacion->estado) == 'ACTIVO' ? 'selected' : '' }}>

                        ACTIVO

                    </option>

                    <option value="INACTIVO"
                        {{ old('estado', $prestacion->estado) == 'INACTIVO' ? 'selected' : '' }}>

                        INACTIVO

                    </option>

                </select>

            </div>

            {{-- BOTONES --}}
            <div class="flex justify-end gap-3 pt-4">

                <a href="{{ route('prestacion.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold">

                    Cancelar

                </a>

                <button type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-xl font-semibold">

                    Actualizar Prestación

                </button>

            </div>

        </form>

    </div>

</div>