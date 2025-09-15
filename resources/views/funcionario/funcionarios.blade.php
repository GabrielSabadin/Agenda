<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Funcionários</title>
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

        .dropdown-content .logout {
            background-color: #ffe5e5;
            color: #cc0000;
            font-weight: bold;
        }

        .dropdown-content .logout:hover {
            background-color: #ffcccc;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 1000px;
            margin: 40px auto;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .btn-add {
            background-color: #28a745;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .btn-add:hover {
            background-color: #218838;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f1f1f1;
            color: #333;
        }

        .btn-edit {
            background-color: #007bff;
            border: none;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-edit:hover {
            background-color: #0056b3;
        }

        .filters {
            display: flex;
            gap: 10px;
            justify-content: flex-start;
            margin-top: 20px;
        }

        .filters input {
            padding: 6px 10px;
            font-size: 13px;
            border-radius: 4px;
            border: 1px solid #ccc;
            width: 200px;
        }
    </style>
</head>
<body>

    @include('adm.top_bar')

        @if(session('success'))
    <div style="margin-bottom: 20px; background-color: #d4edda; padding: 15px; border-radius: 8px; color: #155724; font-weight: 500; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
    @endif

    <!-- Conteúdo principal -->
    <div class="container">
        <h2>Funcionários</h2>

        <a href="{{ route('adicionarFuncionario') }}"><button class="btn-add" >+ Adicionar Novo Funcionário</button></a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Segunda</th>
                    <th>Terça</th>
                    <th>Quarta</th>
                    <th>Quinta</th>
                    <th>Sexta</th>
                    <th>Sábado</th>
                    <th>Domingo</th>
                    <th>Ações</th>
                </tr>
            </thead>
             
            <tbody id="tabela-funcionarios">
                @foreach ($atendentes as $atendente)
                    <tr>
                        <td>{{ $atendente->id }}</td>
                        <td>{{ $atendente->nome }}</td>
                        <td>{{ $atendente->email }}</td>
            
                        <td>
                            @if ($atendente->segunda_ativo == 1)
                                &#10003; 
                            @else
                                &#10007;
                            @endif
                        </td>
                        <td>
                            @if ($atendente->terca_ativo == 1)
                                &#10003;
                            @else
                                &#10007;
                            @endif
                        </td>
                        <td>
                            @if ($atendente->quarta_ativo == 1)
                                &#10003;
                            @else
                                &#10007;
                            @endif
                        </td>
                        <td>
                            @if ($atendente->quinta_ativo == 1)
                                &#10003;
                            @else
                                &#10007;
                            @endif
                        </td>
                        <td>
                            @if ($atendente->sexta_ativo == 1)
                                &#10003;
                            @else
                                &#10007;
                            @endif
                        </td>
                        <td>
                            @if ($atendente->sabado_ativo == 1)
                                &#10003;
                            @else
                                &#10007;
                            @endif
                        </td>
                        <td>
                            @if ($atendente->domingo_ativo == 1)
                                &#10003;
                            @else
                                &#10007;
                            @endif
                        </td>
                        
                        <td>
                             
                            <form action="{{ route('editarFuncionario', $atendente->id) }}" method="GET" style="display:inline;">
                                @csrf
                                @method('GET')
                                <button type="submit">Editar</button>
                            </form>

                            <form action="{{ route('deletarFuncionario', $atendente->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Tem certeza?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            
            
        </table>

   
        <div class="filters">
            <input type="text" placeholder="Filtrar por Nome" id="filtro-nome">
        </div>
    </div>

  
    <script>
        const filtroId = document.getElementById('filtro-id');
        const filtroNome = document.getElementById('filtro-nome');
        const tabela = document.getElementById('tabela-funcionarios');

        filtroId.addEventListener('input', filtrar);
        filtroNome.addEventListener('input', filtrar);

        function filtrar() {
            const id = filtroId.value.toLowerCase();
            const nome = filtroNome.value.toLowerCase();

            for (let row of tabela.rows) {
                const idCell = row.cells[0].textContent.toLowerCase();
                const nomeCell = row.cells[1].textContent.toLowerCase();

                const correspondeId = idCell.includes(id);
                const correspondeNome = nomeCell.includes(nome);

                row.style.display = correspondeId && correspondeNome ? '' : 'none';
            }
        }
    </script>

</body>
</html>
