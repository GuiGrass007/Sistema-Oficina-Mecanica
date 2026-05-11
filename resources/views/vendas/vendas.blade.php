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

            <a href="{{ route('vendas.create') }}">Cadastrar Venda</a>
            <a href="{{ route('vendas.gerarRelatorioPdfVendas') }}">Gerar PDF</a>

            <form action="{{route('vendas.index')}}" method="GET">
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
                    <th>Data</th>
                    <th>Valor Total</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vendas as $venda)
                    <tr>
                        <td>{{ $venda->id }}</td>
                        <td>{{ $venda->cliente?->nome }}</td>
                        <td><strong>{{ $venda->data }}</strong></td>
                        <td>{{ $venda->vlr_total }}</td>
                        <td>
                            <a href="{{ route('vendas.show', $venda->id) }}">Visualizar</a>
                            
                            @if($venda->ativo)
                            <form action="{{ route('vendas.destroy', $venda->id) }}" method="POST">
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