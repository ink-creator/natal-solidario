@extends('layouts.app')

@section('title', 'Acessar como turma | Natal Solidário')

@section('content')
    <section class="card">
        <h2>Acessar como turma</h2>
        <p class="muted">Use o e-mail institucional e a senha cadastrados pela turma.</p>
        <form method="POST" action="{{ route('classes.login.store') }}">
            @csrf
            <div class="field">
                <label for="institutional_email">E-mail institucional</label>
                <input id="institutional_email" name="institutional_email" type="email" value="{{ old('institutional_email') }}" required autocomplete="username">
            </div>
            <div class="field">
                <label for="password">Senha</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <div class="form-actions"><button class="button" type="submit">Entrar</button></div>
        </form>
        <p class="form-foot">Ainda não solicitou acesso? <a href="{{ route('classes.register') }}">Cadastre sua turma</a></p>
    </section>
@endsection
