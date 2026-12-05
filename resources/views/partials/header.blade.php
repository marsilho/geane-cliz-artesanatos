<header class="site-header">
    <div class="container header-container">

        <!-- Logo principal -->
        <a href="{{ url('/') }}" class="logo">
            <img src="{{ asset('site/img/logos/logo-horizontal-original.svg') }}" alt="Ateliê Geane Cliz" class="logo-img">
        </a>

        <!-- Botão Menu Mobile -->
        <button
            type="button"
            class="btn-menu"
            aria-label="Abrir menu"
            aria-expanded="false"
            aria-controls="nav-menu">
            <span class="btn-menu-icon" aria-hidden="true">☰</span>
        </button>

        <!-- Menu de Navegação -->
        <nav id="nav-menu" class="nav-menu" aria-label="Navegação principal">
            <div class="nav-drawer-topo">
                <a href="{{ url('/') }}" class="nav-drawer-logo">
                    <img src="{{ asset('site/img/logos/logo-horizontal-original.svg') }}" alt="Ateliê Geane Cliz">
                </a>
                <button
                    type="button"
                    class="nav-drawer-fechar"
                    aria-label="Fechar menu">
                    ✕
                </button>
            </div>

            <div class="nav-links">
                <a href="{{ url('/') }}" class="{{ request()->routeIs('site.home') || request()->is('/') ? 'ativo' : '' }}">
                    <span class="nav-link-esq">
                        <span>Home</span>
                    </span>
                    <i class="ti ti-chevron-right nav-link-seta" aria-hidden="true"></i>
                </a>

                <a href="{{ route('site.sobre') }}" class="{{ request()->routeIs('site.sobre*') ? 'ativo' : '' }}">
                    <span class="nav-link-esq">
                        <span>Sobre</span>
                    </span>
                    <i class="ti ti-chevron-right nav-link-seta" aria-hidden="true"></i>
                </a>

                <a href="{{ route('site.produtos') }}" class="{{ request()->routeIs('site.produtos*') ? 'ativo' : '' }}">
                    <span class="nav-link-esq">
                        <span>Produtos</span>
                    </span>
                    <i class="ti ti-chevron-right nav-link-seta" aria-hidden="true"></i>
                </a>

                <a href="https://wa.me/5511973967073?text={{ urlencode('Olá! Vim pelo site e gostaria de saber mais sobre as peças.') }}" target="_blank" rel="noopener noreferrer">
                    <span class="nav-link-esq">
                        <span>Contato</span>
                    </span>
                    <i class="ti ti-chevron-right nav-link-seta" aria-hidden="true"></i>
                </a>
            </div>

            <!-- Onda decorativa SVG na base do menu lateral -->
            <div class="nav-onda-svg" aria-hidden="true">
                <svg viewBox="0 0 320 130" preserveAspectRatio="none">
                    <path d="M0,42 C75,10 145,88 225,52 C272,30 300,14 320,24 L320,130 L0,130 Z" fill="var(--bege)" opacity="0.45"></path>
                    <path d="M0,62 C85,34 155,106 245,68 C282,52 305,45 320,52 L320,130 L0,130 Z" fill="var(--medio)"></path>
                </svg>
            </div>
        </nav>

    </div>
</header>