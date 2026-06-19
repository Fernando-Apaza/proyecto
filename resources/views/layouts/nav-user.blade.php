<nav class="fixed top-20 left-0 w-full z-40
            bg-sky-50 dark:bg-gray-900
            border-b border-sky-100 dark:border-gray-800
            shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- CONTENEDOR NAV -->
        <div class="flex items-center justify-between py-3 relative">

            <div class="flex-1 flex justify-start md:hidden">

                <!-- BOTÓN HAMBURGUESA -->
                <button id="btnMenu"
                    class="md:hidden p-2 rounded-xl bg-white dark:bg-gray-800 border border-sky-100 dark:border-gray-700 shadow-sm">

                    <svg class="w-6 h-6 text-sky-700 dark:text-sky-300"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                </button>

                <!-- MENÚ -->
                <div id="menuDropdown"
                    class="hidden absolute top-full left-0 mt-2 w-56
                        bg-white dark:bg-gray-900
                        border border-sky-100 dark:border-gray-700
                        rounded-2xl
                        shadow-xl
                        overflow-hidden
                        z-50"> 
                        
                    <a href="{{ route('animales') }}"
                        class="block px-4 py-3 text-sm
                            text-gray-700 dark:text-gray-200
                            hover:bg-sky-50 dark:hover:bg-gray-800
                            transition">
                        Animales
                    </a>

                    <a href="{{ route('favoritos') }}"
                        class="block px-4 py-3 text-sm
                            text-gray-700 dark:text-gray-200
                            hover:bg-sky-50 dark:hover:bg-gray-800
                            transition">
                        Favoritos
                    </a>

                    <a href="{{ route('lista_solicitudes') }}"
                            class="block px-4 py-3 text-sm
                                    text-gray-700 dark:text-gray-200
                                    hover:bg-sky-50 dark:hover:bg-gray-800
                                    transition">
                        Solicitudes
                    </a>

                    <a href="{{ route('perfil') }}"
                        class="block px-4 py-3 text-sm
                            text-gray-700 dark:text-gray-200
                            hover:bg-sky-50 dark:hover:bg-gray-800
                            transition">
                        Perfil
                    </a>

                </div>

            </div>

            <!-- MENÚ NORMAL -->
            <div class="flex-1 flex justify-center">
                <ul id="menu"
                    class="hidden md:flex flex-col md:flex-row items-center gap-2
                        bg-white/90 dark:bg-gray-800/90
                        backdrop-blur-md
                        border border-sky-100 dark:border-gray-700
                        rounded-2xl
                        shadow-md
                        p-2">

                    <!-- ANIMALES -->
                    <li>
                        <a href="{{ route('animales') }}"
                        class="flex items-center gap-2
                                px-4 py-2.5
                                rounded-xl
                                text-sm font-medium
                                text-gray-700 dark:text-gray-200
                                hover:bg-sky-100 dark:hover:bg-gray-700
                                hover:text-sky-700 dark:hover:text-sky-300
                                transition-all duration-200">

                            <svg class="w-5 h-5 shrink-0"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M4.13982 11.889c-1.40388 1.4039-1.40388 3.5869 0 4.9907.52114.5212 1.22247.8909 1.9657 1.0148.12387.7432.49363 1.4446 1.01476 1.9657 1.40388 1.4039 3.58692 1.4039 4.99072 0 1.1572-1.1571 1.3605-2.8435.6102-4.1867l2.9523-2.9523c1.3432.7503 3.0296.5469 4.1867-.6102 1.4039-1.4039 1.4039-3.58687 0-4.99075-.5211-.52113-1.2224-.89089-1.9657-1.01476-.1238-.74323-.4936-1.44456-1.0147-1.9657-1.4039-1.40388-3.5869-1.40388-4.9908 0-1.1571 1.15712-1.3605 2.84353-.6102 4.18672L8.32654 11.2788c-1.34319-.7503-3.0296-.5469-4.18672.6102Z"/>
                            </svg>

                            <span>Animales</span>
                        </a>
                    </li>

                    <!-- FAVORITOS -->
                    <li>
                        <a href="{{ route('favoritos') }}"
                        class="flex items-center gap-2
                                px-4 py-2.5
                                rounded-xl
                                text-sm font-medium
                                text-gray-700 dark:text-gray-200
                                hover:bg-sky-100 dark:hover:bg-gray-700
                                hover:text-sky-700 dark:hover:text-sky-300
                                transition-all duration-200">

                            <svg class="w-5 h-5 shrink-0"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor"
                                viewBox="0 0 24 24">
                                <path d="m12.75 20.66 6.184-7.098c2.677-2.884 2.559-6.506.754-8.705-.898-1.095-2.206-1.816-3.72-1.855-1.293-.034-2.652.43-3.963 1.442-1.315-1.012-2.678-1.476-3.973-1.442-1.515.04-2.825.76-3.724 1.855-1.806 2.201-1.915 5.823.772 8.706l6.183 7.097c.19.216.46.34.743.34a.985.985 0 0 0 .743-.34Z"/>
                            </svg>

                            <span>Favoritos</span>
                        </a>
                    </li>

                    <!-- SOLICITUDES -->
                    <li>
                        <a href="{{ route('lista_solicitudes') }}"
                        class="flex items-center gap-2
                                px-4 py-2.5
                                rounded-xl
                                text-sm font-medium
                                text-gray-700 dark:text-gray-200
                                hover:bg-sky-100 dark:hover:bg-gray-700
                                hover:text-sky-700 dark:hover:text-sky-300
                                transition-all duration-200">

                            <svg class="w-6 h-6 shrink-0"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor"
                                viewBox="0 0 24 24">
                                <path fill-rule="evenodd"
                                    d="M4 3a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h1v2a1 1 0 0 0 1.707.707L9.414 13H15a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H4Z"
                                    clip-rule="evenodd"/>
                            </svg>

                            <span>Solicitudes</span>
                        </a>
                    </li>

                    <!-- PERFIL -->
                    <li>
                        <a href="{{ route('perfil') }}"
                        class="flex items-center gap-2
                                px-4 py-2.5
                                rounded-xl
                                text-sm font-medium
                                text-gray-700 dark:text-gray-200
                                hover:bg-sky-100 dark:hover:bg-gray-700
                                hover:text-sky-700 dark:hover:text-sky-300
                                transition-all duration-200">

                            <svg class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"> 
                                <path fill-rule="evenodd" d="M12 20a7.966 7.966 0 0 1-5.002-1.756l.002.001v-.683c0-1.794 1.492-3.25 3.333-3.25h3.334c1.84 0 3.333 1.456 3.333 3.25v.683A7.966 7.966 0 0 1 12 20ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10c0 5.5-4.44 9.963-9.932 10h-.138C6.438 21.962 2 17.5 2 12Zm10-5c-1.84 0-3.333 1.455-3.333 3.25S10.159 13.5 12 13.5c1.84 0 3.333-1.455 3.333-3.25S13.841 7 12 7Z" clip-rule="evenodd"/>
                            </svg>

                            <span>Perfil</span>
                        </a>
                    </li>

                </ul>
            </div>

        </div>

    </div>


</nav>