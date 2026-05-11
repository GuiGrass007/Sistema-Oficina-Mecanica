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
    <h2>Editando Cliente: {{ $cliente->nome }} {{ $cliente->sobrenome }}</h2>
    <hr>

    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" autocomplete="off">
        @csrf 
        @method('PUT')

        <div>
            <label>Nome</label>
            <input type="text" name="nome" value="{{ $cliente->nome }}">
        </div>
        <div>
            <label>Sobrenome</label>
            <input type="text" name="sobrenome" value="{{ $cliente->sobrenome }}">
        </div>
        <div>
            <label>Telefone</label>
            <input type="text" name="telefone" value="{{ $cliente->telefone }}">
        </div>
        <div>
            <label>CPF/CNPJ</label>
            <input type="text" name="cpf_cnpj" value="{{ $cliente->cpf_cnpj }}">
        </div>

        <div>
            <button type="submit" >SALVAR ALTERAÇÕES</button>
            <a href="{{ route('clientes.show', $cliente->id) }}" >Cancelar</a>
        </div>
    </form>
</div>
</body>