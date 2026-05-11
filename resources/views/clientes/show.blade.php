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
    <h2>Ficha do Cliente: {{ $cliente->nome }} {{ $cliente->sobrenome }}</h2>
    <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn-editar">EDITAR DADOS</a>
    <a href="{{ route('clientes.historico', $cliente->id) }}">Histórico</a>
    <a href="{{ route('clientes.index')}}">Voltar</a>
    <hr>
    <div class="dados-cliente">
        <p><strong>Nome:</strong> {{ $cliente->nome }} {{ $cliente->sobrenome }}</p>
        <p><strong>Telefone:</strong> {{ $cliente->telefone }}</p>
        <p><strong>CPF/CNPJ:</strong> {{ $cliente->cpf_cnpj }}</p>
        <p><strong>Status:</strong>
            @if($cliente->ativo)
                <span>✅</span>
            @else
                <span>❌</span>
            @endif
        </p>
    </div>

    
</div>
</body>
</html>