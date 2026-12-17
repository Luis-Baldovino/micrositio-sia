<header class="bg-[#008D36]">

    <nav class="mx-auto flex w-full max-w-7xl items-center justify-between p-4">

        <a href="{{route('inicio')}}">
            <img
                src="{{ asset('images/logocontra.png') }}"
                alt="Logo de la Contraloría General del Departamento de Sucre"
                class="h-11 w-auto md:h-13">
        </a>

        <!--Menú hamburguesa-->

        <button
            type="button"
            id="menu-toggle"
            aria-label="Abrir menú"
            aria-expanded="false"
            aria-controls="menu-movil"
            class="relative z-50 flex size-11 flex-col items-center justify-center gap-1.5 rounded-md cursor-pointer md:hidden">
            <span class="h-1 w-8 rounded-full bg-white transition-transform duration-300"></span>
            <span class="h-1 w-8 rounded-full bg-white transition-opacity duration-300"></span>
            <span class="h-1 w-8 rounded-full bg-white transition-transform duration-300"></span>
        </button>

        <!-- Overlay -->

        <button
            type="button"
            id="menu-overlay"
            aria-label="Cerrar menú"
            class="fixed inset-0 z-30 hidden bg-black/40 md:hidden"></button>

        <!--Sidebar-->

        <div
            id="menu-movil"
            class="fixed inset-y-0 right-0 z-40 w-64 translate-x-full overflow-y-auto bg-gray-200 px-6 pt-20 pb-6 transition-transform duration-300 md:hidden"
            inert>
            <ul class="flex flex-col gap-6">
                <li>
                    <a href="#">Sobre el proyecto</a>
                </li>
                <li>
                    <a href="#">Recursos</a>
                </li>
                <li>
                    <a href="#">Sección 3</a>
                </li>
            </ul>
        </div>

        <!--Secciones desktop-->

        <ul class="hidden md:flex items-center justify-center gap-12 text-white">
            <li>
                <a href="#">Sobre el proyecto</a>
            </li>
            <li>
                <a href="#">Recursos</a>
            </li>
            <li>
                <a href="#">Sección 3</a>
            </li>
        </ul>

    </nav>

</header>