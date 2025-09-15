<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Funcionário</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 50px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 500px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #444;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        button {
            background-color: #007bff;
            border: none;
            color: white;
            padding: 12px;
            width: 100%;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .alert-success {
            padding: 15px 20px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 10px;
        }

    </style>
</head>
<body>

<div class="container">
    @if (session('success'))
    <div class="alert-success">
        <strong></strong> {{ session('success') }}
    </div>
    @endif
    <h2>Cadastro de Funcionário {{ $identificador }}</h2>
    <form method="POST" action="{{ route('funcionarioAdminSubmit') }}">
        @csrf

        <input type="hidden" name="identificador" value="{{ old('identificador', $identificador ?? '') }}">
        @error('identificador')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        <div class="form-group">
            <label for="nome">Nome Completo:</label>
            <input type="text" name="nome" id="nome" value={{ old('nome') }}>
            @error('nome')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>

        @if(session('nomeError'))
        <div style="color: red; font-size: 14px; margin-bottom: 15px;">
            {{ session('nomeError') }}
        </div>
        @endif

        @if(session('usuarioError'))
        <div style="color: red; font-size: 14px; margin-bottom: 15px;">
            {{ session('usuarioError') }}
        </div>
        @endif


        <div class="form-group">
            <label for="cpf">CPF:</label>
            <input type="text" name="cpf" id="cpf" maxlength="11" value={{ old('cpf') }}>
            @error('cpf')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>

        @if(session('cpfError'))
        <div style="color: red; font-size: 14px; margin-bottom: 15px;">
            {{ session('cpfError') }}
        </div>
        @endif

        <div class="form-group">
            <label for="data_nascimento">Data de Nascimento:</label>
            <input type="date" name="data_nascimento" id="data_nascimento" value={{ old('data_nascimento') }}>
            @error('data_nascimento')
            <div style="color: red; font-size: 14px;">{{ $message }}</div>
        @enderror
        </div>

        @if(session('dataError'))
        <div style="color: red; font-size: 14px; margin-bottom: 15px;">
            {{ session('dataError') }}
        </div>
        @endif

        <div class="form-group">
            <label for="cep">CEP:</label>
            <input type="text" name="cep" id="cep" maxlength="8" value="{{old('cep')}}" oninput="buscarEndereco()">
            @error('cep')
            <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>
        

        <div class="form-group">
            <label for="uf">UF:</label>
            <input type="text" name="uf" id="uf" maxlength="2" value="{{ old('uf') }}" placeholder="Preencha o CEP" readonly>
            @error('uf')
            <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>
        

        <div class="form-group">
            <label for="municipio">Cidade:</label>
            <input type="text" name="municipio" id="municipio" value="{{ old('municipio') }}" placeholder="Preencha o CEP" readonly>
            @error('municipio')
            <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>
        

        

        <div class="form-group">
            <label for="comissao">Porcentagem de Comissão (%):</label>
            <input type="number" name="comissao" id="comissao" step="0.01" min="0" max="100" value="{{ old('comissao', '0') }}">
            @error('comissao')
            <div style="color: red; font-size: 14px;">{{ $message }}</div>
        @enderror
        </div>

        <div class="form-group">
            <label for="email">E-mail (Login):</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}">
            @error('email')
            <div style="color: red; font-size: 14px;">{{ $message }}</div>
        @enderror
        </div>

        @if(session('emailError'))
            <div style="color: red; font-size: 14px; margin-bottom: 15px;">
                {{ session('emailError') }}
            </div>
        @endif


        <div class="form-group">
            <label for="senha">Senha:</label>
            <input type="password" name="senha" id="senha" value="{{ old('senha') }}">
            @error('senha')
            <div style="color: red; font-size: 14px;">{{ $message }}</div>
        @enderror
        </div>

        <div class="form-group">
            <label for="senha_confirmation">Confirmar Senha:</label>
            <input type="password" name="senha_confirmation" id="senha_confirmation" value="{{ old('senha_confirmation') }}">
        </div>

        <button type="submit" style="font-weight: 700">Cadastrar Funcionário</button>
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
                    if (data.erro) {
                        uf.value = '';
                        municipio.value = '';
                    } else {
                        uf.value = data.uf;
                        municipio.value = data.localidade;
                    }
                })
                .catch(error => {
                    console.error('Erro ao buscar o CEP:', error);
                    alert('Erro ao buscar o CEP. Tente novamente.');
                });
        } else {
            uf.value = '';
            cidade.value = '';
        }
    }
</script>


</body>
</html>
