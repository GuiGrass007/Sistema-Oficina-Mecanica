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
    <h2>Editando Fornecedor: {{ $fornecedor->nome }}</h2>
    <hr>

    <form action="{{ route('fornecedores.update', $fornecedor->id) }}" method="POST" autocomplete="off">
        @csrf 
        @method('PUT')

        <div>
            <label>Nome</label>
            <input type="text" name="nome" value="{{ $fornecedor->nome }}">
        </div>
        <div>
            <label>Telefone</label>
            <input type="text" name="telefone" value="{{ $fornecedor->telefone }}">
        </div>
        <div>
            <label>CNPJ</label>
            <input type="text" name="cnpj" value="{{ $fornecedor->cnpj }}">
        </div>

        <div>
            <button type="submit" >SALVAR ALTERAÇÕES</button>
            <a href="{{ route('fornecedores.show', $fornecedor->id) }}">Cancelar</a>
        </div>
    </form>
</div>
</body>