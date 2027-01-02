<?php

/*
 * ⭐ COPA AMÉRICA 1919: organizador, campeón, tabla y planteles (✔ Nico, 2026-12-09: el plantel de
 * Argentina y el del campeón de cada torneo de más de un partido). Los partidos de Argentina ya están
 * (partidos-1919.php y detalle-1919.php).
 *
 * Fuente: «Southamerican Championship 1919» de Martín Tabeira en RSSSF (copia rsssf/19safull.html).
 * Brasil y Uruguay terminaron igualados en 5 puntos («NOTE: Playoff needed between BRA and URU to decide
 * the champion.») y Brasil ganó el desempate 1-0 (29/05, después de cuatro alargues): la tabla es la de
 * la fuente, sin la final. Plantel de Argentina enlazado a las fichas (✔ Nico, 2026-12-29: los mismos;
 * «Emilio Sande» es Ernesto Sande). Sin ficha: A. Barcos (no jugó). Miguel Faivre
 * tampoco jugó la Copa, pero tiene ficha desde el no oficial con la Liga Cordobesa de 1920 (✔ Nico, 2027-01-02: es el mismo)
 * y Juan Germán Cilley (no jugó; no es Luis Cilley, ✔ Nico 2027-01-02). El de Brasil, por nombre y con el
 * club como texto. Nombres «APELLIDO» pasados a mayúscula inicial.
 */

