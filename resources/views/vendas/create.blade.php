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
            <h2>Cadastrar Nova Venda</h2>
        </header>
        
        <form action="{{route('vendas.store')}}" method="POST" autocomplete="off">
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
            <form action="{{ route('vendas.addPeca', $venda->id) }}" method="POST">
            @csrf 
            <div>
                <label for="pecas_prod_id">Escolha a Peça</label>
                <select name="pecas_prod_id" id="pecas_prod_id">
                    <option value="">Selecione</option>
                    @foreach($pecas as $peca)
                    <option value="{{ $peca->id }}">{{ $peca->nome }} (Estoque: {{ $peca->quantidade }} | R$ {{ $peca->preco_venda }})</option>
                @endforeach
                </select>
            </div>

            <div>
                <label for="quantidade">Quantidade a usar</label>
                <input type="number" name="quantidade" id="quantidade" min="1" value="1" required>
            </div>

            <div>
                <button type="submit">➕ INSERIR PEÇA NA VENDA</button>
            </div>
        </form>
            <div>
                <button type="submit">Salvar Veículo</button>
                <a href="{{ route('veiculos.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>