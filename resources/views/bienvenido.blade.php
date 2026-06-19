<x-guest-layout>

<!-- HERO WRAPPER -->
<div class="max-w-screen-xl mx-auto px-4 mt-8">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">

        <!-- IZQUIERDA: TEXTO (CONTEXTO REAL) -->
        <div class="lg:col-span-1 flex flex-col justify-center">

            <h1 class="text-3xl font-bold text-sky-700 dark:text-sky-300 leading-tight">
                Encuentra un compañero para toda la vida 🐾
            </h1>

            <p class="mt-4 text-gray-600 dark:text-gray-300">
                Descubre animales en adopción y encuentra a tu nuevo mejor amigo. Cada uno de ellos tiene una historia única y solo necesita una oportunidad para comenzar un nuevo capítulo en un hogar lleno de amor.
            </p>

            <div class="mt-6 flex space-x-3">

                <a href="{{ route('animales') }}"
                   class="px-5 py-2 rounded-lg bg-sky-600 text-white font-medium
                          hover:bg-sky-700 shadow-md transition">
                    Ver animales
                </a>

            </div>

        </div>

        <!-- CENTRO + DERECHA: CAROUSEL -->
        <div class="lg:col-span-2">

            <div id="default-carousel"
                data-carousel="slide"
                class="relative w-full rounded-3xl overflow-hidden
                        border border-sky-100 dark:border-gray-800
                        bg-white dark:bg-gray-900
                        shadow-2xl shadow-sky-200/30 dark:shadow-black/60">

                <!-- IMÁGENES -->
                <div class="relative aspect-[16/9] overflow-hidden">

                    <!-- Slide 1 -->
                    <div class="duration-700 ease-in-out h-full"
                        data-carousel-item="active">
                        <img src="/images/pastor-aleman1.jpg"
                            class="w-full h-full object-cover"
                            alt="Pastor alemán">
                    </div>

                    <!-- Slide 2 -->
                    <div class="hidden duration-700 ease-in-out h-full"
                        data-carousel-item>
                        <img src="/images/perro3.jpg"
                            class="w-full h-full object-cover"
                            alt="Perro en adopción">
                    </div>

                    <!-- Slide 3 -->
                    <div class="hidden duration-700 ease-in-out h-full"
                        data-carousel-item>
                        <img src="/images/golden-retriever1.jpg"
                            class="w-full h-full object-cover"
                            alt="Golden retriever">
                    </div>

                </div>

                <!-- OVERLAY SUAVE -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent pointer-events-none"></div>

                <!-- INDICADORES -->
                <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-30 flex space-x-3">

                    <button type="button"
                            class="w-3 h-3 rounded-full bg-white/70 hover:bg-gray-900 transition"
                            aria-current="true"
                            aria-label="Slide 1"
                            data-carousel-slide-to="0">
                    </button>

                    <button type="button"
                            class="w-3 h-3 rounded-full bg-white/70 hover:bg-gray-900 transition"
                            aria-label="Slide 2"
                            data-carousel-slide-to="1">
                    </button>

                    <button type="button"
                            class="w-3 h-3 rounded-full bg-white/70 hover:bg-gray-900 transition"
                            aria-label="Slide 3"
                            data-carousel-slide-to="2">
                    </button>

                </div>

                <!-- BOTÓN PREV -->
                <button type="button"
                        class="absolute top-0 left-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                        data-carousel-prev>

                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50 transition">
                        <svg class="w-4 h-4 text-white"
                            fill="none"
                            viewBox="0 0 6 10">
                            <path stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 1 1 5l4 4"/>
                        </svg>
                    </span>

                </button>

                <!-- BOTÓN NEXT -->
                <button type="button"
                        class="absolute top-0 right-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                        data-carousel-next>

                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50 transition">
                        <svg class="w-4 h-4 text-white"
                            fill="none"
                            viewBox="0 0 6 10">
                            <path stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="m1 9 4-4-4-4"/>
                        </svg>
                    </span>

                </button>

            </div>

        </div>

    </div>

</div>

