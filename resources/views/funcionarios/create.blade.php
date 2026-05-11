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
            <h2>Cadastrar Novo Funcionário</h2>
        </header>
        <form action="{{route('funcionarios.store')}}" method="POST" autocomplete="off">
            @csrf
            <div>
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome" required>
            </div>
            <div>
                <label for="sobrenome">Sobrenome</label>
                <input type="text" name="sobrenome" id="sobrenome" required>
            </div>
            <div>
                <label for="telefone">Telefone</label>
                <input type="text" name="telefone" id="telefone" required>
            </div>
            <div>
                <label for="cpf">CPF</label>
                <input type="text" name="cpf" id="cpf" required>
            </div>
            <div>
                <label for="cargo">Cargo</label>
                <input type="text" name="cargo" id="cargo" required>
            </div>
            <div>
                <label for="salario">Salário</label>
                <input type="double" name="salario" id="salario" required>
            </div>
            <div>
                <label for="cep">CEP</label>
                <input type="double" name="cep" id="cep" required>
            </div>
            <div>
                <label for="estado">Estado</label>
                <input type="double" name="estado" id="estado" required>
            </div>
            <div>
                <label for="cidade">Cidade</label>
                <input type="double" name="cidade" id="cidade" required>
            </div>
            <div>
                <label for="bairro">Bairro</label>
                <input type="double" name="bairro" id="bairro" required>
            </div>
            <div>
                <label for="rua">Rua</label>
                <input type="double" name="rua" id="rua" required>
            </div>
            <div>
                <label for="numero">Número</label>
                <input type="double" name="numero" id="numero" required>
            </div>
            <div>
                <button type="submit">Salvar Funcionário</button>
                <a href="{{ route('funcionarios.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>