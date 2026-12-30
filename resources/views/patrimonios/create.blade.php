@extends('layouts.snrp.app')

@section('title', 'Novo Património - SNRP')

@section('page-title', 'Novo Património')

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title mb-0">
            <i class="bi bi-house-add me-1"></i>
            Cadastrar Novo Património
        </h3>

    </div>

    <form method="POST" action="{{ route('patrimonios.store') }}">

        @csrf

        <div class="card-body">

            {{-- Erros de validação --}}
            @if($errors->any())

                <div class="alert alert-danger">

                    <strong>
                        Verifique os seguintes erros:
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $erro)

                            <li>{{ $erro }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <div class="row g-3">


                <div class="col-12">
    <div class="d-flex align-items-center gap-2 mb-2 mt-2">
        <i class="bi bi-card-list text-primary fs-5"></i>
        <h5 class="mb-0 fw-bold text-primary">1. Identificação do Património</h5>
    </div>
    <p class="text-muted small mb-2">
        Introduza os dados principais para identificar e classificar o património.
    </p>
    <hr class="mt-1">
</div>

             {{-- Tipo --}}
                <div class="col-md-4">

                    <label for="tipo_patrimonio_id" class="form-label">
                        Tipo de Património *
                    </label>

                    <select
                        id="tipo_patrimonio_id"
                        name="tipo_patrimonio_id"
                        class="form-select @error('tipo_patrimonio_id') is-invalid @enderror"
                        required
                    >

                        <option value="">
                            -- Selecionar tipo --
                        </option>

                        @foreach($tipos as $tipo)

                            <option
                                value="{{ $tipo->id }}"
                                {{ old('tipo_patrimonio_id') == $tipo->id ? 'selected' : '' }}
                            >
                                {{ $tipo->nome }}
                            </option>

                        @endforeach

                    </select>

                    @error('tipo_patrimonio_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Estado --}}
                <div class="col-md-4">

                    <label for="estado" class="form-label">
                        Estado *
                    </label>

                    <select
                        id="estado"
                        name="estado"
                        class="form-select @error('estado') is-invalid @enderror"
                        required
                    >

                        <option value="Ativo"
                            {{ old('estado', 'Ativo') == 'Ativo' ? 'selected' : '' }}>
                            Ativo
                        </option>

                        <option value="Transferido"
                            {{ old('estado') == 'Transferido' ? 'selected' : '' }}>
                            Transferido
                        </option>

                        <option value="Inativo"
                            {{ old('estado') == 'Inativo' ? 'selected' : '' }}>
                            Inativo
                        </option>

                    </select>

                    @error('estado')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Nome --}}
                <div class="col-md-12">

                    <label for="nome" class="form-label">
                        Nome do Património *
                    </label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        class="form-control @error('nome') is-invalid @enderror"
                        value="{{ old('nome') }}"
                        placeholder="Ex.: Residência do Bairro Tal"
                        required
                    >

                    @error('nome')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


              
{{-- Modalidade de titularidade --}}
<div class="col-12 mt-4">
    <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi bi-people-fill text-primary fs-5"></i>
        <h5 class="mb-0 fw-bold text-primary">
            2. Titularidade do Património
        </h5>
    </div>

    <p class="text-muted small mb-2">
        Defina quem é o proprietário legal do património.
        Pode ser uma pessoa, várias pessoas ou um agregado familiar.
    </p>

    <hr class="mt-1">
</div>

<div class="col-md-6">
    <label for="tipo_titularidade" class="form-label">
        Tipo de titularidade *
    </label>

    <select
        id="tipo_titularidade"
        name="tipo_titularidade"
        class="form-select"
        required
    >
        <option value="individual" {{ old('tipo_titularidade', 'individual') == 'individual' ? 'selected' : '' }}>
            Individual
        </option>
        <option value="partilhado" {{ old('tipo_titularidade') == 'partilhado' ? 'selected' : '' }}>
            Partilhado
        </option>
        <option value="familiar" {{ old('tipo_titularidade') == 'familiar' ? 'selected' : '' }}>
            Familiar
        </option>
    </select>
</div>

