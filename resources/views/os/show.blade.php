<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mecânica Grass</title>
    <link rel="stylesheet" href="{{ asset('css/showos.css') }}">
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
    <h2>Ordem de Serviço: {{ $ordem->id }}</h2>
    <a href="{{ route('os.edit', $ordem->id) }}" >EDITAR DADOS</a>
    <a href="{{ route('os.gerarNotaOs', $ordem->id) }}">EMITIR NOTA</a>
    <a href="{{ route('os.index')}}">Voltar</a>
    <hr>
    <div>
        <p><strong>Funcionário:</strong> {{ $ordem->funcionario?->nome ?? 'Funcionário não encontrado'}} {{ $ordem->funcionario?->sobrenome }}</p>
        <p><strong>Data/Hora de Entrada:</strong> {{ $ordem->data_hora_entrada }}</p>
        <p><strong>Data/Hora de Saída:</strong> {{ $ordem->data_hora_saida }}</p>
        <p><strong>Status:</strong> {{ $ordem->status }}</p>
        <p><strong>Descrição:</strong> {{ $ordem->descricao }}</p>
        <p><strong>Realizado:</strong> {{ $ordem->realizado }}</p>
        <p><strong>Valor Mão de Obra:</strong> {{ $ordem->vlr_mao_obra }}</p>
        <p><strong>Valor de Peças:</strong> {{ $ordem->vlr_total_pecas }}</p>
        <p><strong>Valor Total:</strong> {{ $ordem->valor_total }}</p>
    </div>
    <div>
        <h3>Funcionário</h3>
        <p><strong>Nome:</strong> {{ $ordem->funcionario->nome }} {{ $ordem->funcionario->sobrenome }}</p>
        <p><strong>Cargo:</strong> {{ $ordem->funcionario->cargo }}</p>
        <p><strong>Telefone:</strong> {{ $ordem->funcionario->telefone }}</p>
        <p><strong>CPF:</strong> {{ $ordem->funcionario->cpf }}</p>
        <a href="{{ route('funcionarios.show', $ordem->funcionario->id) }}">Visualizar</a>  
    </div>
    <div>
        <h3>Veículo</h3>
        <p><strong>Placa:</strong> {{ $ordem->veiculo->placa }}</p>
        <p><strong>Modelo:</strong> {{ $ordem->veiculo->modelo }}</p>
        <p><strong>Marca:</strong> {{ $ordem->veiculo->marca }}</p>
        <a href="{{ route('veiculos.show', $ordem->veiculo->id) }}">Visualizar</a>  
    </div>
    <h3>Peças Utilizadas</h3>
        <table>
            <thead>
                <tr>
                    <th>Peça</th>
                    <th>Qtd</th>
                    <th>Vlr. Unitário</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ordem->pecas as $item)
                <tr>
                    <td>{{ $item->produto?->nome }}</td> 
                    <td align="center">{{ $item->quantidade }}</td>
                    <td>R$ {{ number_format($item->valor_unitario, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($item->quantidade * $item->valor_unitario, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div>
            <h3>Resumo Financeiro</h3>
            
            <p>
                Mão de Obra: <strong>R$ {{ number_format($ordem->vlr_mao_obra, 2, ',', '.') }}</strong>
            </p>
            
            <p>
                Total em Peças: <strong>R$ {{ number_format($ordem->vlr_total_pecas, 2, ',', '.') }}</strong>
            </p>
            
            <hr>
            
            <h2>
                TOTAL DA OS: R$ {{ number_format($ordem->valor_total, 2, ',', '.') }}
            </h2>
        </div>

    
</div>
</body>
</html>