const menu = document.getElementById("menu-toggle");
const sidebar = document.getElementById("menu-movil");
const overlay = document.getElementById("menu-overlay");

if (menu && sidebar && overlay) {
    const lineas = menu.querySelectorAll("span");
    const enlaces = sidebar.querySelectorAll("a");

    let isOpen = false;

    const actualizarMenu = () => {
        // Mostrar u ocultar el sidebar
        sidebar.classList.toggle("translate-x-full", !isOpen);
        sidebar.classList.toggle("translate-x-0", isOpen);

        // Mostrar u ocultar el overlay
        overlay.classList.toggle("hidden", !isOpen);

        // Accesibilidad
        sidebar.inert = !isOpen;
        menu.setAttribute("aria-expanded", String(isOpen));
        menu.setAttribute("aria-label", isOpen ? "Cerrar menú" : "Abrir menú");

        // Bloquear desplazamiento de la página
        document.body.classList.toggle("overflow-hidden", isOpen);

        // Animación de hamburguesa a X
        lineas[0].classList.toggle("translate-y-2.5", isOpen);
        lineas[0].classList.toggle("rotate-45", isOpen);

        lineas[1].classList.toggle("opacity-0", isOpen);

        lineas[2].classList.toggle("-translate-y-2.5", isOpen);
        lineas[2].classList.toggle("-rotate-45", isOpen);
    };

    const toggleMenu = () => {
        isOpen = !isOpen;
        actualizarMenu();
    };

    const closeMenu = () => {
        if (!isOpen) return;

        isOpen = false;

        if (sidebar.contains(document.activeElement)) {
            menu.focus();
        }

        actualizarMenu();
    };

    // Abrir y cerrar desde la hamburguesa
    menu.addEventListener("click", toggleMenu);

    // Cerrar al pulsar el overlay
    overlay.addEventListener("click", closeMenu);

    // Cerrar al seleccionar un enlace
    enlaces.forEach((enlace) => {
        enlace.addEventListener("click", closeMenu);
    });

    // cerrar el menu cuando se cambie a escritorio
    const desktop = window.matchMedia("(min-width: 768px)");

    desktop.addEventListener("change", (event) => {
        if (event.matches) {
            closeMenu();
        }
    });

    actualizarMenu();
}