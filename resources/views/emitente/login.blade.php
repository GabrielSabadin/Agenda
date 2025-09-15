<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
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

        input {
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

        .error {
            color: red;
            font-size: 12px;
            margin-bottom: 15px;
        }

        p{
            text-decoration: underline;
            color: #007bff
        }

        p:hover{
            color:#0056b3;
            cursor: pointer 
        }

    </style>
</head>
<body>

    

<div class="container">
    <h2>Login</h2>
    <form action="{{ route('loginSubmit') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="login">Login:</label>
            <input type="text" name="login" id="login" required value="{{old('login')}}">
        </div>

        @if(session('loginError'))
            <div style="color: red; font-size: 14px; margin-bottom: 15px;">
                {{ session('loginError') }}
            </div>
        @endif

        <div class="form-group">
            <label for="senha">Senha:</label>
            <input type="password" name="senha" id="senha" required value="{{old('senha')}}">
        </div>

        @if(session('senhaError'))
            <div style="color: red; font-size: 14px; margin-bottom: 15px;">
                {{ session('senhaError') }}
            </div>
        @endif



        <button type="submit" style="font-weight: 700">Entrar</button>

        <a href="{{route('cadastroEmitente')}}">
            <p>Cadastrar</p>
        </a>
    </form>
</div>

</body>
</html>
