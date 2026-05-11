<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <title>Mecânica Grass</title>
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
            <a href="{{ route('os.create') }}">Cadastrar Nova Ordem de Serviço</a>
            <a href="">Cadastrar Nova Venda</a>

        </div>
</body>
</html>