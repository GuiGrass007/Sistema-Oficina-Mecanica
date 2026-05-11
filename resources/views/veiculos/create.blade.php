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
            <h2>Cadastrar Novo Veículo</h2>
        </header>
        
        <form action="{{route('veiculos.store')}}" method="POST" autocomplete="off">
            @csrf
            <div>
                <label for="cliente_id">Dono do Veículo</label>
                <select name="cliente_id" id="cliente_id" required>
                    <option value="">Selecione um cliente</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}">{{ $cliente->nome }} (CPF/CNPJ: {{ $cliente->cpf_cnpj }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="placa">Placa</label>
                <input type="text" name="placa" id="placa" required>
            </div>
            <div>
                <label for="modelo">Modelo</label>
                <input type="text" name="modelo" id="modelo" required>
            </div>
            <div>
                <label for="marca">Marca</label>
                <input type="text" name="marca" id="marca" required>
            </div>
            <div>
                <label for="ano">Ano</label>
                <input type="number" name="ano" id="ano" required>
            </div>
            <div>
                <label for="chassi">Chassi</label>
                <input type="text" name="chassi" id="chassi" required>
            </div>
            <div>
                <label for="cor">Cor</label>
                <input type="text" name="cor" id="cor" required>
            </div>
            <div>
                <button type="submit">Salvar Veículo</button>
                <a href="{{ route('veiculos.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>