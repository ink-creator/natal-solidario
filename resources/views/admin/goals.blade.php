@extends('layouts.app')

@section('title', 'Metas | Natal Solidário')

@section('header-action')
    <form class="inline-form" method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="button button-light" type="submit">Sair</button>
    </form>
@endsection

@section('content')
    <section class="card" style="width: 100%; max-width: none">
        <h2>Metas de arrecadação</h2>
        <p class="muted">Crie um tópico e, se necessário, cadastre seus subtópicos na mesma tela.</p>
        <p class="actions" style="justify-content: flex-start">
            <a class="button" href="{{ route('admin.goals.create') }}">Criar tópico e subtópicos</a>
            <a class="button button-light" href="{{ route('admin.requests') }}">Solicitações</a>
            <a class="button button-light" href="{{ route('admin.classes') }}">Turmas</a>
        </p>

        @if ($goals->isEmpty())
            <p class="notice">Nenhuma meta cadastrada.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Meta</th>
                            <th>Quantidade-alvo</th>
                            <th>Limites</th>
                            <th>Subtópicos</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($goals as $goal)
                            <tr>
                                <td>{{ $goal->name }}</td>
                                <td>{{ (float) $goal->target_quantity }} {{ $goal->unit }}</td>
                                <td>
                                    @if ($goal->minimum_quantity !== null)
                                        Mínimo: {{ (float) $goal->minimum_quantity }} {{ $goal->unit }}
                                    @endif
                                    @if ($goal->maximum_quantity !== null)
                                        @if ($goal->minimum_quantity !== null)<br>@endif
                                        Máximo: {{ (float) $goal->maximum_quantity }} {{ $goal->unit }}
                                    @endif
                                    @if ($goal->minimum_quantity === null && $goal->maximum_quantity === null)
                                        —
                                    @endif
                                </td>
                                <td>
                                    {{ $goal->children->count() }} item(ns)<br>
                                    <a href="{{ route('admin.goals.create', ['parent_id' => $goal->id]) }}">Adicionar subtópico</a>
                                </td>
                                <td>
                                    <span class="class-actions">
                                        <a class="button button-light" href="{{ route('admin.goals.edit', $goal) }}">Editar</a>
                                        <form method="POST" action="{{ route('admin.goals.destroy', $goal) }}" onsubmit="return confirm('Excluir esta meta, seus subtópicos e as quantidades informadas pelas turmas?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-danger" type="submit">Excluir</button>
                                        </form>
                                    </span>
                                </td>
                            </tr>
                            @foreach ($goal->children as $child)
                                <tr>
                                    <td class="subtopic-name">{{ $child->name }}</td>
                                    <td>{{ (float) $child->target_quantity }} {{ $child->unit }} / cesta</td>
                                    <td>
                                        @if ($child->minimum_quantity !== null)
                                            Mínimo: {{ (float) $child->minimum_quantity }} {{ $child->unit }}
                                        @endif
                                        @if ($child->maximum_quantity !== null)
                                            @if ($child->minimum_quantity !== null)<br>@endif
                                            Máximo: {{ (float) $child->maximum_quantity }} {{ $child->unit }}
                                        @endif
                                        @if ($child->minimum_quantity === null && $child->maximum_quantity === null)
                                            —
                                        @endif
                                    </td>
                                    <td>Subtópico de {{ $goal->name }}</td>
                                    <td>
                                        <span class="class-actions">
                                            <a class="button button-light" href="{{ route('admin.goals.edit', $child) }}">Editar</a>
                                            <form method="POST" action="{{ route('admin.goals.destroy', $child) }}" onsubmit="return confirm('Excluir este subtópico e as quantidades informadas pelas turmas?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="button button-danger" type="submit">Excluir</button>
                                            </form>
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
