<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Editar Funcionário</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f8;
      margin: 0;
    }

    .container {
      margin: 60px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      width: 900px;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .header h2 {
      margin: 0;
      color: #333;
    }

    .section {
      margin-bottom: 30px;
      padding: 20px;
      border: 1px solid #ddd;
      border-radius: 10px;
    }

    .section h3 {
      margin-top: 0;
      color: #007bff;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      margin-bottom: 15px;
    }

    .form-group label {
      margin-bottom: 5px;
      font-weight: 500;
    }

    .form-group input {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .form-row {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .form-row .form-group {
      flex: 1;
    }

    .btn-save {
      background-color: #007bff;
      border: none;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: bold;
      cursor: pointer;
      width: 100%;
    }

    .btn-save:hover {
      background-color: #0056b3;
    }

    .horario-dia {
      flex: 1 1 270px;
      border: 1px solid #ccc;
      padding: 15px;
      border-radius: 10px;
      background: #fafafa;
    }

    .checkbox-dia {
      margin-bottom: 10px;
    }

    .form-row-horarios {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }
  </style>
</head>
<body>

  @include('adm.top_bar')

  <div class="container">
    <form method="POST" action="{{ route('editarFuncionarioSubmit', ['id' => $atendente->id]) }}">
      @csrf
      

      <input type="hidden" name="id" value="{{ $atendente->id }}">

      <div class="header">
        <h2>Editar Funcionário</h2>
      </div>

   
      <div class="section">
        <h3>Informações Pessoais</h3>
        <div class="form-row">
          <div class="form-group">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="{{ old('nome', $atendente->nome) }}">
            @error('nome')<div style="color: red;">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $atendente->email) }}">
            @error('email')<div style="color: red;">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      
      <div class="section">
        <h3>Horários de Trabalho</h3>
        <div class="form-row-horarios">
          @php
            $dias = [
              'segunda' => 'Segunda-feira',
              'terca' => 'Terça-feira',
              'quarta' => 'Quarta-feira',
              'quinta' => 'Quinta-feira',
              'sexta' => 'Sexta-feira',
              'sabado' => 'Sábado',
              'domingo' => 'Domingo',
            ];
          @endphp

          @foreach ($dias as $slug => $nome)
            @php
              $ativo = old("{$slug}_ativo", $atendente->{"{$slug}_ativo"} ?? false);
              $inicio_expediente = old("{$slug}_inicio_expediente", $atendente->{"{$slug}_inicio_expediente"} ?? '');
              $fim_expediente = old("{$slug}_fim_expediente", $atendente->{"{$slug}_fim_expediente"} ?? '');
              $inicio_intervalo = old("{$slug}_inicio_intervalo", $atendente->{"{$slug}_inicio_intervalo"} ?? '');
              $fim_intervalo = old("{$slug}_fim_intervalo", $atendente->{"{$slug}_fim_intervalo"} ?? '');
            @endphp

            <div class="horario-dia">
              <div class="checkbox-dia">
                <label>
                  <input type="checkbox" name="{{ $slug }}_ativo" id="{{ $slug }}_ativo" value="1" {{ $ativo ? 'checked' : '' }} onchange="toggleHorarios('{{ $slug }}')">
                  <strong>{{ $nome }}</strong>
                </label>
              </div>

              <div class="form-group">
                <label for="{{ $slug }}_inicio_expediente">Início expediente</label>
                <input type="time" name="{{ $slug }}_inicio_expediente" id="{{ $slug }}_inicio_expediente" value="{{ $inicio_expediente }}" {{ $ativo ? '' : 'disabled' }}>
              </div>

              <div class="form-group">
                <label for="{{ $slug }}_fim_expediente">Fim expediente</label>
                <input type="time" name="{{ $slug }}_fim_expediente" id="{{ $slug }}_fim_expediente" value="{{ $fim_expediente }}" {{ $ativo ? '' : 'disabled' }}>
              </div>

              <div class="form-group">
                <label for="{{ $slug }}_inicio_intervalo">Início intervalo</label>
                <input type="time" name="{{ $slug }}_inicio_intervalo" id="{{ $slug }}_inicio_intervalo" value="{{ $inicio_intervalo }}" {{ $ativo ? '' : 'disabled' }}>
              </div>

              <div class="form-group">
                <label for="{{ $slug }}_fim_intervalo">Fim intervalo</label>
                <input type="time" name="{{ $slug }}_fim_intervalo" id="{{ $slug }}_fim_intervalo" value="{{ $fim_intervalo }}" {{ $ativo ? '' : 'disabled' }}>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <button type="submit" class="btn-save">Salvar Alterações</button>
    </form>
  </div>

  <script>
    function toggleHorarios(slug) {
      const ativo = document.getElementById(`${slug}_ativo`).checked;
      const campos = [
        'inicio_expediente',
        'fim_expediente',
        'inicio_intervalo',
        'fim_intervalo'
      ];
      campos.forEach(campo => {
        const input = document.getElementById(`${slug}_${campo}`);
        input.disabled = !ativo;
      });
    }

    window.onload = function () {
      const dias = ['segunda','terca','quarta','quinta','sexta','sabado','domingo'];
      dias.forEach(slug => toggleHorarios(slug));
    };
  </script>
</body>
</html>
