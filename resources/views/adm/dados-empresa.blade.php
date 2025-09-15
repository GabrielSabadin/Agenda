<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Configurações do Sistema</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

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
            max-width: 600px;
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

        input[type="text"],
        input[type="color"] {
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

        .section-title {
            margin-top: 30px;
            font-size: 18px;
            color: #007bff;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 10px;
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
            font-weight: bold;
        }

        button:hover {
            background-color: #0056b3;
        }

        @media (max-width: 600px) {
            header, main {
                padding: 20px;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

   
    @include('adm.top_bar')

   
    <main>
        <div class="container">
            <h2>Configurações do Sistema</h2>

            @if(session('success'))
            <div style="color: green; font-size: 14px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
            @endif

            <form action="{{route('meusDadosSubmit')}}" method="POST">
                @csrf

                @if ($errors->any())
                    <div style="background-color: #ffe6e6; border: 1px solid #ff0000; color: #a70000; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                        <strong>Erro!</strong> Verifique os campos abaixo e tente novamente.
                        <ul style="margin-top: 10px; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="section-title">🔗 Redes Sociais</div>

                <div class="form-group">
                    <label for="youtube">YouTube</label>
                   <input type="text" name="youtube" id="youtube" placeholder="https://youtube.com/..." value="{{ old('youtube', $dados->youtube) }}">
                </div>

                @error('youtube')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="form-group">
                    <label for="instagram">Instagram</label>
                    <input type="text" name="instagram" id="instagram" placeholder="https://instagram.com/..." value="{{ old('instagram', $dados->instagram) }}">
                </div>

                @error('instagram')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="form-group">
                    <label for="facebook">Facebook</label>
                    <input type="text" name="facebook" id="facebook" placeholder="https://facebook.com/..." value="{{ old('facebook', $dados->facebook) }}">
                </div>

                @error('facebook')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="section-title">📞 Telefones</div>

                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input type="text" name="telefone" id="telefone" placeholder="(99) 99999-9999" value="{{ old('telefone', $dados->telefone) }}">
                </div>

                @error('telefone')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="form-group">
                    <label for="celular">Celular</label>
                    <input type="text" name="celular" id="celular" placeholder="(99) 99999-9999" value="{{ old('celular', $dados->celular) }}">
                </div>

                @error('celular')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="section-title">🎨 Cores</div>

                <div class="form-group">
                    <label for="cor_navbar">Cor da barra de navegação</label>
                    <input type="color" name="cor_navbar" id="cor_navbar" value="{{ old('cor_navbar', $dados->navegacao) }}">
                </div>

                @error('cod_navbar')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="form-group">
                    <label for="text_navbar">Texto da barra de navegação</label>
                    <input type="color" name="text_navbar" id="text_navbar" value="{{ old('text_navbar', $dados->text_navegacao) }}">
                </div>

                @error('text_navbar')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="form-group">
                    <label for="cor_footer">Cor do rodapé</label>
                    <input type="color" name="cor_footer" id="cor_footer" value="{{ old('cor_footer', $dados->rodape) }}">
                </div>

                @error('cor_footer')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="form-group">
                    <label for="text_footer">Texto do rodapé</label>
                    <input type="color" name="text_footer" id="text_footer" value="{{ old('text_footer', $dados->text_rodape) }}">
                </div>

                @error('text_footer')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="form-group">
                    <label for="cor_fundo">Cor de fundo</label>
                    <input type="color" name="cor_fundo" id="cor_fundo" value="{{ old('cor_fundo', $dados->fundo) }}">
                </div>

                @error('cor_fundo')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="form-group">
                    <label for="cor_titulo">Cor do título</label>
                    <input type="color" name="cor_titulo" id="cor_titulo" value="{{ old('cor_titulo', $dados->servico) }}">
                </div>

                @error('cor_titulo')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="form-group">
                    <label for="cor_texto_servicos">Cor da escrita dos serviços</label>
                    <input type="color" name="cor_texto_servicos" id="cor_texto_servicos" value="{{ old('cor_texto_servicos', $dados->servico) }}">
                </div>

                @error('cor_text_servicos')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="form-group">
                    <label for="cor_fundo_servicos">Cor de fundo dos serviços</label>
                    <input type="color" name="cor_fundo_servicos" id="cor_fundo_servicos" value="{{ old('cor_fundo_servicos', $dados->fundo_servico) }}">
                </div>

                @error('cor_fundo_servicos')
                    <div class="error">{{ $message }}</div>
                @enderror

                <button type="submit">Salvar Configurações</button>

                
            </form>

            <form action="{{ route('resetarDados') }}" method="POST" style="margin-top: 10px;"
                    onsubmit="return confirm('Tem certeza que deseja voltar as configurações para o padrão?')">
                    @csrf
                    <button type="submit" style="background-color: #dc3545; border: none; color: white; padding: 12px; width: 100%; border-radius: 6px; font-size: 16px; cursor: pointer; font-weight: bold;">
                        Voltar para o padrão
                    </button>
                </form>
        </div>
    </main>

</body>
</html>
