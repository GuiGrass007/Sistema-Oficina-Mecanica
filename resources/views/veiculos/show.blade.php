<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mecânica Grass</title>
    <link rel="stylesheet" href="{{ asset('css/show.css') }}">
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
    <h2>Ficha do Veículo: {{ $veiculo->placa }}</h2>
    <a href="{{ route('veiculos.edit', $veiculo->id) }}" >EDITAR DADOS</a>
    <a href="{{ route('veiculos.historico', $veiculo->id) }}">Histórico</a>
    <a href="{{ route('veiculos.index')}}">Voltar</a>
    <hr>

    <div>
        <h3>Veículo</h3>
        <p><strong>Placa:</strong> {{ $veiculo->placa }}</p>
        <p><strong>Modelo:</strong> {{ $veiculo->modelo }}</p>
        <p><strong>Marca:</strong> {{ $veiculo->marca }}</p>
        <p><strong>Ano:</strong> {{ $veiculo->ano }}</p>
        <p><strong>Chassi:</strong> {{ $veiculo->chassi }}</p>
        <p><strong>Cor:</strong> {{ $veiculo->cor }}</p>
        <p><strong>Status:</strong>
            @if($veiculo->ativo)
                <span>✅</span>
            @else
                <span>❌</span>
            @endif
        </p>
    </div>

    <div>
        <h3>Cliente</h3>
        <p><strong>Nome:</strong> {{ $veiculo->cliente->nome }} {{ $veiculo->cliente->sobrenome }}</p>
        <p><strong>Telefone:</strong> {{ $veiculo->cliente->telefone }}</p>
        <p><strong>CPF/CNPJ:</strong> {{ $veiculo->cliente->cpf_cnpj }}</p>
        <p><strong>Status:</strong>
            @if($veiculo->cliente->ativo)
                <span>✅</span>
            @else
                <span>❌</span>
            @endif
        </p>
        <a href="{{ route('clientes.show', $veiculo->cliente->id) }}">Visualizar</a>  
    </div>
    

    
</div>
</body>
</html>