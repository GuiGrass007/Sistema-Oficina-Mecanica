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
            <h2>Veículos</h2>

            <a href="{{ route('veiculos.create') }}">Cadastrar Veículo</a>
            <a href="{{ route('veiculos.gerarRelatorioPdfVeiculos') }}">Gerar PDF</a>

            <form action="{{route('veiculos.index')}}" method="GET">
                <input type="text" name="pesquisav" placeholder="Pesquisar por placa" value="{{request('pesquisav')}}">
                <button type="submit" class="buscar">Buscar</button>
            </form>
        </header>
        
        <hr>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Placa</th>
                    <th>Modelo</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($veiculos as $veiculo)
                    <tr>
                        <td>{{ $veiculo->id }}</td>
                        <td>{{ $veiculo->cliente?->nome }}</td>
                        <td><strong>{{ $veiculo->placa }}</strong></td>
                        <td>{{ $veiculo->modelo }}</td>
                        <td>
                            @if ($veiculo->ativo)
                                ✅
                            @else
                                ❌
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('veiculos.show', $veiculo->id) }}">Visualizar</a>
                            
                            @if($veiculo->ativo)
                            <form action="{{ route('veiculos.destroy', $veiculo->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Tem certeza que deseja desativar este veículo?')" class="desativar">Desativar</button>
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