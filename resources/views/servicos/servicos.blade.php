<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Serviços - Agenda SGBR</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f4f6f8;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #005B96;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 22px;
            font-weight: 600;
        }

        .user-button {
            background: none;
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 50px 20px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 900px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .add-btn {
            background-color: #28a745;
            color: white;
            font-weight: 600;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.3s;
            text-decoration: none;
        }

        .add-btn:hover {
            background-color: #218838;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #007bff;
            color: white;
        }

        thead th {
            padding: 12px 15px;
            font-weight: 600;
            text-align: left;
        }

        tbody tr {
            border-bottom: 1px solid #ddd;
            transition: background-color 0.2s;
        }

        tbody tr:hover {
            background-color: #f1f9ff;
        }

        tbody td {
            padding: 12px 15px;
            color: #555;
            vertical-align: middle;
        }

        .btn {
            padding: 7px 15px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s;
            color: white;
        }

        .btn-edit {
            background-color: #28a745;
        }

        .btn-edit:hover {
            background-color: #218838;
        }

        .btn-remove {
            background-color: #dc3545;
        }

        .btn-remove:hover {
            background-color: #c82333;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
                max-width: 100%;
            }

            thead {
                display: none;
            }

            tbody tr {
                display: block;
                margin-bottom: 15px;
                border-bottom: 2px solid #ddd;
                padding-bottom: 10px;
            }

            tbody td {
                display: flex;
                justify-content: space-between;
                padding: 8px 0;
            }

            tbody td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #333;
            }

            .btn {
                width: 48%;
                padding: 10px 0;
                font-size: 16px;
            }

            .add-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    @include('adm.top_bar')

    <main>
        <div class="container">
            <h2>Lista de Serviços</h2>

            @if(session('success'))
            <div style="color: green; font-size: 14px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
            @endif

            <a href="{{route('servicosAdicionar')}}" class="add-btn">
                <i class="fa fa-plus"></i> Adicionar Serviço
            </a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Valor (R$)</th>
                        <th>Duração (min)</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($servicos as $servico)
                    <tr>
                        <td data-label="ID">{{ $servico->id }}</td>
                        <td data-label="Nome">{{ $servico->nome }}</td>
                        <td data-label="Valor">{{ number_format($servico->valor, 2, ',', '.') }}</td>
                        <td data-label="Duração">{{ $servico->duracao }} min</td>
                        <td data-label="Ações">
                            <a href="{{ route('EditarServico', ['id' => $servico->id]) }}">
                                <button class="btn btn-edit">
                                    <i class="fa fa-pen"></i> Editar
                                </button>
                            </a>
                            <form action="{{ route('DeletarServico', $servico->id) }}" method="POST" style="display:inline;"
                                onsubmit="return confirm('Tem certeza que deseja remover este serviço?')">
                                @csrf
                                @method('DELETE')  
                                <button type="submit" class="btn btn-remove">
                                    <i class="fa fa-trash"></i> Remover
                                </button>
                            </form>
                        </td>
                    </tr> 
                    @endforeach
                   
                    

                   

                    
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