<!-- SECCIÓN INFERIOR (EXTRA PROFUNDIDAD VISUAL) -->
<div class="max-w-screen-xl mx-auto px-4 mt-10 mb-10">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <button
            type="button"
            data-modal-target="modal-sobre-nosotros"
            data-modal-toggle="modal-sobre-nosotros"
            class="w-full text-left bg-white dark:bg-gray-800
                border border-sky-100 dark:border-gray-700
                rounded-2xl p-5 shadow-md
                hover:shadow-lg hover:scale-[1.01] hover:bg-sky-100 hover:border-sky-900
                transition">

            <h3 class="font-semibold text-sky-700 dark:text-sky-300">
                Acerca de nosotros
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">
                Conoce nuestra historia y descubre la labor que realizamos cada día para rescatar animales. Detrás de cada adopción hay esfuerzo, dedicación y mucho amor por su bienestar.
            </p>

        </button>

        <button
            type="button"
            data-modal-target="modal-beneficios-adoptar"
            data-modal-toggle="modal-beneficios-adoptar"
            class="w-full text-left bg-white dark:bg-gray-800
                border border-sky-100 dark:border-gray-700
                rounded-2xl p-5 shadow-md
                hover:shadow-lg hover:scale-[1.01] hover:bg-sky-100 hover:border-sky-900
                transition">

            <h3 class="font-semibold text-sky-700 dark:text-sky-300">
                Beneficios de adoptar
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">
                Descubre los beneficios que conlleva adoptar y mejorar la vida de los animales más necesitados. Podrás ver la beneficioso que puede llegar a ser ayudar a los más necesitados.
            </p>

        </button>

        <button
            type="button"
            data-modal-target="modal-requisitos-adoptar"
            data-modal-toggle="modal-requisitos-adoptar"
            class="w-full text-left bg-white dark:bg-gray-800
                border border-sky-100 dark:border-gray-700
                rounded-2xl p-5 shadow-md
                hover:shadow-lg hover:scale-[1.01] hover:bg-sky-100 hover:border-sky-900
                transition">

            <h3 class="font-semibold text-sky-700 dark:text-sky-300">
                Requisitos para adoptar
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">
                Antes de dar este gran paso, es importante asegurarse de que se cumplen unas condiciones básicas que garanticen su bienestar y una convivencia adecuada.
            </p>

        </button>
        
    </div>

</div>


<!-- Modal de Requisitos para adoptar -->
<div id="modal-requisitos-adoptar"
     tabindex="-1"
     aria-hidden="true"
     class="hidden fixed inset-0 z-50 flex items-center justify-center
            w-full h-full bg-black/30 backdrop-blur-[2px]">

    <div class="relative w-full max-w-2xl p-4">

        <!-- Contenido -->
        <div class="bg-white dark:bg-gray-900
                    rounded-2xl
                    border border-gray-200 dark:border-gray-700
                    shadow-lg
                    overflow-hidden">

            <!-- Header -->
            <div class="flex items-center justify-between
                        px-6 py-4
                        bg-sky-600
                        border-b border-gray-200 dark:border-gray-700">

                <h3 class="text-lg font-semibold text-white dark:text-white">
                    Requisitos para adoptar
                </h3>

                <button type="button"
                        data-modal-hide="modal-requisitos-adoptar"
                        class="w-9 h-9 flex items-center justify-center
                               rounded-lg
                               text-white hover:bg-white hover:text-sky-600
                               dark:hover:bg-gray-800
                               transition">

                    <svg class="w-5 h-5"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>

                </button>

            </div>

            <!-- Body -->
            <div class="px-6 py-6 space-y-5 text-gray-700 dark:text-gray-300">

                <p class="leading-relaxed">
                    Adoptar es un acto de responsabilidad y compromiso que cambia vidas,
                    tanto la del animal como la tuya. Antes de dar este gran paso, es
                    importante asegurarse de que se cumplen unas condiciones básicas que
                    garanticen su bienestar y una convivencia adecuada.
                </p>

                <div>
                    <p class="font-medium mb-3">
                        Para poder adoptar, es necesario:
                    </p>

                    <ul class="space-y-2 pl-4 list-disc">
                        <li>Ser mayor de edad.</li>
                        <li>
                            Contar con una situación estable que permita asumir
                            el cuidado del animal a largo plazo.
                        </li>
                        <li>
                            Disponer de tiempo, espacio adecuado y recursos
                            económicos para cubrir sus necesidades básicas.
                        </li>
                    </ul>
                </div>

                <p class="leading-relaxed">
                    Además, en muchos casos se realiza una breve entrevista o
                    cuestionario previo para conocer el entorno en el que vivirá
                    el animal y asegurar la mejor adaptación posible.
                </p>

                <p class="leading-relaxed">
                    Adoptar no es solo llevar un animal a casa, es comprometerse
                    a ofrecerle una vida digna, segura y llena de cariño durante
                    toda su vida.
                </p>

            </div>

            <!-- Footer -->
            <div class="flex justify-end
                        px-6 py-4
                        border-t border-gray-200 dark:border-gray-700">

                <button type="button"
                        data-modal-hide="modal-requisitos-adoptar"
                        class="px-5 py-2.5
                               rounded-lg
                               bg-sky-600 text-white font-medium
                               hover:bg-sky-700
                               transition">

                    Cerrar

                </button>

            </div>

        </div>

    </div>
</div>


