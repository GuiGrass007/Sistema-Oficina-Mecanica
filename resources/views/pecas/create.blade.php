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
            <h2>Cadastrar Nova(o) Peça/Produto</h2>
        </header>
        <form action="{{route('pecas_prod.store')}}" method="POST" autocomplete="off">
            @csrf
            <div>
                <label for="fornecedor_id">Fornecedor da Peça/Produto</label>
                <select name="fornecedor_id" id="fornecedor_id" required>
                    <option value="">Selecione um fornecedor</option>
                    @foreach($fornecedores as $fornecedor)
                        <option value="{{ $fornecedor->id }}">{{ $fornecedor->nome }} (CNPJ: {{ $fornecedor->cnpj }})</option>
                    @endforeach
                    
                </select>
            </div>
            <div>
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome" required>
            </div>
            <div>
                <label for="codigo">Código</label>
                <input type="text" name="codigo" id="codigo" required>
            </div>
            <div>
                <label for="preco_custo">Preço de custo</label>
                <input type="decimal" name="preco_custo" id="preco_custo" required>
            </div>
            <div>
                <label for="preco_venda">Preço de venda</label>
                <input type="decimal" name="preco_venda" id="preco_venda" required>
            </div>
            <div>
                <label for="quantidade">Quantidade</label>
                <input type="integer" name="quantidade" id="quantidade" required>
            </div>
            <div>
                <button type="submit">Salvar Peças/Produtos</button>
                <a href="{{ route('pecas_prod.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>