<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Lista de Reservas - Administração</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f8;
      padding: 20px;
    }

    h1 {
      color: #333;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
      vertical-align: middle;
    }

    th {
      background-color: #005B96;
      color: white;
    }

    tr.cancelada {
      color: #e74c3c; /* vermelho */
      font-weight: bold;
    }

    tr.finalizada, tr.aberta {
      color: #000; /* preto */
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    button {
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-weight: 600;
      margin-right: 5px;
      transition: background-color 0.2s ease;
    }

    .btn-cancelar {
      background-color: #e74c3c;
      color: white;
    }
    .btn-cancelar:hover {
      background-color: #c0392b;
    }

    .btn-finalizar {
      background-color: #27ae60;
      color: white;
    }
    .btn-finalizar:hover {
      background-color: #1e8449;
    }
  </style>
</head>
@include('adm.top_bar')
<body>
  <h1>Lista de Reservas</h1>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Serviço</th>
        <th>Data</th>
        <th>Horário</th>
        <th>Status</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($reservas as $reserva)
        @php
          if ($reserva->cancelada === 'sim') {
              $class = 'cancelada';
              $status = 'Cancelada';
          } elseif ($reserva->finalizada === 'sim') {
              $class = 'finalizada';
              $status = 'Finalizada';
          } else {
              $class = 'aberta';
              $status = 'Em aberto';
          }
        @endphp
        <tr class="{{ $class }}">
          <td>{{ $reserva->id }}</td>
          <td>{{ $reserva->servico }}</td>
          <td>{{ \Carbon\Carbon::parse($reserva->data)->format('d/m/Y') }}</td>
          <td>{{ $reserva->horario }}</td>
          <td>{{ $status }}</td>
          <td>
            @if($reserva->cancelada === 'não')
              <form action="{{ route('reservas.cancelar', $reserva->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-cancelar" onclick="return confirm('Tem certeza que deseja cancelar esta reserva?')">Cancelar</button>
              </form>
            @endif

            @if($reserva->finalizada === 'não' && $reserva->cancelada === 'não')
              <form action="{{ route('reservas.finalizar', $reserva->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-finalizar" onclick="return confirm('Finalizar esta reserva?')">Finalizar</button>
              </form>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
