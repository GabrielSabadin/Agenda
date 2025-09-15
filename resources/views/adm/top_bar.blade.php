
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f8;
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            padding: 10px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar .logo {
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
        }

        .navbar nav {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .navbar a, .dropdown-button {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background 0.3s;
            cursor: pointer;
        }

        .navbar a:hover, .dropdown-button:hover {
            background-color: #e9ecef;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 35px;
            left: 0;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 6px;
            overflow: hidden;
            min-width: 180px;
            z-index: 1001;
        }

        .dropdown-content a {
            display: block;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background-color: #f0f0f0;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .right-menu {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-button .arrow {
            margin-left: 5px;
            font-size: 12px;
        }

        .dropdown-content .logout {
            background-color: #ffe5e5;
            color: #cc0000;
            font-weight: bold;
        }

        .dropdown-content .logout:hover {
            background-color: #ffcccc;
        }

        .main-content {
            padding: 30px;
        }

        .dropdown-button {
    display: flex;
    align-items: center;
    gap: 5px;
}

.dropdown-button .arrow {
    transition: transform 0.2s ease;
    display: inline-block;
    transform: rotate(0deg);
    font-size: 12px;
}


.dropdown:hover .dropdown-button .arrow {
    transform: rotate(90deg); 
}

    </style>



<div class="navbar">
    <a href="{{route('index')}}">
        <div class="logo">Minha Empresa</div>
    </a>
    
    <nav>
      
        <a href="{{route('servicos')}}">Serviços</a>
        <a href="{{route('Reservas')}}">Reservas</a>
        

        <div class="dropdown">
            <div class="dropdown-button">
                Pessoas <span class="arrow">►</span>
            </div>
            <div class="dropdown-content">
                <a href="{{route('funcionarios')}}">Funcionários</a>
               
            </div>
        </div>

        <div class="dropdown">
            <div class="dropdown-button">
                Cadastros <span class="arrow">►</span>
            </div>
            <div class="dropdown-content">
               
                <a href="{{ route('meusDados') }}">Dados</a>
            </div>
        </div>
    </nav>

    <div class="dropdown right-menu">
        <div class="dropdown-button">⚙️</div>
        <div class="dropdown-content" style="right: 0; left: auto;">
            <a href="#">Configurações da Empresa</a>
            <a href="{{route('editarEmitente')}}">Emitente</a>
            <a href="{{route('logout')}}" class="logout">Sair</a>
        </div>
    </div>
</div>
