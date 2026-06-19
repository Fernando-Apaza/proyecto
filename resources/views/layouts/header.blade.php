<header class="fixed top-0 left-0 w-full z-50
               h-20
               bg-sky-950 dark:bg-gray-900
               border-b border-sky-900 dark:border-gray-800
               shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-center justify-between py-2.5">

            <!-- LOGO / TÍTULO -->
            <a href="{{ route('/') }}"
               class="flex items-center gap-3 group min-w-0">

                <!-- LOGO -->
                <div class="flex items-center justify-center
                            w-14 h-14 sm:w-16 sm:h-16
                            rounded-2xl
                            bg-white
                            border-2 border-white/90
                            shadow-lg
                            group-hover:scale-105
                            transition duration-300">

                    <img src="/images/logo.svg"
                         class="w-10 h-10 sm:w-12 sm:h-12 object-contain drop-shadow-md"
                         alt="Logo">
                </div>

                <!-- TÍTULO -->
                <div class="flex flex-col leading-tight min-w-0">

                    <span class="text-base sm:text-lg font-bold
                                 text-white dark:text-sky-300
                                 truncate">
                        Huellas de Amor y Esperanza
                    </span>

                    <span class="text-[11px] sm:text-xs
                                 text-sky-100/80 dark:text-sky-400
                                 truncate">
                        Plataforma de adopción
                    </span>

                </div>

            </a>

            <!-- ZONA DERECHA (utilizamos auth y guest para diferenciar entre usuario logueado y no logueado)-->
            @auth
            <div class="flex items-center gap-2 sm:gap-3">

                <!-- TARJETA DE USUARIO -->
                <a href="{{ route('perfil') }}"
                   class="hidden md:flex items-center gap-2.5
                          bg-white dark:bg-gray-800
                          border border-sky-100 dark:border-gray-700
                          px-3 py-1.5
                          rounded-xl
                          shadow-sm
                          transition-all duration-200
                          hover:bg-sky-50 dark:hover:bg-gray-700
                          hover:border-sky-200 dark:hover:border-gray-600">

                    <!-- AVATAR -->
                    <div class="w-8 h-8 rounded-full
                                bg-sky-200 dark:bg-sky-800
                                flex items-center justify-center
                                text-sm
                                text-sky-700 dark:text-sky-200
                                font-semibold uppercase">

                        {{ strtoupper(auth()->user()->name[0]) ?? 'U' }}

                    </div>

                    <!-- INFO USUARIO -->
                    <div class="flex flex-col leading-tight">

                        <span class="text-sm font-semibold
                                     text-gray-800 dark:text-gray-100">

                            {{ auth()->user()->name }}
                        </span>

                    </div>

                </a>

                <!-- LOGOUT -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="flex items-center gap-2
                               px-3 py-2
                               rounded-lg
                               text-sm font-medium
                               text-white
                               bg-red-500
                               border border-red-600
                               hover:bg-red-600
                               hover:border-red-700
                               shadow-sm
                               focus:outline-none
                               focus:ring-2 focus:ring-red-300
                               transition-all duration-200">

                        <svg class="w-4 h-4"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24">

                            <path stroke="currentColor"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M20 12H8m12 0-4 4m4-4-4-4M9 4H7a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h2"/>
                        </svg>

                        <span class="hidden sm:inline">
                            Salir
                        </span>

                    </button>
                </form>

            </div>
            @endauth

            @guest
            <div class="flex items-center">

                <!-- LOGIN -->
                <a href="{{ route('login') }}"
                   class="flex items-center gap-2
                          px-3 py-2
                          rounded-lg
                          text-sm font-medium
                          text-white
                          bg-sky-600
                          border border-sky-700
                          hover:bg-sky-700
                          hover:border-sky-800
                          shadow-sm
                          focus:outline-none
                          focus:ring-2 focus:ring-sky-300
                          transition-all duration-200">

                    <svg class="w-4 h-4"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24">

                        <path stroke="currentColor"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2"/>
                    </svg>

                    <span class="hidden sm:inline">
                        Login
                    </span>

                </a>

            </div>
            @endguest

        </div>

    </div>

</header>