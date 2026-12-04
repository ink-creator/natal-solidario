@extends('layouts.app')

@section('title', ($goal->exists ? 'Editar meta' : 'Adicionar meta').' | Natal Solidário')

@section('header-action')
    <form class="inline-form" method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="button button-light" type="submit">Sair</button>
    </form>
@endsection

@section('content')
    <section class="card">
        <h2>
            @if ($goal->exists)
                Editar meta
            @elseif ($goal->parent_id)
                Adicionar subtópico
            @else
                Criar tópico e subtópicos
            @endif
        </h2>
        <p class="muted">Defina a quantidade-alvo e a unidade. Para um item de cesta, informe a quantidade necessária por cesta. Mínimo e máximo são opcionais.</p>
        <form method="POST" action="{{ $goal->exists ? route('admin.goals.update', $goal) : route('admin.goals.store') }}">
            @csrf
            @if ($goal->exists)
                @method('PUT')
            @endif
            @if ($goal->parent_id)
                <input type="hidden" name="parent_id" value="{{ $goal->parent_id }}">
                <p class="notice">Este item será adicionado como subtópico de {{ $selectedParent->name }}.</p>
            @endif
            <div class="field">
                <label for="name">{{ $goal->parent_id ? 'Nome do subtópico' : 'Nome do tópico' }}</label>
                <input id="name" name="name" value="{{ old('name', $goal->name) }}" required maxlength="255">
            </div>
            @if ($goal->exists && $hasChildren)
                <p class="notice">Esta meta possui subtópicos e não pode ser transformada em um subtópico.</p>
            @endif
            <div class="field">
                <label for="target_quantity">Quantidade-alvo / quantidade por cesta</label>
                <input id="target_quantity" name="target_quantity" type="number" min="0.001" max="999999999.999" step="0.001" value="{{ old('target_quantity', $goal->target_quantity) }}" required>
            </div>
            <div class="field">
                <label for="unit">Unidade (por exemplo, kg, pacote ou unidade)</label>
                <input id="unit" name="unit" value="{{ old('unit', $goal->unit) }}" required maxlength="50">
            </div>
            <div class="field">
                <label for="minimum_quantity">Mínimo (opcional)</label>
                <input id="minimum_quantity" name="minimum_quantity" type="number" min="0" max="999999999.999" step="0.001" value="{{ old('minimum_quantity', $goal->minimum_quantity) }}">
            </div>
            <div class="field">
                <label for="maximum_quantity">Máximo (opcional)</label>
                <input id="maximum_quantity" name="maximum_quantity" type="number" min="0" max="999999999.999" step="0.001" value="{{ old('maximum_quantity', $goal->maximum_quantity) }}">
            </div>
            @if (! $goal->exists && ! $goal->parent_id)
                @php
                    $subtopicRows = old('subtopics');
                    if (! is_array($subtopicRows) || $subtopicRows === []) {
                        $subtopicRows = [['name' => '', 'target_quantity' => '', 'unit' => '', 'minimum_quantity' => '', 'maximum_quantity' => '']];
                    }
                @endphp
                <section class="subtopics-editor">
                    <h3>Subtópicos (opcional)</h3>
                    <p class="muted">Adicione aqui os itens que compõem o tópico. Cada subtópico pode ter quantidade e unidade próprias.</p>
                    <div id="subtopics-list" data-next-index="{{ count($subtopicRows) }}">
                        @foreach ($subtopicRows as $index => $subtopic)
                            @if (! is_array($subtopic))
                                @continue
                            @endif
                            <fieldset class="subtopic-fieldset" data-subtopic>
                                <legend>Subtópico</legend>
                                <div class="subtopic-grid">
                                    <div class="field">
                                        <label for="subtopic-{{ $index }}-name">Nome</label>
                                        <input id="subtopic-{{ $index }}-name" name="subtopics[{{ $index }}][name]" value="{{ $subtopic['name'] ?? '' }}" maxlength="255">
                                    </div>
                                    <div class="field">
                                        <label for="subtopic-{{ $index }}-target">Quantidade por cesta</label>
                                        <input id="subtopic-{{ $index }}-target" name="subtopics[{{ $index }}][target_quantity]" type="number" min="0.001" max="999999999.999" step="0.001" value="{{ $subtopic['target_quantity'] ?? '' }}">
                                    </div>
                                    <div class="field">
                                        <label for="subtopic-{{ $index }}-unit">Unidade</label>
                                        <input id="subtopic-{{ $index }}-unit" name="subtopics[{{ $index }}][unit]" value="{{ $subtopic['unit'] ?? '' }}" maxlength="50">
                                    </div>
                                    <div class="field">
                                        <label for="subtopic-{{ $index }}-minimum">Mínimo (opcional)</label>
                                        <input id="subtopic-{{ $index }}-minimum" name="subtopics[{{ $index }}][minimum_quantity]" type="number" min="0" max="999999999.999" step="0.001" value="{{ $subtopic['minimum_quantity'] ?? '' }}">
                                    </div>
                                    <div class="field">
                                        <label for="subtopic-{{ $index }}-maximum">Máximo (opcional)</label>
                                        <input id="subtopic-{{ $index }}-maximum" name="subtopics[{{ $index }}][maximum_quantity]" type="number" min="0" max="999999999.999" step="0.001" value="{{ $subtopic['maximum_quantity'] ?? '' }}">
                                    </div>
                                </div>
                                <button class="button button-light" type="button" data-remove-subtopic>Remover subtópico</button>
                            </fieldset>
                        @endforeach
                    </div>
                    <button class="button button-light" type="button" id="add-subtopic">Adicionar outro subtópico</button>
                </section>
                <template id="subtopic-template">
                    <fieldset class="subtopic-fieldset" data-subtopic>
                        <legend>Subtópico</legend>
                        <div class="subtopic-grid">
                            <div class="field">
                                <label for="subtopic-__INDEX__-name">Nome</label>
                                <input id="subtopic-__INDEX__-name" name="subtopics[__INDEX__][name]" maxlength="255">
                            </div>
                            <div class="field">
                                <label for="subtopic-__INDEX__-target">Quantidade por cesta</label>
                                <input id="subtopic-__INDEX__-target" name="subtopics[__INDEX__][target_quantity]" type="number" min="0.001" max="999999999.999" step="0.001">
                            </div>
                            <div class="field">
                                <label for="subtopic-__INDEX__-unit">Unidade</label>
                                <input id="subtopic-__INDEX__-unit" name="subtopics[__INDEX__][unit]" maxlength="50">
                            </div>
                            <div class="field">
                                <label for="subtopic-__INDEX__-minimum">Mínimo (opcional)</label>
                                <input id="subtopic-__INDEX__-minimum" name="subtopics[__INDEX__][minimum_quantity]" type="number" min="0" max="999999999.999" step="0.001">
                            </div>
                            <div class="field">
                                <label for="subtopic-__INDEX__-maximum">Máximo (opcional)</label>
                                <input id="subtopic-__INDEX__-maximum" name="subtopics[__INDEX__][maximum_quantity]" type="number" min="0" max="999999999.999" step="0.001">
                            </div>
                        </div>
                        <button class="button button-light" type="button" data-remove-subtopic>Remover subtópico</button>
                    </fieldset>
                </template>
                <script>
                    (function () {
                        const list = document.getElementById('subtopics-list');
                        const template = document.getElementById('subtopic-template');
                        const addButton = document.getElementById('add-subtopic');
                        let nextIndex = Number(list.dataset.nextIndex);

                        addButton.addEventListener('click', function () {
                            const row = template.content.cloneNode(true);
                            row.querySelectorAll('[name], [id], [for]').forEach(function (element) {
                                ['name', 'id', 'for'].forEach(function (attribute) {
                                    if (element.hasAttribute(attribute)) {
                                        element.setAttribute(attribute, element.getAttribute(attribute).replace(/__INDEX__/g, nextIndex));
                                    }
                                });
                            });
                            list.appendChild(row);
                            nextIndex += 1;
                        });

                        list.addEventListener('click', function (event) {
                            if (event.target.matches('[data-remove-subtopic]')) {
                                event.target.closest('[data-subtopic]').remove();
                            }
                        });
                    })();
                </script>
            @endif
            <div class="form-actions"><button class="button" type="submit">{{ $goal->exists ? 'Salvar alterações' : 'Adicionar meta' }}</button></div>
        </form>
        <p class="form-foot"><a href="{{ route('admin.goals.index') }}">Voltar às metas</a></p>
    </section>
@endsection
