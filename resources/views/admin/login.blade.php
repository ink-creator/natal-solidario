@extends('layouts.app')

@section('title', 'Administração | Natal Solidário')

@section('content')
    <section class="card">
        <h2>Área administrativa</h2>
        <p class="muted">Entre com as credenciais administrativas configuradas para o sistema.</p>
        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <div class="field">
                <label for="email">E-mail administrativo</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username">
            </div>
            <div class="field">
                <label for="password">Senha</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <div class="form-actions"><button class="button" type="submit">Entrar</button></div>
        </form>
    </section>
@endsection
