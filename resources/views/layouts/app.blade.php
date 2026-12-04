<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Natal Solidário')</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #18332b; background: #f5f7f3; font-synthesis: none; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; }
        a { color: #237354; }
        .topbar { display: flex; justify-content: space-between; align-items: center; padding: 1.25rem clamp(1.25rem, 6vw, 5rem); background: #fff; border-bottom: 1px solid #e4eae4; }
        .brand { color: #18332b; text-decoration: none; font-weight: 750; letter-spacing: -.03em; }
        .topbar a:not(.brand) { text-decoration: none; font-size: .92rem; }
        main { width: min(100% - 2rem, 68rem); margin: auto; padding: 4rem 0; flex: 1; }
        .hero { max-width: 46rem; margin: 4rem auto 2rem; text-align: center; }
        .eyebrow { color: #237354; font-size: .8rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        h1 { margin: .5rem 0 1rem; font-size: clamp(2.5rem, 7vw, 4.75rem); line-height: 1.05; letter-spacing: -.06em; }
        h2 { margin: 0 0 .5rem; font-size: 1.7rem; letter-spacing: -.035em; }
        .lead { max-width: 38rem; margin: 0 auto; color: #5b6b63; font-size: 1.15rem; line-height: 1.7; }
        .actions { display: flex; justify-content: center; flex-wrap: wrap; gap: .75rem; margin-top: 2rem; }
        .button { display: inline-flex; justify-content: center; align-items: center; min-height: 2.8rem; padding: .7rem 1.1rem; border: 1px solid #237354; border-radius: .55rem; background: #237354; color: white; text-decoration: none; font: inherit; font-weight: 650; cursor: pointer; }
        .button:hover { background: #195c42; }
        .button-light { background: white; color: #237354; }
        .button-light:hover { background: #edf5ef; }
        .card { width: min(100%, 31rem); margin: 1rem auto; padding: clamp(1.25rem, 4vw, 2rem); background: white; border: 1px solid #e4eae4; border-radius: .9rem; box-shadow: 0 1rem 2.5rem #193b2b0b; }
        .muted { color: #64736b; line-height: 1.6; }
        .field { margin-top: 1.1rem; }
        label { display: block; margin-bottom: .4rem; font-size: .92rem; font-weight: 650; }
        input, select, textarea { width: 100%; min-height: 2.8rem; padding: .65rem .75rem; border: 1px solid #cad5cd; border-radius: .45rem; color: inherit; font: inherit; background: white; }
        textarea { resize: vertical; }
        input:focus, select:focus, textarea:focus { outline: 3px solid #23735426; border-color: #237354; }
        .form-actions { margin-top: 1.4rem; }
        .form-actions .button { width: 100%; }
        .form-foot { margin: 1rem 0 0; text-align: center; font-size: .92rem; }
        .notice { margin: 1rem 0; padding: .85rem 1rem; border-radius: .5rem; background: #e8f4eb; color: #205a3d; line-height: 1.5; }
        .errors { margin: 1rem 0; padding: .85rem 1rem; border-radius: .5rem; background: #fff0ed; color: #8b3024; }
        .errors ul { margin: .35rem 0 0; padding-left: 1.25rem; }
        .table-wrap { overflow-x: auto; margin-top: 1.5rem; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: .9rem .75rem; border-bottom: 1px solid #e4eae4; vertical-align: middle; }
        th { color: #64736b; font-size: .82rem; }
        .home-footer { padding: 1rem; text-align: center; font-size: .9rem; }
        .page-footer { padding: 1.5rem; text-align: center; color: #718078; font-size: .85rem; }
        .inline-form { display: inline; }
        .class-list { margin: 1rem 0 0; padding: 0; list-style: none; }
        .class-list-item { display: flex; justify-content: space-between; align-items: center; gap: .75rem; padding: .75rem 0; border-top: 1px solid #e4eae4; }
        .subtopic-name { padding-left: 2rem; color: #53665b; }
        .basket-row { background: #f5f7f3; }
        .subtopics-editor { margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #e4eae4; }
        .subtopic-fieldset { margin: 1rem 0; padding: 1rem; border: 1px solid #dce5de; border-radius: .6rem; }
        .subtopic-fieldset legend { padding: 0 .4rem; font-weight: 650; }
        .subtopic-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(12rem, 1fr)); gap: .25rem 1rem; }
        .class-actions { display: flex; align-items: center; gap: .5rem; }
        .class-actions .button { min-height: 2.3rem; padding: .45rem .7rem; font-size: .88rem; }
        .class-actions form { display: inline; }
        .button-danger { border-color: #b83c32; background: #b83c32; }
        .button-danger:hover { background: #972e26; }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        @media (max-width: 600px) { main { padding: 2rem 0; } .hero { margin-top: 2rem; } .topbar { padding: 1rem; } th, td { padding: .75rem .5rem; } }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('home') }}">Natal Solidário</a>
        @hasSection('header-action')
            @yield('header-action')
        @endif
    </header>
    <main>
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
    <footer class="page-footer">Natal Solidário</footer>
</body>
</html>
