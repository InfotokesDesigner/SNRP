<?php

namespace App\Http\Controllers;

use App\Models\AgregadoFamiliar;
use App\Models\MembroAgregadoFamiliar;
use App\Models\Pessoa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgregadoFamiliarController extends Controller
{
    public function index(Request $request)
    {
        $pesquisa = $request->input('pesquisa');

        $agregados = AgregadoFamiliar::with('responsavel')
            ->withCount([
                'membros as membros_ativos_count' => function ($query) {
                    $query->where('ativo', true);
                }
            ])
            ->when($pesquisa, function ($query, $pesquisa) {
                $query->where(function ($q) use ($pesquisa) {
                    $q->where('codigo', 'like', "%{$pesquisa}%")
                        ->orWhere('nome', 'like', "%{$pesquisa}%")
                        ->orWhereHas('responsavel', function ($r) use ($pesquisa) {
                            $r->where('nome_completo', 'like', "%{$pesquisa}%");
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('agregados-familiares.index', compact(
            'agregados',
            'pesquisa'
        ));
    }

    public function create()
    {
        $pessoas = Pessoa::where('ativo', true)
            ->orderBy('nome_completo')
            ->get();

        return view('agregados-familiares.create', compact('pessoas'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'responsavel_id' => 'required|integer|exists:pessoas,id',
            'membros' => 'required|array|min:1',
            'membros.*.pessoa_id' => 'required|integer|distinct|exists:pessoas,id',
            'membros.*.parentesco' => 'required|string|max:50',
            'membros.*.data_entrada' => 'nullable|date',
            'membros.*.observacao' => 'nullable|string|max:1000',
        ]);

        $responsavelIncluido = collect($dados['membros'])
            ->contains('pessoa_id', (int) $dados['responsavel_id']);

        if (!$responsavelIncluido) {
            return back()
                ->withInput()
                ->withErrors([
                    'membros' => 'O responsável deve fazer parte dos membros do agregado familiar.'
                ]);
        }

        DB::transaction(function () use ($dados) {
            $agregado = AgregadoFamiliar::create([
                'codigo' => $this->gerarCodigo(),
                'nome' => $dados['nome'],
                'responsavel_id' => $dados['responsavel_id'],
                'ativo' => true,
            ]);

            foreach ($dados['membros'] as $membro) {
                MembroAgregadoFamiliar::create([
                    'agregado_familiar_id' => $agregado->id,
                    'pessoa_id' => $membro['pessoa_id'],
                    'parentesco' => $membro['parentesco'],
                    'data_entrada' => $membro['data_entrada'] ?? now()->toDateString(),
                    'observacao' => $membro['observacao'] ?? null,
                    'ativo' => true,
                ]);
            }
        });

        return redirect()
            ->route('agregados-familiares.index')
            ->with('success', 'Agregado familiar criado com sucesso.');
    }

    public function show(AgregadoFamiliar $agregadoFamiliar)
    {
        $agregadoFamiliar->load([
            'responsavel',
            'membros.pessoa',
        ]);

        return view('agregados-familiares.show', compact('agregadoFamiliar'));
    }

    public function edit(AgregadoFamiliar $agregadoFamiliar)
    {
        $agregadoFamiliar->load([
            'responsavel',
            'membros.pessoa',
        ]);

        $pessoas = Pessoa::where('ativo', true)
            ->orderBy('nome_completo')
            ->get();

        return view('agregados-familiares.edit', compact(
            'agregadoFamiliar',
            'pessoas'
        ));
    }

    public function update(Request $request, AgregadoFamiliar $agregadoFamiliar)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'responsavel_id' => 'required|integer|exists:pessoas,id',
            'membros' => 'required|array|min:1',
            'membros.*.pessoa_id' => 'required|integer|distinct|exists:pessoas,id',
            'membros.*.parentesco' => 'required|string|max:50',
            'membros.*.data_entrada' => 'nullable|date',
            'membros.*.observacao' => 'nullable|string|max:1000',
        ]);

        $responsavelIncluido = collect($dados['membros'])
            ->contains('pessoa_id', (int) $dados['responsavel_id']);

        if (!$responsavelIncluido) {
            return back()
                ->withInput()
                ->withErrors([
                    'membros' => 'O responsável deve fazer parte dos membros do agregado familiar.'
                ]);
        }

        DB::transaction(function () use ($dados, $agregadoFamiliar) {
            $agregadoFamiliar->update([
                'nome' => $dados['nome'],
                'responsavel_id' => $dados['responsavel_id'],
            ]);

            $membrosAtivos = $agregadoFamiliar->membros()
                ->where('ativo', true)
                ->get();

            $idsSelecionados = collect($dados['membros'])
                ->pluck('pessoa_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            // Desactivar membros que foram retirados.
            foreach ($membrosAtivos as $membroExistente) {
                if (!in_array((int) $membroExistente->pessoa_id, $idsSelecionados)) {
                    $membroExistente->update([
                        'ativo' => false,
                        'data_saida' => now()->toDateString(),
                    ]);
                }
            }

            foreach ($dados['membros'] as $membro) {
                $membroExistente = $membrosAtivos->firstWhere(
                    'pessoa_id',
                    (int) $membro['pessoa_id']
                );

                if ($membroExistente) {
                    $membroExistente->update([
                        'parentesco' => $membro['parentesco'],
                        'data_entrada' => $membro['data_entrada']
                            ?? $membroExistente->data_entrada,
                        'observacao' => $membro['observacao'] ?? null,
                    ]);
                } else {
                    MembroAgregadoFamiliar::create([
                        'agregado_familiar_id' => $agregadoFamiliar->id,
                        'pessoa_id' => $membro['pessoa_id'],
                        'parentesco' => $membro['parentesco'],
                        'data_entrada' => $membro['data_entrada'] ?? now()->toDateString(),
                        'observacao' => $membro['observacao'] ?? null,
                        'ativo' => true,
                    ]);
                }
            }
        });

        return redirect()
            ->route('agregados-familiares.show', $agregadoFamiliar)
            ->with('success', 'Agregado familiar actualizado com sucesso.');
    }

    private function gerarCodigo(): string
    {
        $ultimoCodigo = AgregadoFamiliar::orderByDesc('id')
            ->value('codigo');

        $numero = $ultimoCodigo
            ? ((int) substr($ultimoCodigo, -6)) + 1
            : 1;

        return 'SNRP-AGF-' . str_pad($numero, 6, '0', STR_PAD_LEFT);
    }
}

