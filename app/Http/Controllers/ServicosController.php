<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servico;
use App\Models\Atendentes;
use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class ServicosController extends Controller
{
    public function servicos()
    {
        $servicos = Servico::all();
        return view('servicos.servicos', [
            'servicos' => $servicos
        ]);
    }

    public function servicosAdicionar(Request $request)
    {
        return view('servicos.cadastro-servico');
    }

    public function servicosAdicionarSubmit(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'valor' => 'required|numeric',
            'duracao' => 'required|integer|min:1'
        ], [
            'nome.required' => 'O campo nome deve ser preenchido',
            'valor.required' => 'O campo valor deve ser preenchido',
            'duracao.required' => 'O campo duração deve ser preenchido',
            'duracao.integer' => 'A duração deve ser um número inteiro em minutos',
            'duracao.min' => 'A duração mínima é de 1 minuto'
        ]);

        $servico = new Servico();
        $servico->nome = $request->nome;
        $servico->valor = $request->valor;
        $servico->duracao = $request->duracao;
        $servico->save();

        return redirect()->route('servicosAdicionar')->with('success', 'Serviço adicionado com sucesso!');
    }

    public function EditarServico($id)
    {
        $servico = Servico::where('id', $id)->first();

        return view('servicos.editar-servico', [
            'servico' => $servico
        ]);
    }

    public function EditarServicoSubmit(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:servicos,id',
            'nome' => 'required',
            'valor' => 'required|numeric',
            'duracao' => 'required|integer|min:1'
        ], [
            'nome.required' => 'O campo nome deve ser preenchido',
            'valor.required' => 'O campo valor deve ser preenchido',
            'duracao.required' => 'O campo duração deve ser preenchido',
            'duracao.integer' => 'A duração deve ser um número inteiro em minutos',
            'duracao.min' => 'A duração mínima é de 1 minuto'
        ]);

        $servico = Servico::findOrFail($request->id);

        $servico->update([
            'nome' => $request->nome,
            'valor' => $request->valor,
            'duracao' => $request->duracao
        ]);

        return redirect()->route('servicos')->with('success', 'Serviço atualizado com sucesso!');
    }

    public function DeletarServico($id)
    {
        $servico = Servico::findOrFail($id);
        $servico->delete();

        return redirect()->route('servicos')->with('success', 'Serviço deletado com sucesso.');
    }

    public function agendar($servico_id)
    {
        $servico = Servico::findOrFail($servico_id);
        $atendentes = Atendentes::all();

        return view('front.agendamento', compact('servico', 'atendentes'));
    }

    public function getHorariosDisponiveis(Request $request)
{
    $request->validate([
        'data' => 'required|date',
        'atendente_id' => 'required|exists:atendentes,id',
        'servico_id' => 'required|exists:servicos,id',
    ]);

    $atendente = Atendentes::find($request->atendente_id);
    $data = Carbon::parse($request->data);
    

    $diasSemana = [
        0 => 'domingo',
        1 => 'segunda',
        2 => 'terca',
        3 => 'quarta',
        4 => 'quinta',
        5 => 'sexta',
        6 => 'sabado',
    ];
    $diaSemana = $diasSemana[$data->dayOfWeek];

    if (!$atendente["{$diaSemana}_ativo"]) {
        return response()->json([]);
    }

    // Horários fixos 8h até 20h
    $inicioExpediente = $atendente["{$diaSemana}_inicio_expediente"] ?? '08:00:00';
    $fimExpediente = $atendente["{$diaSemana}_fim_expediente"] ?? '20:00:00';
    $inicioIntervalo = $atendente["{$diaSemana}_inicio_intervalo"];
    $fimIntervalo = $atendente["{$diaSemana}_fim_intervalo"];

    $horaAtual = Carbon::createFromFormat('H:i:s', '08:00:00');
    $horaFim = Carbon::createFromFormat('H:i:s', '20:00:00');

    $inicioExpediente = Carbon::createFromFormat('H:i:s', $inicioExpediente);
    $fimExpediente = Carbon::createFromFormat('H:i:s', $fimExpediente);
    $inicioIntervalo = $inicioIntervalo ? Carbon::createFromFormat('H:i:s', $inicioIntervalo) : null;
    $fimIntervalo = $fimIntervalo ? Carbon::createFromFormat('H:i:s', $fimIntervalo) : null;

    $horariosDisponiveis = [];

    while ($horaAtual->lt($horaFim)) {
       
        if ($horaAtual->lt($inicioExpediente) || $horaAtual->gte($fimExpediente)) {
            $horaAtual->addHour();
            continue;
        }


        if ($inicioIntervalo && $fimIntervalo && $horaAtual->gte($inicioIntervalo) && $horaAtual->lt($fimIntervalo)) {
            $horaAtual->addHour();
            continue;
        }


        $existeReserva = Reserva::where('atendente_id', $atendente->id)
            ->where('data', $data->format('Y-m-d'))
            ->where('horario', $horaAtual->format('H:i'))
            ->where('cancelada', 'não')
            ->exists();

        if (!$existeReserva) {
            $horariosDisponiveis[] = $horaAtual->format('H:i');
        }

        $horaAtual->addHour();
    }

    if (empty($horariosDisponiveis)) {
        $horariosDisponiveis[] = 'Nenhum horário disponível';
    }

    return response()->json($horariosDisponiveis);
}





    public function submitAgendamento(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'servico_id' => 'required|exists:servicos,id',
            'atendente_id' => 'required|exists:atendentes,id',
            'data' => 'required|date',
            'horario' => 'required|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->input('data');
        $horario = $request->input('horario');
        $atendente_id = $request->input('atendente_id');
        $servico_id = $request->input('servico_id');
        $usuario_id = session('user.id'); 

        $servico = Servico::find($servico_id);

        if (!$servico) {
            return redirect()->back()->with('error', 'Serviço não encontrado.');
        }

        $existe = Reserva::where('atendente_id', $atendente_id)
            ->where('data', $data)
            ->where('horario', $horario)
            ->exists();

        if ($existe) {
            return redirect()->back()->with('error', 'Esse horário já está reservado. Escolha outro.')->withInput();
        }

        Reserva::create([
            'servico_id' => $servico_id,
            'servico' => $servico->nome,
            'atendente_id' => $atendente_id,
            'usuario_id' => $usuario_id,
            'data' => $data,
            'horario' => $horario,
            'cancelada' => 'não',
            'finalizada' => 'não',
        ]);

        return redirect()->route('minhasReservas')->with('success', 'Agendamento realizado com sucesso!');
    }

    public function reservasCancelar($reserva_id)
    {
        $reserva = Reserva::find($reserva_id);

        if (!$reserva) {
            return redirect()->back()->with('error', 'Reserva não encontrada.');
        }

        $reserva->cancelada = 'sim';
        $reserva->save();

        return redirect()->back()->with('success', 'Reserva cancelada com sucesso!');

    }


}