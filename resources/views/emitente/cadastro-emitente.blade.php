<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Emitente</title>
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

        .radio-group {
    display: flex;
    gap: 200px;
    margin-top: 8px;
}

.radio-group label {
    display: flex;
    align-items: center;
    gap: 1px;
}

    </style>
</head>
<body>

<div class="container">
    <h2>Cadastro de Emitente</h2>
    <form method="POST" action="{{ route('emitenteSubmit')}}">
        @csrf

        <div class="form-group">
            <label>Tipo:</label>
            <div class="radio-group">
                <label><input type="radio" name="tipo" value="fisica" checked onchange="toggleDocumento()"> Pessoa Física</label>
                <label><input type="radio" name="tipo" value="juridica" onchange="toggleDocumento()"> Pessoa Jurídica</label>
            </div>
        </div>

    
        <div class="form-group">
            <label for="cpf">CPF:</label>
            <input type="text" name="cpf" id="cpf" value="{{ old('cpf') }}" maxlength="11">
            @error('cpf')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>

       
        <div class="form-group">
            <label for="number">CNPJ:</label>
            <input type="text" name="cnpj" id="cnpj" value="{{ old('cnpj') }}" maxlength="14" disabled>
            @error('cnpj')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>

        @if(session('emitenteError'))
        <div style="color: red; font-size: 14px; margin-bottom: 15px;">
            {{ session('emitenteError') }}
        </div>
        @endif

        <div class="form-group">
            <label for="razao_social">Razão Social:</label>
            <input type="text" name="razao_social" id="razao_social"  value="{{ old('razao_social') }}">
            @error('razao_social')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="nome_fantasia">Nome Fantasia:</label>
            <input type="text" name="nome_fantasia" id="nome_fantasia"  value="{{ old('nome_fantasia') }}">
            @error('nome_fantasia')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>

       

        <div class="form-group">
            <label for="cep">CEP:</label>
            <input type="text" name="cep" id="cep" value="{{ old('cep') }}" oninput="buscarEndereco()" maxlength="8">
            @error('cep')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>

        @if(session('cepError'))
        <div style="color: red; font-size: 14px; margin-bottom: 15px;">
            {{ session('cepError') }}
        </div>
        @endif
        
        <div class="form-group">
            <label for="uf">UF:</label>
            <input type="text" name="uf" id="uf" readonly>
        </div>
        
        <div class="form-group">
            <label for="municipio">Município:</label>
            <input type="text" name="municipio" id="municipio" readonly>
        </div>

        <button type="submit" style="font-weight: 700">Cadastrar</button>
    </form>
</div>

<script>
    function toggleDocumento() {
        const tipo = document.querySelector('input[name="tipo"]:checked').value;
        const cpf = document.getElementById('cpf');
        const cnpj = document.getElementById('cnpj');

        if (tipo === 'fisica') {
            cpf.disabled = false;
            cnpj.disabled = true;
            cnpj.value = '';
        } else {
            cpf.disabled = true;
            cpf.value = '';
            cnpj.disabled = false;
        }
    }

    
    window.onload = toggleDocumento;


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
            municipio.value = '';
        }
    }

  
    function aplicarMascaraCPF(input) {
    input.addEventListener('input', function () {
        let value = input.value.replace(/\D/g, ''); 
        if (value.length > 11) value = value.slice(0, 11);

       
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');

        input.value = value;
    });
}




window.onload = function () {
    toggleDocumento();
    
};

</script>

</body>
</html>
