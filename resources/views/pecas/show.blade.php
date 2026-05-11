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
    <h2>Informações da(o) Peça/Produto: {{ $peca->codigo }}</h2>
    <a href="{{ route('pecas_prod.edit', $peca->id) }}" >EDITAR DADOS</a>
    <a href="{{ route('pecas_prod.index')}}">Voltar</a>
    <hr>
    <div>
        <p><strong>Nome:</strong> {{ $peca->nome }}</p>
        <p><strong>Fornecedor:</strong> {{ $peca->fornecedor?->nome }}</p>
        <p><strong>Código:</strong> {{ $peca->codigo }}</p>
        <p><strong>Preço de Custo:</strong> {{ $peca->preco_custo }}</p>
        <p><strong>Preço de Venda:</strong> {{ $peca->preco_venda }}</p>
        <p><strong>Quantidade:</strong> {{ $peca->quantidade }}</p>
    </div>

    <div>
        <h3>Fornecedor</h3>
        <p><strong>Nome:</strong> {{ $peca->fornecedor->nome }}</p>
        <p><strong>Telefone:</strong> {{ $peca->fornecedor->telefone }}</p>
        <p><strong>CNPJ:</strong> {{ $peca->fornecedor->cnpj }}</p>
        <p><strong>Status:</strong>
            @if($peca->fornecedor?->ativo)
                <span>✅</span>
            @else
                <span>❌</span>
            @endif
        </p>
        <a href="{{ route('fornecedores.show', $peca->fornecedor->id) }}">Visualizar</a>  
    </div>

    
</div>
</body>
</html>