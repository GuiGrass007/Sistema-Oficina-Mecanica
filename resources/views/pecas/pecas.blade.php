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
            <h2>Estoque</h2>

            <a href="{{ route('pecas_prod.create') }}">Cadastrar Novo Produto</a>
            <a href="{{ route('pecas_prod.gerarRelatorioPdfPecas') }}">Gerar PDF</a>

            <form actin="{{route('pecas_prod.index')}}" method="GET">
                <input type="text" name="pesquisav" placeholder="Pesquisar por nome" value="{{request('pesquisav')}}">
                <button type="submit" class="buscar">Buscar</button>
            </form>
        </header>
        
        <hr>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Código</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pecas as $peca)
                    <tr>
                        <td>{{ $peca->id }}</td>
                        <td>{{ $peca->nome }}</td>
                        <td>{{ $peca->codigo }}</td>
                        <td>
                            @if ($peca->quantidade == 0)
                                ❌
                            @elseif ($peca->quantidade <= 20)
                                ⚠️
                            @else
                                ✅
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('pecas_prod.show', $peca->id) }}">Visualizar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>