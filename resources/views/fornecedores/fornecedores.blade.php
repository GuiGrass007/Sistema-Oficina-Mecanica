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
            <h2>Fornecedores</h2>

            <a href="{{ route('fornecedores.create') }}">Cadastrar Fornecedor</a>
            <a href="{{ route('fornecedores.gerarRelatorioPdfFornecedores') }}">Gerar PDF</a>

            <form actin="{{route('fornecedores.index')}}" method="GET" autocomplete="off">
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
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fornecedores as $fornecedor)
                    <tr>
                        <td>{{ $fornecedor->id }}</td>
                        <td>{{ $fornecedor->nome }}</td>
                        <td>
                            @if($fornecedor->ativo)
                                <span>✅</span>
                            @else
                                <span>❌</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('fornecedores.show', $fornecedor->id) }}">Visualizar</a>
                            
                            @if($fornecedor->ativo)
                            <form action="{{ route('fornecedores.destroy', $fornecedor->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Tem certeza que deseja desativar este fornecedor?')" class="desativar">Desativar</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>