<x-app-layout>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <h1 class="text-2xl font-bold text-sky-700 dark:text-sky-300 mb-6">
        Gestión de solicitudes
    </h1>

    @if ($solicitudes_admin->isEmpty())

        <div class="text-center py-20 text-gray-500">
            No hay solicitudes pendientes.
        </div>

    @else

        <div class="bg-white dark:bg-gray-800
                    border border-sky-100 dark:border-gray-700
                    rounded-3xl shadow-md overflow-hidden">

            <div class="overflow-x-auto">

                <table class="min-w-full text-sm text-left text-gray-600 dark:text-gray-300">

                    <!-- HEAD -->
                    <thead class="text-xs uppercase
                                bg-sky-100 dark:bg-gray-900
                                text-sky-700 dark:text-sky-300">

                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Usuario</th>
                            <th class="px-6 py-4">Contacto</th>
                            <th class="px-6 py-4">Código postal</th>
                            <th class="px-6 py-4">Estado</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>

                    </thead>

                    <!-- BODY -->
                    <tbody class="divide-y divide-sky-50 dark:divide-gray-700">

                        @foreach($solicitudes_admin as $solicitud)

                            @php
                                $estado = $solicitud->estado;

                                $estadoClase = match($estado) {
                                    'pendiente' => 'bg-yellow-100 text-yellow-700',
                                    'aceptada' => 'bg-green-100 text-green-700',
                                    default => 'bg-red-100 text-red-700'
                                };
                            @endphp

                            <tr class="hover:bg-sky-50 dark:hover:bg-gray-700 transition">

                                <td class="px-6 py-4 font-medium">
                                    {{ $solicitud->id }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $solicitud->nombre }} {{ $solicitud->apellidos }}
                                </td>

                                <td class="px-6 py-4">
                                    <div>{{ $solicitud->email }}</div>
                                    <div class="text-xs text-gray-400">{{ $solicitud->telefono }}</div>
                                </td>

                                <td class="px-6 py-4">
                                    {{ $solicitud->codigo_postal }}
                                </td>

                                <td class="px-6 py-4">

                                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $estadoClase }}">
                                        {{ ucfirst($estado) }}
                                    </span>

                                </td>

                                <!-- ACCIONES ADMIN -->
                                <td class="px-6 py-4">

                                    <div class="flex flex-wrap gap-2 justify-center">

                                        <!-- VER -->
                                        <a href="{{ route('detalles', $solicitud->animal_id) }}"
                                        class="px-3 py-2 text-xs rounded-lg
                                                bg-sky-600 text-white
                                                hover:bg-sky-700 transition">
                                            Ver animal
                                        </a>

                                        <!-- ACEPTAR -->
                                        <form method="POST" action="{{ route('aceptar_solicitud', $solicitud->id) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="px-3 py-2 text-xs rounded-lg
                                                        bg-green-500 text-white
                                                        hover:bg-green-600
                                                         transition">
                                                Aceptar
                                            </button>
                                        </form>

                                        <!-- RECHAZAR -->
                                        <form method="POST" action="{{ route('rechazar_solicitud', $solicitud->id) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="px-3 py-2 text-xs rounded-lg
                                                        bg-red-600 text-white
                                                        hover:bg-red-700 transition">
                                                Rechazar
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    @endif

</div>

</x-app-layout>