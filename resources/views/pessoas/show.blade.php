
@extends('layouts.snrp.app')

@section('title', 'Ficha da Pessoa - SNRP')

@section('page-title', 'Ficha da Pessoa')

@section('content')

<div class="row g-3">

    {{-- COLUNA PRINCIPAL: DADOS DA PESSOA --}}

    <div class="col-lg-8">

        {{-- 1. IDENTIFICAÇÃO PESSOAL --}}

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h3 class="card-title mb-0">
                    <i class="bi bi-person-vcard me-2"></i>
                    Ficha de Identificação
                </h3>

                @if($pessoa->ativo)
                    <span class="badge text-bg-success">Ativo</span>
                @else
                    <span class="badge text-bg-secondary">Inativo</span>
                @endif

            </div>

            <div class="card-body">

                <div class="row g-4 align-items-start">

                    {{-- FOTOGRAFIA --}}

                    <div class="col-md-4 text-center">

                        @if($pessoa->fotografia && \Illuminate\Support\Facades\Storage::disk('public')->exists($pessoa->fotografia))

                            <img
                                src="{{ asset('storage/' . $pessoa->fotografia) }}"
                                alt="Fotografia de {{ $pessoa->nome_completo }}"
                                class="img-thumbnail rounded"
                                style="width: 180px; height: 200px; object-fit: cover;">

                        @else

                            <div
                                class="border rounded d-flex flex-column align-items-center justify-content-center mx-auto text-secondary bg-light"
                                style="width: 180px; height: 200px;">

                                <i class="bi bi-person-circle" style="font-size: 5rem;"></i>

                                <small class="mt-2">Sem fotografia</small>

                            </div>

                        @endif

                        <div class="mt-3">
                            <strong>{{ $pessoa->nome_completo }}</strong>

                            <div class="text-muted small">
                                {{ $pessoa->codigo_cidadao ?? 'Código não atribuído' }}
                            </div>
                        </div>

                        <a href="{{ route('pessoas.edit', $pessoa) }}"
                           class="btn btn-outline-primary btn-sm mt-2">

                            <i class="bi bi-camera me-1"></i>
                            Alterar fotografia

                        </a>

                    </div>

                    {{-- DADOS DE IDENTIFICAÇÃO --}}

                    <div class="col-md-8">

                        <h5 class="border-bottom pb-2 mb-3">
                            Dados pessoais
                        </h5>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <strong>Código do Cidadão</strong>
                                <div>{{ $pessoa->codigo_cidadao ?? '—' }}</div>
                            </div>

                            <div class="col-md-6">
                                <strong>Nome completo</strong>
                                <div>{{ $pessoa->nome_completo }}</div>
                            </div>

                            <div class="col-md-6">
                                <strong>Bilhete de Identidade (BI)</strong>
                                <div>{{ $pessoa->bi ?? '—' }}</div>
                            </div>

                            <div class="col-md-6">
                                <strong>NIF</strong>
                                <div>{{ $pessoa->nif ?? '—' }}</div>
                            </div>

                            <div class="col-md-6">
                                <strong>Data de nascimento</strong>
                                <div>
                                    {{ $pessoa->data_nascimento
                                        ? \Carbon\Carbon::parse($pessoa->data_nascimento)->format('d/m/Y')
                                        : '—' }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <strong>Sexo</strong>
                                <div>{{ $pessoa->sexo ?? '—' }}</div>
                            </div>

                            <div class="col-md-6">
                                <strong>Nacionalidade</strong>
                                <div>{{ $pessoa->nacionalidade ?? '—' }}</div>
                            </div>

                            <div class="col-md-6">
                                <strong>Utilizador associado</strong>
                                <div>
                                    {{ $pessoa->user?->name ?? 'Nenhum utilizador associado' }}
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- 2. NATURALIDADE E RESIDÊNCIA --}}

        <div class="card mt-3">

            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="bi bi-geo-alt me-2"></i>
                    Naturalidade e Residência
                </h3>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <strong>Província de naturalidade</strong>
                        <div>
                            {{ $pessoa->municipioNaturalidade?->provincia?->nome ?? '—' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <strong>Município de naturalidade</strong>
                        <div>
                            {{ $pessoa->municipioNaturalidade?->nome ?? '—' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <strong>Província de residência</strong>
                        <div>
                            {{ $pessoa->municipioResidencia?->provincia?->nome ?? '—' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <strong>Município de residência</strong>
                        <div>
                            {{ $pessoa->municipioResidencia?->nome ?? '—' }}
                        </div>
                    </div>

                    <div class="col-md-12">
                        <strong>Morada actual</strong>
                        <div>{{ $pessoa->morada ?? '—' }}</div>
                    </div>

                </div>

            </div>

        </div>

        {{-- 3. INFORMAÇÃO FAMILIAR --}}

        <div class="card mt-3">

            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="bi bi-people me-2"></i>
                    Informação Familiar
                </h3>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <strong>Estado civil</strong>
                        <div>{{ $pessoa->estado_civil ?? '—' }}</div>
                    </div>

                    <div class="col-md-6">
                        <strong>Cônjuge</strong>
                        <div>
                            @if($pessoa->conjuge)
                                {{ $pessoa->conjuge->nome_completo }}
                                <div class="text-muted small">
                                    {{ $pessoa->conjuge->codigo_cidadao ?? '' }}
                                </div>
                            @else
                                —
                            @endif
                        </div>
                    </div>

                </div>

            </div>

        </div>

        {{-- 4. PROFISSÃO E CONTACTOS --}}

        <div class="card mt-3">

            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="bi bi-telephone me-2"></i>
                    Profissão e Contactos
                </h3>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <strong>Profissão</strong>
                        <div>{{ $pessoa->profissao ?? '—' }}</div>
                    </div>

                    <div class="col-md-6">
                        <strong>Telefone</strong>
                        <div>{{ $pessoa->telefone ?? '—' }}</div>
                    </div>

                    <div class="col-md-6">
                        <strong>E-mail</strong>
                        <div>{{ $pessoa->email ?? '—' }}</div>
                    </div>

                </div>

                <hr>

                <h6 class="mb-3">
                    <i class="bi bi-telephone-forward me-1"></i>
                    Contacto de emergência
                </h6>

                <div class="row g-3">

                    <div class="col-md-6">
                        <strong>Nome do contacto</strong>
                        <div>
                            {{ $pessoa->nome_contacto_urgencia ?? '—' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <strong>Telefone de emergência</strong>
                        <div>
                            {{ $pessoa->telefone_contacto_urgencia ?? '—' }}
                        </div>
                    </div>

                </div>

            </div>

        </div>

        {{-- BOTÕES DE NAVEGAÇÃO --}}

        <div class="d-flex justify-content-between mt-3 mb-3">

            <a href="{{ route('pessoas.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Voltar

            </a>

            <a href="{{ route('pessoas.edit', $pessoa) }}"
               class="btn btn-warning">

                <i class="bi bi-pencil me-1"></i>
                Editar Pessoa

            </a>

        </div>

    </div>

    {{-- COLUNA LATERAL: PATRIMÓNIOS --}}

    <div class="col-lg-4">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title mb-0">
                    <i class="bi bi-house me-2"></i>
                    Património do Cidadão
                </h3>

            </div>

            <div class="card-body">

                @if($pessoa->patrimonios->count())

                    <div class="list-group">

                        @foreach($pessoa->patrimonios as $patrimonio)

                            <a href="{{ route('patrimonios.show', $patrimonio) }}"
                               class="list-group-item list-group-item-action">

                                <strong>
                                    {{ $patrimonio->nome }}
                                </strong>

                                <br>

                                <small class="text-muted">
                                    {{ $patrimonio->codigo }}
                                </small>

                            </a>

                        @endforeach

                    </div>

                @else

                    <div class="text-center text-muted py-3">

                        <i class="bi bi-house fs-1"></i>

                        <p class="mb-0 mt-2">
                            Nenhum património associado.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection
