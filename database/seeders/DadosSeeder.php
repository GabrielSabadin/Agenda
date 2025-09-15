<?php

namespace Database\Seeders;

use App\Models\Dados;
use Illuminate\Database\Seeder;

class DadosSeeder extends Seeder
{
    public function run()
    {
        Dados::create([
            'youtube'        => 'https://youtube.com',
            'instagram'      => 'https://instagram.com',
            'facebook'       => 'https://facebook.com',
            'telefone'       => '(11) 1234-5678',
            'celular'        => '(11) 91234-5678',
            'navegacao'      => '#0e6bff',
            'text_navegacao' => '#ffffff',
            'rodape'         => '#0e6bff',
            'text_rodape'    => '#ffffff',
            'fundo'          => '#ffffff',
            'titulo'         => '#000000',
            'servico'        => '#000000',
            'fundo_servico'  => '#00aeee', 
            'id_empresa' => '0'
        ]);
    }
}