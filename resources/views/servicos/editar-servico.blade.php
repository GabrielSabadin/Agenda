<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Editar Serviço - Agenda SGBR</title>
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
            max-width: 500px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-weight: 600;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
        }

        input[type="text"],
        input[type="number"] {
            padding: 10px;
            font-size: 16px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #007bff;
        }

        .error {
            color: #dc3545;
            font-size: 14px;
            margin-top: -15px;
            margin-bottom: 15px;
        }

        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #218838;
        }

        .btn-back {
            margin-top: 15px;
            background-color: #007bff;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 600;
            color: white;
            transition: background-color 0.3s;
        }

        .btn-back:hover {
            background-color: #0056b3;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    @include('adm.top_bar')

    <main>
        <div class="container">
            <h2>Editar Serviço</h2>

            @if(session('success'))
                <div style="color: green; font-size: 14px; margin-bottom: 15px;">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('EditarServicoSubmit') }}" method="POST">
                @csrf

                <input type="hidden" value="{{ $servico->id }}" id="id" name="id"> 

                <label for="nome">Nome do Serviço</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    placeholder="Digite o nome do serviço"
                    value="{{ old('nome', $servico->nome) }}"
                    required
                />
                @error('nome')
                    <div class="error">{{ $message }}</div>
                @enderror

                <label for="valor">Valor (R$)</label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    id="valor"
                    name="valor"
                    placeholder="Digite o valor do serviço"
                    value="{{ old('valor', $servico->valor) }}"
                    required
                />
                @error('valor')
                    <div class="error">{{ $message }}</div>
                @enderror

                <label for="duracao">Duração (minutos)</label>
                <input
                    type="number"
                    min="1"
                    id="duracao"
                    name="duracao"
                    placeholder="Digite a duração do serviço em minutos"
                    value="{{ old('duracao', $servico->duracao) }}"
                    required
                />
                @error('duracao')
                    <div class="error">{{ $message }}</div>
                @enderror

                <button type="submit">Editar Serviço</button>
            </form>


            <a href="{{ route('servicos') }}" class="btn-back">
                <i class="fa fa-arrow-left"></i> Voltar para lista
            </a>
        </div>
    </main>

</body>
</html>
