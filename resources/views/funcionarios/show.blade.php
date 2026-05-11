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
    <h2>Ficha do Funcionário: {{ $funcionario->nome }} {{ $funcionario->sobrenome }}</h2>
    <a href="{{ route('funcionarios.edit', $funcionario->id) }}" >EDITAR DADOS</a>
    <a href="{{ route('funcionarios.historico', $funcionario->id) }}">Histórico</a>
    <a href="{{ route('funcionarios.index')}}">Voltar</a>
    <hr>
    <div>
        <p><strong>Nome:</strong> {{ $funcionario->nome }} {{ $funcionario->sobrenome }}</p>
        <p><strong>Telefone:</strong> {{ $funcionario->telefone }}</p>
        <p><strong>CPF:</strong> {{ $funcionario->cpf }}</p>
        <p><strong>Cargo:</strong> {{ $funcionario->cargo }}</p>
        <p><strong>Salário:</strong> {{ $funcionario->salario }}</p>
        <p><strong>CEP:</strong> {{ $funcionario->cep }}</p>
        <p><strong>Estado:</strong> {{ $funcionario->estado }}</p>
        <p><strong>Cidade:</strong> {{ $funcionario->cidade }}</p>
        <p><strong>Bairro:</strong> {{ $funcionario->bairro }}</p>
        <p><strong>Rua:</strong> {{ $funcionario->rua }}</p>
        <p><strong>Número:</strong> {{ $funcionario->numero }}</p>
        <p><strong>Status:</strong>
            @if($funcionario->ativo)
                <span>✅</span>
            @else
                <span>❌</span>
            @endif
        </p>
    </div>

    
</div>
</body>
</html>