<?php

/*
 * ⭐ COPA AMÉRICA 1917: organizador, campeón, tabla y planteles (✔ Nico, 2026-12-09: se guardan el
 * plantel de Argentina y el del campeón de cada torneo de más de un partido). Los partidos de Argentina
 * ya están (partidos-1917.php y detalle-1917.php).
 *
 * Fuente: «South American Championship 1917» de Martín Tabeira en RSSSF (copia rsssf/17safull.html).
 * Tabla con el renglón literal al lado. Plantel de Argentina enlazado a las fichas que ya están (✔ Nico,
 * 2026-12-29: «son los mismos»; los nombres largos de RSSSF son los de Partidos de la Roja que ya quedaron
 * como alias). Cuatro convocados no jugaron la Copa (Eduardo Blanco, Edwin Clarcke, Marcos Crocce y Jaime
 * Chavín): todos tienen ficha por otros partidos (Croce, de 1916; los otros tres debutan en 1918). El de Uruguay va por nombre y con el club como texto. Nombres
 * «Nombre APELLIDO» pasados a mayúscula inicial.
 */

return [

    'fuentes' => [
        'rsssf-17safull' => [
            'title' => 'RSSSF — South American Championship 1917',
            'url' => 'https://www.rsssf.org/tables/17safull.html',
            'author' => 'Martín Tabeira',
            'attribution' => 'Martín Tabeira (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Martín Tabeira and RSSSF 2000/07. You are free to copy this document in whole or part provided that proper acknowledgement is given to the authors. All rights reserved.',
            'license_checked_on' => '2026-12-29',
            'snapshot' => 'rsssf/17safull.html',
            'sha256' => '7d3418e0dd33ee95779c15d7bbee3becc5e3d7ace2e0467b84b6fd7bbe528e91',
            'charset' => 'ISO-8859-1',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; última actualización según la página: 10 Aug 2007.',
            'nota' => null,
        ],
    ],

    'torneo' => [
        'edicion' => 'copa-america-1917',
        'fuente' => 'rsssf-17safull',
        'organizadores' => ['UY'], // «Uruguay, September 30-October 14. All games played in Montevideo.»
        'campeon' => 'uruguay',
        'puntos_por_victoria' => 2,
        // El renglón de la fuente: «1. URU  3  6  3 0 0  9-0» (PJ, Pts, G, E, P, GF-GC).
        'tabla' => [
            ['pos' => 1, 'equipo' => 'uruguay', 'pj' => 3, 'g' => 3, 'e' => 0, 'p' => 0, 'gf' => 9, 'gc' => 0, 'pts' => 6], // «1. URU          3  6  3 0 0     9-0»
            ['pos' => 2, 'equipo' => 'argentina', 'pj' => 3, 'g' => 2, 'e' => 0, 'p' => 1, 'gf' => 5, 'gc' => 3, 'pts' => 4], // «2. ARG          3  4  2 0 1     5-3»
            ['pos' => 3, 'equipo' => 'brasil', 'pj' => 3, 'g' => 1, 'e' => 0, 'p' => 2, 'gf' => 7, 'gc' => 8, 'pts' => 2], // «3. BRA          3  2  1 0 2     7-8»
            ['pos' => 4, 'equipo' => 'chile', 'pj' => 3, 'g' => 0, 'e' => 0, 'p' => 3, 'gf' => 0, 'gc' => 10, 'pts' => 0], // «4. CHI          3  0  0 0 3     0-10»
        ],
        // Club como lo escribe la fuente => club que ya está.
        'clubes' => [
            'Rosario Central' => 'rosario-central',
            'Boca Juniors' => 'boca-juniors',
            'Porteño' => 'porteno',
            'Racing Club' => 'racing-club',
            'Huracán (Buenos Aires)' => 'huracan',
            'Ferro Carril Oeste' => 'ferro-carril-oeste',
            'Independiente' => 'independiente',
            'River Plate' => 'river-plate',
            'Estudiantes (Buenos Aires)' => 'estudiantes-ba',
            'Tigre' => 'tigre',
            'Estudiantil Porteño' => 'estudiantil-porteno',
        ],
        'planteles' => [
            // [nombre como lo escribe la fuente, club como lo escribe la fuente, ficha (null: nunca jugó)]
            // Eduardo Blanco, Clarcke y Chavín debutan en 1918: este mapa se carga después de detalle-1918.
            // «Marcos Crocce» es Marcos Croce, que jugó el 12/07/1916 y el 24/08/1919 (✔ Nico, 2026-12-29).
            'argentina' => [
                ['Antonio Blanco', 'Rosario Central', 'antonio-blanco'],
                ['Eduardo Blanco', 'Rosario Central', 'eduardo-blanco'],
                ['Calomino - Bleo Pedro Fournol', 'Boca Juniors', 'pedro-calomino'],
                ['Edwin Clarcke', 'Porteño', 'edwin-clarcke'],
                ['Marcos Crocce', 'Racing Club', 'marcos-croce'],
                ['Jaime Chavín', 'Huracán (Buenos Aires)', 'jaime-chavin'],
                ['A. Elordi', 'Ferro Carril Oeste', 'alejandro-elordi'],
                ['Antonio Ferro', 'Independiente', 'antonio-ferro'],
                ['Pascual Garré', 'Independiente', 'pascual-garre'],
                ['Ennis Hayes', 'Rosario Central', 'ennis-hayes'],
                ['Carlos Isola', 'River Plate', 'carlos-isola'],
                ['Juan Madero', 'Estudiantes (Buenos Aires)', 'juan-madero'],
                ['Alfredo Martín', 'Tigre', 'alfredo-martin'],
                ['Pedro Martínez', 'Huracán (Buenos Aires)', 'pedro-martinez'],
                ['Ernesto Mattozzi', 'Estudiantil Porteño', 'ernesto-matozzi'],
                ['Alberto Bernardino Ohaco', 'Racing Club', 'alberto-ohaco'],
                ['Francisco Olazar', 'Racing Club', 'francisco-olazar'],
                ['Ricardo Pepe', 'Racing Club', 'ricardo-pepe'],
                ['Juan Nelusco Perinetti', 'Racing Club', 'juan-perinetti'],
                ['Armando Reyes', 'Racing Club', 'armando-reyes'],
                ['Nicolás Vivaldo', 'Racing Club', 'nicolas-vivaldo'],
            ],
            // Campeón: [nombre, club], sin ficha. DT según la fuente: Ramón Platero (no se carga).
            'uruguay' => [
                ['Alfredo Balmelli', 'Central'],
                ['N. Bartolazzo', 'River Plate FC'],
                ['José Benincasa', 'Peñarol'],
                ['Miguel Benincasa', 'River Plate FC'],
                ['Sadí Couture', 'Dublin'],
                ['Alfredo Foglino', 'Nacional'],
                ['Raúl Garrido', 'Universal'],
                ['Isabelino Gradín', 'Peñarol'],
                ['Rodolfo Marán', 'Nacional'],
                ['Antonio Marques Castro', 'Peñarol'],
                ['Carlos Mongelar', 'Universal'],
                ['Nelson Montes', 'Wanderers'],
                ['Jorge Germán Pacheco', 'Peñarol'],
                ['José Pérez', 'Peñarol'],
                ['José Piendibene', 'Peñarol'],
                ['Abdón Porte', 'Nacional'],
                ['Gregorio Rodríguez', 'Universal'],
                ['Angel Romano', 'Nacional'],
                ['Cayetano Saporiti', 'Wanderers'],
                ['Carlos Scarone', 'Nacional'],
                ['Héctor Pedro Scarone', 'Nacional'],
                ['Pascual Somma', 'Nacional'],
                ['José Tognola', 'Reformers'],
                ['Antonio Urdináran', 'Nacional'],
                ['José Vanzzino', 'Nacional'],
                ['Manuel Varela', 'Peñarol'],
                ['Juan José Villar', 'Wanderers'],
                ['Armando Zibechi', 'Wanderers'],
            ],
        ],
    ],
];
