<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mecânica Grass</title>
    <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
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
    <h2>Editando Peça/Produto: {{ $peca->codigo }}</h2>
    <hr>

    <form action="{{ route('pecas_prod.update', $peca->id) }}" method="POST" autocomplete="off">
        @csrf 
        @method('PUT')

        <div>
            <label>Nome</label>
            <input type="text" name="nome" value="{{ $peca->nome }}">
        </div>
        <div>
            <label>Código</label>
            <input type="text" name="codigo" value="{{ $peca->codigo }}">
        </div>
        <div>
            <label>Preço de Custo</label>
            <input type="text" name="preco_custo" value="{{ $peca->preco_custo }}">
        </div>
        <div>
            <label>Preço de Venda</label>
            <input type="text" name="preco_venda" value="{{ $peca->preco_venda }}">
        </div>
        <div>
            <label>Quantidade</label>
            <input type="double" name="quantidade" value="{{ $peca->quantidade }}">
        </div>

        <div>
            <button type="submit" >SALVAR ALTERAÇÕES</button>
            <a href="{{ route('pecas_prod.show', $peca->id) }}">Cancelar</a>
        </div>
    </form>
</div>
</body>