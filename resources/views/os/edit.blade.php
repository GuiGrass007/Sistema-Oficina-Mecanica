<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mecânica Grass</title>
    <link rel="stylesheet" href="{{ asset('css/editos.css') }}">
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
        <h2>Atualizar Ordem de Serviço #{{ $ordem->id }}</h2>
        <form action="{{ route('os.update', $ordem->id) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT')
            
            <div>
                <label for="veiculo_id">Veículo</label>
                <select name="veiculo_id" id="veiculo_id" required>
                    @foreach($veiculos as $veiculo)
                        <option value="{{ $veiculo->id }}" {{ $ordem->veiculo_id == $veiculo->id ? 'selected' : '' }}>
                            {{ $veiculo->placa }} - {{ $veiculo->modelo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="funcionario_id">Mecânico Responsável</label>
                <select name="funcionario_id" id="funcionario_id" required>
                    @foreach($funcionarios as $funcionario)
                        <option value="{{ $funcionario->id }}" {{ $ordem->funcionario_id == $funcionario->id ? 'selected' : '' }}>
                            {{ $funcionario->nome }} ({{ $funcionario->cargo }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status">Status da OS</label>
                <select name="status" id="status" required>
                    <option value="Em Avaliação" {{ $ordem->status == 'Em Avaliação' ? 'selected' : '' }}>Em Avaliação</option>
                    <option value="Aguardando Peças" {{ $ordem->status == 'Aguardando Peças' ? 'selected' : '' }}>Aguardando Peças</option>
                    <option value="Em Serviço" {{ $ordem->status == 'Em Serviço' ? 'selected' : '' }}>Em Serviço</option>
                    <option value="Concluído" {{ $ordem->status == 'Concluído' ? 'selected' : '' }}>Concluído (Pronto pra entregar)</option>
                </select>
            </div>

            <div>
                <label for="descricao">Problema Relatado (Cliente)</label>
                <textarea name="descricao" id="descricao" rows="3" required >{{ $ordem->descricao }}</textarea>
            </div>

            <div>
                <label for="realizado">Serviço Realizado (O que foi consertado?)</label>
                <textarea name="realizado" id="realizado" rows="3" >{{ $ordem->realizado }}</textarea>
            </div>

            <div>
                <label for="data_hora_entrada">Data/Hora de Entrada</label>
                <input type="datetime-local" name="data_hora_entrada" id="data_hora_entrada" value="{{ $ordem->data_hora_entrada }}" required>
            </div>

            <div>
                <label for="data_hora_saida">Data/Hora de Saída</label>
                <input type="datetime-local" name="data_hora_saida" id="data_hora_saida" value="{{ $ordem->data_hora_saida }}">
            </div>

            <div>
                <label for="vlr_mao_obra">Valor da Mão de Obra (R$)</label>
                <input type="number" step="0.01" name="vlr_mao_obra" id="vlr_mao_obra" value="{{ $ordem->vlr_mao_obra }}" required>
            </div>

            <div>
                <button type="submit" >SALVAR ATUALIZAÇÕES</button>
            </div>
        </form>

        <h2>Peças e Produtos</h2>
        <h3>Peças Utilizadas neste Serviço</h3>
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
            <td>{{ $item->quantidade }}</td>
            <td>R$ {{ number_format($item->valor_unitario, 2, ',', '.') }}</td>
            <td>R$ {{ number_format($item->quantidade * $item->valor_unitario, 2, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3">Total em Peças:</td>
            <td>R$ {{ number_format($ordem->vlr_total_pecas, 2, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>
        <form action="{{ route('os.addPeca', $ordem->id) }}" method="POST">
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
                <button type="submit">➕ INSERIR PEÇA NA OS</button>
            </div>
        </form>
    </div>
</body>
</html>