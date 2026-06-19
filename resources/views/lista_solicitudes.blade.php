<x-app-layout>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if ($solicitudes->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 px-6 text-center">

            <!-- ICONO -->
            <div class="w-20 h-20 flex items-center justify-center rounded-2xl
                        bg-sky-50 dark:bg-gray-800
                        text-sky-600 dark:text-sky-400 mb-5">

                <svg class="w-10 h-10"
                    aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="currentColor"
                    viewBox="0 0 24 24">

                    <path fill-rule="evenodd"
                        d="M6 5a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L15.249 6H19a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2v-5a3 3 0 0 0-3-3h-3.22l-1.14-1.682A3 3 0 0 0 9.157 6H6V5Z"
                        clip-rule="evenodd"/>

                    <path fill-rule="evenodd"
                        d="M3 9a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L12.249 10H3V9Zm0 3v7a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-7H3Z"
                        clip-rule="evenodd"/>
                </svg>

            </div>

            <!-- TÍTULO -->
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-2">
                No hay solicitudes disponibles
            </h2>

            <!-- TEXTO -->
            <p class="text-gray-500 dark:text-gray-400 max-w-md">
                Cuando envíes una solicitud de adopción podrás consultarla aquí,
                junto con su estado y seguimiento.
            </p>

            <!-- BOTÓN -->
            <a href="{{ route('animales') }}"
            class="mt-6 inline-flex items-center px-5 py-3 rounded-xl
                    bg-sky-600 text-white font-medium
                    hover:bg-sky-700 shadow-md transition">

                Explorar animales

            </a>

        </div>   

    @else

        <div class="bg-white dark:bg-gray-800
                    border border-sky-100 dark:border-gray-700
                    rounded-3xl shadow-md
                    overflow-hidden">

            <!-- WRAPPER RESPONSIVE -->
            <div class="overflow-x-auto">

                <table class="min-w-full text-sm text-left text-gray-600 dark:text-gray-300">

                    <!-- HEAD -->
                    <thead class="text-xs uppercase
                                bg-sky-100 dark:bg-gray-900
                                text-sky-700 dark:text-sky-300
                                border-b border-sky-100 dark:border-gray-700">

                        <tr>
                            <th class="px-6 py-4 font-semibold cursor-pointer">ID</th>
                            <th class="px-6 py-4 font-semibold cursor-pointer">Nombre</th>
                            <th class="px-6 py-4 font-semibold cursor-pointer">Teléfono</th>
                            <th class="px-6 py-4 font-semibold cursor-pointer">Email</th>
                            <th class="px-6 py-4 font-semibold cursor-pointer">Código postal</th>
                            <th class="px-6 py-4 font-semibold cursor-pointer">Estado</th>
                            <th colspan="2" class="px-6 py-4 font-semibold text-center">Acciones</th>
                        </tr>

                    </thead>

                    <!-- BODY -->
                    <tbody class="divide-y divide-sky-50 dark:divide-gray-700">

                        @foreach($solicitudes as $solicitud)

                            <tr class="hover:bg-sky-50 dark:hover:bg-gray-700 transition">

                                <td class="px-6 py-4 font-medium text-gray-800 dark:text-white">
                                    {{ $solicitud->id }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $solicitud->nombre }} {{ $solicitud->apellidos }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $solicitud->telefono }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $solicitud->email }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $solicitud->codigo_postal }}
                                </td>

                                <!-- ESTADO CON BADGE -->
                                <td class="px-6 py-4">

                                    @php
                                        $estado = $solicitud->estado;
                                        $estadoClase = "";
                                        switch($estado) {
                                            case 'pendiente': 
                                                $estadoClase = "bg-yellow-100 text-yellow-700";
                                                break;
                                            case 'aceptada':
                                                $estadoClase = 'bg-green-100 text-green-700';
                                                break;
                                            default:
                                                $estadoClase = 'bg-red-100 text-red-700';
                                        }
                                    @endphp

                                    <span class="px-3 py-1 rounded-full text-xs font-medium {{$estadoClase}}">
                                        {{ ucfirst($estado) }}
                                    </span>

                                </td>

                                <!-- ACCIÓN -->
                                <td class="px-6 py-4 text-right">

                                    <a href="{{ route('detalles', $solicitud->animal_id) }}"
                                    class="inline-flex items-center px-4 py-2 rounded-lg
                                            bg-sky-600 text-white text-xs font-medium
                                            hover:bg-sky-700 transition shadow-sm">

                                        Ver animal

                                    </a>

                                </td>

                                <td class="px-6 py-4 text-right">

                                    <a href="{{ route('eliminar_solicitud', $solicitud->id) }}"
                                    class="inline-flex items-center px-4 py-2 rounded-lg
                                            bg-red-600 text-white text-xs font-medium
                                            hover:bg-red-900 transition shadow-sm">

                                        Cancelar solicitud

                                    </a>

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