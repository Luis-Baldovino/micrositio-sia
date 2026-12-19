<footer class="bg-[#24271F] font-satoshi text-white">

    <div class="mx-auto w-full max-w-[1600px] px-4 pt-16 pb-6 sm:px-6 lg:px-8">

        <!-- Contenido principal -->
        <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-3 lg:gap-16">

            <!-- Identidad del proyecto -->
            <div class="max-w-sm">

                <h2 class="font-clash text-2xl font-semibold tracking-tight">
                    MÚSICA SIN BARRERAS
                </h2>

                <!-- Detalle decorativo -->
                <div class="mt-4 flex items-center gap-1.5" aria-hidden="true">
                    <span class="h-1 w-10 rounded-full bg-[#6040BE]"></span>
                    <span class="h-1 w-4 rounded-full bg-[#DDF0A0]"></span>
                </div>

                <p class="mt-6 text-sm leading-7 text-[#D2D6C8]">
                    Un proyecto de música comunitaria que promueve
                    espacios de diálogo, expresión y creación
                    para contribuir al bienestar emocional y social.
                </p>

            </div>

            <!-- Navegación -->
            <nav aria-label="Navegación del pie de página">

                <h3 class="text-sm font-bold uppercase tracking-wide">
                    Explora
                </h3>

                <ul class="mt-6 space-y-3 text-sm text-[#D2D6C8]">

                    <li>
                        <a
                            href="#inicio"
                            class="transition-colors duration-200 hover:text-[#DDF0A0] focus-visible:text-[#DDF0A0]">
                            Inicio
                        </a>
                    </li>

                    <li>
                        <a
                            href="#sobre-proyecto"
                            class="transition-colors duration-200 hover:text-[#DDF0A0] focus-visible:text-[#DDF0A0]">
                            Sobre el proyecto
                        </a>
                    </li>

                    <li>
                        <a
                            href="#creaciones"
                            class="transition-colors duration-200 hover:text-[#DDF0A0] focus-visible:text-[#DDF0A0]">
                            Creaciones
                        </a>
                    </li>

                </ul>

            </nav>

            <!-- Financiadores -->
            <div>

                <h3 class="text-sm font-bold uppercase tracking-wide">
                    Financiadores
                </h3>

                <div class="mt-6 flex flex-wrap items-center gap-4">

                    <!-- CECAR -->
                    <a
                        href="https://cecar.edu.co/"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Visitar el sitio web de CECAR"
                        class="flex h-24 w-40 items-center justify-center rounded-xl bg-white p-4 transition-transform duration-300 hover:-translate-y-1 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#DDF0A0]">

                        <img
                            src="{{ asset('images/logo-cecar.png') }}"
                            alt="Logo de CECAR"
                            class="max-h-full max-w-full object-contain"
                            loading="lazy">
                    </a>

                    <!-- Fundación Agrigento -->
                    <div
                        class="flex h-24 w-40 items-center justify-center rounded-xl bg-white p-4">

                        <a href="https://agrigentomusic.com/" target="_blank" rel="noopener noreferrer" aria-label="Visitar el sitio web de Agrigento">
                            <img
                                src=" {{ asset('images/agrigento-logo.webp') }}"
                                alt="Logo de Fundación Agrigento"
                                class="max-h-full max-w-full object-contain"
                                loading="lazy">
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <!-- Separador -->
        <div class="mt-14 border-t border-white/15"></div>

        <!-- Créditos -->
        <div class="flex flex-col justify-between gap-4 py-6 text-xs text-[#D2D6C8] sm:flex-row sm:items-center">

            <p>
                © {{ date('Y') }} Música sin Barreras.
            </p>

            <p>
                Diseñado y desarrollado por
                <a
                    href="https://luis-baldovino.github.io/mi-portafolio/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="font-medium text-white underline decoration-[#6040BE] underline-offset-4 transition-colors duration-200 hover:text-[#DDF0A0]">
                    Luis Baldovino
                </a>
            </p>

        </div>

    </div>

</footer>