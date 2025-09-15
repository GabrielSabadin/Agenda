<?php

namespace App\Http\Controllers;
use App\Models\Emitente;
use App\Models\Funcionario;
use App\Models\Cliente;
use App\Models\Dados;
use App\Models\Reserva;
use App\Models\Servico;
use App\Models\Usuario;

use Carbon\Carbon;

use Illuminate\Http\Request;

function validarCPF($cpf) {
    
    $cpf = preg_replace('/\D/', '', $cpf);


    if (strlen($cpf) != 11) {
        return false;
    }

 
    if (preg_match('/^(\d)\1{10}$/', $cpf)) {
        return false;
    }

    
    $noveDigitos = substr($cpf, 0, 9);

   
    $soma = 0;
    for ($i = 0, $peso = 10; $i < 9; $i++, $peso--) {
        $soma += $noveDigitos[$i] * $peso;
    }

    $resto = $soma % 11;
    $digito1 = ($resto < 2) ? 0 : 11 - $resto;


    $dezDigitos = $noveDigitos . $digito1;
    $soma = 0;
    for ($i = 0, $peso = 11; $i < 10; $i++, $peso--) {
        $soma += $dezDigitos[$i] * $peso;
    }

    $resto = $soma % 11;
    $digito2 = ($resto < 2) ? 0 : 11 - $resto;


    return $cpf === ($noveDigitos . $digito1 . $digito2);
}

function validarCNPJ($cnpj) {

    $cnpj = preg_replace('/\D/', '', $cnpj);

    if (strlen($cnpj) != 14) {
        return false;
    }


    if (preg_match('/^(\d)\1{13}$/', $cnpj)) {
        return false;
    }

    
    $soma = 0;
    $peso = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
    for ($i = 0; $i < 12; $i++) {
        $soma += $cnpj[$i] * $peso[$i];
    }

    $resto = $soma % 11;
    $digito1 = ($resto < 2) ? 0 : 11 - $resto;


    $soma = 0;
    $peso = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
    for ($i = 0; $i < 13; $i++) {
        $soma += $cnpj[$i] * $peso[$i];
    }

    $resto = $soma % 11;
    $digito2 = ($resto < 2) ? 0 : 11 - $resto;

    return $cnpj === ($cnpj[0] . $cnpj[1] . $cnpj[2] . $cnpj[3] . $cnpj[4] . $cnpj[5] . $cnpj[6] . $cnpj[7] . $cnpj[8] . $cnpj[9] . $cnpj[10] . $cnpj[11] . $digito1 . $digito2);
}


class MainController extends Controller
{
    public function index()
    {
        $totalAberto = Reserva::where('cancelada', 'não')->where('finalizada', 'não')->count();
        $totalFinalizadas = Reserva::where('finalizada', 'sim')->count();
        $totalCanceladas = Reserva::where('cancelada', 'sim')->count();
        $totalReservas = Reserva::count();

        return view('adm.index', compact('totalAberto', 'totalFinalizadas', 'totalCanceladas', 'totalReservas'));
    }


    public function editarEmitente()
    {
        $identificador = session('user.identificador');

        $emitente = Emitente::where('identificador', $identificador)->first();

        return view('emitente.editar_emitente', compact('emitente', 'identificador'));
    }
    
    public function editarEmitenteSubmit(Request $request)
    {
        $request->validate(

            [
                'razao_social' => 'required',
                'nome_fantasia' => 'required',
                'cep' => 'required|numeric|digits:8',
                'uf' => 'required'
                
            ],

            [
                'razao_social.required' => 'A razão social é obrigatória.',
                'nome_fantasia.required' => 'O nome fantasia é obrigatório.',
                'uf.required' => 'Insira um cep válido.',
                'cep.required' => 'O cep é obrigatório.',
                'cep.numeric' => 'O cep deve conter apenas números.',
                'cep.digits' => 'O cep deve conter 8 digitos.'
  
            ]

        );

        $identificador = session('user.identificador');

        $emitente = Emitente::where('identificador', $identificador)->first();

        $emitente->update([
            'razao_social' => $request->razao_social,
            'nome_fantasia' => $request->nome_fantasia,
            'cep' => $request->cep,
            'uf' => $request->uf,
            'municipio' => $request->municipio
        ]);

        return redirect()->route(('index'))->with('success', 'Emitente atualizado com sucesso!');
    }

    

    public function clientes()
    {
        $clientes = Cliente::where('identificador', session('user.identificador'))->get();
        return view('cliente', compact('clientes'));
    }

    public function adicionarCliente()
    {
        return view('adicionar-cliente');
    }

