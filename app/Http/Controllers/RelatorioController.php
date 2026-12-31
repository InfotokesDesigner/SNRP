<?php

namespace App\Http\Controllers;

use App\Models\Patrimonio;
use App\Models\TipoPatrimonio;
use App\Models\Instituicao;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class RelatorioController extends Controller
{
    /**
     * Construir consulta com os filtros dos relatórios.
     */
    private function construirConsulta(Request $request)
    {
        $query = Patrimonio::with([
            'tipoPatrimonio',
            'instituicao',
            'titularidadesAtivas.pessoa',
            'titularidadesAtivas.agregadoFamiliar'
        ]);

        // Filtro por período de registo
        if ($request->filled('data_inicio')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->data_inicio
            );
        }

        if ($request->filled('data_fim')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->data_fim
            );
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Filtro por tipo de património
        if ($request->filled('tipo_patrimonio_id')) {
            $query->where(
                'tipo_patrimonio_id',
                $request->tipo_patrimonio_id
            );
        }

        // Filtro por instituição
        if ($request->filled('instituicao_id')) {
            $query->where(
                'instituicao_id',
                $request->instituicao_id
            );
        }

        // Filtro por forma de aquisição
        if ($request->filled('forma_aquisicao')) {
            $query->where(
                'forma_aquisicao',
                $request->forma_aquisicao
            );
        }

        // Filtro por modalidade de titularidade
        if ($request->modalidade === 'individual') {
            $query->whereHas(
                'titularidadesAtivas',
                fn ($q) => $q->whereNotNull('pessoa_id')
                    ->whereNull('agregado_familiar_id'),
                '=',
                1
            )->whereDoesntHave(
                'titularidadesAtivas',
                fn ($q) => $q->whereNotNull('agregado_familiar_id')
            );
        }

        if ($request->modalidade === 'partilhado') {
            $query->whereHas(
                'titularidadesAtivas',
                fn ($q) => $q->whereNotNull('pessoa_id')
                    ->whereNull('agregado_familiar_id'),
                '>=',
                2
            )->whereDoesntHave(
                'titularidadesAtivas',
                fn ($q) => $q->whereNotNull('agregado_familiar_id')
            );
        }

        if ($request->modalidade === 'familiar') {
            $query->whereHas(
                'titularidadesAtivas',
                fn ($q) => $q->whereNotNull('agregado_familiar_id')
                    ->whereNull('pessoa_id'),
                '=',
                1
            )->whereDoesntHave(
                'titularidadesAtivas',
                fn ($q) => $q->whereNotNull('pessoa_id')
            );
        }

        return $query;
    }

    /**
     * Página principal dos relatórios.
     */
    public function index(Request $request)
    {
        $query = $this->construirConsulta($request);

        $total = (clone $query)->count();

        $ativos = (clone $query)
            ->where('estado', 'Ativo')
            ->count();

        $inativos = (clone $query)
            ->where('estado', 'Inativo')
            ->count();

        $patrimonios = $query
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $tipos = TipoPatrimonio::orderBy('nome')->get();

        $instituicoes = Instituicao::orderBy('nome')->get();

        return view('relatorios.index', compact(
            'patrimonios',
            'tipos',
            'instituicoes',
            'total',
            'ativos',
            'inativos'
        ));
    }

    /**
     * Exportar relatório em PDF.
     */
    public function exportarPdf(Request $request)
    {
        $query = $this->construirConsulta($request);

        $total = (clone $query)->count();

        $ativos = (clone $query)
            ->where('estado', 'Ativo')
            ->count();

        $inativos = (clone $query)
            ->where('estado', 'Inativo')
            ->count();

        $patrimonios = $query
            ->orderByDesc('created_at')
            ->get();

        $pdf = Pdf::loadView('relatorios.pdf', compact(
            'patrimonios',
            'total',
            'ativos',
            'inativos'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('relatorio-patrimonial-snrp.pdf');
    }

    /**
     * Exportar relatório para Excel (CSV).
     */
    public function exportarExcel(Request $request)
    {
        $query = $this->construirConsulta($request);

        $patrimonios = $query
            ->orderByDesc('created_at')
            ->get();

        $nomeFicheiro = 'relatorio-patrimonial-snrp.csv';

        return response()->streamDownload(function () use ($patrimonios) {

            $ficheiro = fopen('php://output', 'w');

            // BOM para reconhecimento correcto de caracteres no Excel
            fwrite($ficheiro, "\xEF\xBB\xBF");

            // Cabeçalhos
            fputcsv($ficheiro, [
                'Código',
                'Património',
                'Tipo',
                'Instituição',
                'Titulares',
                'Estado',
                'Forma de Aquisição',
                'Localização',
                'Data de Registo'
            ], ';');

            foreach ($patrimonios as $patrimonio) {

                $titulares = [];

                foreach ($patrimonio->titularidadesAtivas as $titularidade) {

                    if ($titularidade->pessoa) {
                        $titulares[] = $titularidade->pessoa->nome_completo;
                    } elseif ($titularidade->agregadoFamiliar) {
                        $titulares[] = $titularidade->agregadoFamiliar->nome;
                    }
                }

                fputcsv($ficheiro, [
                    $patrimonio->codigo,
                    $patrimonio->nome,
                    $patrimonio->tipoPatrimonio?->nome ?? '',
                    $patrimonio->instituicao?->nome ?? '',
                    implode(', ', $titulares),
                    $patrimonio->estado,
                    $patrimonio->forma_aquisicao ?? '',
                    $patrimonio->localizacao ?? '',
                    $patrimonio->created_at?->format('d/m/Y') ?? ''
                ], ';');
            }

            fclose($ficheiro);

        }, $nomeFicheiro, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

}
