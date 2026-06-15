<head>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-7xl mx-auto">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Pacientes Registrados
                </h1>

                <p class="text-sm text-gray-500">
                    Lista general de pacientes del CMNyR
                </p>
            </div>

            <a href="{{ route('paciente.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl shadow">

                + Nuevo Paciente

            </a>

        </div>

        {{-- MENSAJE --}}
        @if(session('success'))

            <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl mb-6">

                {{ session('success') }}

            </div>

        @endif

        {{-- TABLA --}}
        <div class="bg-white rounded-2xl shadow-xl overflow-x-auto">

            <table class="min-w-full text-sm text-left">

                <thead class="bg-gray-200 text-gray-700 uppercase text-xs">

                    <tr>

                        <th class="px-4 py-3">ID</th>

                        <th class="px-4 py-3">Carnet</th>

                        <th class="px-4 py-3">Ext.</th>

                        <th class="px-4 py-3">Nombre Completo</th>

                        <th class="px-4 py-3">Nacimiento</th>

                        <th class="px-4 py-3">Sexo</th>

                        <th class="px-4 py-3">HC</th>

                        <th class="px-4 py-3">Código HIS</th>

                        <th class="px-4 py-3">Departamento</th>

                        <th class="px-4 py-3">Localidad</th>

                        <th class="px-4 py-3">Zona</th>

                        <th class="px-4 py-3">Dirección</th>

                        <th class="px-4 py-3">Teléfono</th>

                        <th class="px-4 py-3">Centro Referencia</th>

                        <th class="px-4 py-3">Diagnóstico Referencia</th>

                        <th class="px-4 py-3">Seguro</th>

                        <th class="px-4 py-3">Médico</th>

                        <th class="px-4 py-3">Servicio</th>

                        <th class="px-4 py-3">Estado</th>

                        <th class="px-4 py-3">Ocupación</th>

                        <th class="px-4 py-3">Registrado</th>

                        <th class="px-4 py-3 text-center">Acciones</th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($pacientes as $paciente)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3">
                                {{ $paciente->id }}
                            </td>

                            <td class="px-4 py-3 font-semibold">
                                {{ $paciente->carnet }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->extension }}
                            </td>

                            <td class="px-4 py-3">

                                {{ $paciente->nombre1 }}
                                {{ $paciente->nombre2 }}
                                {{ $paciente->nombre3 }}
                                {{ $paciente->apellido_paterno }}
                                {{ $paciente->apellido_materno }}

                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->fecha_nacimiento }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->sexo }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->hc }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->codigo_his }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->departamento }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->localidad }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->zona }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->direccion }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->telefono }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->centro_referencia }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->diagnostico_referencia }}
                            </td>

                            <td class="px-4 py-3">

                                {{ $paciente->seguro->nombre ?? 'SIN SEGURO' }}

                            </td>

                            <td class="px-4 py-3">

                                {{ $paciente->medico->nombres ?? 'SIN MÉDICO' }}

                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->servicio_prestado }}
                            </td>

                            <td class="px-4 py-3">

                                <span class="px-2 py-1 rounded-lg bg-blue-100 text-blue-700 text-xs">

                                    {{ $paciente->estado_actual }}

                                </span>

                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->ocupacion }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $paciente->fecha_registro }}
                            </td>

                            <td class="px-4 py-3">

                                <div class="flex gap-2 justify-center">

                                    {{-- EDITAR --}}
                                    <a href="{{ route('paciente.edit', $paciente->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg text-sm shadow">

                                        Editar

                                    </a>

                                    {{-- ELIMINAR --}}
                                    <form action="{{ route('paciente.destroy', $paciente->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Eliminar paciente?')"
                                          class="inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm shadow">

                                            Eliminar

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="22"
                                class="text-center py-10 text-gray-500">

                                No existen pacientes registrados

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>