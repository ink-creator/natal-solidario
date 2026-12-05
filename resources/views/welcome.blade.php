@extends('layouts.app')

@section('title', 'Natal Solidário')

@section('content')
    <section class="hero home-hero-frame">
        <div class="home-emblem" aria-hidden="true">
            <svg viewBox="0 0 90 90" fill="none" stroke="currentColor" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round">
                <path d="M42 78C20 74 10 55 12 35 14 18 27 10 38 9M48 78C70 74 80 55 78 35 76 18 63 10 52 9"/>
                <path d="M35 76C22 68 16 52 18 36 20 22 29 15 39 14M55 76C68 68 74 52 72 36 70 22 61 15 51 14" stroke-opacity=".65"/>
                <path d="M13 52Q5 48 7 41 13 44 13 52ZM12 39Q4 33 8 26 14 31 12 39ZM16 27Q10 19 16 14 20 21 16 27ZM25 17Q22 9 29 6 31 13 25 17ZM18 63Q10 62 10 55 17 56 18 63ZM27 72Q20 74 18 67 25 66 27 72Z"/>
                <path d="M77 52Q85 48 83 41 77 44 77 52ZM78 39Q86 33 82 26 76 31 78 39ZM74 27Q80 19 74 14 70 21 74 27ZM65 17Q68 9 61 6 59 13 65 17ZM72 63Q80 62 80 55 73 56 72 63ZM63 72Q70 74 72 67 65 66 63 72Z"/>
                <path d="M38 75Q45 81 52 75M41 77l-4 7m12-7 4 7"/>
            </svg>
        </div>
        <p class="eyebrow">Uma iniciativa de solidariedade</p>
        <h1>Natal Solidário</h1>
        <p class="lead">Juntos, transformamos o espírito do Natal em cuidado e esperança para quem mais precisa.</p>
        <div class="actions">
            <a class="button" href="{{ route('classes.login') }}">Acessar como turma</a>
            <a class="button button-light" href="{{ route('classes.register') }}">Solicitar acesso</a>
        </div>
    </section>

    <footer class="home-footer">
        <a href="{{ route('admin.login') }}">Área administrativa</a>
    </footer>
@endsection
