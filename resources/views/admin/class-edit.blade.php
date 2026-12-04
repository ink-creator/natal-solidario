@extends('layouts.app')

@section('title', 'Editar turma | Natal Solidário')

@section('header-action')
    <form class="inline-form" method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="button button-light" type="submit">Sair</button>
    </form>
@endsection

@section('content')
    <section class="card">
        <h2>Editar turma</h2>
        <p class="muted">Ao renomear, as solicitações e contas vinculadas também serão atualizadas.</p>
        <form method="POST" action="{{ route('admin.classes.update', $classOption) }}">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="name">Nome da turma</label>
                <input id="name" name="name" value="{{ old('name', $classOption->name) }}" required maxlength="255" autocomplete="off">
            </div>
            <div class="form-actions"><button class="button" type="submit">Salvar alterações</button></div>
        </form>
        <p class="form-foot"><a href="{{ route('admin.classes') }}">Voltar às turmas</a></p>
    </section>
@endsection
