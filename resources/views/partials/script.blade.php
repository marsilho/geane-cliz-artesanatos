<!-- 1. Carrega o script da biblioteca AOS via CDN -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- 2. O seu script principal que já estava lá -->
<script src="{{ asset('site/js/main.js') }}"></script>

<!-- 3. Inicializa o AOS e controla o menu lateral -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                once: true,
                offset: 100
            });
        }

        const btnMenu = document.querySelector(".btn-menu");
        const navMenu = document.querySelector(".nav-menu");
        const btnFecharInterno = document.querySelector(".nav-drawer-fechar");

        if (!btnMenu || !navMenu) return;

        const menuIcon = btnMenu.querySelector(".btn-menu-icon") || btnMenu;

        let backdrop = document.querySelector(".nav-backdrop");
        if (!backdrop) {
            backdrop = document.createElement("div");
            backdrop.className = "nav-backdrop";
            backdrop.setAttribute("aria-hidden", "true");
            document.body.appendChild(backdrop);
        }

        function abrirMenu() {
            navMenu.classList.add("open");
            backdrop.classList.add("open");
            document.body.classList.add("menu-aberto");
            btnMenu.setAttribute("aria-expanded", "true");
            btnMenu.setAttribute("aria-label", "Fechar menu");
            menuIcon.textContent = "✕";
            document.body.style.overflow = "hidden";
        }

        function fecharMenu() {
            navMenu.classList.remove("open");
            backdrop.classList.remove("open");
            document.body.classList.remove("menu-aberto");
            btnMenu.setAttribute("aria-expanded", "false");
            btnMenu.setAttribute("aria-label", "Abrir menu");
            menuIcon.textContent = "☰";
            document.body.style.overflow = "";
        }

        btnMenu.setAttribute("aria-expanded", "false");

        btnMenu.addEventListener("click", function(event) {
            event.preventDefault();
            event.stopPropagation();
            if (navMenu.classList.contains("open")) {
                fecharMenu();
            } else {
                abrirMenu();
            }
        });

        if (btnFecharInterno) {
            btnFecharInterno.addEventListener("click", function(event) {
                event.preventDefault();
                event.stopPropagation();
                fecharMenu();
            });
        }

        // Impede que outros listeners fechem ao clicar dentro do menu
        function bloquearFechamentoInterno(event) {
            if (!navMenu.classList.contains("open")) return;
            const clicouEmLink = event.target.closest("#nav-menu a");
            if (clicouEmLink) return;
            event.stopImmediatePropagation();
        }

        navMenu.addEventListener("pointerdown", bloquearFechamentoInterno, true);
        navMenu.addEventListener("click", function(event) {
            const clicouEmLink = event.target.closest("#nav-menu a");
            if (clicouEmLink) {
                fecharMenu();
                return;
            }
            event.stopImmediatePropagation();
        }, true);

        backdrop.addEventListener("click", function(event) {
            event.stopPropagation();
            fecharMenu();
        });

        document.addEventListener("keydown", function(event) {
            if (event.key === "Escape" && navMenu.classList.contains("open")) {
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