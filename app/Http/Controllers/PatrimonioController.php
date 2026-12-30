<?php

namespace App\Http\Controllers;

use App\Models\Patrimonio;
use App\Models\Pessoa;
use App\Models\Instituicao;
use App\Models\TipoPatrimonio;
use App\Models\AgregadoFamiliar;
use App\Models\TitularidadePatrimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PatrimonioController extends Controller
{
    /**
     * Lista os patrimónios.
     */
    public function index(Request $request)
    {
        $pesquisa = $request->input('pesquisa');

        $patrimonios = Patrimonio::with([
                'tipoPatrimonio',
                'pessoa',
                'instituicao'
            ])
            ->when($pesquisa, function ($query, $pesquisa) {

                $query->where(function ($q) use ($pesquisa) {

                    $q->where('codigo', 'like', "%{$pesquisa}%")
                        ->orWhere('nome', 'like', "%{$pesquisa}%")
                        ->orWhere('localizacao', 'like', "%{$pesquisa}%");

                });

            })
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view(
            'patrimonios.index',
            compact('patrimonios')
        );
    }


 public function create()
{
    $pessoas = Pessoa::where('ativo', true)
        ->orderBy('nome_completo')
        ->get();

    $agregados = AgregadoFamiliar::with([
            'responsavel',
            'pessoas'
        ])
        ->where('ativo', true)
        ->orderBy('nome')
        ->get();

    $instituicoes = Instituicao::where('ativo', true)
        ->orderBy('nome')
        ->get();

    $tipos = TipoPatrimonio::where('ativo', true)
        ->orderBy('nome')
        ->get();

    return view(
        'patrimonios.create',
        compact(
            'pessoas',
            'agregados',
            'instituicoes',
            'tipos'
        )
    );
}

    /**
     * Guarda um novo património.
     */
    /**
 * Guarda um novo património.
 */

public function store(Request $request)
{
    $validated = $request->validate([
        'tipo_patrimonio_id' => ['required', 'exists:tipo_patrimonios,id'],
        'tipo_titularidade' => ['required', 'in:individual,partilhado,familiar'],
        'instituicao_id' => ['required', 'exists:instituicoes,id'],
        'nome' => ['required', 'string', 'max:255'],
        'descricao' => ['nullable', 'string'],

'forma_aquisicao' => [
    'required',
    'in:Compra,Doação,Herança,Construção própria,Permuta,Outro',
],

'descricao_aquisicao' => [
    'nullable',
    'required_if:forma_aquisicao,Outro',
    'string',
    'max:1000',
],

'localizacao' => ['nullable', 'string'],
        'latitude' => ['nullable', 'numeric', 'between:-90,90'],
        'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        'estado' => ['required', 'in:Ativo,Transferido,Inativo'],
    ]);

    // Validar os titulares conforme a modalidade escolhida.
    if ($validated['tipo_titularidade'] === 'individual') {
        $request->validate([
            'pessoa_id' => ['required', 'exists:pessoas,id'],
        ]);

        $pessoa = Pessoa::where('ativo', true)
            ->findOrFail($request->pessoa_id);

        $titulares = [[
            'pessoa_id' => $pessoa->id,
            'agregado_familiar_id' => null,
            'percentagem' => 100,
            'titular_principal' => true,
        ]];

        $pessoaPrincipalId = $pessoa->id;
    } elseif ($validated['tipo_titularidade'] === 'partilhado') {
        $request->validate([
            'titulares' => ['required', 'array', 'min:2'],
            'titulares.*.pessoa_id' => [
                'required',
                'distinct',
                'exists:pessoas,id',
            ],
            'titulares.*.percentagem' => [
                'required',
                'numeric',
                'gt:0',
                'lte:100',
            ],
        ]);

        $titulares = [];
        $somaPercentagens = 0;

        foreach ($request->titulares as $indice => $titular) {
            $pessoa = Pessoa::where('ativo', true)
                ->findOrFail($titular['pessoa_id']);

            $percentagem = round((float) $titular['percentagem'], 2);
            $somaPercentagens += $percentagem;

            $titulares[] = [
                'pessoa_id' => $pessoa->id,
                'agregado_familiar_id' => null,
                'percentagem' => $percentagem,
                'titular_principal' => $indice === 0,
            ];
        }

        if (round($somaPercentagens, 2) !== 100.00) {
            return back()
                ->withInput()
                ->withErrors([
                    'titulares' => 'A soma das percentagens dos titulares deve ser exactamente 100%.',
                ]);
        }

        $pessoaPrincipalId = $titulares[0]['pessoa_id'];
    } else {
        $request->validate([
            'agregado_familiar_id' => [
                'required',
                'exists:agregados_familiares,id',
            ],
        ]);

        $agregado = AgregadoFamiliar::with('responsavel')
            ->where('ativo', true)
            ->findOrFail($request->agregado_familiar_id);

        if (!$agregado->responsavel || !$agregado->responsavel->ativo) {
            return back()
                ->withInput()
                ->withErrors([
                    'agregado_familiar_id' => 'O agregado familiar não possui um responsável activo.',
                ]);
        }

        $titulares = [[
            'pessoa_id' => null,
            'agregado_familiar_id' => $agregado->id,
            'percentagem' => null,
            'titular_principal' => true,
        ]];

        // Referência de compatibilidade com o cadastro antigo.
        $pessoaPrincipalId = $agregado->responsavel_id;
    }

    // Determinar o prefixo do código.
    $tipo = TipoPatrimonio::findOrFail(
        $validated['tipo_patrimonio_id']
    );

    $prefixos = [
        'Casa' => 'CAS',
        'Terreno' => 'TER',
        'Viatura' => 'VIA',
        'Veículo' => 'VEI',
        'Outro' => 'OUT',
    ];

    $prefixo = $prefixos[$tipo->nome] ?? 'OUT';

    // Gerar o próximo código dentro da transacção.
    $patrimonio = DB::transaction(function () use (
        $validated,
        $prefixo,
        $pessoaPrincipalId,
        $titulares
    ) {
        $ultimoCodigo = Patrimonio::where(
            'codigo',
            'like',
            'SNRP-' . $prefixo . '-%'
        )
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('codigo');

        $numero = $ultimoCodigo
            ? ((int) substr($ultimoCodigo, -6)) + 1
            : 1;

        $codigo = 'SNRP-' . $prefixo . '-' .
            str_pad($numero, 6, '0', STR_PAD_LEFT);

        $patrimonio = Patrimonio::create([
            'codigo' => $codigo,
            'tipo_patrimonio_id' => $validated['tipo_patrimonio_id'],
            'pessoa_id' => $pessoaPrincipalId,
            'instituicao_id' => $validated['instituicao_id'],
            'nome' => $validated['nome'],
           'descricao' => $validated['descricao'] ?? null,
'forma_aquisicao' => $validated['forma_aquisicao'],
'descricao_aquisicao' => $validated['descricao_aquisicao'] ?? null,
'localizacao' => $validated['localizacao'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'estado' => $validated['estado'],
        ]);

        foreach ($titulares as $titular) {
            $patrimonio->titularidades()->create([
                ...$titular,
                'data_inicio' => now()->toDateString(),
                'ativo' => true,
                'observacao' => 'Titularidade registada no cadastro inicial.',
            ]);
        }

        return $patrimonio;
    });

    return redirect()
        ->route('patrimonios.index')
        ->with(
            'success',
            'Património cadastrado com sucesso. Código: ' . $patrimonio->codigo
        );
}



    /**
     * Mostra os dados do património.
     */
    public function show(Patrimonio $patrimonio)
{
    $patrimonio->load([
    'tipoPatrimonio',
    'pessoa',
    'instituicao',

    'titularidades.pessoa',

    'titularidades.agregadoFamiliar.responsavel',
    'titularidades.agregadoFamiliar.membros.pessoa',

    'transferencias.proprietarioAnterior',
    'transferencias.novoProprietario',

    'fotografias',
]);

    $qrCode = QrCode::size(180)
        ->margin(1)
        ->generate(
            url('/consulta-patrimonio/' . $patrimonio->codigo)
        );

    return view(
        'patrimonios.show',
        compact('patrimonio', 'qrCode')
    );
}


    /**
     * Formulário de edição.
     */

public function edit(Patrimonio $patrimonio)
{
    $user = auth()->user();

    $ehAdministrador = (int) $user->role_id === 1;

   
$ehProprietario = false;

if ($user->pessoa) {
    $pessoaId = (int) $user->pessoa->id;

    $ehProprietario = (int) $patrimonio->pessoa_id === $pessoaId
        || $patrimonio->titularidadesAtivas()
            ->where('pessoa_id', $pessoaId)
            ->exists()
        || $patrimonio->titularidadesAtivas()
            ->whereHas('agregadoFamiliar', function ($query) use ($pessoaId) {
                $query->where('responsavel_id', $pessoaId);
            })
            ->exists();
}

if (!$ehAdministrador && !$ehProprietario) {
    abort(403, 'Não tem autorização para editar este património.');
}


    // Carregar as titularidades actualmente activas.
    $patrimonio->load([
        'titularidadesAtivas.pessoa',
        'titularidadesAtivas.agregadoFamiliar',
    ]);

    $pessoas = Pessoa::where('ativo', true)
        ->orderBy('nome_completo')
        ->get();

    $agregados = AgregadoFamiliar::with([
            'responsavel',
            'pessoas'
        ])
        ->where('ativo', true)
        ->orderBy('nome')
        ->get();

    $instituicoes = Instituicao::where('ativo', true)
        ->orderBy('nome')
        ->get();

    $tipos = TipoPatrimonio::where('ativo', true)
        ->orderBy('nome')
        ->get();

    return view(
        'patrimonios.edit',
        compact(
            'patrimonio',
            'pessoas',
            'agregados',
            'instituicoes',
            'tipos'
        )
    );
}


    /**
     * Atualiza um património.
     */
  
public function update(Request $request, Patrimonio $patrimonio)
{
    $user = auth()->user();

    $ehAdministrador = (int) $user->role_id === 1;

    
$ehProprietario = false;

if ($user->pessoa) {
    $pessoaId = (int) $user->pessoa->id;

    $ehProprietario = (int) $patrimonio->pessoa_id === $pessoaId
        || $patrimonio->titularidadesAtivas()
            ->where('pessoa_id', $pessoaId)
            ->exists()
        || $patrimonio->titularidadesAtivas()
            ->whereHas('agregadoFamiliar', function ($query) use ($pessoaId) {
                $query->where('responsavel_id', $pessoaId);
            })
            ->exists();
}

if (!$ehAdministrador && !$ehProprietario) {
    abort(403, 'Não tem autorização para alterar este património.');
}


    // 1. Validar os dados gerais.
    $validated = $request->validate([
        'codigo' => [
            'required',
            'string',
            'max:50',
            'unique:patrimonios,codigo,' . $patrimonio->id,
        ],
        'tipo_patrimonio_id' => [
            'required',
            'exists:tipo_patrimonios,id',
        ],
        'tipo_titularidade' => [
            'required',
            'in:individual,partilhado,familiar',
        ],
        'instituicao_id' => [
            'required',
            'exists:instituicoes,id',
        ],
        'nome' => [
            'required',
            'string',
            'max:255',
        ],
        'descricao' => [
            'nullable',
            'string',
        ],
        
'forma_aquisicao' => [
    'nullable',
    'in:Compra,Doação,Herança,Construção própria,Permuta,Outro',
],
'descricao_aquisicao' => [
    'nullable',
    'required_if:forma_aquisicao,Outro',
    'string',
    'max:1000',
],

        'localizacao' => [
            'nullable',
            'string',
        ],
        'latitude' => [
            'nullable',
            'numeric',
            'between:-90,90',
        ],
        'longitude' => [
            'nullable',
            'numeric',
            'between:-180,180',
        ],
        'estado' => [
            'required',
            'in:Ativo,Transferido,Inativo',
        ],
    ]);

    // 2. Preparar os novos titulares.
    $titulares = [];
    $pessoaPrincipalId = null;

    if ($validated['tipo_titularidade'] === 'individual') {

        $request->validate([
            'pessoa_id' => [
                'required',
                'exists:pessoas,id',
            ],
        ]);

        $pessoa = Pessoa::where('ativo', true)
            ->findOrFail($request->pessoa_id);

        $titulares[] = [
            'pessoa_id' => $pessoa->id,
            'agregado_familiar_id' => null,
            'percentagem' => 100,
            'titular_principal' => true,
        ];

        $pessoaPrincipalId = $pessoa->id;

    } elseif ($validated['tipo_titularidade'] === 'partilhado') {

        $request->validate([
            'titulares' => [
                'required',
                'array',
                'min:2',
            ],
            'titulares.*.pessoa_id' => [
                'required',
                'distinct',
                'exists:pessoas,id',
            ],
            'titulares.*.percentagem' => [
                'required',
                'numeric',
                'gt:0',
                'lte:100',
            ],
        ]);

        $somaPercentagens = 0;

        foreach ($request->titulares as $indice => $titular) {

            $pessoa = Pessoa::where('ativo', true)
                ->findOrFail($titular['pessoa_id']);

            $percentagem = round(
                (float) $titular['percentagem'],
                2
            );

            $somaPercentagens += $percentagem;

            $titulares[] = [
                'pessoa_id' => $pessoa->id,
                'agregado_familiar_id' => null,
                'percentagem' => $percentagem,
                'titular_principal' => $indice === 0,
            ];
        }

        if (round($somaPercentagens, 2) !== 100.00) {
            return back()
                ->withInput()
                ->withErrors([
                    'titulares' => 'A soma das percentagens deve ser exactamente 100%.',
                ]);
        }

        $pessoaPrincipalId = $titulares[0]['pessoa_id'];

    } else {

        $request->validate([
            'agregado_familiar_id' => [
                'required',
                'exists:agregados_familiares,id',
            ],
        ]);

        $agregado = AgregadoFamiliar::with('responsavel')
            ->where('ativo', true)
            ->findOrFail($request->agregado_familiar_id);

        if (!$agregado->responsavel || !$agregado->responsavel->ativo) {
            return back()
                ->withInput()
                ->withErrors([
                    'agregado_familiar_id' => 'O agregado familiar não possui um responsável activo.',
                ]);
        }

        $titulares[] = [
            'pessoa_id' => null,
            'agregado_familiar_id' => $agregado->id,
            'percentagem' => null,
            'titular_principal' => true,
        ];

        // Referência de compatibilidade com o cadastro antigo.
        $pessoaPrincipalId = $agregado->responsavel_id;
    }

    // 3. Actualizar o património e o histórico numa transacção.
    DB::transaction(function () use (
        $patrimonio,
        $validated,
        $titulares,
        $pessoaPrincipalId
    ) {

        $patrimonio->update([
            'codigo' => $validated['codigo'],
            'tipo_patrimonio_id' => $validated['tipo_patrimonio_id'],
            'pessoa_id' => $pessoaPrincipalId,
            'instituicao_id' => $validated['instituicao_id'],
            'nome' => $validated['nome'],
            'descricao' => $validated['descricao'] ?? null,
            
'forma_aquisicao' => $validated['forma_aquisicao']
    ?? $patrimonio->forma_aquisicao,

'descricao_aquisicao' =>
    ($validated['forma_aquisicao'] ?? null) === null
        ? $patrimonio->descricao_aquisicao
        : (
            $validated['forma_aquisicao'] === 'Outro'
                ? ($validated['descricao_aquisicao'] ?? null)
                : null
        ),

            'localizacao' => $validated['localizacao'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'estado' => $validated['estado'],
        ]);

        // Comparar os titulares actuais com os novos.
$normalizarTitulares = function ($lista) {

    return collect($lista)
        ->map(function ($titular) {

            return [
                'pessoa_id' => $titular['pessoa_id'] !== null
                    ? (int) $titular['pessoa_id']
                    : null,

                'agregado_familiar_id' => $titular['agregado_familiar_id'] !== null
                    ? (int) $titular['agregado_familiar_id']
                    : null,

                'percentagem' => $titular['percentagem'] !== null
                    ? number_format((float) $titular['percentagem'], 2, '.', '')
                    : null,

                'titular_principal' => (bool) $titular['titular_principal'],
            ];
        })
        ->sortBy(fn ($item) => json_encode($item))
        ->values()
        ->all();
};

// Obter titularidades activas antes de qualquer alteração.
$atuais = $patrimonio->titularidadesAtivas()
    ->get()
    ->map(fn ($titular) => [
        'pessoa_id' => $titular->pessoa_id,
        'agregado_familiar_id' => $titular->agregado_familiar_id,
        'percentagem' => $titular->percentagem,
        'titular_principal' => $titular->titular_principal,
    ])
    ->all();

$atuaisNormalizados = $normalizarTitulares($atuais);
$novosNormalizados = $normalizarTitulares($titulares);

// Só actualizar o histórico se existir uma alteração real.
if ($atuaisNormalizados !== $novosNormalizados) {

    // Encerrar titulares anteriores sem eliminar o histórico.
    $patrimonio->titularidadesAtivas()->update([
        'ativo' => false,
        'data_fim' => now()->toDateString(),
    ]);

    // Registar os novos titulares.
    foreach ($titulares as $titular) {

        $patrimonio->titularidades()->create([
            ...$titular,
            'data_inicio' => now()->toDateString(),
            'data_fim' => null,
            'ativo' => true,
            'observacao' => 'Titularidade alterada através da edição do património.',
        ]);
    }
}
    });

    return redirect()
        ->route('patrimonios.index')
        ->with(
            'success',
            'Património e titularidade actualizados com sucesso.'
        );
}

/**
 * Consulta pública de um património através do código.
 */
/**
 * Consulta pública de um património através do código.
 */

/**
 * Consulta pública de um património através do código.
 */
public function consultaPublica(string $codigo)
{
    $patrimonio = Patrimonio::with([
        'tipoPatrimonio',
        'instituicao',
        'fotografias',

        'titularidades' => function ($query) {
            $query->where('ativo', true);
        },

        'titularidades.pessoa',

        'titularidades.agregadoFamiliar.responsavel',
        'titularidades.agregadoFamiliar.membros' => function ($query) {
            $query->where('ativo', true);
        },
        'titularidades.agregadoFamiliar.membros.pessoa',
    ])
    ->where('codigo', $codigo)
    ->firstOrFail();

    return view(
        'patrimonios.consulta',
        compact('patrimonio')
    );
}


    /**
     * Elimina um património.
     */
   public function destroy(Patrimonio $patrimonio)
{
    $user = auth()->user();

    $ehAdministrador = (int) $user->role_id === 1;

    $ehProprietario = $user->pessoa
        && (int) $user->pessoa->id === (int) $patrimonio->pessoa_id;

    if (!$ehAdministrador && !$ehProprietario) {
        abort(403, 'Você não tem autorização para eliminar este património.');
    }

    $patrimonio->delete();

    return redirect()
        ->route('patrimonios.index')
        ->with(
            'success',
            'Património eliminado com sucesso.'
        );
}

    /**
 * Consulta pública de um património pelo código.
 */
public function consulta($codigo)
{
    $patrimonio = Patrimonio::with([
        'tipoPatrimonio',
        'pessoa',
        'instituicao'
    ])
    ->where('codigo', $codigo)
    ->first();

    if (!$patrimonio) {
        abort(404, 'Património não encontrado.');
    }

    return view(
        'patrimonios.consulta',
        compact('patrimonio')
    );
}


public function certificado(Patrimonio $patrimonio)
{
    $patrimonio->load([
        'pessoa',
        'tipoPatrimonio',
        'instituicao',

        'titularidades' => function ($query) {
            $query->where('ativo', true);
        },

        'titularidades.pessoa',

        'titularidades.agregadoFamiliar.responsavel',
        'titularidades.agregadoFamiliar.membros' => function ($query) {
            $query->where('ativo', true);
        },
        'titularidades.agregadoFamiliar.membros.pessoa',
    ]);

    return view(
        'patrimonios.certificado',
        compact('patrimonio')
    );
}

}