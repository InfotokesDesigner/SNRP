@extends('layouts.snrp.app')

@section('title', 'Editar Pessoa - SNRP')

@section('page-title', 'Editar Pessoa')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="bi bi-person-gear me-2"></i>
            Editar Pessoa
        </h3>
    </div>

    <form method="POST"
          action="{{ route('pessoas.update', $pessoa) }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Verifique os seguintes erros:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $provinciaNaturalidade = old(
                    'provincia_naturalidade_id',
                    $pessoa->municipioNaturalidade?->provincia_id
                );

                $provinciaResidencia = old(
                    'provincia_residencia_id',
                    $pessoa->municipioResidencia?->provincia_id
                );
            @endphp

            {{-- 1. IDENTIFICAÇÃO PESSOAL --}}

            <h5 class="border-bottom pb-2 mb-3">
                <i class="bi bi-person-vcard me-2"></i>
                Identificação pessoal
            </h5>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <label class="form-label">Código do Cidadão</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $pessoa->codigo_cidadao }}"
                           readonly>
                    <small class="text-muted">
                        Código atribuído automaticamente pelo SNRP.
                    </small>
                </div>

                <div class="col-md-8">
                    <label class="form-label">
                        Nome completo <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="nome_completo"
                           class="form-control"
                           value="{{ old('nome_completo', $pessoa->nome_completo) }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Utilizador associado</label>

                    <select name="user_id" class="form-select">
                        <option value="">Nenhum utilizador associado</option>

                        @if($pessoa->user_id && !$utilizadores->contains('id', $pessoa->user_id))
                            <option value="{{ $pessoa->user_id }}" selected>
                                {{ $pessoa->user?->name ?? 'Utilizador associado' }}
                                — {{ $pessoa->user?->email }}
                            </option>
                        @endif

                        @foreach($utilizadores as $utilizador)
                            <option value="{{ $utilizador->id }}"
                                @selected(old('user_id', $pessoa->user_id) == $utilizador->id)>
                                {{ $utilizador->name }} — {{ $utilizador->email }}
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        Conta de utilizador associada a esta pessoa.
                    </small>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Bilhete de Identidade (BI)</label>
                    <input type="text"
                           name="bi"
                           class="form-control"
                           value="{{ old('bi', $pessoa->bi) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">NIF</label>
                    <input type="text"
                           name="nif"
                           class="form-control"
                           value="{{ old('nif', $pessoa->nif) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Data de nascimento</label>
                    <input type="date"
                           name="data_nascimento"
                           class="form-control"
                            value="{{ old('data_nascimento', $pessoa->data_nascimento ? \Carbon\Carbon::parse($pessoa->data_nascimento)->format('Y-m-d') : '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Sexo</label>
                    <select name="sexo" class="form-select">
                        <option value="">Selecionar...</option>
                        <option value="Masculino"
                            @selected(old('sexo', $pessoa->sexo) === 'Masculino')>
                            Masculino
                        </option>
                        <option value="Feminino"
                            @selected(old('sexo', $pessoa->sexo) === 'Feminino')>
                            Feminino
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nacionalidade</label>
                    <input type="text"
                           name="nacionalidade"
                           class="form-control"
                           value="{{ old('nacionalidade', $pessoa->nacionalidade) }}"
                           placeholder="Ex.: Angolana">
                </div>

            </div>

            {{-- 2. NATURALIDADE E RESIDÊNCIA --}}

            <h5 class="border-bottom pb-2 mb-3">
                <i class="bi bi-geo-alt me-2"></i>
                Naturalidade e residência
            </h5>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label class="form-label">Província de naturalidade</label>
                    <select name="provincia_naturalidade_id"
                            id="provincia_naturalidade_id"
                            class="form-select">

                        <option value="">Selecionar província...</option>

                        @foreach($provincias as $provincia)
                            <option value="{{ $provincia->id }}"
                                @selected($provinciaNaturalidade == $provincia->id)>
                                {{ $provincia->nome }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Município de naturalidade</label>
                    <select name="municipio_naturalidade_id"
                            id="municipio_naturalidade_id"
                            class="form-select">

                        <option value="">Selecionar município...</option>

                        @foreach($municipios as $municipio)
                            <option value="{{ $municipio->id }}"
                                    data-provincia="{{ $municipio->provincia_id }}"
                                @selected(old('municipio_naturalidade_id', $pessoa->municipio_naturalidade_id) == $municipio->id)>
                                {{ $municipio->nome }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Província de residência</label>
                    <select name="provincia_residencia_id"
                            id="provincia_residencia_id"
                            class="form-select">

                        <option value="">Selecionar província...</option>

                        @foreach($provincias as $provincia)
                            <option value="{{ $provincia->id }}"
                                @selected($provinciaResidencia == $provincia->id)>
                                {{ $provincia->nome }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Município de residência</label>
                    <select name="municipio_residencia_id"
                            id="municipio_residencia_id"
                            class="form-select">

                        <option value="">Selecionar município...</option>

                        @foreach($municipios as $municipio)
                            <option value="{{ $municipio->id }}"
                                    data-provincia="{{ $municipio->provincia_id }}"
                                @selected(old('municipio_residencia_id', $pessoa->municipio_residencia_id) == $municipio->id)>
                                {{ $municipio->nome }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Morada actual</label>
                    <textarea name="morada"
                              class="form-control"
                              rows="3"
                              placeholder="Rua, bairro, zona, número da casa...">{{ old('morada', $pessoa->morada) }}</textarea>
                </div>

            </div>

            {{-- 3. INFORMAÇÃO FAMILIAR --}}

            <h5 class="border-bottom pb-2 mb-3">
                <i class="bi bi-people me-2"></i>
                Informação familiar
            </h5>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label class="form-label">Estado civil</label>
                    <select name="estado_civil" class="form-select">

                        <option value="">Selecionar...</option>

                        @foreach([
                            'Solteiro(a)',
                            'Casado(a)',
                            'União de facto',
                            'Divorciado(a)',
                            'Viúvo(a)'
                        ] as $estado)

                            <option value="{{ $estado }}"
                                @selected(old('estado_civil', $pessoa->estado_civil) === $estado)>
                                {{ $estado }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Cônjuge</label>
                    <select name="conjuge_id" class="form-select">

                        <option value="">Nenhum cônjuge associado</option>

                        @foreach($pessoas as $outraPessoa)
                            <option value="{{ $outraPessoa->id }}"
                                @selected(old('conjuge_id', $pessoa->conjuge_id) == $outraPessoa->id)>
                                {{ $outraPessoa->nome_completo }}
                                — {{ $outraPessoa->codigo_cidadao }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

            {{-- 4. PROFISSÃO E CONTACTO DE EMERGÊNCIA --}}

            <h5 class="border-bottom pb-2 mb-3">
                <i class="bi bi-briefcase me-2"></i>
                Profissão e contacto de emergência
            </h5>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <label class="form-label">Profissão</label>
                    <input type="text"
                           name="profissao"
                           class="form-control"
                           value="{{ old('profissao', $pessoa->profissao) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Telefone</label>
                    <input type="text"
                           name="telefone"
                           class="form-control"
                           value="{{ old('telefone', $pessoa->telefone) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">E-mail</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $pessoa->email) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nome do contacto de emergência</label>
                    <input type="text"
                           name="nome_contacto_urgencia"
                           class="form-control"
                           value="{{ old('nome_contacto_urgencia', $pessoa->nome_contacto_urgencia) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Telefone do contacto de emergência</label>
                    <input type="text"
                           name="telefone_contacto_urgencia"
                           class="form-control"
                           value="{{ old('telefone_contacto_urgencia', $pessoa->telefone_contacto_urgencia) }}">
                </div>

            </div>

            {{-- 5. FOTOGRAFIA E ESTADO --}}

            <h5 class="border-bottom pb-2 mb-3">
                <i class="bi bi-camera me-2"></i>
                Fotografia e estado do registo
            </h5>

            <div class="row g-3">

                <div class="col-md-6">

                    <label for="fotografia" class="form-label">
                        Fotografia da Pessoa
                    </label>

                    @if($pessoa->fotografia && \Illuminate\Support\Facades\Storage::disk('public')->exists($pessoa->fotografia))

                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $pessoa->fotografia) }}"
                                 alt="Fotografia de {{ $pessoa->nome_completo }}"
                                 class="img-thumbnail"
                                 style="width: 150px; height: 150px; object-fit: cover;">

                            <p class="text-muted small mt-1">
                                Fotografia actual
                            </p>
                        </div>

                    @else

                        <p class="text-muted">
                            Ainda não existe fotografia registada.
                        </p>

                    @endif

                    <input type="file"
                           name="fotografia"
                           id="fotografia"
                           class="form-control @error('fotografia') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp">

                    @error('fotografia')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Formatos permitidos: JPG, JPEG, PNG e WEBP.
                        Tamanho máximo: 5 MB. Se não escolheres outra imagem,
                        a fotografia actual será mantida.
                    </small>

                </div>

                <div class="col-md-6">

                    <div class="form-check mt-4">
                        <input type="checkbox"
                               name="ativo"
                               value="1"
                               class="form-check-input"
                               id="ativo"
                               @checked(old('ativo', $pessoa->ativo))>

                        <label class="form-check-label" for="ativo">
                            Pessoa activa
                        </label>
                    </div>

                </div>

            </div>

        </div>

        <div class="card-footer d-flex justify-content-between">

            <a href="{{ route('pessoas.index') }}"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Voltar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Atualizar Pessoa
            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    function configurarMunicipios(provinciaId, municipioId) {

        const provincia = document.getElementById(provinciaId);
        const municipio = document.getElementById(municipioId);

        if (!provincia || !municipio) {
            return;
        }

        function filtrarMunicipios(limparSelecao = false) {

            const provinciaSelecionada = provincia.value;
            const opcaoSelecionada = municipio.options[municipio.selectedIndex];

            if (
                limparSelecao &&
                opcaoSelecionada &&
                opcaoSelecionada.dataset.provincia !== provinciaSelecionada
            ) {
                municipio.value = '';
            }

            Array.from(municipio.options).forEach(function (opcao) {

                if (!opcao.value) {
                    opcao.hidden = false;
                    return;
                }

                opcao.hidden = (
                    provinciaSelecionada !== '' &&
                    opcao.dataset.provincia !== provinciaSelecionada
                );

            });
        }

        provincia.addEventListener('change', function () {
            filtrarMunicipios(true);
        });

        filtrarMunicipios();
    }

    configurarMunicipios(
        'provincia_naturalidade_id',
        'municipio_naturalidade_id'
    );

    configurarMunicipios(
        'provincia_residencia_id',
        'municipio_residencia_id'
    );

});
</script>
@endpush
