<section
    id="sobre-proyecto"
    class="bg-[#F9F7FA] px-4 py-20 font-satoshi text-[#24271F] sm:px-6 lg:px-8 lg:py-28">
    <div class="mx-auto w-full max-w-[1600px]">

        <!-- Introducción -->
        <div class="mx-auto max-w-4xl text-center">

            <h2 class="mt-4 font-clash text-4xl font-bold sm:text-5xl">
                SOBRE EL PROYECTO
            </h2>

            <p class="mt-8 text-base leading-8 text-[#454840] sm:text-lg">
                <strong class="font-semibold text-[#24271F]">
                    Música sin Barreras
                </strong>
                es un proyecto de música comunitaria dirigido a personas
                privadas de la libertad (PPL) en la cárcel La Vega de
                Sincelejo. Su propósito es contribuir al bienestar emocional
                y social de los participantes mediante espacios de diálogo,
                expresión y creación musical.
            </p>

            <p class="mt-5 text-base leading-8 text-[#454840] sm:text-lg">
                A través de la música, el proyecto busca generar oportunidades
                de encuentro y participación, reconociendo la expresión artística
                como una forma de compartir experiencias, explorar emociones
                y fortalecer los vínculos humanos. En este espacio, escuchar,
                crear y expresarse se convierten en herramientas para construir
                experiencias colectivas.
            </p>

            <!-- Traducción al inglés -->
            <div class="mx-auto mt-8 max-w-3xl border-l-4 border-[#6040BE] pl-5 text-left">

                <p class="text-sm italic leading-7 text-[#60635B] sm:text-base">
                    <strong>Music without Bars</strong> is a community music
                    project for people deprived of their liberty at La Vega
                    prison in Sincelejo. It seeks to contribute to participants'
                    emotional and social well-being through opportunities for
                    dialogue, expression, and musical creation.
                </p>

                <p class="mt-4 text-sm italic leading-7 text-[#60635B] sm:text-base">
                    Through music, the project aims to create opportunities
                    for connection and participation, recognizing artistic
                    expression as a way to share experiences, explore emotions,
                    and strengthen human bonds.
                </p>

            </div>

        </div>

        <!-- Tres fotografías -->
        <div class="mt-16 grid grid-cols-1 gap-5 md:grid-cols-3 lg:gap-7">

            <!-- Diálogo -->
            <article class="group relative isolate aspect-4/5 overflow-hidden rounded-xl sm:aspect-4/3 md:aspect-3/4">

                <img
                    src="{{ asset('images/dialogo.jpg') }}"
                    alt="Participantes compartiendo experiencias durante una actividad de diálogo"
                    class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    loading="lazy">

                <div
                    class="absolute inset-0 bg-linear-to-t from-black/85 via-black/40 to-transparent transition-opacity duration-500 md:opacity-0 md:group-hover:opacity-100 md:group-focus-within:opacity-100"></div>

                <div
                    class="absolute inset-x-0 bottom-0 z-10 p-6 text-white transition-all duration-500 md:translate-y-4 md:opacity-0 md:group-hover:translate-y-0 md:group-hover:opacity-100 md:group-focus-within:translate-y-0 md:group-focus-within:opacity-100 lg:p-8">

                    <h3 class="mt-2 font-clash text-3xl font-semibold">
                        Diálogo
                    </h3>

                    <p class="mt-3 max-w-sm text-sm leading-6 text-white/90">
                        Escucha de las experiencias vitales de los participantes.
                    </p>
                </div>

            </article>

            <!-- Expresión -->
            <article class="group relative isolate aspect-4/5 overflow-hidden rounded-xl sm:aspect-4/3 md:aspect-3/4">

                <img
                    src="{{ asset('images/expresion.jpg') }}"
                    alt="Participantes realizando actividades de expresión sonoro-corporal"
                    class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    loading="lazy">

                <div
                    class="absolute inset-0 bg-linear-to-t from-black/85 via-black/40 to-transparent transition-opacity duration-500 md:opacity-0 md:group-hover:opacity-100 md:group-focus-within:opacity-100"></div>

                <div
                    class="absolute inset-x-0 bottom-0 z-10 p-6 text-white transition-all duration-500 md:translate-y-4 md:opacity-0 md:group-hover:translate-y-0 md:group-hover:opacity-100 md:group-focus-within:translate-y-0 md:group-focus-within:opacity-100 lg:p-8">

                    <h3 class="mt-2 font-clash text-3xl font-semibold">
                        Expresión
                    </h3>

                    <p class="mt-3 max-w-sm text-sm leading-6 text-white/90">
                        Exploración sonoro-corporal respecto a lo dialogado.
                    </p>
                </div>

            </article>

            <!-- Creación -->
            <article class="group relative isolate aspect-4/5 overflow-hidden rounded-xl sm:aspect-4/3 md:aspect-3/4">

                <img
                    src="{{ asset('images/creacion.jpg') }}"
                    alt="Participantes desarrollando una actividad colectiva de creación"
                    class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    loading="lazy">

                <div
                    class="absolute inset-0 bg-linear-to-t from-black/85 via-black/40 to-transparent transition-opacity duration-500 md:opacity-0 md:group-hover:opacity-100 md:group-focus-within:opacity-100"></div>

                <div
                    class="absolute inset-x-0 bottom-0 z-10 p-6 text-white transition-all duration-500 md:translate-y-4 md:opacity-0 md:group-hover:translate-y-0 md:group-hover:opacity-100 md:group-focus-within:translate-y-0 md:group-focus-within:opacity-100 lg:p-8">

                    <h3 class="mt-2 font-clash text-3xl font-semibold">
                        Creación
                    </h3>

                    <p class="mt-3 max-w-sm text-sm leading-6 text-white/90">
                        Generación de canciones con base en lo conversado y explorado.
                    </p>
                </div>

            </article>

        </div>

        <!-- Equipo del proyecto -->
        <div class="mt-24 grid grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-16">

            <div class="overflow-hidden rounded-xl">
                <img
                    src="{{ asset('images/equipo-proyecto.jpg') }}"
                    alt="Equipo de docentes y estudiantes que participa en Música sin Barreras"
                    class="aspect-4/3 w-full object-cover"
                    loading="lazy">
            </div>

            <div>
                <span class="text-xs font-semibold uppercase tracking-widest text-[#6040BE]">
                    El equipo
                </span>

                <h3 class="mt-4 font-clash text-3xl font-semibold sm:text-4xl">
                    Personas que hacen posible el proyecto
                </h3>

                <p class="mt-6 text-base leading-8 text-[#454840]">
                    Un equipo conformado por docentes y estudiantes de
                    Trabajo Social de la Corporación Universitaria del Caribe
                    CECAR, apoyado por dos profesionales en música, desarrolla
                    este proceso con la financiación de la Fundación Agrigento
                    y CECAR.
                </p>

                <p class="mt-5 border-l-4 border-[#6040BE] pl-5 text-sm italic leading-7 text-[#60635B] sm:text-base">
                    A team composed of lecturers and students in Social Work
                    at the University of the Caribbean (CECAR), supported
                    by two professional musicians, undertook this process
                    with financial support from the Agrigento Foundation and CECAR.
                </p>
            </div>

        </div>

        <!-- Voces sin Barreras -->
        <div class="mt-24 grid grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-16">

            <div class="order-2 lg:order-1">
                <span class="text-xs font-semibold uppercase tracking-widest text-[#6040BE]">
                    Voces sin Barreras
                </span>

                <h3 class="mt-4 font-clash text-3xl font-semibold sm:text-4xl">
                    De las experiencias a la música
                </h3>

                <p class="mt-6 text-base leading-8 text-[#454840]">
                    Los participantes del proyecto se denominaron a sí mismos
                    "Voces Sin Barreras". Se realizaron cuatro creaciones
                    por parte de los participantes y posteriormente fueron
                    grabadas con un estudio portátil dentro de la prisión.
                </p>

                <p class="mt-5 border-l-4 border-[#6040BE] pl-5 text-sm italic leading-7 text-[#60635B] sm:text-base">
                    The participants in the project called themselves
                    "Voices Without Bars". Four compositions were created
                    by the participants and these were later recorded in
                    a mobile studio within the prison.
                </p>
            </div>

            <div class="order-1 overflow-hidden rounded-xl lg:order-2">
                <img
                    src="{{ asset('images/voces-sin-barreras.jpg') }}"
                    alt="Fotografía grupal de los participantes del proyecto Voces sin Barreras"
                    class="aspect-4/3 w-full object-cover"
                    loading="lazy">
            </div>

        </div>

    </div>
</section>