<!-- Modal de beneficios de adoptar -->
<div id="modal-beneficios-adoptar"
     tabindex="-1"
     aria-hidden="true"
     class="hidden fixed inset-0 z-50 flex items-center justify-center
            w-full h-full bg-black/30 backdrop-blur-[2px]">

    <div class="relative w-full max-w-2xl p-4">

        <!-- Contenido -->
        <div class="bg-white dark:bg-gray-900
                    rounded-2xl
                    border border-gray-200 dark:border-gray-700
                    shadow-lg
                    overflow-hidden">

            <!-- Header -->
            <div class="flex items-center justify-between
                        px-6 py-4
                        bg-sky-600
                        border-b border-gray-200 dark:border-gray-700">

                <h3 class="text-lg font-semibold text-white dark:text-white">
                    Beneficios de adoptar
                </h3>

                <button type="button"
                        data-modal-hide="modal-beneficios-adoptar"
                        class="w-9 h-9 flex items-center justify-center
                               rounded-lg
                               text-white hover:bg-white hover:text-sky-600
                               dark:hover:bg-gray-800
                               transition">

                    <svg class="w-5 h-5"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>

                </button>

            </div>

            <!-- Body -->
            <div class="px-6 py-6 space-y-5 text-gray-700 dark:text-gray-300">

                <p class="leading-relaxed">
                    Adoptar un animal no solo transforma su vida, también enriquece la tuya de muchas maneras. Brindarle una segunda oportunidad a un perro o gato significa ofrecerle un hogar seguro, cariño y la posibilidad de dejar atrás el abandono o el maltrato.
                </p>

                <p class="leading-relaxed">
                    Entre los principales beneficios de la adopción está la creación de un vínculo único y especial con un compañero fiel que aportará alegría, compañía y bienestar emocional. Además, al adoptar, contribuyes a reducir el abandono animal y ayudas a que los refugios y protectoras puedan seguir rescatando a más animales necesitados.
                </p>

                <p class="leading-relaxed">
                    Muchos animales en adopción ya cuentan con atención veterinaria básica, vacunación e incluso esterilización, lo que facilita su integración en el nuevo hogar. Adoptar también fomenta una sociedad más responsable, solidaria y comprometida con el bienestar animal. <b>Cada adopción salva una vida y abre la puerta a una historia llena de amor, gratitud y nuevas oportunidades.</b>
                </p>

            </div>

            <!-- Footer -->
            <div class="flex justify-end
                        px-6 py-4
                        border-t border-gray-200 dark:border-gray-700">

                <button type="button"
                        data-modal-hide="modal-beneficios-adoptar"
                        class="px-5 py-2.5
                               rounded-lg
                               bg-sky-600 text-white font-medium
                               hover:bg-sky-700
                               transition">

                    Cerrar

                </button>

            </div>

        </div>

    </div>
</div>

<!-- Modal sobre nosotros -->
<div id="modal-sobre-nosotros"
     tabindex="-1"
     aria-hidden="true"
     class="hidden fixed inset-0 z-50 flex items-center justify-center
            w-full h-full bg-black/30 backdrop-blur-[2px]">

    <div class="relative w-full max-w-2xl p-4">

        <!-- Contenido -->
        <div class="bg-white dark:bg-gray-900
                    rounded-2xl
                    border border-gray-200 dark:border-gray-700
                    shadow-lg
                    overflow-hidden">

            <!-- Header -->
            <div class="flex items-center justify-between
                        px-6 py-4
                        bg-sky-600
                        border-b border-gray-200 dark:border-gray-700">

                <h3 class="text-lg font-semibold text-white dark:text-white">
                    Acerca de nosotros
                </h3>

                <button type="button"
                        data-modal-hide="modal-sobre-nosotros"
                        class="w-9 h-9 flex items-center justify-center
                               rounded-lg
                               text-white hover:bg-white hover:text-sky-600
                               dark:hover:bg-gray-800
                               transition">

                    <svg class="w-5 h-5"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>

                </button>

            </div>

            <!-- Body -->
            <div class="px-6 py-6 space-y-5 text-gray-700 dark:text-gray-300">

                <p class="leading-relaxed">
                    En la <b>Protectora Huellas de Esperanza</b> dedicamos cada día a rescatar, cuidar y dar una segunda oportunidad a animales que han sufrido abandono, maltrato o se encuentran en situación de vulnerabilidad. Nuestro principal objetivo es ofrecerles un entorno seguro donde puedan recuperarse física y emocionalmente mientras esperan encontrar una familia definitiva.
                </p>

                <p class="leading-relaxed">
                    Trabajamos con perros y gatos de diferentes edades, tamaños y necesidades, brindándoles atención veterinaria, alimentación, rehabilitación y, sobre todo, mucho cariño. Cada animal que llega a nuestra protectora recibe un seguimiento personalizado para garantizar su bienestar y facilitar su adaptación a un nuevo hogar.
                </p>

                <p class="leading-relaxed">
                    Colaboramos con voluntarios, casas de acogida y personas comprometidas que comparten nuestra misión de construir un futuro mejor para ellos. <b>En Huellas de Esperanza creemos que cada vida importa y que detrás de cada adopción comienza una historia llena de amor, confianza y segundas oportunidades.</b>
                </p>

            </div>

            <!-- Footer -->
            <div class="flex justify-end
                        px-6 py-4
                        border-t border-gray-200 dark:border-gray-700">

                <button type="button"
                        data-modal-hide="modal-sobre-nosotros"
                        class="px-5 py-2.5
                               rounded-lg
                               bg-sky-600 text-white font-medium
                               hover:bg-sky-700
                               transition">

                    Cerrar

                </button>

            </div>

        </div>

    </div>
</div>

</x-guest-layout>