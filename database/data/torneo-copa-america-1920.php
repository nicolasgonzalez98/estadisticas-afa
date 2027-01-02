<?php

/*
 * ⭐ COPA AMÉRICA 1920: organizador, campeón, tabla y planteles (✔ Nico, 2026-12-09: el plantel de
 * Argentina y el del campeón de cada torneo de más de un partido). Los partidos de Argentina ya están
 * (partidos-1920.php y detalle-1920.php).
 *
 * Fuente: «Southamerican Championship 1920» de Martín Tabeira en RSSSF (copia rsssf/20safull.html, la
 * misma que cita detalle-1920). Los 14 de Argentina jugaron todos: van enlazados a sus fichas («Miguel
 * DELLAVALLE» es el Manuel Dellavalle de la guía, ✔ Nico 2027-01-02; «CALOMINO - Bleo Pedro Fournol»,
 * como en 1917 y 1919). El de Uruguay, por nombre y con el club como texto. Nombres «APELLIDO» pasados a
 * mayúscula inicial.
 */

return [

    'fuentes' => [
        'rsssf-20safull' => [
            'title' => 'RSSSF — Southamerican Championship 1920',
            'url' => 'https://www.rsssf.org/tables/20safull.html',
            'author' => 'Martín Tabeira',
            'attribution' => 'Martín Tabeira (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Martín Tabeira and RSSSF 2000/19. You are free to copy this document in whole or part provided that proper acknowledgement is given to the authors. All rights reserved.',
            'license_checked_on' => '2027-01-02',
            'snapshot' => 'rsssf/20safull.html',
            'sha256' => 'e4f8e86a910acea119bfd7f331a49188776e23bd93ab87166aeb4c156192fea9',
            'charset' => 'ISO-8859-1',
            'copiada_el' => '2027-01-02',
            'copia_nota' => 'Bajada con curl; última actualización según la página: 25 Jul 2019.',
            'nota' => null,
        ],
    ],

    'torneo' => [
        'edicion' => 'copa-america-1920',
        'fuente' => 'rsssf-20safull',
        'organizadores' => ['CL'], // «Chile, September 11-October 3. All games played in Valparaíso.»
        'campeon' => 'uruguay', // primero en la tabla, sin desempate
        'puntos_por_victoria' => 2,
        // El renglón de la fuente: «1. URU  3  5  2 1 0  9-2» (PJ, Pts, G, E, P, GF-GC).
        'tabla' => [
            ['pos' => 1, 'equipo' => 'uruguay', 'pj' => 3, 'g' => 2, 'e' => 1, 'p' => 0, 'gf' => 9, 'gc' => 2, 'pts' => 5], // «1. URU          3  5  2 1 0     9-2»
            ['pos' => 2, 'equipo' => 'argentina', 'pj' => 3, 'g' => 1, 'e' => 2, 'p' => 0, 'gf' => 4, 'gc' => 2, 'pts' => 4], // «2. ARG          3  4  1 2 0     4-2»
            ['pos' => 3, 'equipo' => 'brasil', 'pj' => 3, 'g' => 1, 'e' => 0, 'p' => 2, 'gf' => 1, 'gc' => 8, 'pts' => 2], // «3. BRA          3  2  1 0 2     1-8»
            ['pos' => 4, 'equipo' => 'chile', 'pj' => 3, 'g' => 0, 'e' => 1, 'p' => 2, 'gf' => 2, 'gc' => 4, 'pts' => 1], // «4. CHI          3  1  0 1 2     2-4»
        ],
        // Club como lo escribe la fuente => club que ya está.
        'clubes' => [
            "Newell's Old Boys" => 'newells-old-boys',
            'Belgrano (Rosario)' => 'belgrano-de-rosario',
            'Sportivo Palermo' => 'sportivo-palermo',
            'Boca Juniors' => 'boca-juniors',
            'Belgrano (Córdoba)' => 'instituto-cordoba', // ✔ Nico, 2027-01-02: Instituto, como la guía (nota en la ficha de Dellavalle)
            'Estudiantes (La Plata)' => 'estudiantes-lp',
            'Banfield' => 'banfield',
            'Porteño' => 'porteno',
        ],
        'planteles' => [
            // [nombre como lo escribe la fuente, club como lo escribe la fuente, ficha]
            'argentina' => [
                ['Atilio Badalini', "Newell's Old Boys", 'atilio-badalini'],
                ['Florindo Bearzotti', 'Belgrano (Rosario)', 'florindo-bearzotti'],
                ['Rodolfo Bruzzone', 'Sportivo Palermo', 'rodolfo-bruzzone'],
                ['Calomino - Bleo Pedro Fournol', 'Boca Juniors', 'pedro-calomino'],
                ['Antonio Roque Cortella', 'Boca Juniors', 'antonio-cortella'],
                ['Antonio De Miguel', "Newell's Old Boys", 'antonio-de-miguel'],
                ['Miguel Dellavalle', 'Belgrano (Córdoba)', 'manuel-dellavalle'],
                ['Raúl Echeverría', 'Estudiantes (La Plata)', 'raul-echeverria'],
                ['Angel Frumento', 'Banfield', 'angel-frumento'],
                ['Julio Libonatti', "Newell's Old Boys", 'julio-libonatti'],
                ['Fausto Lucarelli', 'Banfield', 'jose-fausto-lucarelli'],
                ['Juan Salvador Presta', 'Porteño', 'juan-salvador-presta'],
                ['Américo Miguel Tesoriere', 'Boca Juniors', 'americo-tesoriere'],
                ['Eduardo Uslenghi', 'Porteño', 'eduardo-uslenghi'],
            ],
            // Campeón: [nombre, club], sin ficha. DT según la fuente: Ernesto Fígoli (no se carga).
            'uruguay' => [
                ['Manuel Beloutas', 'Universal'],
                ['Antonio Cámpolo', 'Peñarol'],
                ['Alfredo Foglino', 'Nacional'],
                ['Juan Legnazzi', 'Peñarol'],
                ['Sebastián Marroche', 'Reformers'],
                ['José Pérez', 'Peñarol'],
                ['José Piendibene', 'Peñarol'],
                ['Andrés Ravera', 'Peñarol'],
                ['Angel Romano', 'Nacional'],
                ['Pascual Ruotta', 'Peñarol'],
                ['Carlos Scarone', 'Nacional'],
                ['Pascual Somma', 'Nacional'],
                ['Domingo Tejera', 'Wanderers'],
                ['Antonio Urdinarán', 'Nacional'],
                ['Juan José Villar', 'Universal'],
                ['Alfredo Zibechi', 'Nacional'],
                ['Armando Zibechi', 'Wanderers'],
            ],
        ],
    ],
];
