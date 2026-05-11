<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Funcionários Cadastrados</title>
    <style>
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            font-size: 12px; 
            color: #333333;
            margin: 0;
            padding: 0;
        }

        h1 { 
            text-align: center; 
            color: #18206F; 
            border-bottom: 2px solid #8075FF; 
            padding-bottom: 15px; 
            text-transform: uppercase;
            font-size: 22px;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            color: #777777;
            font-size: 10px;
            margin-top: 0;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }

        th, td { 
            border: 1px solid #E0E0E0; 
            padding: 10px 8px; 
            text-align: left; 
        }

        th { 
            background-color: #18206F; 
            color: #FFFFFF; 
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) { 
            background-color: #F8F0FB; 
        }
    </style>
</head>
<body>

    <h1>Relatório de Funcionários Cadastrados</h1>
    <p>Gerado em: {{ date('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Telefone</th>
                <th>CPF</th>
                <th>Cargo</th>
                <th>Salário</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($funcionarios as $funcionario)
                <tr>
                    <td>{{ $funcionario->id }}</td>
                    <td>{{ $funcionario->nome }} {{ $funcionario->sobrenome }}</td>
                    <td>{{ $funcionario->telefone }}</td>
                    <td>{{ $funcionario->cpf }}</td>
                    <td>{{ $funcionario->cargo }}</td>
                    <td>{{ $funcionario->salario }}</td>
                    @if ($funcionario->ativo)
                    <td>Ativo</td>
                    @else 
                    <td>Desativado</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>