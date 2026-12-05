@extends('layouts.app')

@section('title', 'Natal Solidário')

@section('content')
    <section class="hero home-hero-frame">
        <div class="home-frame-art" aria-hidden="true"></div>
        <div class="home-emblem" aria-hidden="true"></div>
        <p class="eyebrow">Uma iniciativa de solidariedade</p>
        <h1>Natal Solidário</h1>
        <p class="lead">Juntos, transformamos o espírito do Natal em cuidado e esperança para quem mais precisa.</p>
        <div class="actions">
            <a class="button" href="{{ route('classes.login') }}">Acessar como turma</a>
            <a class="button button-light" href="{{ route('classes.register') }}">Solicitar acesso</a>
        </div>
        <div class="home-admin-link">
            <a href="{{ route('admin.login') }}">Área administrativa</a>
        </div>
    </section>
@endsection
