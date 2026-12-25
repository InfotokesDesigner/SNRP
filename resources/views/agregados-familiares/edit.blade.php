
@extends('layouts.snrp.app')

@section('title', 'Editar Agregado Familiar - SNRP')

@section('page-title', 'Editar Agregado Familiar')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="bi bi-pencil-square me-1"></i>
            Actualizar Agregado Familiar
        </h3>
    </div>

    <form action="{{ route('agregados-familiares.update', $agregadoFamiliar) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            {{-- Erros --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Verifica os seguintes campos:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Identificação --}}
            <h5 class="text-primary border-bottom pb-2 mb-3">
                <i class="bi bi-info-circle me-1"></i>
                Identificação do Agregado
            </h5>

            <div class="row g-3 mb-4">

                <div class="col-md-8">
                    <label class="form-label">
                        Nome do agregado familiar <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nome"
                           class="form-control"
                           value="{{ old('nome', $agregadoFamiliar->nome) }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Código</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $agregadoFamiliar->codigo }}"
                           disabled>
                </div>

                <div class="col-md-12">
                    <label class="form-label">
                        Responsável do agregado <span class="text-danger">*</span>
                    </label>

                    <select name="responsavel_id" class="form-select" required>

                        <option value="">Seleccione o responsável</option>

                        @foreach($pessoas as $pessoa)
                            <option value="{{ $pessoa->id }}"
                                {{ old('responsavel_id', $agregadoFamiliar->responsavel_id) == $pessoa->id ? 'selected' : '' }}>

                                {{ $pessoa->nome_completo }}
                                — {{ $pessoa->codigo_cidadao }}

                            </option>
                        @endforeach

                    </select>

                    <small class="text-muted">
                        O responsável também deve constar na lista de membros.
                    </small>
                </div>

            </div>

            {{-- Membros --}}
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">

                <h5 class="text-primary mb-0">
                    <i class="bi bi-people me-1"></i>
                    Membros do Agregado Familiar
                </h5>

                <button type="button"
                        class="btn btn-sm btn-primary"
                        id="adicionarMembro">

                    <i class="bi bi-plus-circle me-1"></i>
                    Adicionar Membro

                </button>

            </div>

            <div id="listaMembros">

                @php
                    $membrosAtuais = $agregadoFamiliar->membros
                        ->where('ativo', true)
                        ->values()
                        ->map(function ($membro) {
                            return [
                                'pessoa_id' => $membro->pessoa_id,
                                'parentesco' => $membro->parentesco,
                                'data_entrada' => $membro->data_entrada?->format('Y-m-d'),
                                'observacao' => $membro->observacao,
                            ];
                        })
                        ->all();

                    $membrosFormulario = old('membros', $membrosAtuais ?: [
                        [
                            'pessoa_id' => '',
                            'parentesco' => '',
                            'data_entrada' => date('Y-m-d'),
                            'observacao' => '',
                        ]
                    ]);
                @endphp

                @foreach($membrosFormulario as $indice => $membro)

                    <div class="border rounded p-3 mb-3 membro-item">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <strong class="text-secondary titulo-membro">
                                Membro {{ $indice + 1 }}
                            </strong>

                            <button type="button"
                                    class="btn btn-sm btn-outline-danger removerMembro">

                                <i class="bi bi-trash"></i>
                                Remover

                            </button>

                        </div>

                        <div class="row g-3">

                            <div class="col-md-5">
                                <label class="form-label">
                                    Pessoa <span class="text-danger">*</span>
                                </label>

                                <select name="membros[{{ $indice }}][pessoa_id]"
                                        class="form-select pessoa-select"
                                        required>

                                    <option value="">Seleccione uma pessoa</option>

                                    @foreach($pessoas as $pessoa)
                                        <option value="{{ $pessoa->id }}"
                                            {{ ($membro['pessoa_id'] ?? '') == $pessoa->id ? 'selected' : '' }}>

                                            {{ $pessoa->nome_completo }}
                                            — {{ $pessoa->codigo_cidadao }}

                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">
                                    Parentesco <span class="text-danger">*</span>
                                </label>

                                <select name="membros[{{ $indice }}][parentesco]"
                                        class="form-select parentesco-select"
                                        required>

                                    <option value="">Seleccione</option>

                                    @foreach(['Responsável', 'Cônjuge', 'Filho(a)', 'Pai', 'Mãe', 'Irmão(ã)', 'Outro'] as $parentesco)

                                        <option value="{{ $parentesco }}"
                                            {{ ($membro['parentesco'] ?? '') == $parentesco ? 'selected' : '' }}>

                                            {{ $parentesco }}

                                        </option>

                                    @endforeach

                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Data de entrada</label>

                                <input type="date"
                                       name="membros[{{ $indice }}][data_entrada]"
                                       class="form-control data-select"
                                       value="{{ $membro['data_entrada'] ?? date('Y-m-d') }}">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Observações</label>

                                <input type="text"
                                       name="membros[{{ $indice }}][observacao]"
                                       class="form-control observacao-select"
                                       value="{{ $membro['observacao'] ?? '' }}"
                                       placeholder="Observações adicionais (opcional)">
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle me-1"></i>
                Ao remover um membro da lista e guardar, o seu registo será
                mantido no histórico, com a data de saída.
            </div>

        </div>

        <div class="card-footer d-flex justify-content-between">

            <a href="{{ route('agregados-familiares.show', $agregadoFamiliar) }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Voltar

            </a>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-save me-1"></i>
                Actualizar Agregado

            </button>

        </div>

    </form>

