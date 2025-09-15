<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Atendentes;

class AtendenteController extends Controller
{
    public function funcionarios()
    {
        $atendentes = Atendentes::all();
        return view('funcionario.funcionarios', ['atendentes' => $atendentes]);
    }

    public function adicionarFuncionario()
    {
        return view('funcionario.adicionar-funcionario');
    }

    public function adicionarFuncionarioSubmit(Request $request)
{
    $request->validate([
        'nome' => 'required|string',
        'email' => 'required|email'
        
    ], [
        'nome.required' => 'O nome do funcionário é obrigatório.',
        'email.required' => 'O email é obrigatório.'
        
    ]);

    
    $atendente = new Atendentes();
    $atendente->nome = $request->nome;
    $atendente->email = $request->email;


    $dias = ['segunda', 'terca', 'quarta', 'quinta', 'sexta', 'sabado', 'domingo'];

    foreach ($dias as $dia) {
        $atendente->{$dia . '_ativo'} = $request->has($dia . '_ativo') ? 1 : 0;
        $atendente->{$dia . '_inicio_expediente'} = $request->input($dia . '_inicio_expediente');
        $atendente->{$dia . '_fim_expediente'} = $request->input($dia . '_fim_expediente');
        $atendente->{$dia . '_inicio_intervalo'} = $request->input($dia . '_inicio_intervalo');
        $atendente->{$dia . '_fim_intervalo'} = $request->input($dia . '_fim_intervalo');
    }

    $atendente->save();

    return redirect()->route('funcionarios')->with('success', 'Funcionário adicionado com sucesso!');
}

    

    public function editarFuncionario($id)
    {

        $atendente = Atendentes::find($id);

        return view('funcionario.editar-funcionario', compact('atendente'));
    }


    
    public function editarFuncionarioSubmit(Request $request, $id)
    {
       
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ], [
            'nome.required' => 'O nome do funcionário é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Insira um e-mail válido.',
        ]);
    
        
        
        $atendente = Atendentes::where('id', $id)
            ->first();
    
        if (!$atendente) {
            return redirect()->back()->with('erro', 'Funcionário não encontrado.');
        }
    
       
        $emailExiste = Atendentes::where('email', $request->email)
            ->where('id', '<>', $id)
            ->exists();
    
        if ($emailExiste) {
            return redirect()->back()->withInput()->with('emailError', 'E-mail já cadastrado.');
        }
    
       
        $dados = [
            'nome' => $request->nome,
            'email' => $request->email,
        ];
    
        
        $dias = ['segunda', 'terca', 'quarta', 'quinta', 'sexta', 'sabado', 'domingo'];
    
        foreach ($dias as $dia) {
            $dados["{$dia}_ativo"] = $request->has("{$dia}_ativo") ? 1 : 0;
            $dados["{$dia}_inicio_expediente"] = $request->input("{$dia}_inicio_expediente") ?? null;
            $dados["{$dia}_fim_expediente"] = $request->input("{$dia}_fim_expediente") ?? null;
            $dados["{$dia}_inicio_intervalo"] = $request->input("{$dia}_inicio_intervalo") ?? null;
            $dados["{$dia}_fim_intervalo"] = $request->input("{$dia}_fim_intervalo") ?? null;
        }
    
      
        $atendente->update($dados);
    
        return redirect()->route('funcionarios')->with('success', 'Funcionário editado com sucesso.');
    }
    


    public function deletarFuncionario($id)
    {
        $atendente = Atendentes::find($id);

        if ($atendente) {
            $atendente->delete();
            return redirect()->route('funcionarios')->with('success', 'Funcionário deletado com sucesso!');
        }
    

        return redirect()->route('funcionarios')->with('error', 'Funcionário não encontrado!');
    }
}