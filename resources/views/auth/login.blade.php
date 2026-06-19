<x-guest-layout>

<section class="min-h-screen flex items-center justify-center
                bg-gradient-to-b from-sky-50 via-white to-sky-50
                dark:from-gray-900 dark:via-gray-900 dark:to-gray-950
                px-4 sm:px-6 py-10">

    <div class="w-full max-w-md">

        <div class="flex flex-col items-center mb-8">

            <div class="w-16 h-16 rounded-2xl
                        bg-sky-100 dark:bg-sky-900/40
                        flex items-center justify-center
                        shadow-sm">
                <span class="text-3xl">🐾</span>
            </div>

            <h1 class="mt-4 text-2xl font-bold text-sky-700 dark:text-sky-300">
                    Accede a tu cuenta
            </h1>

        </div>

        <!-- DIV CON FORMULARIO DE LOG IN -->
        <div class="bg-sky-100 dark:bg-gray-800
                    border border-sky-100 dark:border-gray-700
                    rounded-2xl
                    shadow-xl shadow-sky-100/40 dark:shadow-black/50
                    p-6 sm:p-8">

            <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-6">
                Iniciar sesión
            </h2>

            <form method="POST"
                  action="{{ route('login') }}"
                  class="space-y-5">
                @csrf

                <!-- EMAIL -->
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="w-full px-4 py-3 rounded-xl
                               bg-white dark:bg-gray-700
                               border border-gray-200 dark:border-gray-600
                               text-gray-900 dark:text-white
                               focus:border-sky-400
                               focus:ring-2 focus:ring-sky-200
                               outline-none transition"
                    >

                    @error('email')
                        <p class="text-sm text-red-500 mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                        Contraseña
                    </label>

                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="w-full px-4 py-3 pr-12 rounded-xl
                                bg-white dark:bg-gray-700
                                border border-gray-200 dark:border-gray-600
                                text-gray-900 dark:text-white
                                focus:border-sky-400
                                focus:ring-2 focus:ring-sky-200
                                outline-none transition"
                        >

                        <!-- BOTÓN ICONO MOSTRAR/OCULTAR -->
                        <button
                            id="btnMostrarOcultarPassword"
                            type="button"
                            class="absolute inset-y-0 right-3 flex items-center justify-center
                                text-gray-500 hover:text-sky-500 transition"
                        >
                            <!-- SVG MOSTRAR/OCULTAR -->
                            <svg
                                id="iconoMostrar"
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 hidden"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5
                                    c4.477 0 8.268 2.943 9.542 7
                                    -1.274 4.057-5.065 7-9.542 7
                                    -4.477 0-8.268-2.943-9.542-7Z"
                                />
                                <circle
                                    cx="12"
                                    cy="12"
                                    r="3"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>

                            <svg
                                id="iconoOcultar"
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4 20L20 4"
                                />
                            </svg>

                        </button>
                    </div>

                    @error('password')
                        <p class="text-sm text-red-500 mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- OPTIONS -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                    <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded
                                   border-gray-300
                                   text-sky-600
                                   focus:ring-sky-300"
                        >
                        <span>Recordarme</span>
                    </label>

                </div>

                <!-- BUTTON -->
                <button
                    type="submit"
                    class="w-full flex items-center justify-center
                           px-4 py-3 rounded-xl
                           bg-sky-600 hover:bg-sky-700
                           text-white font-semibold
                           shadow-md hover:shadow-lg
                           transition"
                >
                    Iniciar sesión
                </button>

                <!-- REGISTER -->
                <p class="text-sm text-center text-gray-500 dark:text-gray-400 pt-2">
                    ¿No tienes cuenta?

                    <a
                        href="{{ route('register') }}"
                        class="text-sky-600 hover:underline font-medium"
                    >
                        Regístrate
                    </a>
                </p>

            </form>

        </div>

    </div>

</section>

</x-guest-layout>