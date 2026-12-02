<?php

namespace Database\Seeders;

use App\Models\Estatistica;
use App\Models\Membro;
use Illuminate\Database\Seeder;

class AboutContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            [
                'slug' => 'puto-luis',
                'nome' => 'Engº MSc Puto Luís',
                'foto' => 'fundador-puto-luis.jpeg',
                'cargo' => 'Co-Fundador',
                'especializacao' => 'Engenharia de Minas',
                'bio' => 'Mestre em Engenharia de Minas pela Universidade de Pesquisas e Tecnologia de Moscovo (MISIS). Experiência em operações de mineração em grandes grupos internacionais incluindo PHOSAGRO. Especialista em planeamento mineiro e optimização de processos de lavra.',
                'tags' => ['Engenharia de Minas', 'Planeamento Mineiro', 'PHOSAGRO', 'MISIS Moscovo'],
                'cor' => '#c9922a',
                'ordem' => 1,
                'ativo' => true,
            ],
            [
                'slug' => 'fernanda-goncalves',
                'nome' => 'Engª Fernanda Gonçalves',
                'foto' => 'fundadora-fernanda-goncalves.png',
                'cargo' => 'Co-Fundadora',
                'especializacao' => 'Informática & Geologia',
                'bio' => 'Especialista em integração de tecnologias digitais com geociências. Responsável pela plataforma digital da AMIS, sistemas de gestão de projectos e desenvolvimento de soluções de software para análise e modelagem geológica.',
                'tags' => ['Tecnologia', 'Geologia', 'Transformação Digital', 'Gestão de Operações'],
                'cor' => '#0d8a7d',
                'ordem' => 2,
                'ativo' => true,
            ],
        ] as $founder) {
            $slug = $founder['slug'];
            unset($founder['slug']);
            Membro::firstOrCreate(['slug' => $slug], $founder);
        }

        foreach ([
            ['chave' => 'projetos', 'valor' => '50+', 'descricao' => 'Projectos Concluídos', 'ordem' => 1],
            ['chave' => 'cursos', 'valor' => '6', 'descricao' => 'Cursos Certificados', 'ordem' => 2],
            ['chave' => 'profissionais', 'valor' => '200+', 'descricao' => 'Profissionais Formados', 'ordem' => 3],
            ['chave' => 'paises', 'valor' => '4', 'descricao' => 'Países de Atuação', 'ordem' => 4],
        ] as $stat) {
            $key = $stat['chave'];
            if ($key === 'projetos' && Estatistica::whereIn('chave', ['projetos', 'projectos'])->exists()) {
                continue;
            }
            unset($stat['chave']);
            Estatistica::firstOrCreate(['chave' => $key], $stat);
        }
    }
}
