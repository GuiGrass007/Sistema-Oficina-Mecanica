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
    <h2>Editando Funcionário: {{ $funcionario->nome }} {{ $funcionario->sobrenome }} </h2>
    <hr>

    <form action="{{ route('funcionarios.update', $funcionario->id) }}" method="POST" autocomplete="off">
        @csrf 
        @method('PUT')

        <div>
            <label>Nome</label>
            <input type="text" name="nome" value="{{ $funcionario->nome }}">
        </div>
        <div>
            <label>Sobrenome</label>
            <input type="text" name="sobrenome" value="{{ $funcionario->sobrenome }}">
        </div>
        <div>
            <label>Telefone</label>
            <input type="text" name="telefone" value="{{ $funcionario->telefone }}">
        </div>
        <div>
            <label>CPF</label>
            <input type="text" name="cpf" value="{{ $funcionario->cpf }}">
        </div>
        <div>
            <label>Cargo</label>
            <input type="text" name="cargo" value="{{ $funcionario->cargo }}">
        </div>
        <div>
            <label>Salário</label>
            <input type="double" name="salario" value="{{ $funcionario->salario }}">
        </div>
        <div>
            <label>CEP</label>
            <input type="text" name="cep" value="{{ $funcionario->cep }}">
        </div>
        <div>
            <label>Estado</label>
            <input type="text" name="estado" value="{{ $funcionario->estado }}">
        </div>
        <div>
            <label>Cidade</label>
            <input type="text" name="cidade" value="{{ $funcionario->cidade }}">
        </div>
        <div>
            <label>Bairro</label>
            <input type="text" name="bairro" value="{{ $funcionario->bairro }}">
        </div>
        <div>
            <label>Rua</label>
            <input type="text" name="rua" value="{{ $funcionario->rua }}">
        </div>
        <div>
            <label>Número</label>
            <input type="text" name="numero" value="{{ $funcionario->numero }}">
        </div>

        <div>
            <button type="submit" >SALVAR ALTERAÇÕES</button>
            <a href="{{ route('funcionarios.show', $funcionario->id) }}">Cancelar</a>
        </div>
    </form>
</div>
</body>