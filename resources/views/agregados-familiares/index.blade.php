
@extends('layouts.snrp.app')

@section('title', 'Agregados Familiares - SNRP')

@section('page-title', 'Agregados Familiares')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h3 class="card-title mb-0">
            <i class="bi bi-house-heart me-1"></i>
            Lista de Agregados Familiares
        </h3>

        @if(auth()->user()->hasPermission('agregados_familiares.criar'))
            <a href="{{ route('agregados-familiares.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Novo Agregado
            </a>
        @endif

    </div>

    <div class="card-body">

        {{-- Mensagens --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-1"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-1"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Pesquisa --}}
        <form method="GET"
              action="{{ route('agregados-familiares.index') }}"
              class="row g-2 mb-4">

            <div class="col-md-10">
                <input
                    type="text"
                    name="pesquisa"
                    class="form-control"
                    placeholder="Pesquisar por código, nome ou responsável..."
                    value="{{ request('pesquisa') }}">
            </div>

            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-secondary">
                    <i class="bi bi-search me-1"></i>
                    Pesquisar
                </button>
            </div>

        </form>

        {{-- Tabela --}}
        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Código</th>
                        <th>Nome do agregado</th>
                        <th>Responsável</th>
                        <th class="text-center">Membros</th>
                        <th>Estado</th>
                        <th class="text-end">Acções</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($agregados as $agregado)

                        <tr>

                            <td>
                                {{ $loop->iteration + ($agregados->currentPage() - 1) * $agregados->perPage() }}
                            </td>

                            <td>
                                <span class="badge text-bg-primary">
                                    {{ $agregado->codigo }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $agregado->nome }}</strong>
                            </td>

                            <td>
                                {{ $agregado->responsavel->nome_completo ?? '—' }}
                            </td>

                            <td class="text-center">
                                <span class="badge text-bg-info">
                                    {{ $agregado->membros_ativos_count }}
                                </span>
                            </td>

                            <td>
                                @if($agregado->ativo)
                                    <span class="badge text-bg-success">
                                        Activo
                                    </span>
                                @else
                                    <span class="badge text-bg-secondary">
                                        Inactivo
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">

                                <div class="btn-group">

                                    <a href="{{ route('agregados-familiares.show', $agregado) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="Visualizar">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    @if(auth()->user()->hasPermission('agregados_familiares.editar'))
                                        <a href="{{ route('agregados-familiares.edit', $agregado) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-4">

                                <i class="bi bi-house-heart fs-1 text-muted"></i>

                                <p class="mt-2 mb-0 text-muted">
                                    Nenhum agregado familiar encontrado.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @if($agregados->hasPages())
        <div class="card-footer">
            {{ $agregados->links() }}
        </div>
    @endif

</div>

@endsection
