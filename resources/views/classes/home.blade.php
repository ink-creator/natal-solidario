@extends('layouts.app')

@section('title', 'Área da turma | Natal Solidário')

@section('header-action')
    <form class="inline-form" method="POST" action="{{ route('classes.logout') }}">
        @csrf
        <button class="button button-light" type="submit">Sair</button>
    </form>
@endsection

@section('content')
    <section class="card">
        <p class="eyebrow">Acesso aprovado</p>
        <h2>Olá, {{ $classAccess->class_name }}!</h2>
        <p class="muted">O acesso da sua turma ao Natal Solidário está ativo.</p>
    </section>
@endsection
