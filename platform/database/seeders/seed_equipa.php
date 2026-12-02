<?php
use App\Models\Membro;

Membro::create([
    'nome'           => 'Engº MSc Puto Luís',
    'slug'           => 'puto-luis',
    'foto'           => 'fundador-puto-luis.jpeg',
    'cargo'          => 'Co-Fundador',
    'especializacao' => 'Doutorando em Geoinformática e Cartografia · Mestre em Engenharia de Minas',
    'especializacao_en' => 'PhD candidate in Geoinformatics and Cartography · MSc in Mining Engineering',
    'especializacao_fr' => 'Doctorant en géoinformatique et cartographie · Master en ingénierie minière',
    'bio'            => 'Doutorando em Geoinformática e Cartografia. Mestre em Engenharia de Minas pela Universidade de Pesquisas e Tecnologia de Moscovo (MISIS). Experiência em operações de mineração em grandes grupos internacionais, incluindo PHOSAGRO, KNAUF, ELEMET e METALINVEST. Especialista em planeamento mineiro e optimização de processos de lavra.',
    'bio_en'         => 'PhD candidate in Geoinformatics and Cartography. Master in Mining Engineering from the Moscow University of Science and Technology (MISIS). Experience in mining operations at major international groups including PHOSAGRO, KNAUF, ELEMET and METALINVEST. Specialist in mine planning and mining process optimisation.',
    'bio_fr'         => 'Doctorant en géoinformatique et cartographie. Titulaire d’un master en ingénierie minière de l’Université des Sciences et Technologies de Moscou (MISIS). Expérience dans les opérations minières au sein de grands groupes internationaux, dont PHOSAGRO, KNAUF, ELEMET et METALINVEST. Spécialiste en planification minière et optimisation des processus d’extraction.',
    'tags'           => ['Geoinformática e Cartografia', 'Engenharia de Minas', 'Planeamento Mineiro', 'Modelagem Geoespacial de Jazigos', 'SIG Aplicados à Mineração'],
    'cor'            => '#c9922a',
    'ordem'          => 1,
    'ativo'          => true,
]);

Membro::create([
    'nome'           => 'Engª Fernanda Gonçalves',
    'slug'           => 'fernanda-goncalves',
    'foto'           => 'fundadora-fernanda-goncalves.png',
    'cargo'          => 'Co-Fundadora',
    'especializacao' => 'Informática & Geologia',
    'bio'            => 'Especialista em integração de tecnologias digitais com geociências. Responsável pela plataforma digital da AMIS, sistemas de gestão de projectos e desenvolvimento de soluções de software para análise e modelagem geológica.',
    'tags'           => ['Tecnologia', 'Geologia', 'Transformação Digital', 'Gestão de Operações'],
    'cor'            => '#0d8a7d',
    'ordem'          => 2,
    'ativo'          => true,
]);

echo "Equipa criada com sucesso!\n";
