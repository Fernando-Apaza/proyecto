<x-app-layout>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-sky-700 dark:text-sky-300">
            Listado de animales
        </h1>

        <p class="text-gray-600 dark:text-gray-400 mt-2">
            Descubre animales disponibles para adopción.
        </p>
    </div>

    <button type="button" id="btnMostrarFiltro"
                    class="w-full lg:w-auto px-5 py-2 mb-6 text-sm rounded-lg
                        bg-sky-600 text-white
                        hover:bg-sky-700
                        transition shadow-sm hover:shadow-md">

                Mostrar filtro
    </button>

    <!-- FILTRO ULTRA COMPACTO -->
    <form method="POST" action="{{ route('animales') }}"
        class="bg-sky-50 dark:bg-gray-800/70
                backdrop-blur-md
                border border-sky-100 dark:border-gray-700
                rounded-xl shadow-sm
                p-3 mb-6" hidden id="formFiltro">

        <div class="flex flex-col lg:flex-row lg:items-end gap-2">

            <!-- NOMBRE -->
            <div class="flex-1">
                <input type="text" name="nombre"
                    value="{{ request('nombre') }}"
                    placeholder="Nombre"
                    class="w-full px-3 py-2 text-sm rounded-lg
                            bg-gray-50 dark:bg-gray-700
                            border border-gray-200 dark:border-gray-600
                            text-gray-900 dark:text-white
                            focus:border-sky-400 focus:ring-1 focus:ring-sky-200
                            outline-none transition">
            </div>

            <!-- RAZA -->
            <div class="flex-1">
                <input type="text" name="raza"
                    value="{{ request('raza') }}"
                    placeholder="Raza"
                    class="w-full px-3 py-2 text-sm rounded-lg
                            bg-gray-50 dark:bg-gray-700
                            border border-gray-200 dark:border-gray-600
                            text-gray-900 dark:text-white
                            focus:border-sky-400 focus:ring-1 focus:ring-sky-200
                            outline-none transition">
            </div>

            <!-- EDAD -->
            <div class="w-full lg:w-24">
                <input type="number" name="edad"
                    value="{{ request('edad') }}"
                    placeholder="Edad"
                    class="w-full px-3 py-2 text-sm rounded-lg
                            bg-gray-50 dark:bg-gray-700
                            border border-gray-200 dark:border-gray-600
                            text-gray-900 dark:text-white
                            focus:border-sky-400 focus:ring-1 focus:ring-sky-200
                            outline-none transition">
            </div>

            <!-- SEXO -->
            <div class="w-full lg:w-32">
                <select name="sexo"
                        class="w-full px-3 py-2 text-sm rounded-lg
                            bg-gray-50 dark:bg-gray-700
                            border border-gray-200 dark:border-gray-600
                            text-gray-900 dark:text-white
                            focus:border-sky-400 focus:ring-1 focus:ring-sky-200
                            outline-none transition">

                    <option value="">Sexo</option>
                    <option value="macho" {{ request('sexo') == 'macho' ? 'selected' : '' }}>Macho</option>
                    <option value="hembra" {{ request('sexo') == 'hembra' ? 'selected' : '' }}>Hembra</option>

                </select>
            </div>

            <!-- TAMAÑO -->
            <div class="w-full lg:w-36">
                <select name="tamano"
                        class="w-full px-3 py-2 text-sm rounded-lg
                            bg-gray-50 dark:bg-gray-700
                            border border-gray-200 dark:border-gray-600
                            text-gray-900 dark:text-white
                            focus:border-sky-400 focus:ring-1 focus:ring-sky-200
                            outline-none transition">

                    <option value="">Tamaño</option>
                    <option value="pequeno">Pequeño</option>
                    <option value="mediano">Mediano</option>
                    <option value="grande">Grande</option>

                </select>
            </div>

            <!-- ESTADO -->
            <div class="w-full lg:w-40">
                <select name="estado"
                        class="w-full px-3 py-2 text-sm rounded-lg
                            bg-gray-50 dark:bg-gray-700
                            border border-gray-200 dark:border-gray-600
                            text-gray-900 dark:text-white
                            focus:border-sky-400 focus:ring-1 focus:ring-sky-200
                            outline-none transition">

                    <option value="">Estado</option>
                    <option value="disponible">Disponible</option>
                    <option value="reservado">Reservado</option>
                    <option value="adoptado">Adoptado</option>

                </select>
            </div>

            <!-- BOTÓN -->
            <button type="submit"
                    class="w-full lg:w-auto px-5 py-2 text-sm rounded-lg
                        bg-sky-600 text-white
                        hover:bg-sky-700
                        transition shadow-sm hover:shadow-md">

                Filtrar
            </button>

        </div>
    </form>                 

    <!-- GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">

        @foreach($animals as $animal)

        <!-- CARD -->
        <div class="group
                    bg-sky-50 dark:bg-gray-800
                    border border-sky-100 dark:border-gray-700
                    rounded-3xl
                    overflow-hidden
                    shadow-md hover:shadow-xl
                    hover:shadow-sky-100/40 dark:hover:shadow-black/40
                    transition duration-300 hover:-translate-y-1">

            <!-- IMAGE -->
            <div class="p-4 pb-0">
                <div class="rounded-2xl overflow-hidden border border-sky-100 dark:border-gray-700">
                    <img
                        src="/images/perro1.jpg"
                        class="w-full h-56 object-cover transition duration-300 group-hover:scale-105"
                        alt="Animal"
                    >
                </div>
            </div>

            <!-- CONTENT -->
            <div class="p-5 sm:p-6">

                <!-- TITLE -->
                <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">
                    {{ $animal->nombre }}
                </h2>

                <!-- INFO -->
                <ul class="mb-5 divide-y divide-gray-400 dark:divide-gray-700">

                    <li class="flex items-center justify-between py-3">

                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Raza
                        </span>

                        <span class="text-sm font-medium text-gray-800 dark:text-white">
                            {{ $animal->raza }}
                        </span>

                    </li>

                    <li class="flex items-center justify-between py-3">

                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Edad
                        </span>

                        <span class="text-sm font-medium text-gray-800 dark:text-white">
                            {{ $animal->age }} años
                        </span>

                    </li>

                    <li class="flex items-center justify-between py-3">

                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Sexo
                        </span>

                        <span class="text-sm font-medium text-gray-800 dark:text-white">
                            {{ $animal->sexo }}
                        </span>

                    </li>

                    <li class="flex items-center justify-between py-3">
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Estado
                        </span>

                        @if ($animal->estado === 'disponible')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                        bg-green-100 text-green-700
                                        dark:bg-green-900 dark:text-green-200">
                                Disponible
                            </span>

                        @elseif ($animal->estado === 'reservado')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                        bg-yellow-100 text-yellow-700
                                        dark:bg-yellow-900 dark:text-yellow-200">
                                Reservado
                            </span>

                        @else
                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                        bg-red-100 text-red-700
                                        dark:bg-red-900 dark:text-red-200">
                                Adoptado
                            </span>
                        @endif
                    </li>                   

                </ul>

                <!-- BUTTONS -->
                <div class="flex flex-col sm:flex-row gap-3">

                    @if($tipo_usuario == 'admin')
                    <!-- DETALLES Por falta de tiempo no implementaré la vista que me mostraba el formulario para actualizar animales   -->
                        <a
                    
                            href="{{ route('detalles', $animal->id) }}"
                            class="flex-1 text-center
                                px-4 py-3 rounded-xl
                                text-sm font-semibold
                                bg-sky-600 text-white
                                hover:bg-sky-700
                                shadow-sm hover:shadow-md
                                transition"
                        >
                            Actualizar animal
                        </a>
                    @else
                        <a
                            href="{{ route('detalles', $animal->id) }}"
                            class="flex-1 text-center
                                px-4 py-3 rounded-xl
                                text-sm font-semibold
                                bg-sky-600 text-white
                                hover:bg-sky-700
                                shadow-sm hover:shadow-md
                                transition"
                        >
                            Ver detalles
                        </a>
                    @endif

                    @auth
                    <!-- FAVORITOS -->
                    <a
                        href="{{ route('anadir_fav', $animal->id) }}"
                        class="flex-1 flex items-center justify-center gap-2
                               px-4 py-3 rounded-xl
                               text-sm font-semibold
                               border border-rose-200
                               text-rose-500
                               bg-white dark:bg-gray-700
                               hover:bg-rose-500
                               hover:text-white
                               hover:border-rose-500
                               shadow-sm hover:shadow-md
                               transition"
                    >

                        @if(DB::table('favoritos')->where('user_id', auth()->id())->where('animal_id', $animal->id)->exists())

                        <svg class="w-5 h-5"
                             aria-hidden="true"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="currentColor"
                             viewBox="0 0 24 24">
                            <path d="m12.75 20.66 6.184-7.098c2.677-2.884 2.559-6.506.754-8.705-.898-1.095-2.206-1.816-3.72-1.855-1.293-.034-2.652.43-3.963 1.442-1.315-1.012-2.678-1.476-3.973-1.442-1.515.04-2.825.76-3.724 1.855-1.806 2.201-1.915 5.823.772 8.706l6.183 7.097c.19.216.46.34.743.34a.985.985 0 0 0 .743-.34Z"/>
                        </svg>

                        <span>Quitar favorito</span>

                        @else

                        <svg class="w-5 h-5"
                             aria-hidden="true"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24">
                            <path stroke="currentColor"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12.01 6.001C6.5 1 1 8 5.782 13.001L12.011 20l6.23-7C23 8 17.5 1 12.01 6.002Z"/>
                        </svg>

                        <span>Añadir favorito</span>

                        @endif

                    </a>
                    @endauth

                </div>

            </div>
        </div>

        @endforeach

    </div>

    <!-- PAGINACIÓN -->
    <div class="mt-12 flex justify-center">

        <div class="px-4 py-3
                    bg-white dark:bg-gray-800
                    border border-sky-100 dark:border-gray-700
                    rounded-2xl
                    shadow-md">

            {{ $animals->links() }}

        </div>

    </div>

</div>

</x-app-layout>