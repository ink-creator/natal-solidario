<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fbf8f1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Natal Solidário')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @class(['home-page' => request()->routeIs('home')])>
    @php
        $isWorkspace = request()->routeIs(
            'admin.requests',
            'admin.classes',
            'admin.classes.edit',
            'admin.goals.*',
            'classes.home'
        );
    @endphp

    @if ($isWorkspace)
        <div class="workspace-layout">
            <div class="workspace-container">
                <header class="workspace-top">
                    <div class="workspace-left">
                        <a class="brand" href="{{ route('home') }}">
                            <span class="brand-seal">JMF</span>
                            <span class="brand-name">Natal Solidário</span>
                        </a>
                        @if (request()->routeIs('admin.*'))
                            <nav class="admin-subnav" aria-label="Navegação administrativa">
                                <a href="{{ route('admin.requests') }}" @class(['active' => request()->routeIs('admin.requests')])>Solicitações</a>
                                <a href="{{ route('admin.classes') }}" @class(['active' => request()->routeIs('admin.classes', 'admin.classes.edit')])>Turmas</a>
                                <a href="{{ route('admin.goals.index') }}" @class(['active' => request()->routeIs('admin.goals.*')])>Metas</a>
                            </nav>
                        @else
                            <span class="workspace-label">Área da turma</span>
                        @endif
                    </div>
                    @hasSection('header-action')
                        @yield('header-action')
                    @endif
                </header>
                <main class="workspace-content">
    @else
        <div class="split-layout">
            <aside class="split-art" aria-label="Ilustração da campanha Natal Solidário">
                <div class="art-top">
                    <span class="art-stamp"><span class="art-stamp-dot" aria-hidden="true"></span>Pacajus · Ceará</span>
                    <span class="art-year">Edição solidária</span>
                </div>
                <div class="art-canvas">
                    @include('partials.tree-illustration')
                </div>
                <div class="art-bottom">
                    <strong>Uma corrente de cuidado</strong>
                    <span>EEEP José Maria Falcão</span>
                </div>
            </aside>

            <div class="split-main">
                <div class="page-ornaments" aria-hidden="true">
                    <span class="page-decoration page-compass"></span>
                    <span class="page-decoration page-mandala"></span>
                    <span class="page-decoration page-star page-star-one"></span>
                    <span class="page-decoration page-star page-star-two"></span>
                    <span class="page-decoration page-star page-star-three"></span>
                    <span class="page-decoration page-star page-star-four"></span>
                    <span class="page-decoration page-star page-star-five"></span>
                </div>
                <nav class="inline-nav" aria-label="Navegação principal">
                    <a class="brand" href="{{ route('home') }}">
                        <span class="brand-seal">JMF</span>
                        <span class="brand-name">Natal Solidário</span>
                    </a>
                    <div class="nav-links">
                        <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Início</a>
                        <a href="{{ route('admin.login') }}" @if (request()->routeIs('admin.login')) aria-current="page" @endif>Administração</a>
                        <a href="{{ route('classes.register') }}" @if (request()->routeIs('classes.register')) aria-current="page" @endif>Solicitar</a>
                        <a class="nav-pill" href="{{ route('classes.login') }}" @if (request()->routeIs('classes.login')) aria-current="page" @endif>
                            Área da turma
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg>
                        </a>
                    </div>
                </nav>
                <main class="split-views">
    @endif
                    @if (session('success'))
                        <div class="notice" role="status">{{ session('success') }}</div>
                    @endif
                    @if (session('status'))
                        <div class="notice" role="status">{{ session('status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="errors" role="alert">
                            <strong>Confira os dados informados:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @yield('content')
                </main>
    @if ($isWorkspace)
                <footer class="mini-footer">
                    <strong>Natal Solidário</strong>
                    <span>EEEP José Maria Falcão · Pacajus, Ceará</span>
                </footer>
            </div>
        </div>
    @else
                <footer class="mini-footer">
                    <strong>Natal Solidário</strong>
                    <span>EEEP José Maria Falcão · Pacajus, Ceará</span>
                </footer>
            </div>
        </div>
    @endif

    <div class="page-transition" id="page-transition" role="status" aria-live="polite" hidden>
        <img src="{{ asset('images/carregamento-presente.svg') }}" alt="">
    </div>
    @if (request()->routeIs('home'))
        <script>
            (() => {
                const tree = document.getElementById('hero-tree-svg');
                if (!tree || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

                const home = tree.closest('.split-layout');
                home?.classList.add('is-tree-intro');
                tree.classList.add('is-intro');
                window.setTimeout(() => tree.classList.add('is-shine'), 2900);
                window.setTimeout(() => tree.classList.add('is-docking'), 3300);
                window.setTimeout(() => {
                    tree.classList.add('is-scene-ready');
                    home?.classList.remove('is-tree-intro');
                }, 4100);
            })();
        </script>
    @endif
    <script>
        (() => {
            const pageTransition = document.getElementById('page-transition');
            let navigationPending = false;

            document.body.classList.add('page-ready');

            const showTransition = () => {
                pageTransition.hidden = false;
            };

            document.addEventListener('click', (event) => {
                if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                if (!(event.target instanceof Element)) return;

                const link = event.target.closest('a[href]');
                if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')) return;

                const destination = new URL(link.href, window.location.href);
                if (destination.origin !== window.location.origin) return;
                if (destination.pathname === window.location.pathname && destination.search === window.location.search) return;

                event.preventDefault();
                if (navigationPending) return;

                navigationPending = true;
                showTransition();
                window.setTimeout(() => window.location.assign(destination.href), 120);
            });

            document.addEventListener('submit', (event) => {
                const form = event.target;
                if (event.defaultPrevented || !(form instanceof HTMLFormElement)) return;
                if ((form.target && form.target !== '_self') || form.method.toLowerCase() === 'dialog') return;

                const destination = new URL(form.action, window.location.href);
                if (destination.origin === window.location.origin) showTransition();
            });

            window.addEventListener('pagehide', showTransition);
            window.addEventListener('pageshow', () => {
                pageTransition.hidden = true;
                navigationPending = false;
            });
        })();
    </script>
</body>
</html>
