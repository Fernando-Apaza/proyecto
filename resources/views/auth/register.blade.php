<x-guest-layout>

<section class="min-h-screen flex items-center justify-center
                bg-gradient-to-b from-sky-50 via-white to-sky-50
                dark:from-gray-900 dark:via-gray-900 dark:to-gray-950
                px-4 sm:px-6 py-10">

    <div class="w-full max-w-2xl">

        <!-- CARD -->
        <div class="bg-sky-100 dark:bg-gray-800
                    border border-sky-100 dark:border-gray-700
                    rounded-2xl shadow-2xl shadow-sky-100/30 dark:shadow-black/60
                    p-6 sm:p-8">

            <!-- HEADER -->
            <div class="mb-8 text-center">

                <div class="w-14 h-14 mx-auto rounded-xl
                            bg-white/70 dark:bg-gray-700
                            flex items-center justify-center shadow-sm">
                    <span class="text-2xl">🐾</span>
                </div>

                <h2 class="mt-4 text-2xl font-bold text-sky-700 dark:text-sky-300">
                    Registro
                </h2>

                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    Completa tus datos para registrarte en la plataforma
                </p>

            </div>

            <!-- FORM -->
            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <!-- GRID PRINCIPAL -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- NOMBRE -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
                            Nombre
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="w-full px-4 py-3 rounded-xl
                                   bg-white dark:bg-gray-700
                                   border border-gray-200 dark:border-gray-600
                                   text-gray-900 dark:text-white
                                   focus:border-sky-400 focus:ring-2 focus:ring-sky-200
                                   outline-none transition">

                        @error('name')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- APELLIDOS -->
                    <div>
                        <label for="apellidos" class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
                            Apellidos
                        </label>

                        <input
                            type="text"
                            id="apellidos"
                            name="apellidos"
                            value="{{ old('apellidos') }}"
                            class="w-full px-4 py-3 rounded-xl
                                   bg-white dark:bg-gray-700
                                   border border-gray-200 dark:border-gray-600
                                   text-gray-900 dark:text-white
                                   focus:border-sky-400 focus:ring-2 focus:ring-sky-200
                                   outline-none transition">

                        @error('apellidos')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- EMAIL -->
                    <div class="md:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="w-full px-4 py-3 rounded-xl
                                   bg-white dark:bg-gray-700
                                   border border-gray-200 dark:border-gray-600
                                   text-gray-900 dark:text-white
                                   focus:border-sky-400 focus:ring-2 focus:ring-sky-200
                                   outline-none transition">

                        @error('email')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- TELÉFONO -->
                    <div>
                        <label for="telefono" class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
                            Teléfono
                        </label>

                        <input
                            type="text"
                            id="telefono"
                            name="telefono"
                            value="{{ old('telefono') }}"
                            class="w-full px-4 py-3 rounded-xl
                                   bg-white dark:bg-gray-700
                                   border border-gray-200 dark:border-gray-600
                                   text-gray-900 dark:text-white
                                   focus:border-sky-400 focus:ring-2 focus:ring-sky-200
                                   outline-none transition">

                        @error('telefono')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- FECHA NACIMIENTO -->
                    <div>
                        <label for="fecha_nacimiento" class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
                            Fecha de nacimiento
                        </label>

                        <input
                            type="date"
                            id="fecha_nacimiento"
                            name="fecha_nacimiento"
                            value="{{ old('fecha_nacimiento') }}"
                            class="w-full px-4 py-3 rounded-xl
                                   bg-white dark:bg-gray-700
                                   border border-gray-200 dark:border-gray-600
                                   text-gray-900 dark:text-white
                                   focus:border-sky-400 focus:ring-2 focus:ring-sky-200
                                   outline-none transition">

                        @error('fecha_nacimiento')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- CÓDIGO POSTAL -->
                    <div class="md:col-span-2">
                        <label for="codigo_postal" class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
                            Código postal
                        </label>

                        <input
                            type="number"
                            id="codigo_postal"
                            name="codigo_postal"
                            value="{{ old('codigo_postal') }}"
                            class="w-full px-4 py-3 rounded-xl
                                   bg-white dark:bg-gray-700
                                   border border-gray-200 dark:border-gray-600
                                   text-gray-900 dark:text-white
                                   focus:border-sky-400 focus:ring-2 focus:ring-sky-200
                                   outline-none transition">

                        @error('codigo_postal')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
                            Contraseña
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="w-full px-4 py-3 rounded-xl
                                   bg-white dark:bg-gray-700
                                   border border-gray-200 dark:border-gray-600
                                   text-gray-900 dark:text-white
                                   focus:border-sky-400 focus:ring-2 focus:ring-sky-200
                                   outline-none transition">

                        @error('password')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
                            Confirmar contraseña
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="w-full px-4 py-3 rounded-xl
                                   bg-white dark:bg-gray-700
                                   border border-gray-200 dark:border-gray-600
                                   text-gray-900 dark:text-white
                                   focus:border-sky-400 focus:ring-2 focus:ring-sky-200
                                   outline-none transition">
                    </div>

                </div>

                <!-- BOTÓN -->
                <button
                    type="submit"
                    class="w-full flex items-center justify-center
                           px-4 py-3 rounded-xl
                           bg-sky-600 hover:bg-sky-700
                           text-white font-semibold
                           shadow-md hover:shadow-lg
                           transition">

                    Crear cuenta

                </button>

                <!-- LOGIN -->
                <p class="text-sm text-center text-gray-500 dark:text-gray-400">
                    ¿Ya tienes cuenta?

                    <a href="{{ route('login') }}"
                       class="text-sky-600 hover:underline font-medium">
                        Inicia sesión
                    </a>
                </p>

            </form>

        </div>

    </div>

</section>

</x-guest-layout>