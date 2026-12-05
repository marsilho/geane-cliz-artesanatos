<!-- 1. Carrega o script da biblioteca AOS via CDN -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- 2. Inicializa o AOS e controla o menu lateral -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof AOS !== "undefined") {
            AOS.init({
                duration: 800,
                once: true,
                offset: 100
            });
        }

        const btnMenu = document.querySelector(".btn-menu");
        const navMenu = document.querySelector(".nav-menu, #nav-menu");
        const btnFechar = document.querySelector(".nav-drawer-fechar");

        if (!btnMenu || !navMenu) return;

        const menuIcon = btnMenu.querySelector(".btn-menu-icon") || btnMenu;

        let backdrop = document.querySelector(".nav-backdrop");
        if (!backdrop) {
            backdrop = document.createElement("div");
            backdrop.className = "nav-backdrop";
            backdrop.setAttribute("aria-hidden", "true");
            document.body.appendChild(backdrop);
        }

        // Garante que o backdrop nunca bloqueia cliques/toques sobre o menu
        backdrop.style.pointerEvents = "none";

        function abrirMenu() {
            navMenu.classList.add("open");
            backdrop.classList.add("open");
            backdrop.style.pointerEvents = "none";
            document.body.classList.add("menu-aberto");
            btnMenu.setAttribute("aria-expanded", "true");
            btnMenu.setAttribute("aria-label", "Fechar menu");
            menuIcon.textContent = "✕";
            document.body.style.overflow = "hidden";
        }

        function fecharMenu() {
            navMenu.classList.remove("open");
            backdrop.classList.remove("open");
            backdrop.style.pointerEvents = "none";
            document.body.classList.remove("menu-aberto");
            btnMenu.setAttribute("aria-expanded", "false");
            btnMenu.setAttribute("aria-label", "Abrir menu");
            menuIcon.textContent = "☰";
            document.body.style.overflow = "";
        }

        btnMenu.setAttribute("aria-expanded", "false");

        btnMenu.addEventListener("click", function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (navMenu.classList.contains("open")) {
                fecharMenu();
            } else {
                abrirMenu();
            }
        });

        if (btnFechar) {
            btnFechar.addEventListener("click", function(e) {
                e.preventDefault();
                e.stopPropagation();
                fecharMenu();
            });
        }

        // Navega ao clicar em qualquer link dentro do menu
        navMenu.addEventListener("click", function(e) {
            const link = e.target.closest("a");
            if (!link) return;

            const href = link.getAttribute("href");
            const target = link.getAttribute("target");

            if (!href || href === "#") {
                e.preventDefault();
                return;
            }

            if (target === "_blank") {
                fecharMenu();
                return;
            }

            e.preventDefault();
            window.location.assign(href);
        });

        // Fecha o menu se clicar fora do menu e fora do botão de abrir
        document.addEventListener("click", function(e) {
            if (!navMenu.classList.contains("open")) return;
            if (navMenu.contains(e.target) || btnMenu.contains(e.target)) return;
            fecharMenu();
        });

        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape" && navMenu.classList.contains("open")) {
                fecharMenu();
            }
        });

        window.addEventListener("resize", function() {
            if (window.innerWidth > 768 && navMenu.classList.contains("open")) {
                fecharMenu();
            }
        });
    });
</script>