    public function adicionarClienteSubmit(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'cpf' => 'required|numeric|digits:11',
            'dataNascimento' => 'required',
            'cep' => 'required|numeric|digits:8',
            'uf' => 'required',
            'municipio' => 'required'
 
        ], [
    
            'nome.required' => 'O nome do funcionário é obrigatório.',

            'cpf.digits' => 'O CPF deve conter exatamente 11 dígitos.',
            'cpf.numeric' => 'O CPF deve conter apenas números.',
            'cpf.required' => 'O CPF é obrigatório',

            'dataNascimento.required' => 'A data de nascimento é obrigatória.',

            'cep.required' => 'O CEP é obrigatório.',
            'cep.numeric' => 'O CEP deve conter apenas números.',
            'cep.digits' => 'O CEP precisa conter 8 dígitos.',

            'uf.required' => 'O estado (UF) é obrigatório.',
            'municipio.required' => 'O município é obrigatório.',

        ]);

        $cpf = $request->cpf;
        
        if (!validarCPF($cpf)) {
            return redirect()->back()->withInput()->with('cpfError', 'CPF precisa ser válido.');
        }

        
        $existe = Cliente::where('cpf', $cpf)->where('identificador', session('user.identificador'))->exists();
    

        if($existe) {
            return redirect()->back()->withInput()->with('cpfError', 'CPF já cadastrado para um cliente');
        }

        $dataHoje = Carbon::now()->toDateString();
        $dataNascm = $request->input('dataNascimento');

        if ($dataNascm > $dataHoje) {
            return redirect()
            ->back()
            ->withInput()
            ->with('dataError', 'A Data de nascimento não pode ser maior que a data atual');
        }

        $cliente = new Cliente();
        $cliente->nome = $request->nome;

        $cliente->cpf = $request->cpf;

        $cliente->data_nascimento = $request->dataNascimento;

        $cliente->cep = $request->cep;

        $cliente->uf = $request->uf;

        $cliente->municipio = $request->municipio;

        $cliente->identificador = session('user.identificador');
        
        $cliente->save();

        return redirect()->route('clientes')->with('success', 'Cliente adicionado editado com sucesso');;
    }

    public function editarCliente($id)
    {
        $cliente = Cliente::find($id);

        return view('editar-cliente', compact('cliente'));
    }

    public function editarClienteSubmit(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'cpf' => 'required|numeric|digits:11',
            'dataNascimento' => 'required',
            'cep' => 'required|numeric|digits:8',
            'uf' => 'required',
            'municipio' => 'required'
 
        ], [
    
            'nome.required' => 'O nome do funcionário é obrigatório.',

            'cpf.digits' => 'O CPF deve conter exatamente 11 dígitos.',
            'cpf.numeric' => 'O CPF deve conter apenas números.',
            'cpf.required' => 'O CPF é obrigatório',

            'dataNascimento.required' => 'A data de nascimento é obrigatória.',

            'cep.required' => 'O CEP é obrigatório.',
            'cep.numeric' => 'O CEP deve conter apenas números.',
            'cep.digits' => 'O CEP precisa conter 8 dígitos.',

            'uf.required' => 'O estado (UF) é obrigatório.',
            'municipio.required' => 'O município é obrigatório.',

        ]);

        $cpf = $request->cpf;

        if (!validarCPF($cpf)) {
            return redirect()->back()->withInput()->with('cpfError', 'CPF precisa ser válido.');
        }

        $idCliente = $request->input('id');
        
        $existeCpf = Cliente::where('cpf', $cpf)
            ->where('identificador', session('user.identificador'))
            ->where('id', '<>', $idCliente)
            ->exists();
            
        if($existeCpf) {
            return redirect()->back()->withInput()->with('cpfError', 'CPF já cadastrado');
        }



        $dataHoje = Carbon::now()->toDateString();
        $dataNascm = $request->input('dataNascimento');

        if ($dataNascm > $dataHoje) {
            return redirect()
            ->back()
            ->withInput()
            ->with('dataError', 'A Data de nascimento não pode ser maior que a data atual');
        }

         $identificador = session('user.identificador');

         $cliente = Cliente::where('id', $idCliente)
         ->where('identificador', $identificador)
         ->first();

         if (!$cliente) {
             return redirect()->back()->with('erro', 'Cliente não encontrado.');
         }


         $dados = [
             'nome' => $request->nome,
             'cpf' => $request->cpf,
             'data_nascimento' => $request->dataNascimento,
             'cep' => $request->cep,
             'uf' => $request->uf,
             'municipio' => $request->municipio
         ];

         $cliente->update($dados);

         return redirect()->route('clientes')->with('success', 'Cliente editado com sucesso');


    }

    public function deletarCliente($id)
    {
        $cliente = Cliente::find($id);

        if ($cliente) {
            $cliente->delete();
            return redirect()->route('clientes')->with('success', 'Cliente deletado com sucesso!');
        }
    
        return redirect()->route('clientes')->with('error', 'Cliente não encontrado!');
    }


    //USUÁRIOS

    public function main()
    {
        $servicos = Servico::all();

        $dados = Dados::where('id_empresa', '<>', '0')->first();

        $empresa = Emitente::first();

        if (!$dados) {
            $dados = Dados::where('id_empresa', '0')->first();
        }

        return view('front.main', ['servicos' => $servicos, 'dados' => $dados, 'empresa' => $empresa]);
    }

    public function editarUsuario()
    {
        return view('cliente.editar-cliente');
    }

    public function editarUsuarioSubmit(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email',
            'senha' => 'nullable|confirmed|min:8|max:32'
        ], [
            'email.email' => 'O email deve ser válido',
            'senha.confirmed' => 'As senhas devem ser iguais',
            'senha.min' => 'A senha deve ter no mínimo :min caracteres',
            'senha.max' => 'A senha deve ter no máximo :max caracteres'
        ]);

        
        $idUsuario = session('user.id');

        
        $usuario = Usuario::find($idUsuario);

        if (!$usuario) {
            return redirect()->back()->withErrors(['Usuário não encontrado.']);
        }

    
        $nome = $request->input('nome');
        $email = $request->input('email');
        $senha = $request->input('senha');

       
        $dados = [
            'nome' => $nome ?? $usuario->nome,
            'email' => $email ?? $usuario->email,
        ];

        if (!empty($senha)) {
            $dados['senha'] = bcrypt($senha);
        }

       
        $usuario->update($dados);

       
        session([
            'user' => [
                'id' => $usuario->id,
                'username' => $usuario->nome,
                'email' => $usuario->email,
            ]
        ]);

        return redirect()->back()->with('success', 'Dados atualizados com sucesso.');
    }

    //Reservas
    public function minhasReservas()
    {
        $reservas = Reserva::where('usuario_id', session('user.id'))->where('cancelada', 'não')->get();
    
        return view('front.minhas-reservas', [
            'reservas' => $reservas
        ]);
    }

}