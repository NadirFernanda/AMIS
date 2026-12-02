<?php

namespace Database\Seeders;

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
                'especializacao' => 'Doutorando em Geoinformática e Cartografia · Mestre em Engenharia de Minas',
                'especializacao_en' => 'PhD candidate in Geoinformatics and Cartography · MSc in Mining Engineering',
                'especializacao_fr' => 'Doctorant en géoinformatique et cartographie · Master en ingénierie minière',
                'bio' => 'Doutorando em Geoinformática e Cartografia. Mestre em Engenharia de Minas pela Universidade de Pesquisas e Tecnologia de Moscovo (MISIS). Experiência em operações de mineração em grandes grupos internacionais, incluindo PHOSAGRO, KNAUF, ELEMET e METALINVEST. Especialista em planeamento mineiro e optimização de processos de lavra.',
                'bio_en' => 'PhD candidate in Geoinformatics and Cartography. Master in Mining Engineering from the Moscow University of Science and Technology (MISIS). Experience in mining operations at major international groups including PHOSAGRO, KNAUF, ELEMET and METALINVEST. Specialist in mine planning and mining process optimisation.',
                'bio_fr' => 'Doctorant en géoinformatique et cartographie. Titulaire d’un master en ingénierie minière de l’Université des Sciences et Technologies de Moscou (MISIS). Expérience dans les opérations minières au sein de grands groupes internationaux, dont PHOSAGRO, KNAUF, ELEMET et METALINVEST. Spécialiste en planification minière et optimisation des processus d’extraction.',
                'tags' => ['Geoinformática e Cartografia', 'Engenharia de Minas', 'Planeamento Mineiro', 'Modelagem Geoespacial de Jazigos', 'SIG Aplicados à Mineração'],
                'cor' => '#c9922a',
                'ordem' => 1,
                'ativo' => true,
            ],
            [
                'slug' => 'fernanda-goncalves',
                'nome' => 'Engª Fernanda Gonçalves',
                'foto' => 'fundadora-fernanda-goncalves.png',
                'cargo' => 'Co-Fundadora · Docente Universitária',
                'cargo_en' => 'Co-Founder · University Lecturer',
                'cargo_fr' => 'Co-Fondatrice · Enseignante universitaire',
                'especializacao' => 'Informática & Geologia',
                'bio' => 'Docente universitária e especialista em integração de tecnologias digitais com geociências. Responsável pela plataforma digital da AMIS, sistemas de gestão de projectos e desenvolvimento de soluções de software para análise e modelagem geológica.',
                'bio_en' => 'University lecturer and specialist in integrating digital technologies with geosciences. Responsible for the AMIS digital platform, project management systems and development of software solutions for geological analysis and modelling.',
                'bio_fr' => 'Enseignante universitaire et spécialiste en intégration des technologies numériques avec les géosciences. Responsable de la plateforme numérique AMIS, des systèmes de gestion de projets et du développement de solutions logicielles pour l’analyse et la modélisation géologique.',
                'tags' => ['Tecnologia', 'Geologia', 'Transformação Digital', 'Gestão de Operações'],
                'cor' => '#0d8a7d',
                'ordem' => 2,
                'ativo' => true,
            ],
        ] as $founder) {
            $slug = $founder['slug'];
            unset($founder['slug']);
            $membro = Membro::firstOrCreate(['slug' => $slug], $founder);

            if ($slug === 'puto-luis') {
                $membro->update([
                    'especializacao' => $founder['especializacao'],
                    'especializacao_en' => $founder['especializacao_en'],
                    'especializacao_fr' => $founder['especializacao_fr'],
                    'bio' => $founder['bio'],
                    'bio_en' => $founder['bio_en'],
                    'bio_fr' => $founder['bio_fr'],
                    'tags' => $founder['tags'],
                ]);
            } elseif ($slug === 'fernanda-goncalves') {
                $membro->update([
                    'cargo' => $founder['cargo'],
                    'cargo_en' => $founder['cargo_en'],
                    'cargo_fr' => $founder['cargo_fr'],
                    'bio' => $founder['bio'],
                    'bio_en' => $founder['bio_en'],
                    'bio_fr' => $founder['bio_fr'],
                ]);
            }
        }

    }
}
