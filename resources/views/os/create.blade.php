<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mecânica Grass</title>
    <link rel="stylesheet" href="{{ asset('css/createos.css') }}">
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
            <h2>Abrir Nova Ordem de Serviço</h2>
        </header>
        
        <form action="{{ route('os.store') }}" method="POST" autocomplete="off">
            @csrf
            
            <div>
                <label for="veiculo_id">Veículo</label>
                <select name="veiculo_id" id="veiculo_id" required>
                    <option value="">Selecione o veículo</option>
                    @foreach($veiculos as $veiculo)
                        <option value="{{ $veiculo->id }}">{{ $veiculo->placa }} - {{ $veiculo->modelo }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="funcionario_id">Mecânico Responsável</label>
                <select name="funcionario_id" id="funcionario_id" required>
                    <option value="">Selecione o funcionário?</option>
                    @foreach($funcionarios as $funcionario)
                        <option value="{{ $funcionario->id }}">{{ $funcionario->nome }} ({{ $funcionario->cargo }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="data_hora_entrada">Data e Hora de Entrada</label>
                <input type="datetime-local" name="data_hora_entrada" id="data_hora_entrada" required>
            </div>

            <div>
                <label for="status">Status Inicial</label>
                <select name="status" id="status" required>
                    <option value="Em Avaliação">Em Avaliação (Fazendo Orçamento)</option>
                    <option value="Aguardando Peças">Aguardando Peças</option>
                    <option value="Aprovado - Em Serviço">Aprovado - Em Serviço</option>
                </select>
            </div>

            <div>
                <label for="descricao">Problema Relatado (O que o cliente falou?)</label>
                <textarea name="descricao" id="descricao" rows="4" required></textarea>
            </div>

            <div>
                <label for="vlr_mao_obra">Valor da Mão de Obra Inicial (R$)</label>
                <input type="number" step="0.01" name="vlr_mao_obra" id="vlr_mao_obra" value="0.00" required>
            </div>
            <div>
                <button type="submit">Salvar Ordem de Serviço</button>
                <a href="{{ route('os.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>