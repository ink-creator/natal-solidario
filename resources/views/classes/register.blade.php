@extends('layouts.app')

@section('title', 'Solicitar acesso | Natal Solidário')

@section('content')
    <section class="card">
        <h2>Solicitar acesso da turma</h2>
        <p class="muted">Após o envio, a solicitação ficará pendente até ser aprovada pela administração.</p>
        <form method="POST" action="{{ route('classes.register.store') }}">
            @csrf
            <div class="field">
                <label for="class_name">Nome da turma</label>
                <input id="class_name" name="class_name" value="{{ old('class_name') }}" required maxlength="255" autocomplete="organization">
            </div>
            <div class="field">
                <label for="institutional_email">E-mail institucional</label>
                <input id="institutional_email" name="institutional_email" type="email" value="{{ old('institutional_email') }}" required maxlength="255" autocomplete="email">
            </div>
            <div class="field">
                <label for="password">Senha</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
            </div>
            <div class="form-actions"><button class="button" type="submit">Enviar solicitação</button></div>
        </form>
        <p class="form-foot">Já tem acesso? <a href="{{ route('classes.login') }}">Entrar como turma</a></p>
    </section>
@endsection
