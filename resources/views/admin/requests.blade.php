@extends('layouts.app')

@section('title', 'Solicitações pendentes | Natal Solidário')

@section('header-action')
    <form class="inline-form" method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="button button-light" type="submit">Sair</button>
    </form>
@endsection

@section('content')
    <section class="card" style="width: 100%; max-width: none">
        <h2>Solicitações pendentes</h2>
        <p class="muted">Revise e aprove o acesso das turmas.</p>
        <p class="actions" style="justify-content: flex-start">
            <a class="button button-light" href="{{ route('admin.classes') }}">Turmas</a>
            <a class="button button-light" href="{{ route('admin.goals.index') }}">Metas</a>
        </p>
        @if ($requests->isEmpty())
            <p class="notice">Não há solicitações pendentes.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Turma</th>
                            <th>E-mail institucional</th>
                            <th>Solicitada em</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $request)
                            <tr>
                                <td>{{ $request->class_name }}</td>
                                <td>{{ $request->institutional_email }}</td>
                                <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.requests.approve', $request) }}">
                                        @csrf
                                        <button class="button" type="submit">Aprovar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
