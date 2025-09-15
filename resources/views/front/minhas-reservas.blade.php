<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Minhas Reservas - Agenda SGBR</title>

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

    .user-button {
      background: none;
      border: none;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }

    main {
      flex: 1;
      padding: 40px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    h2 {
      margin-bottom: 30px;
      color: #333;
      font-size: 26px;
    }

    .container {
      width: 100%;
      max-width: 900px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .card {
      background-color: #ffffff;
      border-radius: 10px;
      padding: 25px 30px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      transition: transform 0.2s ease;
      border-left: 5px solid #005B96;
    }

    .card:hover {
      transform: translateY(-4px);
    }

    .card h3 {
      font-size: 20px;
      color: #005B96;
      margin-bottom: 10px;
    }

    .card p {
      font-size: 15px;
      color: #555;
      margin: 5px 0;
    }

    .valor {
      font-weight: bold;
      color: #0c7c59;
      margin-top: 12px;
      font-size: 16px;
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
      margin-top: 10px;
    }

    .social-icons a {
      color: white;
      font-size: 20px;
      text-decoration: none;
    }

    @media (max-width: 600px) {
      .card {
        padding: 20px;
      }

      header, footer {
        padding: 20px;
      }

      .card h3 {
        font-size: 18px;
      }

      .card p, .valor {
        font-size: 14px;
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
    <h2>Minhas Reservas</h2>

    <div class="container">
     
      @foreach ($reservas as $reserva)
        <div class="card">
          <h3>{{ $reserva->servico }}</h3>
          <p><strong>Data:</strong> {{ \Carbon\Carbon::parse($reserva->data)->format('d/m/Y') }}</p>
          <p><strong>Horário:</strong> {{ $reserva->horario }}</p>
          <p class="valor">Valor: R$ {{ $reserva->valor }}</p>

          <form action="{{ route('reservasCancelar', $reserva->id) }}" method="POST" style="margin-top: 15px;">

            @csrf
            @method('POST')
            <button type="submit" style="
              background-color: #e74c3c; 
              color: white; 
              border: none; 
              padding: 8px 16px; 
              border-radius: 5px; 
              cursor: pointer;
              font-weight: 600;
            ">
              Cancelar
            </button>
          </form>
        </div>
      @endforeach

      
    </div>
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
