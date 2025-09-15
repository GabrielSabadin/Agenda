<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agendamento</title>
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
      min-height: 100vh;
      padding: 20px;
    }

    .container {
      background-color: #fff;
      max-width: 500px;
      width: 100%;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    h2 {
      color: #005B96;
      font-size: 24px;
      text-align: center;
      margin-bottom: 30px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    label {
      font-weight: 600;
      margin-bottom: 8px;
      color: #333;
    }

    select,
    input[type="date"] {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      background-color: #f9f9f9;
      transition: border 0.3s ease;
    }

    select:focus,
    input[type="date"]:focus {
      outline: none;
      border-color: #005B96;
      background-color: #fff;
    }

    button[type="submit"] {
      background-color: #005B96;
      color: white;
      padding: 14px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
      background-color: #004377;
    }

    /* Responsivo */
    @media (max-width: 600px) {
      .container {
        padding: 30px 20px;
      }

      h2 {
        font-size: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Agendar: {{ $servico->nome }}</h2>

    <form action="{{route('submitAgendamento')}}" method="POST">

      @if ($errors->any())
      <div style="color: red; margin-bottom: 15px;">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if (session('error'))
      <div style="color: red; margin-bottom: 15px;">
        {{ session('error') }}
      </div>
    @endif

    @if (session('success'))
      <div style="color: green; margin-bottom: 15px;">
        {{ session('success') }}
      </div>
    @endif

      <input type="hidden" name="_token" value="{{ csrf_token() }}">
      <input type="hidden" name="servico_id" value="{{ $servico->id }}">

      <div class="form-group">
        <label for="atendente_id">Funcionário</label>
        <select name="atendente_id" id="atendente_id" required>
          <option value="">Selecione</option>
          @foreach ($atendentes as $a)
            <option value="{{ $a->id }}">{{ $a->nome }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="data">Data</label>
        <input type="date" name="data" id="data" required>
      </div>

      <div class="form-group">
        <label for="horario">Horário</label>
        <select name="horario" id="horario" required>
          <option value="">Selecione uma data e funcionário</option>
        </select>
      </div>

      <button type="submit">Agendar</button>
    </form>
  </div>

  <script>
    document.getElementById('data').addEventListener('change', fetchHorarios);
    document.getElementById('atendente_id').addEventListener('change', fetchHorarios);

    function fetchHorarios() {
      let data = document.getElementById('data').value;
      let atendente_id = document.getElementById('atendente_id').value;
      let servico_id = {{ $servico->id }};

      if (data && atendente_id) {
        fetch('{{ route('horariosDisponiveis') }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({ data, atendente_id, servico_id })
        })
        .then(res => res.json())
        .then(horarios => {
          let select = document.getElementById('horario');
          select.innerHTML = '';

          if (horarios.length === 0) {
            select.innerHTML = '<option value="">Nenhum horário disponível</option>';
            return;
          }

          horarios.forEach(h => {
            let opt = document.createElement('option');
            opt.value = h;
            opt.innerText = h;
            select.appendChild(opt);
          });
        });
      }
    }
  </script>

</body>
</html>
