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
        <p class="muted">Informe as quantidades que sua turma já tem para cada meta.</p>
    </section>

    <section class="card" style="width: 100%; max-width: none">
        <h2>Metas de arrecadação</h2>
        @if ($goals->isEmpty())
            <p class="notice">Ainda não há metas cadastradas.</p>
        @else
            <form method="POST" action="{{ route('classes.goals.update') }}">
                @csrf
                @method('PUT')
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Meta</th>
                                <th>Quantidade-alvo</th>
                                <th>Limites</th>
                                <th>Equivalência</th>
                                <th>Quantidade da turma</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($goals as $goal)
                                @if ($goal->children->isEmpty())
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
                                        <td>—</td>
                                        <td>
                                            <label class="sr-only" for="quantity-{{ $goal->id }}">Quantidade de {{ $goal->name }}</label>
                                            <input id="quantity-{{ $goal->id }}" name="quantities[{{ $goal->id }}]" type="number" min="0" max="999999999.999" step="0.001" value="{{ old('quantities.'.$goal->id, $quantities[$goal->id] ?? '0') }}" required>
                                        </td>
                                    </tr>
                                @else
                                    <tr class="basket-row">
                                        <td><strong>{{ $goal->name }}</strong></td>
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
                                            <strong>{{ $basketProgress[$goal->id]['complete'] }} cestas completas</strong>
                                            @if ($basketProgress[$goal->id]['fraction'] !== null)
                                                <br>+ {{ $basketProgress[$goal->id]['fraction'] }} da próxima
                                            @endif
                                            <br><small>{{ $basketProgress[$goal->id]['equivalent'] }} cestas equivalentes</small>
                                        </td>
                                        <td>Calculado pelos subtópicos</td>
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
                                            <td>{{ $childEquivalents[$child->id] }} cestas pelo item</td>
                                            <td>
                                                <label class="sr-only" for="quantity-{{ $child->id }}">Quantidade de {{ $child->name }}</label>
                                                <input id="quantity-{{ $child->id }}" name="quantities[{{ $child->id }}]" type="number" min="0" max="999999999.999" step="0.001" value="{{ old('quantities.'.$child->id, $quantities[$child->id] ?? '0') }}" required>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="form-actions"><button class="button" type="submit">Salvar quantidades</button></div>
            </form>
        @endif
    </section>
@endsection
