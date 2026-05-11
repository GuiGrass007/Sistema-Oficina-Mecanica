<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>OS #{{ $ordem->id }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #18206F; padding-bottom: 10px; margin-bottom: 20px; }
        h1 { color: #18206F; margin: 0; }
        .section-title { background: #18206F; color: white; padding: 5px 10px; text-transform: uppercase; font-size: 13px; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #eee; padding: 8px; text-align: left; }
        th { background: #f8f0fb; color: #18206F; }
        .resumo { margin-top: 20px; width: 100%; }
        .total { font-size: 18px; color: #18206F; text-align: right; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h1>MECÂNICA GRASS</h1>
        <p>Ordem de Serviço: #{{ $ordem->id }} | Data: {{ date('d/m/Y H:i', strtotime($ordem->data_hora_entrada)) }}</p>
    </div>

    <table style="border: none;">
        <tr>
            <td style="width: 48%; border: 1px solid #ddd; vertical-align: top;">
                <div style="padding: 10px;">
                    <strong style="color: #18206F;">FUNCIONÁRIO</strong><br>
                    Nome: {{ $ordem->funcionario->nome }} {{ $ordem->funcionario->sobrenome }}<br>
                    Cargo: {{ $ordem->funcionario->cargo }}<br>
                    CPF: {{ $ordem->funcionario->cpf }}
                </div>
            </td>
            <td style="width: 4%; border: none;"></td>
            <td style="width: 48%; border: 1px solid #ddd; vertical-align: top;">
                <div style="padding: 10px;">
                    <strong style="color: #18206F;">VEÍCULO</strong><br>
                    Placa: {{ $ordem->veiculo->placa }}<br>
                    Modelo: {{ $ordem->veiculo->modelo }}<br>
                    Marca: {{ $ordem->veiculo->marca }}
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Descrição do Problema</div>
    <div style="padding: 10px; border: 1px solid #eee;">{{ $ordem->descricao }}</div>

    <div class="section-title">Peças Utilizadas</div>
    <table>
        <thead>
            <tr>
                <th>Peça</th>
                <th>Qtd</th>
                <th>Vlr. Unitário</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ordem->pecas as $item)
            <tr>
                <td>{{ $item->produto?->nome }}</td>
                <td>{{ $item->quantidade }}</td>
                <td>R$ {{ number_format($item->valor_unitario, 2, ',', '.') }}</td>
                <td>R$ {{ number_format($item->quantidade * $item->valor_unitario, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="resumo">
        <p>Mão de Obra: R$ {{ number_format($ordem->vlr_mao_obra, 2, ',', '.') }}</p>
        <p>Total Peças: R$ {{ number_format($ordem->vlr_total_pecas, 2, ',', '.') }}</p>
        <div class="total">TOTAL DA OS: R$ {{ number_format($ordem->valor_total, 2, ',', '.') }}</div>
    </div>

</body>
</html>