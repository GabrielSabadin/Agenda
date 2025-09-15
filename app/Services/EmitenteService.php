<?php

namespace App\Services;

use App\Models\Emitente;
use App\Models\Funcionario;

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

class EmitenteService
{
    
    public function salvarEmitente($request)
    {
        
        $cpf = $request->cpf;
        $cnpj = $request->cnpj;

      
        if (!$cpf) {
            if (!validarCNPJ($cnpj)) {
                return ['error' => 'CNPJ precisa ser válido.'];
            }
            $identificador = $cnpj;
        } else {
            if (!validarCPF($cpf)) {
                return ['error' => 'CPF precisa ser válido.'];
            }
            $identificador = $cpf;
        }

      
        $existente = Emitente::where('identificador', $identificador)->first();
        if ($existente) {
            $funcionario = Funcionario::where('identificador', $identificador)->first();
        
            if ($funcionario) {
                return ['error' => 'Emitente já cadastrado como funcionário.'];
            }
        
            return ['emitente_existente' => true, 'identificador' => $identificador];
        }

     
        $request->merge([
            'cpf' => $request->cpf ? preg_replace('/\D/', '', $request->cpf) : null,
            'cnpj' => $request->cnpj ? preg_replace('/\D/', '', $request->cnpj) : null,
        ]);

        
        $request->validate([
            'tipo' => 'required',
            'cpf' => 'nullable|digits:11|required_without:cnpj',
            'cnpj' => 'nullable|digits:14|required_without:cpf',
            'razao_social' => 'required',
            'nome_fantasia' => 'required',
            'uf' => 'required',
            'municipio' => 'required',
            'cep' => 'required|numeric|digits:8',
        ]);

  
        $emitente = new Emitente();
        $emitente->tipo = $request->tipo;
        $emitente->cpf = $cpf;
        $emitente->cnpj = $cnpj;
        $emitente->identificador = $identificador;
        $emitente->razao_social = $request->razao_social;
        $emitente->nome_fantasia = $request->nome_fantasia;
        $emitente->uf = $request->uf;
        $emitente->municipio = $request->municipio;
        $emitente->cep = $request->cep;
        $emitente->save();

        return ['success' => true, 'identificador' => $identificador];
    }
}