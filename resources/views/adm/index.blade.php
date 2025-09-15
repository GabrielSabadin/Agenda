<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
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
            min-width: 160px;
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

        .main-content {
            padding: 30px;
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

    @include('adm.top_bar')


    <div class="main-content">
        @if (session('success'))
        <div class="alert-success">
            <strong>✓ Sucesso!</strong> {{ session('success') }}
        </div>
        @endif
    
        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px; background: #007bff; color: white; border-radius: 10px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                <h3>Reservas em Aberto</h3>
                <p style="font-size: 28px; font-weight: bold;">{{ $totalAberto }}</p>
            </div>
    
            <div style="flex: 1; min-width: 200px; background: #27ae60; color: white; border-radius: 10px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                <h3>Reservas Finalizadas</h3>
                <p style="font-size: 28px; font-weight: bold;">{{ $totalFinalizadas }}</p>
            </div>
    
            <div style="flex: 1; min-width: 200px; background: #e74c3c; color: white; border-radius: 10px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                <h3>Reservas Canceladas</h3>
                <p style="font-size: 28px; font-weight: bold;">{{ $totalCanceladas }}</p>
            </div>
    
            <div style="flex: 1; min-width: 200px; background: #555555; color: white; border-radius: 10px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                <h3>Total de Reservas</h3>
                <p style="font-size: 28px; font-weight: bold;">{{ $totalReservas }}</p>
            </div>
        </div>
    </div>
    

</body>
</html>
