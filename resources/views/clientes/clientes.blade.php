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
            <h2>Clientes</h2>

            <a href="{{ route('clientes.create') }}">Cadastrar Cliente</a>
            <a href="{{ route('clientes.gerarRelatorioPdfClientes') }}">Gerar PDF</a>
            

            <form actin="{{route('clientes.index')}}" method="GET">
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
                    <th>Telefone</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->id }}</td>
                        <td>{{ $cliente->nome }}</td>
                        <td><strong>{{ $cliente->telefone }}</strong></td>
                        <td>
                            @if($cliente->ativo)
                                <span>✅</span>
                            @else
                                <span>❌</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('clientes.show', $cliente->id) }}">Visualizar</a>
                            
                            @if($cliente->ativo)
                            <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Tem certeza que deseja desativar este cliente?')" class="desativar">Desativar</button>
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