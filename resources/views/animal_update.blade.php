<x-app-layout>

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-sky-700 dark:text-sky-300">
            Editar animal
        </h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1">
            Modifica la información del animal
        </p>
    </div>

    <!-- CARD -->
    <div class="bg-white dark:bg-gray-900
                border border-sky-100 dark:border-gray-800
                rounded-3xl shadow-xl
                p-8">

        <form method="POST" action="{{ route('actualizar_animal', ['animal' => $animal->id]) }}">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- NOMBRE -->
                <div>
                    <label class="text-sm text-gray-500 dark:text-gray-400">
                        Nombre
                    </label>

                    <input type="text"
                           name="nombre"
                           value="{{ $animal->nombre }}"
                           class="w-full mt-2 rounded-xl border border-sky-100 dark:border-gray-700
                                  bg-white dark:bg-gray-800
                                  px-4 py-3 text-gray-800 dark:text-white
                                  focus:ring-2 focus:ring-sky-500">
                </div>

                <!-- ESPECIE -->
                <div>
                    <label class="text-sm text-gray-500 dark:text-gray-400">
                        Especie
                    </label>

                    <input type="text"
                           name="especie"
                           value="{{ $animal->especie }}"
                           class="w-full mt-2 rounded-xl border border-sky-100 dark:border-gray-700
                                  bg-white dark:bg-gray-800
                                  px-4 py-3 text-gray-800 dark:text-white
                                  focus:ring-2 focus:ring-sky-500">
                </div>

                <!-- RAZA -->
                <div>
                    <label class="text-sm text-gray-500 dark:text-gray-400">
                        Raza
                    </label>

                    <input type="text"
                           name="raza"
                           value="{{ $animal->raza }}"
                           class="w-full mt-2 rounded-xl border border-sky-100 dark:border-gray-700
                                  bg-white dark:bg-gray-800
                                  px-4 py-3 text-gray-800 dark:text-white
                                  focus:ring-2 focus:ring-sky-500">
                </div>

                <!-- FECHA DE NACIMIENTO -->
                <div>
                    <label class="text-sm text-gray-500 dark:text-gray-400">
                        Fecha de nacimiento
                    </label>

                    <input type="date"
                           name="edad"
                           value="{{ $animal->fecha_nacimiento }}"
                           class="w-full mt-2 rounded-xl border border-sky-100 dark:border-gray-700
                                  bg-white dark:bg-gray-800
                                  px-4 py-3 text-gray-800 dark:text-white
                                  focus:ring-2 focus:ring-sky-500">
                </div>

                <!-- DESCRIPCIÓN -->
                <div class="md:col-span-2">
                    <label class="text-sm text-gray-500 dark:text-gray-400">
                        Descripción
                    </label>

                    <textarea name="descripcion"
                              rows="5"
                              class="w-full mt-2 rounded-xl border border-sky-100 dark:border-gray-700
                                     bg-white dark:bg-gray-800
                                     px-4 py-3 text-gray-800 dark:text-white
                                     focus:ring-2 focus:ring-sky-500">{{ $animal->descripcion }}</textarea>
                </div>

                <!-- ESTADO -->
                <div>
                    <label class="text-sm text-gray-500 dark:text-gray-400">
                        Estado
                    </label>

                    <select name="estado"
                            class="w-full mt-2 rounded-xl border border-sky-100 dark:border-gray-700
                                   bg-white dark:bg-gray-800
                                   px-4 py-3 text-gray-800 dark:text-white
                                   focus:ring-2 focus:ring-sky-500">

                        <option value="disponible" {{ $animal->estado == 'disponible' ? 'selected' : '' }}>
                            Disponible
                        </option>

                        <option value="adoptado" {{ $animal->estado == 'adoptado' ? 'selected' : '' }}>
                            Adoptado
                        </option>

                    </select>
                </div>

            </div>

            <!-- BOTÓN -->
            <div class="mt-8">
                <button type="submit"
                        class="w-full md:w-auto px-6 py-3 rounded-xl
                               bg-sky-600 text-white font-semibold
                               hover:bg-sky-700 transition">

                    Guardar cambios

                </button>
            </div>

        </form>

    </div>

</div>

</x-app-layout>