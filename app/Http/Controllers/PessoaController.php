<?php

namespace App\Http\Controllers;

use App\Models\Pessoa;
use App\Models\User;
use App\Models\Provincia;
use App\Models\Municipio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PessoaController extends Controller
{
    /**
     * Lista todas as pessoas.
     */
    public function index(Request $request)
    {
        $query = Pessoa::query();

        if ($request->filled('pesquisa')) {
            $pesquisa = $request->pesquisa;

            $query->where(function ($q) use ($pesquisa) {
                $q->where('nome_completo', 'like', "%{$pesquisa}%")
                    ->orWhere('bi', 'like', "%{$pesquisa}%")
                    ->orWhere('nif', 'like', "%{$pesquisa}%")
                    ->orWhere('telefone', 'like', "%{$pesquisa}%");
            });
        }

        $pessoas = $query
            ->orderBy('nome_completo')
            ->paginate(10)
            ->withQueryString();

        return view('pessoas.index', compact('pessoas'));
    }

    /**
     * Formulário para cadastrar pessoa.
     */
    public function create()
    {
        $utilizadores = User::where('ativo', true)
            ->orderBy('name')
            ->get();

        $provincias = Provincia::where('ativo', true)
            ->orderBy('nome')
            ->get();

        $municipios = Municipio::where('ativo', true)
            ->orderBy('nome')
            ->get();

        $pessoasDisponiveis = Pessoa::orderBy('nome_completo')
            ->get();

        return view('pessoas.create', compact(
            'utilizadores',
            'provincias',
            'municipios',
            'pessoasDisponiveis'
        ));
    }

    /**
     * Guarda uma nova pessoa.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            // Identificação pessoal
            'nome_completo' => 'required|string|max:255',
            'user_id' => 'nullable|exists:users,id',
            'bi' => 'nullable|string|max:30|unique:pessoas,bi',
            'nif' => 'nullable|string|max:30|unique:pessoas,nif',
            'data_nascimento' => 'nullable|date',
            'sexo' => 'nullable|in:Masculino,Feminino',
            'nacionalidade' => 'nullable|string|max:100',

            // Contactos
            'telefone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'morada' => 'nullable|string',

            // Naturalidade
            'provincia_naturalidade_id' => 'nullable|exists:provincias,id',

            'municipio_naturalidade_id' => [
                'nullable',
                Rule::exists('municipios', 'id')
                    ->where('provincia_id', $request->input('provincia_naturalidade_id')),
            ],

            // Residência
            'provincia_residencia_id' => 'nullable|exists:provincias,id',

            'municipio_residencia_id' => [
                'nullable',
                Rule::exists('municipios', 'id')
                    ->where('provincia_id', $request->input('provincia_residencia_id')),
            ],

            // Informação familiar
            'estado_civil' => 'nullable|string|max:50',
            'conjuge_id' => 'nullable|exists:pessoas,id',

            // Profissão e emergência
            'profissao' => 'nullable|string|max:150',
            'nome_contacto_urgencia' => 'nullable|string|max:150',
            'telefone_contacto_urgencia' => 'nullable|string|max:30',

            // Fotografia e estado
            'fotografia' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'ativo' => 'nullable|boolean',
        ]);

        // Remover campos de província, pois não são guardados na tabela pessoas.
        unset(
            $validated['provincia_naturalidade_id'],
            $validated['provincia_residencia_id']
        );

        // Gerar código automático do cidadão.
        $ultimoCodigo = Pessoa::whereNotNull('codigo_cidadao')
            ->orderByDesc('id')
            ->value('codigo_cidadao');

        if ($ultimoCodigo) {
            $numero = (int) substr($ultimoCodigo, -6);
            $novoNumero = $numero + 1;
        } else {
            $novoNumero = 1;
        }

        $validated['codigo_cidadao'] = 'SNRP-PES-' .
            str_pad($novoNumero, 6, '0', STR_PAD_LEFT);

        // Definir estado do cadastro.
        $validated['ativo'] = $request->boolean('ativo');

        // Guardar fotografia.
        if ($request->hasFile('fotografia')) {
            $validated['fotografia'] = $request->file('fotografia')
                ->store('pessoas', 'public');
        }

        // Criar pessoa.
        Pessoa::create($validated);

        return redirect()
            ->route('pessoas.index')
            ->with(
                'success',
                'Pessoa cadastrada com sucesso. Código: ' .
                $validated['codigo_cidadao']
            );
    }

    /**
     * Mostra os dados da pessoa.
     */
    public function show(Pessoa $pessoa)
    {
        $pessoa->load([
            'patrimonios',
            'municipioNaturalidade.provincia',
            'municipioResidencia.provincia',
            'conjuge',
        ]);

        return view('pessoas.show', compact('pessoa'));
    }

    /**
     * Formulário de edição.
     */
    public function edit(Pessoa $pessoa)
    {
        $utilizadores = User::where('ativo', true)
            ->orderBy('name')
            ->get();

        $provincias = Provincia::where('ativo', true)
            ->orderBy('nome')
            ->get();

        $municipios = Municipio::where('ativo', true)
            ->orderBy('nome')
            ->get();

        $pessoas = Pessoa::where('id', '!=', $pessoa->id)
            ->orderBy('nome_completo')
            ->get();

        $pessoa->load([
            'municipioNaturalidade.provincia',
            'municipioResidencia.provincia',
            'conjuge',
        ]);

        return view('pessoas.edit', compact(
            'pessoa',
            'utilizadores',
            'provincias',
            'municipios',
            'pessoas'
        ));
    }

    /**
     * Atualiza uma pessoa.
     */
    public function update(Request $request, Pessoa $pessoa)
    {
        $validated = $request->validate([

            // Identificação pessoal
            'user_id' => [
                'nullable',
                'exists:users,id',
                'unique:pessoas,user_id,' . $pessoa->id,
            ],

            'nome_completo' => 'required|string|max:255',
            'bi' => 'nullable|string|max:30|unique:pessoas,bi,' . $pessoa->id,
            'nif' => 'nullable|string|max:30|unique:pessoas,nif,' . $pessoa->id,
            'data_nascimento' => 'nullable|date',
            'sexo' => 'nullable|in:Masculino,Feminino',
            'nacionalidade' => 'nullable|string|max:100',

            // Contactos
            'telefone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'morada' => 'nullable|string',

            // Naturalidade
            'provincia_naturalidade_id' => 'nullable|exists:provincias,id',

            'municipio_naturalidade_id' => [
                'nullable',
                Rule::exists('municipios', 'id')
                    ->where('provincia_id', $request->input('provincia_naturalidade_id')),
            ],

            // Residência
            'provincia_residencia_id' => 'nullable|exists:provincias,id',

            'municipio_residencia_id' => [
                'nullable',
                Rule::exists('municipios', 'id')
                    ->where('provincia_id', $request->input('provincia_residencia_id')),
            ],

            // Informação familiar
            'estado_civil' => 'nullable|string|max:50',
            'conjuge_id' => 'nullable|exists:pessoas,id',

            // Profissão e emergência
            'profissao' => 'nullable|string|max:150',
            'nome_contacto_urgencia' => 'nullable|string|max:150',
            'telefone_contacto_urgencia' => 'nullable|string|max:30',

            // Fotografia e estado
            'fotografia' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'ativo' => 'nullable|boolean',
        ]);

        // Remover campos de província.
        unset(
            $validated['provincia_naturalidade_id'],
            $validated['provincia_residencia_id']
        );

        // Atualizar estado do cadastro.
        $validated['ativo'] = $request->boolean('ativo');

        // Substituir fotografia, caso seja enviada uma nova.
        if ($request->hasFile('fotografia')) {

            if ($pessoa->fotografia) {
                Storage::disk('public')->delete($pessoa->fotografia);
            }

            $validated['fotografia'] = $request->file('fotografia')
                ->store('pessoas', 'public');
        }

        $pessoa->update($validated);

        return redirect()
            ->route('pessoas.index')
            ->with('success', 'Pessoa atualizada com sucesso.');
    }

    /**
     * Remove uma pessoa.
     */
    public function destroy(Pessoa $pessoa)
    {
        // Impedir eliminação quando existem patrimónios associados.
        if ($pessoa->patrimonios()->exists()) {
            return redirect()
                ->route('pessoas.index')
                ->with(
                    'error',
                    'Esta pessoa possui patrimónios associados e não pode ser eliminada.'
                );
        }

        // Apagar fotografia.
        if ($pessoa->fotografia) {
            Storage::disk('public')->delete($pessoa->fotografia);
        }

        $pessoa->delete();

        return redirect()
            ->route('pessoas.index')
            ->with('success', 'Pessoa eliminada com sucesso.');
    }

    /**
     * Biblioteca patrimonial de uma pessoa.
     */
    public function bibliotecaPatrimonial(Pessoa $pessoa)
    {
        $pessoa->load([
            'patrimonios' => function ($query) {
                $query->with('tipoPatrimonio')
                    ->orderBy('codigo');
            },
        ]);

        return view(
            'pessoas.biblioteca-patrimonial',
            compact('pessoa')
        );
    }

    /**
     * Pesquisa na biblioteca patrimonial.
     */
    public function biblioteca(Request $request)
    {
        $termo = trim($request->input('q', ''));

        $pessoas = collect();

        if ($termo !== '') {
            $pessoas = Pessoa::query()
                ->withCount('patrimonios')
                ->where(function ($query) use ($termo) {

                    $query->where('nome_completo', 'like', "%{$termo}%")
                        ->orWhere('nif', 'like', "%{$termo}%")
                        ->orWhere('codigo_cidadao', 'like', "%{$termo}%");

                    if (is_numeric($termo)) {
                        $query->orWhere('id', (int) $termo);
                    }
                })
                ->orderBy('nome_completo')
                ->get();
        }

        return view(
            'biblioteca-patrimonial.index',
            compact('pessoas', 'termo')
        );
    }
}
