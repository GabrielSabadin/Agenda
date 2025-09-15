<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Editar Conta - Agenda SGBR</title>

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
      background-color: #f4f6f8;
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

    main {
      flex: 1;
      padding: 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    h2 {
      margin-bottom: 30px;
      color: #333;
    }

    form {
      background-color: white;
      padding: 30px 40px;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      max-width: 400px;
      width: 100%;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #333;
    }

    input {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 6px;
      transition: border-color 0.3s;
    }

    input:focus {
      border-color: #005B96;
      outline: none;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #005B96;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #00487a;
    }

    .back-link {
      margin-top: 20px;
      text-align: center;
    }

    .back-link a {
      color: #005B96;
      text-decoration: none;
      font-size: 14px;
    }

    footer {
      background-color: #003d66;
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
    }

    .footer-info {
      font-size: 14px;
      line-height: 1.5;
    }

    .social-icons {
      display: flex;
      gap: 15px;
    }

    .social-icons a {
      color: white;
      font-size: 20px;
      text-decoration: none;
    }

    @media (max-width: 500px) {
      form {
        padding: 20px;
      }

      header, footer {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">Agenda SGBR</div>
    <div class="user-menu">
      <button class="user-button">👤 {{ session('user.username') ?? 'Usuário' }}</button>
    </div>
  </header>

  <main>
    @if(session('success'))
          <div style="color: green; font-size: 14px; margin-bottom: 15px;">
              {{ session('success') }}
          </div>
        @endif
    <h2>Editar Conta</h2>

    <form action="{{ route('editarUsuarioSubmit') }}" method="POST">
      @csrf

      <label for="nome">Nome</label>
      <input type="text" name="nome" id="nome" placeholder="Deixe em branco para manter o atual" value="{{ old('nome', $usuario->nome ?? '') }}" >

      <label for="email">E-mail</label>
      <input type="email" name="email" id="email" placeholder="Deixe em branco para manter o atual" value="{{ old('email', $usuario->email ?? '') }}" >

      <label for="senha">Nova Senha</label>
      <input type="password" name="senha" id="senha" placeholder="Deixe em branco para manter a atual">

      <label for="senha">Confirmar Nova Senha</label>
      <input type="password" name="senha" id="senha" placeholder="Deixe em branco para manter a atual">

      <button type="submit">Salvar Alterações</button>

      <div class="back-link">
        <a href="{{ route('main') }}">← Voltar para a página principal</a>
      </div>
    </form>
  </main>

  <footer>
    <div class="footer-info">
      <strong>Agenda SGBR</strong><br>
      Rua Exemplo, 123 - Centro<br>
      São Paulo - SP<br>
      Tel: (11) 1234-5678
    </div>
    <div class="social-icons">
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-whatsapp"></i></a>
      <a href="#"><i class="fas fa-envelope"></i></a>
    </div>
  </footer>

</body>
</html>
