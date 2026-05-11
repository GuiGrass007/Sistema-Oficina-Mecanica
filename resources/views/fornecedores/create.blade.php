<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mecânica Grass</title>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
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
            <h2>Cadastrar Novo Fornecedor</h2>
        </header>
        <form action="{{route('fornecedores.store')}}" method="POST" autocomplete="off">
            @csrf
            <div>
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome" required>
            </div>
            <div>
                <label for="telefone">Telefone</label>
                <input type="text" name="telefone" id="telefone" required>
            </div>
            <div>
                <label for="cnpj">CNPJ</label>
                <input type="text" name="cnpj" id="cnpj" required>
            </div>
            <div>
                <button type="submit">Salvar Fornecedor</button>
                <a href="{{ route('fornecedores.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>