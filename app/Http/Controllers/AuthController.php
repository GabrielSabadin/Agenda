<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emitente;
use App\Models\Funcionario;
use App\Models\Usuario;
use Carbon\Carbon;

use Illuminate\Support\Facades\Validator;

use App\Services\EmitenteService;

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


class AuthController extends Controller
{
    public function cadastroEmitente() 
    {
        return view('emitente.cadastro-emitente');
    }

    protected $emitenteService;


    public function __construct(EmitenteService $emitenteService)
    {
        $this->emitenteService = $emitenteService;
    }

    public function emitenteSubmit(Request $request)
    {
        $result = $this->emitenteService->salvarEmitente($request);
    
        if (isset($result['error'])) {
            return redirect()->back()->withInput()->with('emitenteError', $result['error']);
        }
    
        if (!empty($result['emitente_existente']) && !empty($result['identificador'])) {
            return redirect()->route('cadastroFuncionarioAdmin', [
                'identificador' => $result['identificador']
            ])->with('success', 'Emitente já cadastrado, cadastre o funcionário administrador.');
        }
    
        return redirect()->route('index')->with('success', 'Emitente cadastrado com sucesso.');
    }


    public function cadastroFuncionarioAdmin($identificador)
    {
        
        return view('emitente.cadastro-funcionario-admin', compact('identificador'));

    }

    public function funcionarioAdminSubmit(Request $request)
    {
        
        

        $request->validate([
            'identificador' => 'required',
            'nome' => 'required',
            'cpf' => 'required|numeric|digits:11',
            'data_nascimento' => 'required',
            'cep' => 'required|numeric|digits:8',
            'uf' => 'required',
            'municipio' => 'required',
            'comissao' => 'required|numeric',
            'email' => 'required|email',
            'senha' => 'required|min:8|max:32|confirmed', 
        ], [
            'identificador.required' => 'Identificador do emitente não encontrado, refaça o cadastro do emitente.',

            'nome.required' => 'O nome do funcionário é obrigatório.',

            'cpf.digits' => 'O CPF deve conter exatamente 11 dígitos.',
            'cpf.numeric' => 'O CPF deve conter apenas números.',
            'cpf.required' => 'O CPF é obrigatório',

            'data_nascimento.required' => 'A data de nascimento é obrigatória.',

            'cep.required' => 'O CEP é obrigatório.',
            'cep.numeric' => 'O CEP deve conter apenas números.',
            'cep.digits' => 'O CEP precisa conter 8 dígitos.',

            'uf.required' => 'O estado (UF) é obrigatório.',
            'municipio.required' => 'O município é obrigatório.',

            'comissao.required' => 'A comissão é obrigatória.',
            'comissao.numeric' => 'A comissão deve conter apenas números.',

            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Insira um e-mail válido.',
            'senha.required' => 'A senha é obigatória.',
            'senha.confirmed' => 'As senhas não coincidem.',
            'senha.min' => 'A senha deve ter pelo menos :min caracteres',
            'senha.max' => 'A senha deve ter no máximo :max caracteres',

            
        ]);


        if ($request->cep && !$request->uf) {
            return redirect()
                ->back()
                ->withInput()
                ->with('cepError', 'CEP inválido.');
        }

        $cpf = $request->cpf;
        $nome = $request->nome;

        if (!validarCPF($cpf)) {
            return redirect()->back()->withInput()->with('cpfError', 'CPF precisa ser válido.');
        }

     
        $existeEmail = Funcionario::where('email', $request->email)
        ->first();

        if($existeEmail) {
            return redirect()->back()->withInput()->with('emailError', 'E-mail já cadastrado.');
        }


 
        $existenteCpf = Funcionario::where('cpf', $cpf)
        ->where('identificador', $request->identificador)->first();
        if ($existenteCpf) {
            return redirect()->back()->withInput()->with('cpfError', 'CPF já cadastrado para funcionário.');
        }


        $existeNome = Funcionario::where('nome', $nome)
        ->where('identificador', $request->identificador)->first();



        if ($existeNome) {
            return redirect()->back()->withInput()->with('nomeError', 'Já existe um funcionário com esse nome.');
        }

        $dataHoje = Carbon::now()->toDateString();
        $dataNascm = $request->input('data_nascimento');

        if ($dataNascm > $dataHoje) {
            return redirect()
            ->back()
            ->withInput()
            ->with('dataError', 'A Data de nascimento não pode ser maior que a data atual');
        }

        $usuarioAdmin = Funcionario::where('identificador', $request->identificador)->first();

        if ($usuarioAdmin) {
            return redirect()
            ->back()
            ->withInput()
            ->with('usuarioError', 'Já cadastrado um usuário admin para esse emitente.');
        }

        $funcionario = new Funcionario();
        $funcionario->nome = $request->nome;

        $funcionario->cpf = $request->cpf;

        $funcionario->email = $request->email;

        $funcionario->data_nascimento = $request->data_nascimento;

        $funcionario->senha = bcrypt($request->senha);  

        $funcionario->perc_comissao = $request->comissao;

        $funcionario->cep = $request->cep;

        $funcionario->uf = $request->uf;

        $funcionario->municipio = $request->municipio;

        $funcionario->adm = 'SIM';

        $funcionario->identificador = $request->identificador;
        
        $funcionario->save();

        return redirect()->route('login');

    }

