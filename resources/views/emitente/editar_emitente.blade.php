<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Editar Emitente</title>
    <style>
        /* Reset básico */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f7f9fc;
            color: #333;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .container {
            max-width: 600px;
            margin: 60px auto;
            background: #fff;
            padding: 40px 35px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transition: box-shadow 0.3s ease;
        }

        .container:hover {
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.8rem;
            color: #222;
        }

        .back-button {
            text-decoration: none;
            background-color: #e0e0e0;
            color: #333;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .back-button:hover {
            background-color: #bdbdbd;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            margin-bottom: 22px;
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #444;
            font-size: 1rem;
        }

        input[type="text"],
        input[type="number"],
        select {
            padding: 12px 14px;
            font-size: 1rem;
            border: 1.8px solid #ccc;
            border-radius: 8px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            font-family: inherit;
            color: #333;
            outline-offset: 2px;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus {
            border-color: #007bff;
            box-shadow: 0 0 6px rgba(0, 123, 255, 0.3);
            outline: none;
        }

        input[readonly] {
            background-color: #f7f9fc;
            border-color: #ddd;
            color: #888;
            cursor: not-allowed;
        }

        .form-row {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .form-row .form-group {
            flex: 1 1 0;
            min-width: 120px;
        }

        button[type="submit"] {
            padding: 15px 0;
            background-color: #007bff;
            border: none;
            color: white;
            font-size: 1.15rem;
            font-weight: 700;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 6px 12px rgba(0, 123, 255, 0.4);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
            box-shadow: 0 8px 20px rgba(0, 86, 179, 0.6);
        }

        .error-message {
            color: #e74c3c;
            font-size: 0.875rem;
            margin-top: 6px;
            font-weight: 600;
        }

        /* Mobile responsiveness */
        @media (max-width: 480px) {
            .container {
                margin: 30px 20px;
                padding: 30px 25px;
            }

            .form-row {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    @include('adm.top_bar')

    <div class="container">
        <div class="header">
            <h2>Editar Emitente</h2>
            <a href="{{ redirect()->back()->getTargetUrl() }}" class="back-button">← Voltar</a>
        </div>
        
        <form method="POST" action="{{ route('editarEmitenteSubmit') }}">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="identificador">
                        {{ strlen($identificador) == 11 ? 'CPF:' : 'CNPJ:' }}
                    </label>
                    <input type="text" name="identificador" id="identificador" value="{{ $emitente->identificador }}" readonly>
                </div>
            </div>

            <div class="form-group">
                <label for="razao_social">Razão Social:</label>
                <input type="text" name="razao_social" id="razao_social" value="{{ old('razao_social', $emitente->razao_social) }}">
                @error('razao_social') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="nome_fantasia">Nome Fantasia:</label>
                <input type="text" name="nome_fantasia" id="nome_fantasia" value="{{ old('nome_fantasia', $emitente->nome_fantasia) }}">
                @error('nome_fantasia') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <div class="form-row" style="margin-top: 10px;">
                <div class="form-group">
                    <label for="cep">CEP:</label>
                    <input type="text" name="cep" id="cep" value="{{ old('cep', $emitente->cep) }}" oninput="buscarEndereco()" maxlength="8" placeholder="00000000">
                    @error('cep') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="uf">UF:</label>
                    <input type="text" name="uf" id="uf" value="{{ $emitente->uf }}" readonly>
                </div>

                <div class="form-group">
                    <label for="municipio">Município:</label>
                    <input type="text" name="municipio" id="municipio" value="{{ $emitente->municipio }}" readonly>
                </div>
            </div>

            <button type="submit">Salvar Alterações</button>
        </form>
    </div>

    <script>
        function buscarEndereco() {
            const cep = document.getElementById('cep').value.replace(/\D/g, '');
            const uf = document.getElementById('uf');
            const municipio = document.getElementById('municipio');

            if (cep.length === 8) {
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        if (!data.erro) {
                            uf.value = data.uf;
                            municipio.value = data.localidade;
                        } else {
                            uf.value = '';
                            municipio.value = '';
                        }
                    })
                    .catch(() => {
                        alert('Erro ao buscar o CEP. Tente novamente.');
                    });
            } else {
                uf.value = '';
                municipio.value = '';
            }
        }
    </script>

</body>
</html>
