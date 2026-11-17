
@extends('layouts.snrp.app')

@section('title', 'Nova Pessoa - SNRP')

@section('page-title', 'Nova Pessoa')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="bi bi-person-plus me-2"></i>
            Cadastrar Pessoa
        </h3>
    </div>

    <form method="POST" action="{{ route('pessoas.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="card-body">

            {{-- ERROS DE VALIDAÇÃO --}}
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

            {{-- 1. IDENTIFICAÇÃO PESSOAL --}}
            <h5 class="text-primary border-bottom pb-2 mb-3">
                <i class="bi bi-person-vcard me-2"></i>
                1. Identificação pessoal
            </h5>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <label class="form-label">Código do Cidadão</label>
                    <input type="text" class="form-control"
                           value="Gerado automaticamente pelo SNRP"
                           disabled>
                    <small class="text-muted">
                        Código único atribuído após o registo.
                    </small>
                </div>

                <div class="col-md-8">
                    <label class="form-label">
                        Nome completo <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="nome_completo"
                           class="form-control @error('nome_completo') is-invalid @enderror"
                           value="{{ old('nome_completo') }}" required>
                    @error('nome_completo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Utilizador associado</label>
                    <select name="user_id" class="form-select">
                        <option value="">Nenhum utilizador associado</option>
                        @foreach($utilizadores as $utilizador)
                            <option value="{{ $utilizador->id }}"
                                @selected(old('user_id') == $utilizador->id)>
                                {{ $utilizador->name }} — {{ $utilizador->email }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">
                        Conta de acesso ao SNRP, quando existir.
                    </small>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Bilhete de Identidade (BI)</label>
                    <input type="text" name="bi"
                           class="form-control @error('bi') is-invalid @enderror"
                           value="{{ old('bi') }}">
                    @error('bi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">NIF</label>
                    <input type="text" name="nif"
                           class="form-control @error('nif') is-invalid @enderror"
                           value="{{ old('nif') }}">
                    @error('nif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Data de nascimento</label>
                    <input type="date" name="data_nascimento"
                           class="form-control"
                           value="{{ old('data_nascimento') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Sexo</label>
                    <select name="sexo" class="form-select">
                        <option value="">Selecionar...</option>
                        <option value="Masculino"
                            @selected(old('sexo') === 'Masculino')>
                            Masculino
                        </option>
                        <option value="Feminino"
                            @selected(old('sexo') === 'Feminino')>
                            Feminino
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nacionalidade</label>
                    <input type="text" name="nacionalidade"
                           class="form-control"
                           value="{{ old('nacionalidade') }}"
                           placeholder="Ex.: Angolana">
                </div>

            </div>

            {{-- 2. NATURALIDADE E RESIDÊNCIA --}}
            <h5 class="text-primary border-bottom pb-2 mb-3">
                <i class="bi bi-geo-alt me-2"></i>
                2. Naturalidade e residência
            </h5>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label class="form-label">Província de naturalidade</label>
                    <select id="provincia_naturalidade" class="form-select">
                        <option value="">Selecionar província...</option>
                        @foreach($provincias as $provincia)
                            <option value="{{ $provincia->id }}"
                                @selected(old('provincia_naturalidade_id') == $provincia->id)>
                                {{ $provincia->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Município de naturalidade</label>
                    <select id="municipio_naturalidade_id"
                            name="municipio_naturalidade_id"
                            class="form-select">
                        <option value="">Selecionar município...</option>
                        @foreach($municipios as $municipio)
                            <option value="{{ $municipio->id }}"
                                    data-provincia="{{ $municipio->provincia_id }}"
                                @selected(old('municipio_naturalidade_id') == $municipio->id)>
                                {{ $municipio->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Província de residência</label>
                    <select id="provincia_residencia" class="form-select">
                        <option value="">Selecionar província...</option>
                        @foreach($provincias as $provincia)
                            <option value="{{ $provincia->id }}"
                                @selected(old('provincia_residencia_id') == $provincia->id)>
                                {{ $provincia->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Município de residência</label>
                    <select id="municipio_residencia_id"
                            name="municipio_residencia_id"
                            class="form-select">
                        <option value="">Selecionar município...</option>
                        @foreach($municipios as $municipio)
                            <option value="{{ $municipio->id }}"
                                    data-provincia="{{ $municipio->provincia_id }}"
                                @selected(old('municipio_residencia_id') == $municipio->id)>
                                {{ $municipio->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Morada completa</label>
                    <textarea name="morada" class="form-control" rows="2"
                              placeholder="Rua, bairro, zona, número da casa...">{{ old('morada') }}</textarea>
                </div>

            </div>

            {{-- 3. INFORMAÇÃO FAMILIAR --}}
            <h5 class="text-primary border-bottom pb-2 mb-3">
                <i class="bi bi-people me-2"></i>
                3. Informação familiar
            </h5>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <label class="form-label">Estado civil</label>
                    <select name="estado_civil" class="form-select">
                        <option value="">Selecionar...</option>
                        @foreach(['Solteiro(a)', 'Casado(a)', 'União de facto', 'Divorciado(a)', 'Viúvo(a)'] as $estado)
                            <option value="{{ $estado }}"
                                @selected(old('estado_civil') === $estado)>
                                {{ $estado }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Cônjuge</label>
                    <select name="conjuge_id" class="form-select">
                        <option value="">Nenhum cônjuge associado</option>
                        @foreach($pessoas as $pessoa)
                            <option value="{{ $pessoa->id }}"
                                @selected(old('conjuge_id') == $pessoa->id)>
                                {{ $pessoa->nome_completo }}
                                — {{ $pessoa->codigo_cidadao }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">
                        Seleccione uma pessoa já cadastrada no SNRP.
                    </small>
                </div>

            </div>

            {{-- 4. PROFISSÃO E CONTACTO DE EMERGÊNCIA --}}
            <h5 class="text-primary border-bottom pb-2 mb-3">
                <i class="bi bi-telephone me-2"></i>
                4. Profissão e contacto de emergência
            </h5>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <label class="form-label">Profissão</label>
                    <input type="text" name="profissao"
                           class="form-control"
                           value="{{ old('profissao') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Telefone principal</label>
                    <input type="text" name="telefone"
                           class="form-control"
                           value="{{ old('telefone') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ old('email') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Nome do contacto de emergência
                    </label>
                    <input type="text" name="nome_contacto_urgencia"
                           class="form-control"
                           value="{{ old('nome_contacto_urgencia') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Telefone do contacto de emergência
                    </label>
                    <input type="text" name="telefone_contacto_urgencia"
                           class="form-control"
                           value="{{ old('telefone_contacto_urgencia') }}">
                </div>

            </div>

            {{-- 5. FOTOGRAFIA E ESTADO --}}
            <h5 class="text-primary border-bottom pb-2 mb-3">
                <i class="bi bi-camera me-2"></i>
                5. Fotografia e estado do cadastro
            </h5>

            <div class="row g-3">

                <div class="col-md-8">
                    <label for="fotografia" class="form-label">
                        Fotografia da Pessoa
                    </label>
                    <input type="file" name="fotografia" id="fotografia"
                           class="form-control @error('fotografia') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp">
                    @error('fotografia')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        Formatos permitidos: JPG, JPEG, PNG e WEBP.
                        Tamanho máximo: 5 MB.
                    </small>
                </div>

                <div class="col-md-4 d-flex align-items-center">
                    <div class="form-check mt-3">
                        <input type="checkbox" name="ativo" value="1"
                               class="form-check-input" id="ativo"
                               @checked(old('ativo', true))>
                        <label class="form-check-label" for="ativo">
                            Pessoa activa
                        </label>
                    </div>
                </div>

            </div>

        </div>

        <div class="card-footer d-flex justify-content-between">

            <a href="{{ route('pessoas.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Voltar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Guardar Pessoa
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

        if (!provincia || !municipio) return;

        function municipioNaoPertence() {
            const selecionado = municipio.options[municipio.selectedIndex];

            return selecionado &&
                selecionado.value !== '' &&
                selecionado.dataset.provincia !== provincia.value;
        }

        function filtrarMunicipios() {

            const provinciaSelecionada = provincia.value;

            Array.from(municipio.options).forEach(function (option, index) {

                if (index === 0) return;

                const pertence =
                    option.dataset.provincia === provinciaSelecionada;

                option.hidden = !pertence;
                option.disabled = !pertence;
            });

            if (municipioNaoPertence()) {
                municipio.value = '';
            }
        }

        // Recupera a província quando já existe um município seleccionado.
        if (!provincia.value && municipio.value) {
            const selecionado = municipio.options[municipio.selectedIndex];

            if (selecionado) {
                provincia.value = selecionado.dataset.provincia || '';
            }
        }

        provincia.addEventListener('change', filtrarMunicipios);

        filtrarMunicipios();
    }

    configurarMunicipios(
        'provincia_naturalidade',
        'municipio_naturalidade_id'
    );

    configurarMunicipios(
        'provincia_residencia',
        'municipio_residencia_id'
    );

});
</script>
@endpush
