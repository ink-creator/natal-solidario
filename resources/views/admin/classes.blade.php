@extends('layouts.app')

@section('title', 'Adicionar turmas | Natal Solidário')

@section('header-action')
    <form class="inline-form" method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="button button-light" type="submit">Sair</button>
    </form>
@endsection

@section('content')
    <div class="cols-2">
        <section class="card">
            <h2>Adicionar turmas</h2>
            <p class="muted">Cadastre um ou vários nomes que as turmas poderão escolher ao solicitar acesso. Informe um nome por linha; você pode usar qualquer nome, por exemplo, 1º Informática A.</p>
            <form method="POST" action="{{ route('admin.classes.store') }}">
                @csrf
                <div class="field">
                    <label for="names">Nomes das turmas</label>
                    <textarea id="names" name="names" rows="5" required>{{ old('names') }}</textarea>
                </div>
                <div class="form-actions"><button class="button" type="submit">Adicionar turmas</button></div>
            </form>
            <p class="form-foot">
                <a href="{{ route('admin.requests') }}">Solicitações pendentes</a> ·
                <a href="{{ route('admin.goals.index') }}">Metas</a>
            </p>
        </section>

        <section class="card">
            <h2>Turmas disponíveis</h2>
            @if ($classes->isEmpty())
                <p class="muted">Nenhuma turma cadastrada. Adicione uma turma para que ela apareça no formulário de solicitação.</p>
            @else
                <ul class="class-list">
                    @foreach ($classes as $class)
                        <li class="class-list-item">
                            <span>{{ $class->name }}</span>
                            <span class="class-actions">
                                <a class="button button-light" href="{{ route('admin.classes.edit', $class) }}">Editar</a>
                                <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" onsubmit="return confirm('Excluir esta turma e as solicitações e contas vinculadas?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button button-danger" type="submit">Excluir</button>
                                </form>
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