{{-- Titular individual --}}
<div class="col-md-6" id="campoIndividual">
    <label for="pessoa_id" class="form-label">
        Titular *
    </label>

    <select
        id="pessoa_id"
        name="pessoa_id"
        class="form-select"
    >
        <option value="">-- Seleccionar pessoa --</option>

        @foreach($pessoas as $pessoa)
            <option
                value="{{ $pessoa->id }}"
                {{ old('pessoa_id') == $pessoa->id ? 'selected' : '' }}
            >
                {{ $pessoa->nome_completo }}
                @if($pessoa->codigo_cidadao)
                    — {{ $pessoa->codigo_cidadao }}
                @endif
            </option>
        @endforeach
    </select>
</div>

{{-- Titulares partilhados --}}
<div class="col-md-12" id="campoPartilhado" style="display:none;">
    <div class="alert alert-info">
        Adicione os titulares e indique a percentagem de cada um.
        A soma das percentagens deverá corresponder a 100%.
    </div>

    <div id="listaTitulares">
        <div class="row g-2 mb-2 titular-item">
            <div class="col-md-7">
                <label class="form-label">Pessoa</label>
                <select name="titulares[0][pessoa_id]" class="form-select">
                    <option value="">-- Seleccionar pessoa --</option>
                    @foreach($pessoas as $pessoa)
                        <option value="{{ $pessoa->id }}">
                            {{ $pessoa->nome_completo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Percentagem (%)</label>
                <input
                    type="number"
                    name="titulares[0][percentagem]"
                    class="form-control"
                    min="0.01"
                    max="100"
                    step="0.01"
                    placeholder="Ex.: 50"
                >
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger removerTitular" disabled>
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>

    <button type="button" id="adicionarTitular" class="btn btn-outline-primary btn-sm mt-2">
        <i class="bi bi-plus-circle me-1"></i>
        Adicionar titular
    </button>
</div>

{{-- Titularidade familiar --}}
<div class="col-md-12" id="campoFamiliar" style="display:none;">
    <label for="agregado_familiar_id" class="form-label">
        Agregado familiar *
    </label>

    <select
        id="agregado_familiar_id"
        name="agregado_familiar_id"
        class="form-select"
    >
        <option value="">-- Seleccionar agregado --</option>

        @foreach($agregados as $agregado)
            <option
                value="{{ $agregado->id }}"
                data-responsavel="{{ $agregado->responsavel->nome_completo ?? 'Não definido' }}"
                data-membros="{{ $agregado->pessoas->pluck('nome_completo')->join(', ') }}"
                {{ old('agregado_familiar_id') == $agregado->id ? 'selected' : '' }}
            >
                {{ $agregado->nome }} — {{ $agregado->codigo }}
            </option>
        @endforeach
    </select>

    <div id="detalhesAgregado" class="alert alert-light border mt-3" style="display:none;">
        <p class="mb-1">
            <strong>Responsável:</strong>
            <span id="nomeResponsavel"></span>
        </p>
        <p class="mb-0">
            <strong>Membros activos:</strong>
            <span id="nomesMembros"></span>
        </p>
        <small class="text-muted">
            Os membros são apresentados como integrantes do agregado,
            não como coproprietários individuais.
        </small>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const tipo = document.getElementById('tipo_titularidade');
    const individual = document.getElementById('campoIndividual');
    const partilhado = document.getElementById('campoPartilhado');
    const familiar = document.getElementById('campoFamiliar');

    const pessoa = document.getElementById('pessoa_id');
    const agregado = document.getElementById('agregado_familiar_id');

    function actualizarModalidade() {
        individual.style.display = 'none';
        partilhado.style.display = 'none';
        familiar.style.display = 'none';

        pessoa.required = false;
        pessoa.disabled = true;

        agregado.required = false;
        agregado.disabled = true;

        if (tipo.value === 'individual') {
            individual.style.display = '';
            pessoa.disabled = false;
            pessoa.required = true;
        }

        if (tipo.value === 'partilhado') {
            partilhado.style.display = '';
        }

        if (tipo.value === 'familiar') {
            familiar.style.display = '';
            agregado.disabled = false;
            agregado.required = true;
        }
    }

    tipo.addEventListener('change', actualizarModalidade);
    actualizarModalidade();

    const lista = document.getElementById('listaTitulares');
    const adicionar = document.getElementById('adicionarTitular');

    let proximoIndice = lista.querySelectorAll('.titular-item').length;

    function actualizarBotoes() {
        const itens = lista.querySelectorAll('.titular-item');

        itens.forEach(function (item) {
            item.querySelector('.removerTitular').disabled = itens.length === 1;
        });
    }

    adicionar.addEventListener('click', function () {
       const indice = proximoIndice++;

        const modelo = lista.querySelector('.titular-item').cloneNode(true);

        modelo.querySelectorAll('select, input').forEach(function (campo) {
            campo.name = campo.name.replace(/\[\d+\]/, '[' + indice + ']');
            campo.value = '';
        });

        lista.appendChild(modelo);
        actualizarBotoes();
    });

    lista.addEventListener('click', function (event) {
        const botao = event.target.closest('.removerTitular');

        if (!botao) return;

        botao.closest('.titular-item').remove();
        actualizarBotoes();
    });

    const detalhes = document.getElementById('detalhesAgregado');

    agregado.addEventListener('change', function () {
        const opcao = agregado.options[agregado.selectedIndex];

        if (!agregado.value) {
            detalhes.style.display = 'none';
            return;
        }

        document.getElementById('nomeResponsavel').textContent =
            opcao.dataset.responsavel || 'Não definido';

        document.getElementById('nomesMembros').textContent =
            opcao.dataset.membros || 'Sem membros activos';

        detalhes.style.display = '';
    });

    agregado.dispatchEvent(new Event('change'));
    actualizarBotoes();
});
</script>


