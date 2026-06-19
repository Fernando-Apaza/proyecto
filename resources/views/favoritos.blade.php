<x-app-layout>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    @if ($favoritos->isEmpty())

        <div class="flex flex-col items-center justify-center py-20 text-center">

           <svg class="w-16 h-16 text-rose-500 dark:text-rose-400 mb-4" 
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


            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-2">
                No tienes favoritos
            </h2>

            <p class="text-gray-500 dark:text-gray-400 max-w-md">
                Aún no has añadido ningún animal a tu lista de favoritos.
                Cuando encuentres uno especial, podrás guardarlo aquí.
            </p>

            <a href="{{ route('animales') }}"
               class="mt-6 inline-flex items-center px-5 py-3 rounded-xl
                      bg-sky-600 text-white font-medium
                      hover:bg-sky-700 shadow-md transition">
                Explorar animales
            </a>

        </div>

    @else

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($favoritos as $animal)

                <div class="group bg-white dark:bg-gray-800
                            border border-sky-100 dark:border-gray-700
                            rounded-3xl shadow-md
                            overflow-hidden
                            hover:shadow-xl hover:-translate-y-1
                            transition duration-300">

                    <!-- IMAGEN -->
                    <div class="overflow-hidden">

                        <img src="/images/perro1.jpg"
                             class="w-full h-56 object-cover
                                    group-hover:scale-105 transition duration-300"
                             alt="Animal">

                    </div>

                    <!-- CONTENIDO -->
                    <div class="p-5 flex flex-col gap-4">

                        <!-- NOMBRE -->
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                            {{ $animal->nombre }}
                        </h2>

                        <!-- BOTONES -->
                        <div class="flex gap-3">

                            <!-- DETALLES -->
                            <a href="{{ route('detalles', $animal->id) }}"
                               class="flex-1 flex items-center justify-center
                                      px-4 py-2.5 rounded-xl
                                      bg-sky-600 text-white text-sm font-medium
                                      hover:bg-sky-700
                                      shadow-sm hover:shadow-md
                                      transition">
                                Ver detalles
                            </a>

                            <!-- FAVORITO -->
                            @auth
                                <a href="{{ route('anadir_fav', $animal->id) }}"
                                   class="flex-1 flex items-center justify-center gap-2
                                          px-4 py-2.5 rounded-xl
                                          text-sm font-medium
                                          border border-rose-200
                                          text-rose-500
                                          bg-white dark:bg-gray-700
                                          hover:bg-rose-500 hover:text-white
                                          hover:border-rose-500
                                          shadow-sm hover:shadow-md
                                          transition">

                                    <!-- ICONO -->
                                    <svg class="w-5 h-5"
                                         xmlns="http://www.w3.org/2000/svg"
                                         fill="currentColor"
                                         viewBox="0 0 24 24">
                                        <path d="m12.75 20.66 6.184-7.098c2.677-2.884 2.559-6.506.754-8.705-.898-1.095-2.206-1.816-3.72-1.855-1.293-.034-2.652.43-3.963 1.442-1.315-1.012-2.678-1.476-3.973-1.442-1.515.04-2.825.76-3.724 1.855-1.806 2.201-1.915 5.823.772 8.706l6.183 7.097c.19.216.46.34.743.34a.985.985 0 0 0 .743-.34Z"/>
                                    </svg>

                                    <span>Quitar</span>

                                </a>
                            @endauth

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @endif

</div>

</x-app-layout>