<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login / Cadastro - Agenda SGBR</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      background-color: #f4f6f8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      max-width: 900px;
      width: 100%;
      display: flex;
    }

    .left-panel {
      background-color: #005B96;
      color: white;
      width: 40%;
      padding: 40px 30px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .left-panel h1 {
      font-size: 28px;
      margin-bottom: 20px;
    }

    .left-panel p {
      font-size: 16px;
      line-height: 1.5;
    }

    .right-panel {
      width: 60%;
      padding: 40px;
    }

    .tabs {
      display: flex;
      justify-content: space-between;
      margin-bottom: 30px;
    }

    .tab {
      flex: 1;
      text-align: center;
      padding: 12px;
      cursor: pointer;
      border-bottom: 2px solid transparent;
      font-weight: 600;
      color: #555;
      transition: all 0.3s ease;
    }

    .tab.active {
      color: #005B96;
      border-color: #005B96;
    }

    .form {
      display: none;
    }

    .form.active {
      display: block;
    }

    form input {
      width: 100%;
      padding: 12px;
      margin-bottom: 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    form button {
      background-color: #005B96;
      color: white;
      padding: 12px;
      width: 100%;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    form button:hover {
      background-color: #003d66;
    }

    .error {
      color: red;
      font-size: 13px;
      margin-bottom: 10px;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        height: auto;
      }

      .left-panel, .right-panel {
        width: 100%;
      }

      .left-panel {
        text-align: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="left-panel">
      <h1>Bem-vindo à Agenda SGBR</h1>
      <p>Organize seus agendamentos com praticidade. Faça login ou cadastre-se para encontrar serviços perto de você!</p>
    </div>

    <div class="right-panel">
      <div class="tabs">
        <div class="tab {{ session('cadastro_erro') ? '' : 'active' }}" onclick="switchTab('login')">Login</div>
        <div class="tab {{ session('cadastro_erro') ? 'active' : '' }}" onclick="switchTab('cadastro')">Cadastro</div>
      </div>

      <!-- Login Form -->
      <div class="form {{ session('cadastro_erro') ? '' : 'active' }}" id="login">

        @if(session('success'))
        <div style="color: green; font-size: 14px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
        @endif
        
        <form action="{{ route('loginUsuarioSubmit') }}" method="POST">
          @csrf
          <input type="email" name="email-login" placeholder="E-mail" value="{{ old('email-login') }}" required>
          @error('email')
            <div class="error">{{ $message }}</div>
          @enderror

          @if(session('emailErrorLogin'))
          <div style="color: red; font-size: 14px; margin-bottom: 15px;">
              {{ session('emailErrorLogin') }}
          </div>
        @endif

          <input type="password" name="senha-login" placeholder="Senha" required>
          @error('senha-login')
            <div class="error">{{ $message }}</div>
          @enderror

          @if(session('senhaErrorLogin'))
          <div style="color: red; font-size: 14px; margin-bottom: 15px;">
              {{ session('senhaErrorLogin') }}
          </div>
        @endif

          <button type="submit">Entrar</button>
        </form>
      </div>

      <!-- Cadastro Form -->
      <div class="form {{ session('cadastro_erro') ? 'active' : '' }}" id="cadastro">
        <form action="{{ route('cadastroUsuarioSubmit') }}" method="POST">
          @csrf

          <input type="text" name="nome" placeholder="Nome completo" value="{{ old('nome') }}" required>
          @error('nome')
            <div class="error">{{ $message }}</div>
          @enderror

          <input type="email" name="email" placeholder="E-mail" value="{{ old('email') }}" required>
          @error('email')
            <div class="error">{{ $message }}</div>
          @enderror
          @if(session('emailError'))
            <div class="error">{{ session('emailError') }}</div>
          @endif

          <input type="password" name="senha" placeholder="Senha" required>
          @error('senha')
            <div class="error">{{ $message }}</div>
          @enderror

          <input type="password" name="senha_confirmation" placeholder="Confirmar senha" required>

          <button type="submit">Cadastrar</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    function switchTab(tab) {
      document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.form').forEach(f => f.classList.remove('active'));

      document.querySelector(`.tab[onclick="switchTab('${tab}')"]`).classList.add('active');
      document.getElementById(tab).classList.add('active');
    }
  </script>
</body>
</html>
