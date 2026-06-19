<x-app-layout>

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- Mensaje de error al eliminar la cuenta -->
    @if ($errors->userDeletion->any())
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4">
            <p class="text-sm text-red-600 font-medium">
                Ha ocurrido un error. Revisa los campos.
            </p>
        </div>
    @endif    

    <!-- CONTENEDOR PRINCIPAL -->
    <div class="bg-white dark:bg-gray-900
                rounded-3xl
                border border-sky-100 dark:border-gray-800
                shadow-xl shadow-sky-100/40 dark:shadow-black/40
                overflow-hidden">

        <!-- HEADER PERFIL -->
        <div class="relative bg-sky-500
                    dark:from-gray-900 dark:via-sky-900 dark:to-gray-900
                    px-8 py-10 text-white">

            <!-- efecto visual -->
            <div class="absolute inset-0 bg-white/5 backdrop-blur-[1px]"></div>

            <div class="relative flex flex-col lg:flex-row items-center gap-8">

                <!-- AVATAR -->
                <div class="w-28 h-28 rounded-full
                            bg-white/20 border border-white/30
                            backdrop-blur-md
                            flex items-center justify-center
                            shadow-lg">

                    <svg class="w-14 h-14 text-white"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.25 8.25 0 0115 0"/>
                    </svg>
                </div>

                <!-- INFO -->
                <div class="flex-1 text-center lg:text-left">

                    <h1 class="text-3xl font-bold">
                        {{ auth()->user()->name }} {{ auth()->user()->apellidos }}
                    </h1>

                    <p class="mt-2 text-white/90 text-sm md:text-base">
                        {{ auth()->user()->email }}
                    </p>

                    <p class="mt-3 text-sm text-white/90">
                        Usuario desde {{ auth()->user()->created_at->format('d/m/Y') }}
                    </p>

                </div>

                <!-- BOTONES -->
                <div class="flex flex-col gap-3 w-full sm:w-auto">

                    <button 
                        id="btnEditar"
                        class="px-5 py-3 rounded-xl
                              bg-white text-sky-700
                              font-semibold text-center
                              border border-white/40
                              shadow-md
                              hover:bg-sky-50
                              hover:shadow-lg
                              transition">

                        Editar perfil

                    </button>

                </div>

            </div>
        </div>

        <!-- CUERPO -->
        <div class="p-8 grid grid-cols-1 xl:grid-cols-3 gap-8">

            <!-- INFORMACIÓN PERSONAL -->
            <div class="xl:col-span-2">

                <div class="bg-sky-50/70 dark:bg-gray-800/60
                            rounded-2xl
                            border border-sky-100 dark:border-gray-700
                            shadow-md
                            p-6">

                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-sky-700 dark:text-sky-300">
                            Información personal
                        </h2>
                    </div>

                    <form method="POST" action="{{ route('actualizar_perfil') }}">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <!-- Nombre -->
                            <div>
                                <label class="block text-sm text-gray-500 dark:text-gray-400 mb-2">
                                    Nombre
                                </label>

                                <input
                                    type="text"
                                    id="txtName"
                                    name="name"
                                    value="{{ auth()->user()->name }}"
                                    disabled
                                    class="edit-field w-full rounded-xl
                                        border border-sky-100 dark:border-gray-700
                                        bg-white dark:bg-gray-900
                                        px-4 py-3
                                        text-gray-800 dark:text-white
                                        shadow-sm
                                        focus:outline-none
                                        focus:ring-2 focus:ring-sky-500
                                        disabled:opacity-50">
                                
                                @error('name', 'userUpdate')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror    
                            </div>

                            <!-- Apellidos -->
                            <div>
                                <label class="block text-sm text-gray-500 dark:text-gray-400 mb-2">
                                    Apellidos
                                </label>

                                <input
                                    type="text"
                                    id="txtApellidos"
                                    name="apellidos"
                                    value="{{ auth()->user()->apellidos }}"
                                    disabled
                                    class="edit-field w-full rounded-xl
                                        border border-sky-100 dark:border-gray-700
                                        bg-white dark:bg-gray-900
                                        px-4 py-3
                                        text-gray-800 dark:text-white
                                        shadow-sm
                                        focus:outline-none
                                        focus:ring-2 focus:ring-sky-500
                                        disabled:opacity-50">
                                
                                @error('apellidos', 'userUpdate')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror        
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm text-gray-500 dark:text-gray-400 mb-2">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    id="txtEmail"
                                    value="{{ auth()->user()->email }}"
                                    readonly
                                    class="edit-field w-full rounded-xl
                                        border border-sky-100 dark:border-gray-700
                                        bg-white dark:bg-gray-900
                                        px-4 py-3
                                        text-gray-800 dark:text-white
                                        shadow-sm
                                        focus:outline-none
                                        focus:ring-2 focus:ring-sky-500
                                        disabled:opacity-50">

                                @error('email', 'userUpdate')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror        
                            </div>

                            <!-- Teléfono -->
                            <div>
                                <label class="block text-sm text-gray-500 dark:text-gray-400 mb-2">
                                    Teléfono
                                </label>

                                <input
                                    type="number"
                                    name="telefono"
                                    id="nTelefono"
                                    value="{{ auth()->user()->telefono ?? '' }}"
                                    disabled
                                    class="edit-field w-full rounded-xl
                                        border border-sky-100 dark:border-gray-700
                                        bg-white dark:bg-gray-900
                                        px-4 py-3
                                        text-gray-800 dark:text-white
                                        shadow-sm
                                        focus:outline-none
                                        focus:ring-2 focus:ring-sky-500
                                        disabled:opacity-50">

                                @error('telefono', 'userUpdate')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror        
                            </div>

                            <!-- Fecha de nacimiento -->
                            <div>
                                <label class="block text-sm text-gray-500 dark:text-gray-400 mb-2">
                                    Fecha de nacimiento
                                </label>

                                <input
                                    type="date"
                                    name="fecha_nacimiento"
                                    id="txtFechaNacimiento"
                                    value="{{ auth()->user()->fecha_nacimiento ?? '' }}"
                                    disabled
                                    class="edit-field w-full rounded-xl
                                        border border-sky-100 dark:border-gray-700
                                        bg-white dark:bg-gray-900
                                        px-4 py-3
                                        text-gray-800 dark:text-white
                                        shadow-sm
                                        focus:outline-none
                                        focus:ring-2 focus:ring-sky-500
                                        disabled:opacity-50">

                                @error('fecha_nacimiento', 'userUpdate')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror        
                            </div>

                            <!-- Código postal -->
                            <div>
                                <label class="block text-sm text-gray-500 dark:text-gray-400 mb-2">
                                    Código postal
                                </label>

                                <input
                                    type="string"
                                    name="codigo_postal"
                                    id="txtCodigoPostal"
                                    value="{{ auth()->user()->codigo_postal ?? '' }}"
                                    disabled
                                    class="edit-field w-full rounded-xl
                                        border border-sky-100 dark:border-gray-700
                                        bg-white dark:bg-gray-900
                                        px-4 py-3
                                        text-gray-800 dark:text-white
                                        shadow-sm
                                        focus:outline-none
                                        focus:ring-2 focus:ring-sky-500
                                        disabled:opacity-50">

                                @error('codigo_postal', 'userUpdate')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror        
                            </div>

                        </div>

                        <div class="mt-6">
                            <button
                                type="submit"
                                id="btnGuardar"
                                disabled
                                class="w-full px-5 py-3 rounded-xl
                                    bg-sky-600
                                    text-white font-semibold
                                    hover:bg-sky-700
                                    transition
                                    disabled:opacity-50
                                    disabled:cursor-not-allowed">   

                                Guardar cambios

                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <!-- PANEL DE ACTIVIDAD -->
            <div>

                <div class="bg-sky-50/70 dark:bg-gray-800/60
                            rounded-2xl
                            border border-sky-100 dark:border-gray-700
                            shadow-md
                            p-6">

                    <h2 class="text-xl font-bold text-sky-700 dark:text-sky-300 mb-6">
                        Panel de actividad
                    </h2>

                    <div class="space-y-4">

                        <!-- Favoritos -->
                        <div class="flex justify-between items-center
                                    bg-white dark:bg-gray-900
                                    rounded-xl
                                    border border-sky-100 dark:border-gray-700
                                    p-4 shadow-sm">

                            <span class="text-gray-600 dark:text-gray-300">
                                Favoritos
                            </span>

                            <span class="font-bold text-sky-600 dark:text-sky-300">
                                {{ auth()->user()->favoritos()->count() }}
                            </span>

                        </div>

                        <!-- Estado -->
                        <div class="flex justify-between items-center
                                    bg-white dark:bg-gray-900
                                    rounded-xl
                                    border border-sky-100 dark:border-gray-700
                                    p-4 shadow-sm">

                            <span class="text-gray-600 dark:text-gray-300">
                                Estado
                            </span>

                            <span class="font-semibold text-green-600">
                                Activo
                            </span>

                        </div>

                        <!-- Último acceso -->
                        <div class="flex justify-between items-center
                                    bg-white dark:bg-gray-900
                                    rounded-xl
                                    border border-sky-100 dark:border-gray-700
                                    p-4 shadow-sm">

                            <span class="text-gray-600 dark:text-gray-300">
                                Último acceso
                            </span>

                            <span class="text-sm text-gray-500">
                                Ahora
                            </span>

                        </div>

                    </div>

                    <!-- BOTÓN ELIMINAR -->
                    <button type="button" id="btnEliminarCuenta"
                                class="w-full px-5 py-3 rounded-xl
                                       bg-red-500
                                       text-white font-semibold
                                       border border-red-600
                                       shadow-sm
                                       hover:bg-red-700
                                       hover:border-red-800
                                       hover:shadow-md
                                       transition">

                            Eliminar cuenta

                    </button>
 
                </div>

            </div>

        </div>
    </div>

