<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #18206F; padding-bottom: 10px; margin-bottom: 20px; }
        h1 { color: #18206F; margin: 0; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #18206F; color: white; padding: 10px; text-transform: uppercase; font-size: 10px; }
        td { border: 1px solid #eee; padding: 8px; text-align: center; }
        tr:nth-child(even) { background-color: #F8F0FB; }
        .footer { margin-top: 30px; text-align: right; font-weight: bold; color: #18206F; }
    </style>
</head>
<body>

    <div class="header">
        <h1>MECÂNICA GRASS</h1>
        <p>Histórico de Serviços: <strong>{{ $veiculo->modelo }}</strong></p>
        <p>Cliente: {{$veiculo->cliente->nome }} {{$veiculo->cliente->sobrenome }}</p>
        <p>CPF: {{ $veiculo->cliente->cpf_cnpj }} | Gerado em: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Placa</th>
                <th>Modelo</th>
                <th>Data de Entrada</th>
                <th>Data de Saída</th>
                <th>Status</th>
                <th>Valor Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($veiculo->os as $ordem)
                <tr>
                    <td>{{ $ordem->id }}</td>
                    <td>{{ $ordem->veiculo?->placa }}</td>
                    <td>{{ $ordem->veiculo?->modelo }}</td>
                    <td>{{ date('d/m/Y', strtotime($ordem->data_hora_entrada)) }}</td>
                    <td>{{ date('d/m/Y', strtotime($ordem->data_hora_saida)) }}</td>
                    <td>{{ $ordem->status }}</td>
                    <td>R$ {{ $ordem->valor_total }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total de Ordens Realizadas: {{ $veiculo->os->count() }}
    </div>

</body>
</html>