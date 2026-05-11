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
    <h2>Editando Veículo: {{ $veiculo->placa }}</h2>
    <hr>

    <form action="{{ route('veiculos.update', $veiculo->id) }}" method="POST" autocomplete="off">
        @csrf 
        @method('PUT')

        <div>
            <label>Placa</label>
            <input type="text" name="placa" value="{{ $veiculo->placa }}">
        </div>
        <div>
            <label>Modelo</label>
            <input type="text" name="modelo" value="{{ $veiculo->modelo }}">
        </div>
        <div>
            <label>Marca</label>
            <input type="text" name="marca" value="{{ $veiculo->marca }}">
        </div>
        <div>
            <label>Ano</label>
            <input type="number" name="ano" value="{{ $veiculo->ano }}">
        </div>
        <div>
            <label>Chassi</label>
            <input type="text" name="chassi" value="{{ $veiculo->chassi }}">
        </div>
        <div>
            <label>Cor</label>
            <input type="text" name="cor" value="{{ $veiculo->cor }}">
        </div>

        <div>
            <button type="submit" >SALVAR ALTERAÇÕES</button>
            <a href="{{ route('veiculos.show', $veiculo->id) }}">Cancelar</a>
        </div>
    </form>
</div>
</body>