</div>

<!-- CONTENEDOR OCULTO ELIMINAR CUENTA -->
<div id="divEliminarCuenta" hidden>

    <div class="fixed inset-0 z-50 flex items-center justify-center
                bg-black/50 backdrop-blur-sm px-4">

        <div class="w-full max-w-md">

            <div class="bg-white dark:bg-gray-900
                        rounded-3xl
                        border border-gray-200 dark:border-gray-700
                        shadow-2xl
                        overflow-hidden">

                <!-- HEADER -->
                <div class="px-7 py-6
                            bg-red-500
                            border-b border-red-400">

                    <div class="flex items-center gap-3">

                        <div>
                            <h2 class="text-xl font-bold text-white">
                                Eliminar cuenta
                            </h2>

                            <p class="text-sm text-red-100 mt-1">
                                Esta acción es permanente y no se puede deshacer
                            </p>
                        </div>

                    </div>

                </div>

                <!-- BODY -->
                <div class="p-7">

                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-6">
                        ¿Estás seguro de que deseas eliminar tu cuenta? Perderás tu información, favoritos y solicitudes.
                    </p>

                    <form method="POST"
                          action="{{ route('eliminar_perfil') }}"
                          class="space-y-5">

                        @csrf
                        @method('DELETE')

                        <!-- CONTRASEÑA -->
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
                                Contraseña
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="w-full rounded-xl
                                       border border-gray-200 dark:border-gray-700
                                       bg-white dark:bg-gray-800
                                       px-4 py-3
                                       text-gray-800 dark:text-white
                                       shadow-sm
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-red-500
                                       focus:border-red-500">

                            @error('password', 'userDeletion')
                                <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- CONFIRMAR CONTRASEÑA -->
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
                                Confirmar contraseña
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="w-full rounded-xl
                                       border border-gray-200 dark:border-gray-700
                                       bg-white dark:bg-gray-800
                                       px-4 py-3
                                       text-gray-800 dark:text-white
                                       shadow-sm
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-red-500
                                       focus:border-red-500">

                            @error('password_confirmation', 'userDeletion')
                                <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                            @enderror           
                        </div>

                        <!-- BOTONES -->
                        <div class="flex gap-3 pt-3">

                            <!-- CANCELAR -->
                            <button
                                type="button"
                                id="btnCancelarEliminar"
                                class="flex-1 px-5 py-3 rounded-xl
                                       border border-gray-200 dark:border-gray-600
                                       bg-gray-200 dark:bg-gray-800
                                       text-gray-700 dark:text-white
                                       font-medium
                                       hover:bg-gray-400
                                       hover:text-white
                                       dark:hover:bg-gray-700
                                       transition">

                                Cancelar

                            </button>

                            <!-- ELIMINAR -->
                            <button
                                type="submit"
                                class="flex-1 px-5 py-3 rounded-xl
                                       bg-red-600
                                       text-white
                                       font-semibold
                                       border border-red-700
                                       shadow-sm
                                       hover:bg-red-700
                                       hover:border-red-800
                                       hover:shadow-md
                                       transition">

                                Eliminar

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</x-app-layout>