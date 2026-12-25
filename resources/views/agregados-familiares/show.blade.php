
@extends('layouts.snrp.app')

@section('title', 'Consultar Agregado Familiar - SNRP')

@section('page-title', 'Consultar Agregado Familiar')

@section('content')

<div class="row">

    {{-- Identificação --}}
    <div class="col-md-4">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-house-heart me-1"></i>
                    Dados do Agregado
                </h3>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <small class="text-muted">Código</small>
                    <h5>
                        <span class="badge text-bg-primary">
                            {{ $agregadoFamiliar->codigo }}
                        </span>
                    </h5>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Nome do agregado</small>
                    <h5>{{ $agregadoFamiliar->nome }}</h5>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Responsável</small>
                    <p class="fw-bold mb-0">
                        {{ $agregadoFamiliar->responsavel->nome_completo ?? '—' }}
                    </p>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Estado do agregado</small>
                    <div>
                        @if($agregadoFamiliar->ativo)
                            <span class="badge text-bg-success">Activo</span>
                        @else
                            <span class="badge text-bg-secondary">Inactivo</span>
                        @endif
                    </div>
                </div>

                <div class="mb-0">
                    <small class="text-muted">Data de registo</small>
                    <p class="mb-0">
                        {{ $agregadoFamiliar->created_at?->format('d/m/Y H:i') ?? '—' }}
                    </p>
                </div>

            </div>

            <div class="card-footer">

                <a href="{{ route('agregados-familiares.index') }}"
                   class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Voltar
                </a>

                @if(auth()->user()->hasPermission('agregados_familiares.editar'))
                    <a href="{{ route('agregados-familiares.edit', $agregadoFamiliar) }}"
                       class="btn btn-warning float-end">
                        <i class="bi bi-pencil me-1"></i>
                        Editar
                    </a>
                @endif

            </div>

        </div>

    </div>

    {{-- Membros --}}
    <div class="col-md-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h3 class="card-title">
                    <i class="bi bi-people me-1"></i>
                    Membros do Agregado Familiar
                </h3>

                <span class="badge text-bg-info">
                    {{ $agregadoFamiliar->membros->where('ativo', true)->count() }} activos
                </span>

            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nome completo</th>
                                <th>Código</th>
                                <th>Parentesco</th>
                                <th>Entrada</th>
                                <th>Saída</th>
                                <th>Estado</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($agregadoFamiliar->membros as $membro)

                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>
                                            {{ $membro->pessoa->nome_completo ?? 'Pessoa indisponível' }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $membro->pessoa->codigo_cidadao ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $membro->parentesco }}
                                    </td>

                                    <td>
                                        {{ $membro->data_entrada?->format('d/m/Y') ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $membro->data_saida?->format('d/m/Y') ?? '—' }}
                                    </td>

                                    <td>
                                        @if($membro->ativo)
                                            <span class="badge text-bg-success">
                                                Activo
                                            </span>
                                        @else
                                            <span class="badge text-bg-secondary">
                                                Saiu
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="bi bi-people fs-1 text-muted"></i>
                                        <p class="text-muted mb-0 mt-2">
                                            Nenhum membro registado.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
