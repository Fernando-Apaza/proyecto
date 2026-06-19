<x-app-layout>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- CARD PRINCIPAL -->
    <div class="bg-white dark:bg-gray-800
                border border-sky-100 dark:border-gray-700
                rounded-3xl shadow-lg
                overflow-hidden">

        <!-- GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">

            <!-- IZQUIERDA: GALERÍA -->
            <div id="galeria" class="p-5 sm:p-6 space-y-4">

                <!-- IMAGEN PRINCIPAL -->
                <div class="rounded-2xl overflow-hidden border border-sky-100 dark:border-gray-700">
                    <img id="imgPrincipal"
                         src="{{ asset($imagenes->first()->ruta_imagen ?? 'images/image-default.jpg') }}"
                         class="w-full h-72 sm:h-96 object-cover transition-opacity duration-300 ease-in-out"
                         alt="animal principal">
                </div>

                <!-- MINIATURAS -->
                <div class="grid grid-cols-4 sm:grid-cols-5 gap-2">

                    <!-- Comprobar que el array de imagenes exista, mejorar esta parte -->
                    @for($i = 1; $i < count($imagenes ?? []); $i++)
                        <img src="{{ asset($imagenes[$i]->ruta_imagen ?? 'images/image_default.jpg') }}"
                             class="h-20 sm:h-24 w-full object-cover
                                    rounded-lg border border-gray-100 dark:border-gray-700
                                    hover:opacity-80 cursor-pointer transition"
                             alt="miniatura">
                    @endfor

                </div>

            </div>

            <!-- DERECHA: INFO -->
            <div class="p-5 sm:p-6 flex flex-col gap-6">

                <!-- TITULO -->
                <h1 class="text-2xl sm:text-3xl font-bold
                           text-gray-800 dark:text-white">
                    {{ $animal->nombre }}
                </h1>

                <!-- INFO -->
                <div class="space-y-2 text-gray-600 dark:text-gray-300">

                    <p>
                        <span class="font-semibold text-gray-800 dark:text-gray-200">Raza:</span>
                        {{ $animal->raza }}
                    </p>

                    <p>
                        <span class="font-semibold text-gray-800 dark:text-gray-200">Edad:</span>
                        {{ $animal->age }} años
                    </p>

                    <p>
                        <span class="font-semibold text-gray-800 dark:text-gray-200">Sexo: </span>
                        {{ $animal->sexo }} 
                    </p>

                    <p>
                        <span class="font-semibold text-gray-800 dark:text-gray-200">Tamaño: </span>
                        {{ $animal->tamano }} 
                    </p>

                    <p class="flex items-center gap-2">
                        <span class="font-semibold text-gray-800 dark:text-gray-200">
                            Estado:
                        </span>

                        @php
                            $estado = strtolower($animal->estado);
                        @endphp

                        @if ($animal->estado === 'disponible')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200">
                                Disponible
                            </span>

                        @elseif ($animal->estado === 'reservado')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-200">
                                Reservado
                            </span>

                        @elseif ($animal->estado === 'no disponible')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-200">
                                No disponible
                            </span>

                        @else
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-200">
                                {{ ucfirst($animal->estado) }}
                            </span>
                        @endif
                    </p>

                </div>

                <!-- DESCRIPCIÓN -->
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">
                        Descripción
                    </h2>

                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                        {{ $animal->descripcion }}
                    </p>
                </div>

                <!-- BOTONES -->
                <div class="flex flex-wrap gap-3 pt-2">

                    <!-- ADOPCIÓN -->
                    <a href="{{ route('solicitud', $animal->id) }}"
                       class="inline-flex items-center justify-center
                              px-4 py-2.5 rounded-xl
                              text-sm font-medium
                              text-white
                              bg-sky-600 hover:bg-sky-700
                              shadow-sm hover:shadow-md
                              transition">

                        Solicitar adopción
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</x-app-layout>