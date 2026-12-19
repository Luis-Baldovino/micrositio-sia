<header class="absolute inset-x-0 bg-transparent top-0 z-30 font-satoshi">
    <nav class="mx-auto flex w-full max-w-[1600px] items-center justify-between px-4 py-2 sm:px-6 lg:px-8"
        aria-label="Navegación principal">

        <!-- Logo -->
        <a href="{{ route('inicio') }}#inicio"
            class="relative z-20 inline-flex items-center"
            aria-label="Música sin barreras - Ir al inicio">
            <img
                src="{{ asset('images/musica-sin-barreras-logo.png') }}"
                alt="Música sin barreras"
                class="h-14 w-auto lg:h-20">
        </a>

        <!-- Botón hamburguesa -->
        <button
            type="button"
            id="menu-toggle"
            aria-label="Abrir menú"
            aria-expanded="false"
            aria-controls="menu-movil"
            class="relative z-50 flex size-11 cursor-pointer flex-col items-center justify-center gap-1.5 rounded-md transition-colors hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#6040BE] lg:hidden">
            <span class="h-1 w-8 rounded-full bg-white transition-transform duration-300"></span>
            <span class="h-1 w-8 rounded-full bg-white transition-opacity duration-300"></span>
            <span class="h-1 w-8 rounded-full bg-white transition-transform duration-300"></span>
        </button>

        <!-- Overlay móvil -->
        <button
            type="button"
            id="menu-overlay"
            aria-label="Cerrar menú"
            class="fixed inset-0 z-30 hidden cursor-pointer bg-black/40 lg:hidden"></button>

        <!-- Sidebar móvil -->
        <div
            id="menu-movil"
            inert
            class="fixed inset-y-0 right-0 z-40 w-72 max-w-[85vw] translate-x-full overflow-y-auto bg-[#F6F4EB] px-6 pt-24 pb-8 shadow-xl transition-transform duration-300 lg:hidden">
            <ul class="flex flex-col gap-2 text-sm font-semibold text-[#24271F]">

                <li>
                    <a href="#inicio"
                        class="block rounded-lg px-4 py-3 transition-colors hover:bg-[#6040BE]/10 focus-visible:outline-2 focus-visible:outline-[#6040BE]">
                        INICIO
                    </a>
                </li>

                <li>
                    <a href="#sobre-proyecto"
                        class="block rounded-lg px-4 py-3 transition-colors hover:bg-[#6040BE]/10 focus-visible:outline-2 focus-visible:outline-[#6040BE]">
                        SOBRE EL PROYECTO
                    </a>
                </li>

                <li>
                    <a href="#creaciones"
                        class="block rounded-lg px-4 py-3 transition-colors hover:bg-[#6040BE]/10 focus-visible:outline-2 focus-visible:outline-[#6040BE]">
                        CREACIONES
                    </a>
                </li>

                <li class="mt-4">
                    <a href="#contacto"
                        class="flex min-h-11 items-center justify-center rounded-full bg-[#24271F] px-6 text-white transition-colors hover:bg-[#6040BE] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#6040BE]">
                        CONTÁCTO
                    </a>
                </li>

            </ul>
        </div>

        <!-- Navegación escritorio -->
        <div class="hidden flex-1 items-center justify-center lg:flex">

            <ul class="flex items-center gap-14 text-sm font-semibold text-white">

                <li>
                    <a href="#inicio" class="nav-link">
                        INICIO
                    </a>
                </li>

                <li>
                    <a href="#sobre-proyecto" class="nav-link">
                        SOBRE EL PROYECTO
                    </a>
                </li>

                <li>
                    <a href="#creaciones" class="nav-link">
                        CREACIONES
                    </a>
                </li>

            </ul>

        </div>

        <a
            href="#contacto"
            class="hidden border border-white px-6 py-3 text-sm font-semibold text-white transition-colors duration-400 hover:bg-white hover:text-[#24271F] lg:inline-flex">
            INGRESAR
        </a>

    </nav>
</header>