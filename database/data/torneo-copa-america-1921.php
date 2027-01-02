<?php

/*
 * ⭐ COPA AMÉRICA 1921: organizador, campeón, tabla y plantel (✔ Nico, 2026-12-09: el plantel de
 * Argentina y el del campeón de cada torneo de más de un partido; acá el campeón es Argentina). Los
 * partidos de Argentina ya están (partidos-1921.php y detalle-1921.php).
 *
 * Fuente: «Southamerican Championship 1921» de Martín Tabeira en RSSSF (copia rsssf/21safull.html, la
 * misma que cita detalle-1921). «Chile withdrew.» Los 14 que jugaron van enlazados a sus fichas («Miguel
 * DELLAVALLE» es Manuel Dellavalle; «CALOMINO - Bleo Pedro Fournol», como en 1917, 1919 y 1920). Alfredo
 * Elli y Ernesto Kiessel no jugaron la Copa, pero tienen ficha (Elli, del no oficial con la Liga Cordobesa
 * de 1920; Kiessel, de 1920).
 * La AUF lista a los dos entre los suplentes del 30/10. Nombres «APELLIDO» pasados a mayúscula inicial;
 * el club, como RSSSF (Saruppo en Newell's; la guía, en Sportivo Barracas).
 */

return [

    'fuentes' => [
        'rsssf-21safull' => [
            'title' => 'RSSSF — Southamerican Championship 1921',
            'url' => 'https://www.rsssf.org/tables/21safull.html',
            'author' => 'Martín Tabeira',
            'attribution' => 'Martín Tabeira (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Martín Tabeira and RSSSF 2000/16. You are free to copy this document in whole or part provided that proper acknowledgement is given to the authors. All rights reserved.',
            'license_checked_on' => '2027-01-02',
            'snapshot' => 'rsssf/21safull.html',
            'sha256' => '05a4f6919a5052681f08542ce3d98b7e8e2f6459e0376859f1cd18f15c1aead8',
            'charset' => 'ISO-8859-1',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; última actualización según la página: 11 Feb 2016.',
            'nota' => null,
        ],
    ],

    'torneo' => [
        'edicion' => 'copa-america-1921',
        'fuente' => 'rsssf-21safull',
        'organizadores' => ['AR'], // «Argentina, October 2-30. All games played in Buenos Aires. Chile withdrew.»
        'campeon' => 'argentina', // primero en la tabla, sin desempate
        'puntos_por_victoria' => 2,
        'tabla' => [
            ['pos' => 1, 'equipo' => 'argentina', 'pj' => 3, 'g' => 3, 'e' => 0, 'p' => 0, 'gf' => 5, 'gc' => 0, 'pts' => 6], // «1. ARG          3  6  3 0 0     5-0»
            ['pos' => 2, 'equipo' => 'brasil', 'pj' => 3, 'g' => 1, 'e' => 0, 'p' => 2, 'gf' => 4, 'gc' => 3, 'pts' => 2], // «2. BRA          3  2  1 0 2     4-3»
            ['pos' => 3, 'equipo' => 'uruguay', 'pj' => 3, 'g' => 1, 'e' => 0, 'p' => 2, 'gf' => 3, 'gc' => 4, 'pts' => 2], // «3. URU          3  2  1 0 2     3-4»
            ['pos' => 4, 'equipo' => 'paraguay', 'pj' => 3, 'g' => 1, 'e' => 0, 'p' => 2, 'gf' => 2, 'gc' => 7, 'pts' => 2], // «4. PAR          3  2  1 0 2     2-7»
        ],
        // Club como lo escribe la fuente => club que ya está.
        'clubes' => [
            'Belgrano Rosario' => 'belgrano-de-rosario',
            'Boca Juniors' => 'boca-juniors',
            "Newell's Old Boys" => 'newells-old-boys',
            'Huracán (Buenos Aires)' => 'huracan',
            'Huracan' => 'huracan',
            'Belgrano (Córdoba)' => 'belgrano-cordoba', // ✔ Nico, 2027-01-02: «Belgrano es»
            'Estudiantes (La Plata)' => 'estudiantes-lp',
            'Gimnasia y Esgrima (Mendoza)' => 'gimnasia-y-esgrima-mendoza',
            'Porteño' => 'porteno',
            'Nueva Chicago' => 'nueva-chicago',
            'Central Córdoba (Rosario)' => 'central-cordoba-rosario',
        ],
        'planteles' => [
            // [nombre como lo escribe la fuente, club como lo escribe la fuente, ficha]
            'argentina' => [
                ['Florindo Bearzotti', 'Belgrano Rosario', 'florindo-bearzotti'],
                ['Calomino - Bleo Pedro Fournol', 'Boca Juniors', 'pedro-calomino'],
                ['Adolfo Celli', "Newell's Old Boys", 'adolfo-celli'],
                ['Jaime Chavín', 'Huracán (Buenos Aires)', 'jaime-chavin'],
                ['Miguel Dellavalle', 'Belgrano (Córdoba)', 'manuel-dellavalle'],
                ['Raúl Echeverría', 'Estudiantes (La Plata)', 'raul-echeverria'],
                ['Alfredo Elli', 'Boca Juniors', 'alfredo-elli'], // no jugó la Copa
                ['Vicente González', 'Gimnasia y Esgrima (Mendoza)', 'vicente-gonzalez'],
                ['Julio Libonatti', "Newell's Old Boys", 'julio-libonatti'],
                ['José Alfredo López', 'Boca Juniors', 'jose-alfredo-lopez'],
                ['Ernesto Kiessel', 'Huracan', 'ernesto-kiessel'], // no jugó la Copa
                ['Juan Salvador Presta', 'Porteño', 'juan-salvador-presta'],
                ['Blas Saruppo', "Newell's Old Boys", 'blas-saruppo'],
                ['Emilio Solari', 'Nueva Chicago', 'emilio-solari'],
                ['Gabino Sosa', 'Central Córdoba (Rosario)', 'gabino-sosa'],
                ['Américo Miguel Tesoriere', 'Boca Juniors', 'americo-tesoriere'],
            ],
        ],
    ],
];
