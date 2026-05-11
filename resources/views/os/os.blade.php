<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mecânica Grass</title>
    <link rel="stylesheet" href="{{asset('css/index.css')}}">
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
        <header>
            <h2>Ordens de Serviço</h2>

            <a href="{{ route('os.create') }}">Cadastrar Ordem de Serviço</a>
            <a href="{{ route('os.gerarRelatorioPdfOs') }}">Gerar PDF</a>

            <form actin="{{route('os.index')}}" method="GET">
                <input type="text" name="pesquisav" placeholder="Pesquisar por nome" value="{{request('pesquisav')}}">
                <button type="submit" class="buscar">Buscar</button>
            </form>
        </header>
        
        <hr>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data/Hora de entrada</th>
                    <th>Valor Total</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($os as $ordem)
                    <tr>
                        <td>{{ $ordem->id }}</td>
                        <td>{{ $ordem->data_hora_entrada }}</td>
                        <td>{{ $ordem->valor_total }}</td>
                        <td>{{ $ordem->status }}</td>
                        <td>
                            <a href="{{ route('os.show', $ordem->id) }}">Visualizar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>