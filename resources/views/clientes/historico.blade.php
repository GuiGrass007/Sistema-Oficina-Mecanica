<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mecânica Grass</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>
    <div id="lateral">
        <div class="logo-sidebar">
            MECÂNICA <span>GRASS</span>
        </div>
        <a href="/">Início</a>
        <a href="{{ route('veiculos.index') }}">Veículos</a>
        <a href="{{ route('clientes.index') }}">Clientes</a>
        <a href="{{ route('vendas.index') }}">Vendas</a>
        <a href="{{ route('os.index') }}">Ordens de Serviço</a>
        <a href="{{ route('pecas_prod.index') }}">Estoque</a>
        <a href="{{ route('funcionarios.index') }}">Funcionários</a>
        <a href="{{ route('fornecedores.index') }}">Fornecedores</a>
    </div>

    <div id="central">
    <h2>Histórico do cliente: {{ $cliente->nome }} {{ $cliente->sobrenome }}</h2>
    <hr>


    <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Veículo</th>
                    <th>Placa</th>
                    <th>Data de Entrada</th>
                    <th>Data de Saída</th>
                    <th>Funcionário</th>
                    <th>Status</th>
                    <th>Valor Total</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cliente->os as $ordem)
                    <tr>
                        <td>{{ $ordem->id }}</td>
                        <td>{{ $ordem->veiculo->modelo}}</td>
                        <td>{{ $ordem->veiculo->placa}}</td>
                        <td>{{ $ordem->data_hora_entrada }}</td>
                        <td>{{ $ordem->data_hora_saida }}</td>
                        <td>{{ $ordem->funcionario->nome }}</td>
                        <td>{{ $ordem->status }}</td>
                        <td>{{ $ordem->valor_total }}</td>
                        <td><a href="{{ route('os.show', $ordem->id) }}">Visualizar</a></td>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    

    <a href="{{ route('clientes.index')}}">Voltar</a>
</div>
</body>
</html>