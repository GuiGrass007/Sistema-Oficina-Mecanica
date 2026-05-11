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
            <h2>Funcionários</h2>

            <a href="{{ route('funcionarios.create') }}">Cadastrar Funcionário</a>
            <a href="{{ route('funcionarios.gerarRelatorioPdfFuncionarios') }}">Gerar PDF</a>

            <form actin="{{route('funcionarios.index')}}" method="GET">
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
                    <th>Cargo</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($funcionarios as $funcionario)
                    <tr>
                        <td>{{ $funcionario->id }}</td>
                        <td>{{ $funcionario->nome }}</td>
                        <td><strong>{{ $funcionario->cargo }}</strong></td>
                        <td>
                            @if($funcionario->ativo)
                                <span>✅</span>
                            @else
                                <span>❌</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('funcionarios.show', $funcionario->id) }}">Visualizar</a>
                            
                            @if($funcionario->ativo)
                            <form action="{{ route('funcionarios.destroy', $funcionario->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Tem certeza que deseja desativar este funcionário?')" class="desativar">Desativar</button>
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