    public function login()
    {
        return view('emitente.login');
    }

    public function loginSubmit(Request $request)
    {
        $email = $request->input('login');
        $senha = $request->input('senha');

        $request->validate([
            'login' => 'required',
            'senha' => 'required',
            
        ], [
            'login.required' => 'O login é obrigatório.',
            'senha.required' => 'A senha é obrugatória.',
            
            
        ]);

        $usuario = Funcionario::where('email', $email)->first();

        if(!$usuario) {
            return redirect()
                ->back()
                ->withInput()
                ->with('loginError', 'Usuário incorreto.');
        }

        if(!password_verify($senha, $usuario->senha)){
            return redirect()
                   ->back()
                   ->withInput()
                   ->with('senhaError', 'Senha incorreta.');
        }

            session([
                'user' => [
                    'id' => $usuario->id,
                    'username' => $usuario->nome,
                    'email' => $usuario->email,
                    'identificador' => $usuario->identificador,
                    'tipo' => 'admin'
                ]
            ]);


        return redirect()->to('/admin');

    }

    //USER
    public function loginUser()
    {
        return view('usuario.login-usuario');
    }


    //user cadastrar
    public function cadastrarUser(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'nome' => 'required',
            'email' => 'required|email',
            'senha' => 'required|min:8|max:32|confirmed',
        ], [
            'nome.required' => 'O nome do funcionário é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Insira um e-mail válido.',
            'senha.required' => 'A senha é obrigatória.',
            'senha.confirmed' => 'As senhas não coincidem.',
            'senha.min' => 'A senha deve ter pelo menos :min caracteres.',
            'senha.max' => 'A senha deve ter no máximo :max caracteres.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('cadastro_erro', true); 
        }


        if (Usuario::where('email', $request->email)->exists()) {
            return redirect()->back()
                ->withInput()
                ->with('cadastro_erro', true)
                ->with('emailError', 'E-mail já cadastrado.');
        }

        $usuario = new Usuario();
        $usuario->nome = $request->nome;
        $usuario->email = $request->email;
        $usuario->senha = bcrypt($request->senha);
        $usuario->save();

        return redirect()->route('login-user')
            ->with('success', 'Conta criada com sucesso! Faça login para acessar o sistema');
    }

    public function logarUser(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email-login' => 'required',
        'senha-login' => 'required',
    ], [
        'email-login.required' => 'O email é obrigatório.',
        'senha-login.required' => 'A senha é obrigatória.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withInput()
            ->withErrors($validator)
            ->with('login_error', true);
    }

    $email = $request->input('email-login');
    $senha = $request->input('senha-login');

    $usuario = Usuario::where('email', $email)->first();

    if (!$usuario) {
        return redirect()->back()
            ->withInput()
            ->with('login_error', true)
            ->with('emailErrorLogin', 'E-mail não cadastrado.');
    }

    if (!password_verify($senha, $usuario->senha)) {
        return redirect()->back()
            ->withInput()
            ->with('senhaErrorLogin', 'Senha incorreta.');
    }

    session([
        'user' => [
            'id' => $usuario->id,
            'username' => $usuario->nome,
            'email' => $usuario->email,
            'tipo' => 'cliente'
        ]
    ]);

    return redirect()->route('main');
}



    public function logout()
{
    session(['last_login_type' => 'funcionario']);
    session()->forget('user');

    return redirect()->to('/login');
}

    public function logoutCliente()
{
    session(['last_login_type' => 'cliente']);
    session()->forget('user');

    return redirect()->to('/login-user');
}
}