{{-- Secção: Instituição e localização --}}
<div class="col-12 mt-4">
    <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi bi-geo-alt-fill text-primary fs-5"></i>
        <h5 class="mb-0 fw-bold text-primary">
            3. Enquadramento Institucional e Geográfico
        </h5>
    </div>

    <p class="text-muted small mb-2">
        Identifique a instituição responsável e indique onde se encontra o património.
    </p>

    <hr class="mt-1">
</div>


                {{-- Instituição --}}
                <div class="col-md-6">

                    <label for="instituicao_id" class="form-label">
                        Instituição *
                    </label>

                    <select
                        id="instituicao_id"
                        name="instituicao_id"
                        class="form-select @error('instituicao_id') is-invalid @enderror"
                        required
                    >

                        <option value="">
                            -- Selecionar instituição --
                        </option>

                        @foreach($instituicoes as $instituicao)

                            <option
                                value="{{ $instituicao->id }}"
                                {{ old('instituicao_id') == $instituicao->id ? 'selected' : '' }}
                            >

                                {{ $instituicao->nome }}

                                @if($instituicao->sigla)
                                    — {{ $instituicao->sigla }}
                                @endif

                            </option>

                        @endforeach

                    </select>

                    @error('instituicao_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Localização --}}
                <div class="col-md-12">

                    <label for="localizacao" class="form-label">
                        Localização
                    </label>

                    <textarea
                        id="localizacao"
                        name="localizacao"
                        rows="2"
                        class="form-control @error('localizacao') is-invalid @enderror"
                        placeholder="Ex.: Luanda, Viana, Bairro..."
                    >{{ old('localizacao') }}</textarea>

                    @error('localizacao')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Latitude --}}
                <div class="col-md-6">

                    <label for="latitude" class="form-label">
                        Latitude
                    </label>

                    <input
                        type="number"
                        step="any"
                        id="latitude"
                        name="latitude"
                        class="form-control @error('latitude') is-invalid @enderror"
                        value="{{ old('latitude') }}"
                        placeholder="Ex.: -8.83999"
                    >

                    @error('latitude')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Longitude --}}
                <div class="col-md-6">

                    <label for="longitude" class="form-label">
                        Longitude
                    </label>

                    <input
                        type="number"
                        step="any"
                        id="longitude"
                        name="longitude"
                        class="form-control @error('longitude') is-invalid @enderror"
                        value="{{ old('longitude') }}"
                        placeholder="Ex.: 13.28944"
                    >

                    @error('longitude')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>
{{-- Secção: Descrição --}}
<div class="col-12 mt-4">
    <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi bi-file-earmark-text-fill text-primary fs-5"></i>
        <h5 class="mb-0 fw-bold text-primary">
            4. Descrição e Caracterização
        </h5>
    </div>

    <p class="text-muted small mb-2">
        Acrescente informações complementares que ajudem a caracterizar o património.
    </p>

    <hr class="mt-1">