return [

    'fuentes' => [
        'rsssf-19safull' => [
            'title' => 'RSSSF — Southamerican Championship 1919',
            'url' => 'https://www.rsssf.org/tables/19safull.html',
            'author' => 'Martín Tabeira',
            'attribution' => 'Martín Tabeira (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Martín Tabeira and RSSSF 2000/13. You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-12-29',
            'snapshot' => 'rsssf/19safull.html',
            'sha256' => '7908ea1f44388b42512db56c5fb0160711672ad72ce29fae137ab48368e6f6ce',
            'charset' => 'ISO-8859-1',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; última actualización según la página: 4 Jan 2013.',
            'nota' => null,
        ],
    ],

    'torneo' => [
        'edicion' => 'copa-america-1919',
        'fuente' => 'rsssf-19safull',
        'organizadores' => ['BR'], // «Brazil, 11-29 May. All games played in Río de Janeiro.»
        'campeon' => 'brasil', // ganó el desempate con Uruguay: «BRA - URU 1:0»
        'puntos_por_victoria' => 2,
        // El renglón de la fuente: «1. BRA  3  5  2 1 0  11-3» (PJ, Pts, G, E, P, GF-GC).
        'tabla' => [
            ['pos' => 1, 'equipo' => 'brasil', 'pj' => 3, 'g' => 2, 'e' => 1, 'p' => 0, 'gf' => 11, 'gc' => 3, 'pts' => 5], // «1. BRA          3  5  2 1 0    11-3»
            ['pos' => 2, 'equipo' => 'uruguay', 'pj' => 3, 'g' => 2, 'e' => 1, 'p' => 0, 'gf' => 7, 'gc' => 4, 'pts' => 5], // «2. URU          3  5  2 1 0     7-4»
            ['pos' => 3, 'equipo' => 'argentina', 'pj' => 3, 'g' => 1, 'e' => 0, 'p' => 2, 'gf' => 7, 'gc' => 7, 'pts' => 2], // «3. ARG          3  2  1 0 2     7-7»
            ['pos' => 4, 'equipo' => 'chile', 'pj' => 3, 'g' => 0, 'e' => 0, 'p' => 3, 'gf' => 1, 'gc' => 12, 'pts' => 0], // «4. CHI          3  0  0 0 3     1-12»
        ],
        // Club como lo escribe la fuente => club que ya está.
        'clubes' => [
            'Estudiantes (La Plata)' => 'estudiantes-lp',
            'Boca Juniors' => 'boca-juniors',
            'Racing Club' => 'racing-club',
            'San Isidro' => 'san-isidro',
            'Porteño' => 'porteno',
            'Gimnasia y Esgrima (Rosario)' => 'gimnasia-y-esgrima-r',
            'Gimnasia y Esgrima (La Plata)' => 'gimnasia-y-esgrima-lp',
            'River Plate' => 'river-plate',
            'Huracán (Buenos Aires)' => 'huracan',
            'Estudiantil Porteño' => 'estudiantil-porteno',
            'Eureka' => 'eureka',
        ],
        'planteles' => [
            // [nombre como lo escribe la fuente, club como lo escribe la fuente, ficha (null: no jugó)]
            'argentina' => [
                ['A. Barcos', 'Estudiantes (La Plata)', null],
                ['Enrique Brichetto', 'Boca Juniors', 'enrique-brichetto'],
                ['Calomino - Bleo Pedro Fournol', 'Boca Juniors', 'pedro-calomino'],
                ['Roberto Castagnola', 'Racing Club', 'roberto-castagnola'],
                ['Juan Germán Cilley', 'San Isidro', null],
                ['Edwin Clarcke', 'Porteño', 'edwin-clarcke'],
                ['Antonio Roque Cortella', 'Boca Juniors', 'antonio-cortella'],
                ['Miguel Faivre', 'Gimnasia y Esgrima (Rosario)', 'miguel-faivre'], // no jugó la Copa
                ['Roberto Felices', 'Gimnasia y Esgrima (La Plata)', 'roberto-felices'],
                ['Carlos Isola', 'River Plate', 'carlos-isola'],
                ['Carlos Izaguirre', 'Porteño', 'carlos-izaguirre'],
                ['José Laiolo', 'River Plate', 'jose-laiolo'],
                ['Alfredo Martín', 'Boca Juniors', 'alfredo-martin'],
                ['Pedro Martínez', 'Huracán (Buenos Aires)', 'pedro-martinez'],
                ['Ernesto Mattozzi', 'Estudiantil Porteño', 'ernesto-matozzi'],
                ['Juan Nelusco Perinetti', 'Racing Club', 'juan-perinetti'],
                ['Armando Reyes', 'Racing Club', 'armando-reyes'],
                ['Nicolás Rofrano', 'River Plate', 'nicolas-rofrano'],
                ['Emilio Sande', 'Porteño', 'ernesto-sande'],
                ['Ernesto Scoffano', 'Eureka', 'ernesto-scoffano'],
                ['Eduardo Uslenghi', 'Porteño', 'eduardo-uslenghi'],
            ],
            // Campeón: [nombre, club], sin ficha. DT según la fuente: Haroldo Domingues (no se carga).
            'brasil' => [
                ['Amilcar Barbuy', 'Corinthians'],
                ['Arlindo Corrêia Pacheco', 'América'],
                ['Arnaldo Patusca Silveira', 'Santos'],
                ['Bianco Spartaco Gambini', 'Palestra Itália'],
                ['Oscar Cyrillo Carregal', 'Flamengo'],
                ['Dyonísio Álvaro dos Santos', 'Ypiranga'],
                ['Agostinho Fortes Filho', 'Fluminense'],
                ['Arthur Friedenreich', 'Paulistano'],
                ['Galo - Armando de Almeida', 'Flamengo'],
                ['Haroldo Pereira Domingues', 'Santos'],
                ['Héitor Marcelino Domingos', 'Palestra Itália'],
                ['Laís - A.A. de Morães e Castro', 'Fluminense'],
                ['Marcos Carneiro de Mendonça', 'Fluminense'],
                ['Álvaro Martins', 'São Cristóvão'],
                ['Luiz Maia de B. Menezes', 'Botafogo (RJ)'],
                ['Adolpho Millon Júnior', 'Santos'],
                ['Neco - Manoel Nunes', 'Corinthians'],
                ['Luiz Bento Palamone', 'Mackenzie'],
                ['Antônio Picagli', 'Palestra Itália'],
                ['Píndaro de Carvalho Rodrigues', 'Flamengo'],
                ['Sérgio Pereira (I)', 'Paulistano'],
            ],
        ],
    ],
];
