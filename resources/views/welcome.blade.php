@extends('layouts.app')

@section('title', 'Natal Solidário')

@section('content')
    <section class="hero">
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
