<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Página Principal - Agenda SGBR</title>


  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-papNKPCgDw5+uK6aZzz3Tx1YxjFsXLyKQ4qAelxymKu9B9aAtmOaUAcP3gAJ9UCUU7bcT+s0yS3KrN2F+uHssA==" crossorigin="anonymous" referrerpolicy="no-referrer" />


  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

  <style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
  }

  body {
    background-color: {{ $dados->fundo ?? '#f4f6f8' }};
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  header {
    background-color: {{ $dados->navegacao ?? '#005B96' }};
    color: {{ $dados->text_navegacao ?? '#ffffff' }};
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .logo {
    font-size: 22px;
    font-weight: 600;
    color: {{ $dados-> text_navegacao}}
  }

  .user-menu {
    position: relative;
  }

  .user-button {
    background: none;
    border: none;
    color: {{ $dados->text_navegacao }}
    font-size: 16px;
    cursor: pointer;
  }

  .user-dropdown {
    display: none;
    position: absolute;
    right: 0;
    top: 100%;
    background: white;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    border-radius: 6px;
    overflow: hidden;
    z-index: 10;
  }

  .user-dropdown a {
    display: block;
    padding: 12px 16px;
    color: #333;
    text-decoration: none;
    border-bottom: 1px solid #eee;
  }

  .user-dropdown a:hover {
    background-color: #f4f4f4;
  }

  .user-menu:hover .user-dropdown {
    display: block;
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
    color: {{ $dados->titulo ?? '#333' }};
  }

  .slider-wrapper {
    position: relative;
    max-width: 62vw;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .slider-container {
    display: flex;
    overflow-x: auto;
    gap: 20px;
    scroll-behavior: smooth;
    padding-bottom: 20px;
  }

  .slider-container::-webkit-scrollbar {
    display: none;
  }

  .slide {
    min-width: 300px;
    height: 200px;
    border-radius: 12px;
    position: relative;
    flex-shrink: 0;
    background-color: {{ $dados->fundo_servico ?? '#e15f41' }};
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: flex-end;
    justify-content: start;
    padding: 20px;
    color: {{ $dados->servico ?? '#ffffff' }};
    overflow: hidden; 
    transition: transform 0.1s ease-in-out;
  }

  .slide-info {
    background-color: rgba(0, 0, 0, 0.4);
    padding: 10px;
    border-radius: 6px;
    width: 100%;
  }

  .slide-info h3 {
    color: {{ $dados->servico }}
    font-size: 18px;
    margin-bottom: 5px;
  }

  .slide-info span {
    color: {{ $dados->servico }}
    font-weight: bold;
  }

  .nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(0,0,0,0.6);
    color: white;
    border: none;
    font-size: 20px;
    padding: 10px;
    cursor: pointer;
    border-radius: 50%;
    z-index: 5;
  }

  .nav-left {
    left: -50px;
  }

  .nav-right {
    right: -50px;
  }

  footer {
    background-color: {{ $dados->rodape ?? '#003d66' }};
    color: {{ $dados->text_rodape ?? '#ffffff' }};
    padding: 30px 40px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
  }

  .footer-info {
    color: {{ $dados->text_rodape }}
    font-size: 14px;
    line-height: 1.5;
  }

  .social-icons {
    display: flex;
    gap: 15px;
  }

  .social-icons a {
    color: {{ $dados->text_rodape }};
    font-size: 20px;
    text-decoration: none;
  }

  .slide:hover {
    transform: scale(1.05);
    cursor: pointer;
  }

  #logout {
    background-color: #ffe5e5;
    color: #cc0000;
    font-weight: bold;
  }

  #logout:hover {
    background-color: #ffcccc;
  }

  .social-icon-img {
    width: 40px;
    height: 40px;
    object-fit: contain; 
    filter: brightness(0) invert(1); 
    transition: transform 0.3s;
    margin-top: 20px;
  }

  .social-icon-img:hover {
    transform: scale(1.1);
  }

  @media (max-width: 768px) {
    .slider-container {
      gap: 10px;
    }

    .slide {
      min-width: 250px;
      height: 180px;
    }

    footer {
      flex-direction: column;
      gap: 15px;
    }
  }
</style>

</head>
<body>

  <header>
    <div class="logo">Agenda SGBR</div>
    <div class="user-menu">
      <button class="user-button">👤 {{ session('user.username') ?? 'Usuário' }}</button>
      <div class="user-dropdown">
        <a href="{{ route('editarUsuario') }}">Editar Conta</a>
        <a href="{{ route('minhasReservas') }}">Minhas Reservas</a>
        <a id="logout" href="{{ route('logoutCliente') }}">Logout</a>
      </div>
    </div>
  </header>

  <main>
    <h2>Serviços Disponíveis</h2>

    @if(session('error'))
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="slider-wrapper">
      <button class="nav-btn nav-left" onclick="scrollSlider(-1)">&#10094;</button>
      <div class="slider-container" id="slider">

        @foreach ($servicos as $servico)
          
        
        <a href="{{route('agendamento', $servico->id)}}">
          <div class="slide" style="background-color: {{ $dados->fundo_servico }}">
            <div class="slide-info">
              <h3>{{$servico->nome}}</h3>
              <span>R$ {{$servico->valor}}</span>
            </div>
          </div>
        </a>

        @endforeach

      </div>
      <button class="nav-btn nav-right" onclick="scrollSlider(1)">&#10095;</button>
    </div>
  </main>

  <footer>
    <div class="footer-info">
      <strong>{{$empresa->razao_social}}</strong><br>
      {{ $empresa->municipio }}<br>
      {{ $empresa->uf }}<br>
      @if($dados->telefone)
        Tel: {{ $dados->telefone }}
      @endif

      @if($dados->celular)
          Cel: {{ $dados->celular }}
      @endif
    </div>
    <div class="social-icons">
      @if ($dados->facebook)
        <a href="{{ $dados->facebook }}"><img class="social-icon-img" src="{{ asset('img/facebook.png') }}" alt="Logo Facebook"></a> 
      @endif
      
       @if ($dados->instagram)
      <a href="{{ $dados->instagram }}"><img class="social-icon-img" src="{{ asset('img/instagram.png') }}" alt="Logo Instagram"></a>
      @endif

       @if ($dados->youtube)
        <a href="{{ $dados->youtube }}"><img class="social-icon-img" src="{{ asset('img/youtube.png') }}" alt="Logo YouTube"></a>
      @endif
    </div>
  </footer>

  <script>
    function scrollSlider(direction) {
      const slider = document.getElementById('slider');
      const scrollAmount = 320; 
      slider.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
    }
  </script>

</body>
</html>