</div>

{{-- Modelo de novo membro --}}
<template id="modeloMembro">

    <div class="border rounded p-3 mb-3 membro-item">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <strong class="text-secondary titulo-membro">
                Novo Membro
            </strong>

            <button type="button"
                    class="btn btn-sm btn-outline-danger removerMembro">

                <i class="bi bi-trash"></i>
                Remover

            </button>

        </div>

        <div class="row g-3">

            <div class="col-md-5">
                <label class="form-label">
                    Pessoa <span class="text-danger">*</span>
                </label>

                <select class="form-select pessoa-select" required>

                    <option value="">Seleccione uma pessoa</option>

                    @foreach($pessoas as $pessoa)
                        <option value="{{ $pessoa->id }}">
                            {{ $pessoa->nome_completo }}
                            — {{ $pessoa->codigo_cidadao }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">
                    Parentesco <span class="text-danger">*</span>
                </label>

                <select class="form-select parentesco-select" required>

                    <option value="">Seleccione</option>

                    @foreach(['Responsável', 'Cônjuge', 'Filho(a)', 'Pai', 'Mãe', 'Irmão(ã)', 'Outro'] as $parentesco)
                        <option value="{{ $parentesco }}">
                            {{ $parentesco }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Data de entrada</label>

                <input type="date"
                       class="form-control data-select"
                       value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-md-12">
                <label class="form-label">Observações</label>

                <input type="text"
                       class="form-control observacao-select"
                       placeholder="Observações adicionais (opcional)">
            </div>

        </div>

    </div>

</template>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const lista = document.getElementById('listaMembros');
    const modelo = document.getElementById('modeloMembro');
    const botaoAdicionar = document.getElementById('adicionarMembro');

    function actualizarIndices() {

        lista.querySelectorAll('.membro-item').forEach((item, indice) => {

            item.querySelector('.titulo-membro').textContent =
                'Membro ' + (indice + 1);

            item.querySelector('.pessoa-select').name =
                `membros[${indice}][pessoa_id]`;

            item.querySelector('.parentesco-select').name =
                `membros[${indice}][parentesco]`;

            item.querySelector('.data-select').name =
                `membros[${indice}][data_entrada]`;

            item.querySelector('.observacao-select').name =
                `membros[${indice}][observacao]`;

        });

    }

    botaoAdicionar.addEventListener('click', function () {

        const novo = modelo.content.cloneNode(true);

        lista.appendChild(novo);

        actualizarIndices();

    });

    lista.addEventListener('click', function (evento) {

        const botao = evento.target.closest('.removerMembro');

        if (!botao) return;

        const membros = lista.querySelectorAll('.membro-item');

        if (membros.length <= 1) {
            alert('O agregado deve ter pelo menos um membro.');
            return;
        }

        botao.closest('.membro-item').remove();

        actualizarIndices();

    });

    actualizarIndices();

});
</script>

@endsection
