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
    @vite('resources/css/app.css')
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
                    @if (request()->routeIs('home'))
                        @include('partials.tree-illustration')
                    @else
                        <svg class="art-svg" viewBox="0 0 320 360" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <circle cx="160" cy="170" r="118" fill="#fffdf8" fill-opacity=".4"/>
                            <path d="M160 24l6 19 19 6-19 6-6 19-6-19-19-6 19-6 6-19Z" fill="#c5943b"/>
                            <path d="M160 68 247 180H73L160 68Z" fill="#fffdf8" stroke="#c5943b" stroke-width="2"/>
                            <path d="M160 118 267 248H53l107-130Z" fill="#ead8b8" stroke="#c5943b" stroke-width="2"/>
                            <path d="M160 174 288 314H32l128-140Z" fill="#dfc79e" stroke="#c5943b" stroke-width="2"/>
                            <path d="M115 145c29 17 61 17 90 0M87 214c47 24 99 24 146 0M56 278c64 29 144 29 208 0" stroke="#8f1e24" stroke-linecap="round" stroke-width="4"/>
                            <circle cx="139" cy="148" r="6" fill="#c5943b"/><circle cx="190" cy="201" r="7" fill="#8f1e24"/>
                            <circle cx="126" cy="254" r="7" fill="#8f1e24"/><circle cx="211" cy="267" r="7" fill="#c5943b"/>
                            <rect x="151" y="314" width="18" height="27" fill="#7d5236"/>
                            <path d="M28 342h264" stroke="#8e6419" stroke-linecap="round" stroke-width="2"/>
                            <g transform="translate(48 286)">
                                <rect y="12" width="62" height="42" fill="#fffdf8" stroke="#c5943b" stroke-width="2"/>
                                <rect x="25" y="12" width="12" height="42" fill="#8f1e24"/>
                                <rect x="-4" y="5" width="70" height="12" fill="#f8edd6" stroke="#c5943b" stroke-width="2"/>
                                <path d="M31 5C21-7 11 1 22 6h9Zm0 0c10-12 20-4 9 1h-9Z" fill="#c5943b"/>
                            </g>
                            <g transform="translate(210 299)">
                                <rect y="10" width="58" height="37" fill="#8f1e24"/>
                                <rect x="23" y="10" width="12" height="37" fill="#f2d79c"/>
                                <rect x="-4" y="3" width="66" height="11" fill="#a8262d" stroke="#c5943b"/>
                                <path d="M29 3C19-8 9 0 20 4h9Zm0 0c10-11 20-3 9 1h-9Z" fill="#f2d79c"/>
                            </g>
                        </svg>
                    @endif
                </div>
                <div class="art-bottom">
                    <strong>Uma corrente de cuidado</strong>
                    <span>EEEP José Maria Falcão</span>
                </div>
            </aside>

            <div class="split-main">
                @if (request()->routeIs('home'))
                    <div class="home-ornaments" aria-hidden="true">
                        <svg class="right-bg-ornament" viewBox="0 0 560 520" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="455" cy="95" r="215" fill="#e7c278" fill-opacity=".12"/>
                            <circle cx="455" cy="95" r="190" stroke="#c5943b" stroke-opacity=".22" stroke-dasharray="5 7"/>
                            <circle cx="455" cy="95" r="142" stroke="#8f1e24" stroke-opacity=".14"/>
                            <path d="M455-20v230M340 95h230M374 14l162 162M536 14 374 176" stroke="#c5943b" stroke-opacity=".16"/>
                            <path d="m455 56 8 31 31 8-31 8-8 31-8-31-31-8 31-8 8-31Z" fill="#c5943b" fill-opacity=".22"/>
                        </svg>
                        <svg class="home-mandala home-mandala-one" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g transform="translate(100 100)" stroke="currentColor" stroke-width=".8">
                                <circle r="82"/><circle r="61"/><circle r="39"/><circle r="17"/>
                                <path d="M0-88Q17-62 0-39Q-17-62 0-88ZM0-66Q10-48 0-30Q-10-48 0-66Z"/>
                                <path d="M0-88Q17-62 0-39Q-17-62 0-88ZM0-66Q10-48 0-30Q-10-48 0-66Z" transform="rotate(30)"/>
                                <path d="M0-88Q17-62 0-39Q-17-62 0-88ZM0-66Q10-48 0-30Q-10-48 0-66Z" transform="rotate(60)"/>
                                <path d="M0-88Q17-62 0-39Q-17-62 0-88ZM0-66Q10-48 0-30Q-10-48 0-66Z" transform="rotate(90)"/>
                                <path d="M0-88Q17-62 0-39Q-17-62 0-88ZM0-66Q10-48 0-30Q-10-48 0-66Z" transform="rotate(120)"/>
                                <path d="M0-88Q17-62 0-39Q-17-62 0-88ZM0-66Q10-48 0-30Q-10-48 0-66Z" transform="rotate(150)"/>
                            </g>
                        </svg>
                        <svg class="home-mandala home-mandala-two" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g transform="translate(100 100)" stroke="currentColor" stroke-width=".8">
                                <circle r="84"/><circle r="64"/><circle r="42"/>
                                <path d="M0-86Q15-61 0-42Q-15-61 0-86ZM0-64Q9-47 0-31Q-9-47 0-64Z"/>
                                <path d="M0-86Q15-61 0-42Q-15-61 0-86ZM0-64Q9-47 0-31Q-9-47 0-64Z" transform="rotate(30)"/>
                                <path d="M0-86Q15-61 0-42Q-15-61 0-86ZM0-64Q9-47 0-31Q-9-47 0-64Z" transform="rotate(60)"/>
                                <path d="M0-86Q15-61 0-42Q-15-61 0-86ZM0-64Q9-47 0-31Q-9-47 0-64Z" transform="rotate(90)"/>
                                <path d="M0-86Q15-61 0-42Q-15-61 0-86ZM0-64Q9-47 0-31Q-9-47 0-64Z" transform="rotate(120)"/>
                                <path d="M0-86Q15-61 0-42Q-15-61 0-86ZM0-64Q9-47 0-31Q-9-47 0-64Z" transform="rotate(150)"/>
                            </g>
                        </svg>
                        <svg class="home-star home-star-one" viewBox="0 0 40 40"><path d="m20 2 5 12 13 1-10 9 3 14-11-7-11 7 3-14L2 15l13-1 5-12Z" fill="currentColor"/></svg>
                        <svg class="home-star home-star-two" viewBox="0 0 40 40"><path d="m20 2 5 12 13 1-10 9 3 14-11-7-11 7 3-14L2 15l13-1 5-12Z" fill="currentColor"/></svg>
                        <svg class="home-star home-star-three" viewBox="0 0 40 40"><path d="m20 2 5 12 13 1-10 9 3 14-11-7-11 7 3-14L2 15l13-1 5-12Z" fill="currentColor"/></svg>
                    </div>
                @else
                    <svg class="right-bg-ornament" viewBox="0 0 560 520" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="455" cy="95" r="215" fill="#e7c278" fill-opacity=".12"/>
                        <circle cx="455" cy="95" r="190" stroke="#c5943b" stroke-opacity=".22" stroke-dasharray="5 7"/>
                        <circle cx="455" cy="95" r="142" stroke="#8f1e24" stroke-opacity=".14"/>
                        <path d="M455-20v230M340 95h230M374 14l162 162M536 14 374 176" stroke="#c5943b" stroke-opacity=".16"/>
                        <path d="m455 56 8 31 31 8-31 8-8 31-8-31-31-8 31-8 8-31Z" fill="#c5943b" fill-opacity=".22"/>
                    </svg>
                @endif
                <nav class="inline-nav" aria-label="Navegação principal">
                    <a class="brand" href="{{ route('home') }}">
                        <span class="brand-seal">JMF</span>
                        <span class="brand-name">Natal Solidário</span>
                    </a>
                    <div class="nav-links">
                        <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Início</a>
                        <a href="{{ route('classes.login') }}" @if (request()->routeIs('classes.login')) aria-current="page" @endif>Área da turma</a>
                        <a href="{{ route('classes.register') }}" @if (request()->routeIs('classes.register')) aria-current="page" @endif>Solicitar</a>
                        <a class="nav-pill" href="{{ route('admin.login') }}" @if (request()->routeIs('admin.login')) aria-current="page" @endif>
                            Administração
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
