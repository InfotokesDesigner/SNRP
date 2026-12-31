
@extends('layouts.snrp.app')

@section('title', 'Relatórios e Estatísticas - SNRP')

@section('page-title', 'Relatórios e Estatísticas')

@section('content')

<div class="container-fluid">

    {{-- INDICADORES --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted">Total de Patrimónios</span>
                            <h2 class="fw-bold mb-0">{{ number_format($total, 0, ',', '.') }}</h2>
                        </div>
                        <i class="bi bi-buildings fs-1 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted">Patrimónios Activos</span>
                            <h2 class="fw-bold mb-0 text-success">{{ number_format($ativos, 0, ',', '.') }}</h2>
                        </div>
                        <i class="bi bi-check-circle fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-start border-danger border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted">Patrimónios Inactivos</span>
                            <h2 class="fw-bold mb-0 text-danger">{{ number_format($inativos, 0, ',', '.') }}</h2>
                        </div>
                        <i class="bi bi-x-circle fs-1 text-danger"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTROS --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-funnel"></i>
                Filtros dos Relatórios
            </h5>
        </div>

        <div class="card-body">

            <form method="GET" action="{{ route('relatorios.index') }}">

                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Data inicial</label>
                        <input type="date"
                               name="data_inicio"
                               class="form-control"
                               value="{{ request('data_inicio') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Data final</label>
                        <input type="date"
                               name="data_fim"
                               class="form-control"
                               value="{{ request('data_fim') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="">Todos</option>
                            <option value="Ativo" @selected(request('estado') === 'Ativo')>Activo</option>
                            <option value="Inativo" @selected(request('estado') === 'Inativo')>Inactivo</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tipo de Património</label>
                        <select name="tipo_patrimonio_id" class="form-select">
                            <option value="">Todos</option>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}"
                                    @selected(request('tipo_patrimonio_id') == $tipo->id)>
                                    {{ $tipo->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Instituição</label>
                        <select name="instituicao_id" class="form-select">
                            <option value="">Todas</option>
                            @foreach($instituicoes as $instituicao)
                                <option value="{{ $instituicao->id }}"
                                    @selected(request('instituicao_id') == $instituicao->id)>
                                    {{ $instituicao->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Modalidade de Titularidade</label>
                        <select name="modalidade" class="form-select">
                            <option value="">Todas</option>
                            <option value="individual" @selected(request('modalidade') === 'individual')>Individual</option>
                            <option value="partilhado" @selected(request('modalidade') === 'partilhado')>Partilhada</option>
                            <option value="familiar" @selected(request('modalidade') === 'familiar')>Familiar</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Forma de Aquisição</label>
                        <select name="forma_aquisicao" class="form-select">
                            <option value="">Todas</option>
                            @foreach(['Compra', 'Doação', 'Herança', 'Construção própria', 'Permuta', 'Outro'] as $forma)
                                <option value="{{ $forma }}"
                                    @selected(request('forma_aquisicao') === $forma)>
                                    {{ $forma }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                            Filtrar
                        </button>

                        <a href="{{ route('relatorios.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Limpar
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- TABELA DE RESULTADOS --}}
    <div class="card shadow-sm">

        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">

            <h5 class="mb-0">
                <i class="bi bi-table"></i>
                Relatório Patrimonial
            </h5>

            <div class="d-flex gap-2">

                <a href="{{ route('relatorios.pdf', request()->query()) }}"
                   class="btn btn-danger btn-sm">
                    <i class="bi bi-file-pdf"></i>
                    Exportar PDF
                </a>

                <a href="{{ route('relatorios.excel', request()->query()) }}"
                   class="btn btn-success btn-sm">
                    <i class="bi bi-file-earmark-excel"></i>
                    Exportar Excel
                </a>

            </div>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Património</th>
                            <th>Tipo</th>
                            <th>Instituição</th>
                            <th>Titulares</th>
                            <th>Estado</th>
                            <th>Data de Registo</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($patrimonios as $patrimonio)

                            <tr>

                                <td>
                                    <strong>{{ $patrimonio->codigo }}</strong>
                                </td>

                                <td>{{ $patrimonio->nome }}</td>

                                <td>
                                    {{ $patrimonio->tipoPatrimonio->nome ?? 'Não definido' }}
                                </td>

                                <td>
                                    {{ $patrimonio->instituicao->sigla ?? $patrimonio->instituicao->nome ?? 'Não definida' }}
                                </td>

                                <td>
                                    @forelse($patrimonio->titularidadesAtivas as $titularidade)

                                        @if($titularidade->pessoa)
                                            {{ $titularidade->pessoa->nome_completo }}
                                        @elseif($titularidade->agregadoFamiliar)
                                            {{ $titularidade->agregadoFamiliar->nome }} (Agregado familiar)
                                        @else
                                            Não identificado
                                        @endif

                                        @if(!$loop->last)
                                            <hr class="my-1">
                                        @endif

                                    @empty
                                        Não definido
                                    @endforelse
                                </td>

                                <td>
                                    @if($patrimonio->estado === 'Ativo')
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-danger">Inactivo</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $patrimonio->created_at?->format('d/m/Y') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-info-circle fs-4 d-block mb-2"></i>
                                    Nenhum património encontrado para os filtros seleccionados.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                <small class="text-muted">
                    A apresentar {{ $patrimonios->firstItem() ?? 0 }}
                    a {{ $patrimonios->lastItem() ?? 0 }}
                    de {{ $patrimonios->total() }} registos.
                </small>

                {{ $patrimonios->links() }}

            </div>

        </div>

    </div>

</div>

@endsection