</div>

                {{-- Descrição --}}
                <div class="col-md-12">

                    <label for="descricao" class="form-label">
                        Descrição
                    </label>

                    <textarea
                        id="descricao"
                        name="descricao"
                        rows="4"
                        class="form-control @error('descricao') is-invalid @enderror"
                        placeholder="Descrição detalhada do património..."
                    >{{ old('descricao') }}</textarea>

                    @error('descricao')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Secção: Forma de Aquisição --}}
<div class="col-12 mt-4">
    <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi bi-cart-check-fill text-primary fs-5"></i>
        <h5 class="mb-0 fw-bold text-primary">
            5. Forma de Aquisição
        </h5>
    </div>

    <p class="text-muted small mb-2">
        Indique como o património foi adquirido.
    </p>

    <hr class="mt-1">
</div>

<div class="col-md-6">
    <label for="forma_aquisicao" class="form-label">
        Forma de aquisição *
    </label>

    <select
        id="forma_aquisicao"
        name="forma_aquisicao"
        class="form-select @error('forma_aquisicao') is-invalid @enderror"
        required
    >
        <option value="">-- Seleccionar forma de aquisição --</option>

        @foreach(['Compra', 'Doação', 'Herança', 'Construção própria', 'Permuta', 'Outro'] as $forma)
            <option value="{{ $forma }}"
                {{ old('forma_aquisicao') == $forma ? 'selected' : '' }}>
                {{ $forma }}
            </option>
        @endforeach
    </select>

    @error('forma_aquisicao')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6" id="campoDescricaoAquisicao" style="display:none;">
    <label for="descricao_aquisicao" class="form-label">
        Descreva a forma de aquisição *
    </label>

    <textarea
        id="descricao_aquisicao"
        name="descricao_aquisicao"
        rows="2"
        maxlength="1000"
        class="form-control @error('descricao_aquisicao') is-invalid @enderror"
        placeholder="Explique como o património foi adquirido..."
    >{{ old('descricao_aquisicao') }}</textarea>

    @error('descricao_aquisicao')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

            </div>

        </div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const forma = document.getElementById('forma_aquisicao');
    const campo = document.getElementById('campoDescricaoAquisicao');
    const descricao = document.getElementById('descricao_aquisicao');

    function actualizarDescricaoAquisicao() {
        const outro = forma.value === 'Outro';

        campo.style.display = outro ? '' : 'none';
        descricao.required = outro;

        if (!outro) {
            descricao.value = '';
        }
    }

    forma.addEventListener('change', actualizarDescricaoAquisicao);
    actualizarDescricaoAquisicao();
});
</script>

        {{-- Botões --}}
        <div class="card-footer d-flex justify-content-between">

            <a
                href="{{ route('patrimonios.index') }}"
                class="btn btn-secondary"
            >

                <i class="bi bi-arrow-left me-1"></i>

                Voltar

            </a>


            <button
                type="submit"
                class="btn btn-primary"
            >

                <i class="bi bi-save me-1"></i>

                Cadastrar Património

            </button>

        </div>

    </form>

</div>


<style>
    .card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(30, 58, 95, .08);
        overflow: hidden;
    }

    .card-header {
        background: #fff;
        border-bottom: 1px solid #e8edf4;
        padding: 20px 24px;
    }

    .card-header .card-title {
        color: #17365d;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .card-body {
        padding: 28px;
        background: #fff;
    }

    .form-label {
        color: #34445a;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        min-height: 43px;
        border: 1px solid #dce3ec;
        border-radius: 7px;
        color: #26374a;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #3975b9;
        box-shadow: 0 0 0 .2rem rgba(57, 117, 185, .12);
    }

    textarea.form-control {
        min-height: auto;
    }

    #campoPartilhado,
    #campoFamiliar {
        padding: 20px;
        background: #f8fafd;
        border: 1px solid #e4eaf2;
        border-radius: 10px;
    }

    #campoPartilhado .alert {
        border-radius: 8px;
    }

    #detalhesAgregado {
        border-radius: 8px;
    }

    .card-footer {
        background: #f8fafd;
        border-top: 1px solid #e8edf4;
        padding: 18px 24px;
    }

    .card-footer .btn {
        min-width: 145px;
        border-radius: 7px;
        font-weight: 600;
        padding: 10px 16px;
    }

    @media (max-width: 768px) {
        .card-body {
            padding: 18px;
        }

        .card-footer {
            padding: 15px;
            gap: 10px;
        }

        .card-footer .btn {
            min-width: 0;
        }
    }
</style>

@endsection