<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Reserva;
use App\Models\Dados;

class AdminController extends Controller
{
    public function meusDados()
    {
        $dados = Dados::where('id_empresa', '<>', '0')->first();

       
        if (!$dados) {
            $dados = Dados::where('id_empresa', '0')->first();
        }

        return view('adm.dados-empresa', ['dados' => $dados]);
    }

    public function meusDadosSubmit(Request $request)
    {
        $request->validate([
            'youtube' => 'nullable|url',
            'instagram' => 'nullable|url',
            'facebook' => 'nullable|url',
            'telefone' => 'nullable|numeric',
            'celular' => 'nullable|numeric',
            'cor_navbar' => 'required',
            'text_navbar' => 'required',
            'cor_footer' => 'required',
            'text_footer' => 'required',
            'cor_fundo' => 'required',
            'cor_titulo' => 'required',
            'cor_texto_servicos' => 'required',
            'cor_fundo_servicos' => 'required'
        ], [
            'youtube.url' => 'O campo YouTube deve conter uma URL válida.',
            'instagram.url' => 'O campo Instagram deve conter uma URL válida.',
            'facebook.url' => 'O campo Facebook deve conter uma URL válida.',
            'telefone.numeric' => 'O campo Telefone deve conter apenas números.',
            'celular.numeric' => 'O campo Celular deve conter apenas números.',
            'cor_navbar.required' => 'O campo Cor da Navbar é obrigatório.',
            'text_navbar.required' => 'O campo Texto da Navbar é obrigatório.',
            'cor_footer.required' => 'O campo Cor do Footer é obrigatório.',
            'text_footer.required' => 'O campo Texto do Footer é obrigatório.',
            'cor_fundo.required' => 'O campo Cor de Fundo é obrigatório.',
            'cor_titulo.required' => 'O campo Cor do Título é obrigatório.',
            'cor_texto_servicos.required' => 'O campo Cor do Texto dos Serviços é obrigatório.',
            'cor_fundo_servicos.required' => 'O campo Cor do Fundo dos Serviços é obrigatório.',
        ]);

        $identificador = session('user.identificador');

       
        $dados = Dados::where('id_empresa', $identificador)->first();

        if (!$dados) {
            
            $dados = new Dados();
            $dados->id_empresa = $identificador;
        }

        
        $dados->youtube = $request->youtube;
        $dados->instagram = $request->instagram;
        $dados->facebook = $request->facebook;
        $dados->telefone = $request->telefone;
        $dados->celular = $request->celular;
        $dados->navegacao = $request->cor_navbar;
        $dados->text_navegacao = $request->text_navbar;
        $dados->rodape = $request->cor_footer;
        $dados->text_rodape = $request->text_footer;
        $dados->fundo = $request->cor_fundo;
        $dados->titulo = $request->cor_titulo;
        $dados->servico = $request->cor_texto_servicos;
        $dados->fundo_servico = $request->cor_fundo_servicos; 

        $dados->save();

        return redirect()->back()->with('success', 'Visual adicionado com sucesso!');
    }

   public function resetarDados()
    {
        Dados::where('id_empresa', '<>', '0')->delete();
        
       
        return redirect()->back()->with('success', 'Configurações resetadas para o padrão com sucesso.');
    }

    public function Reservas()
    {
        $reservas = Reserva::all();
        return view('adm.reservas', ['reservas' => $reservas]);
    }


    public function reservasCancelar($reserva_id)
    {
        $reserva = Reserva::find($reserva_id);

        if ($reserva && $reserva->cancelada === 'não') {
            $reserva->cancelada = 'sim';
            $reserva->save();
        }

        return redirect()->back()->with('success', 'Reserva cancelada com sucesso!');
    }


    public function reservasFinalizar($reserva_id)
    {
        $reserva = Reserva::find($reserva_id);

        if ($reserva && $reserva->finalizada === 'não' && $reserva->cancelada === 'não') {
            $reserva->finalizada = 'sim';
            $reserva->save();
        }

        return redirect()->back()->with('success', 'Reserva finalizada com sucesso!');
    }

}