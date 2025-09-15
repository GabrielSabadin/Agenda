<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Adicionar Cliente</title>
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
  width: 800px;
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

    .btn-delete-icon {
      background: none;
      border: none;
      color: #dc3545;
      font-size: 22px;
      cursor: pointer;
    }

    .btn-delete-icon:hover {
      color: #c82333;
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


    .modal {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
      z-index: 999;
    }

    .modal-content {
      background: white;
      padding: 30px;
      border-radius: 10px;
      max-width: 400px;
      width: 90%;
      text-align: center;
    }

    .modal-content h4 {
      margin-bottom: 20px;
    }

    .modal-buttons {
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .modal-buttons button {
      padding: 8px 16px;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }

    .btn-cancel {
      background-color: #ccc;
    }

    .btn-confirm {
      background-color: #dc3545;
      color: white;
    }

    .btn-confirm:hover {
      background-color: #c82333;
    }
  </style>
</head>



<body>

  @include('top_bar')

  <div class="container">

    @if ($errors->any() || session('cpfError') || session('dataError'))
    <div style="margin-bottom: 20px; background-color: #ffe5e5; padding: 15px; border-radius: 8px; color: #cc0000; font-weight: 500;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

            @if(session('cpfError'))
                <li>{{ session('cpfError') }}</li>
            @endif

            @if(session('dataError'))
                <li>{{ session('dataError') }}</li>
            @endif
        </ul>
    </div>
@endif


    <form action="{{ route('adicionarClienteSubmit') }}">
      @csrf
    <div class="header">
      <h2>Adicionar Cliente</h2>
      
    </div>


    <div class="section">
      <h3>Dados do Cliente</h3>
      <div class="form-row">
        <div class="form-group">
          <label for="nome">Nome</label>
          <input type="text" name="nome" id="nome" value="{{ old('nome') }}"/>
          @error('nome')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
          <label for="cpf">CPF</label>
          <input type="text" name="cpf" id="cpf" value="{{ old('cpf') }}" maxlength="11"/>
          @error('cpf')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror

            @if(session('cpfError'))
            <div style="color: red; font-size: 14px; margin-bottom: 15px;">
                {{ session('cpfError') }}
            </div>
        @endif
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="dataNascimento">Data de Nascimento</label>
          <input type="date" name="dataNascimento" id="dataNascimento" value="{{ old('dataNascimento') }}"/>
          @error('dataNascimento')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror

            @if(session('dataError'))
            <div style="color: red; font-size: 14px; margin-bottom: 15px;">
                {{ session('dataError') }}
            </div>
        @endif
        </div>
      </div>
    </div>


    <div class="section">
      <h3>Endereço</h3>
      <div class="form-row">
        <div class="form-group">
          <label for="cep">CEP</label>
          <input type="text" name="cep" id="cep" value="{{ old('cep') }}"/>
          @error('cep')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
          <label for="municipio">Município</label>
          <input type="text" name="municipio" id="municipio" value="{{ old('municipio') }}"/>
          @error('municipio')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
          <label for="uf">UF</label>
          <input type="text" name="uf" id="uf" maxlength="2" value="{{ old('uf') }}"/>
          @error('uf')
                <div style="color: red; font-size: 14px;">{{ $message }}</div>
            @enderror
        </div>
      </div>
    </div>

    <button class="btn-save">Salvar Alterações</button>
  </div>

</form>


  <div class="modal" id="modal-excluir">
    <div class="modal-content">
      <h4>Tem certeza que deseja excluir este cliente?</h4>
      <div class="modal-buttons">
        <button class="btn-cancel" onclick="fecharModal()">Cancelar</button>
        <button class="btn-confirm" onclick="confirmarExclusao()">Excluir</button>
      </div>
    </div>
  </div>

  <script>
    function abrirModal() {
      document.getElementById('modal-excluir').style.display = 'flex';
    }

    function fecharModal() {
      document.getElementById('modal-excluir').style.display = 'none';
    }

    function confirmarExclusao() {
      fecharModal();
      alert("Cliente excluído com sucesso!");
    }
  </script>

</body>
</html>
