
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório Patrimonial - SNRP</title>

    <style>
        @page {
            margin: 25px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #263238;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #174a7e;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .header h1 {
            color: #174a7e;
            font-size: 18px;
            margin: 0 0 5px;
        }

        .header p {
            margin: 3px 0;
            color: #555;
        }

        .summary {
            width: 100%;
            margin-bottom: 18px;
        }

        .summary td {
            width: 33.33%;
            padding: 10px;
            text-align: center;
            border: 1px solid #d5dce3;
        }

        .summary strong {
            display: block;
            font-size: 16px;
            margin-bottom: 4px;
            color: #174a7e;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #174a7e;
            color: white;
            padding: 7px 5px;
            text-align: left;
        }

        table.data td {
            border: 1px solid #d5dce3;
            padding: 6px 5px;
            vertical-align: top;
        }

        table.data tr:nth-child(even) {
            background: #f3f6f9;
        }

        .footer {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 8px;
            color: #666;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>SNRP</h1>
        <p>Sistema de Registo Patrimonial</p>
        <p><strong>RELATÓRIO GERAL DE PATRIMÓNIOS</strong></p>
        <p>Data de emissão: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <strong>{{ $total }}</strong>
                Total de patrimónios
            </td>
            <td>
                <strong>{{ $ativos }}</strong>
                Patrimónios activos
            </td>
            <td>
                <strong>{{ $inativos }}</strong>
                Patrimónios inactivos
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Código</th>
                <th>Património</th>
                <th>Tipo</th>
                <th>Instituição</th>
                <th>Titulares</th>
                <th>Estado</th>
                <th>Registo</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($patrimonios as $patrimonio)
                <tr>
                    <td>{{ $patrimonio->codigo }}</td>

                    <td>{{ $patrimonio->nome }}</td>

                    <td>
                        {{ $patrimonio->tipoPatrimonio?->nome ?? '—' }}
                    </td>

                    <td>
                        {{ $patrimonio->instituicao?->nome ?? '—' }}
                    </td>

                    <td>
                        @forelse ($patrimonio->titularidadesAtivas as $titularidade)
                            @if ($titularidade->pessoa)
                                {{ $titularidade->pessoa->nome_completo }}
                            @elseif ($titularidade->agregadoFamiliar)
                                {{ $titularidade->agregadoFamiliar->nome }}
                            @endif

                            @if (!$loop->last)
                                ,
                            @endif
                        @empty
                            —
                        @endforelse
                    </td>

                    <td>{{ $patrimonio->estado }}</td>

                    <td>
                        {{ $patrimonio->created_at?->format('d/m/Y') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Nenhum património encontrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        SNRP — Sistema de Registo Patrimonial |
        Designed by Infotokes Designer
    </div>

</body>
</html>
