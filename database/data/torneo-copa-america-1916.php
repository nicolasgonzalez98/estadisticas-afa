<?php

/*
 * ⭐ COPA AMÉRICA 1916: organizador, campeón, tabla y planteles (✔ Nico, 2026-12-09: «guardá el plantel
 * de los que salgan campeón de una copa… sólo torneos de más de un partido»; se guardan el de
 * Argentina y el del campeón). Los partidos de Argentina ya están (partidos-1911-1916.php y su detalle).
 *
 * Fuente: «South American Championship 1916» de Martín Tabeira en RSSSF (copia rsssf/16safull.html).
 * Tabla con el renglón literal al lado. Plantel de Argentina enlazado a las fichas que ya están (los
 * nombres que RSSSF escribe distinto, ✔ Nico 2026-12-10: la misma persona); el de Uruguay va por
 * nombre y con el club como texto. Nombres «Nombre APELLIDO» pasados a mayúscula inicial.
 */

return [

    'fuentes' => [
        'rsssf-16safull' => [
            'title' => 'RSSSF — South American Championship 1916',
            'url' => 'https://www.rsssf.org/tables/16safull.html',
            'author' => 'Martín Tabeira',
            'attribution' => 'Martín Tabeira (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Martín Tabeira and RSSSF 2000/07. You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-12-10',
            'snapshot' => 'rsssf/16safull.html',
            'sha256' => 'b7ef17ac64dd6effd4921d99bd4dd9ab4383fd0422460ef0000ec824549d7ce3',
            'charset' => 'ISO-8859-1',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; última actualización según la página: 10 Aug 2007.',
            'nota' => null,
        ],
    ],

    'torneo' => [
        'edicion' => 'copa-america-1916',
        'fuente' => 'rsssf-16safull',
        'organizadores' => ['AR'], // «Argentina, July 2-12. All games played in Buenos Aires.»
        'campeon' => 'uruguay',
        'puntos_por_victoria' => 2,
        // El renglón de la fuente: «1. URU  3  5  2 1 0  6-1» (PJ, Pts, G, E, P, GF-GC).
        'tabla' => [
            ['pos' => 1, 'equipo' => 'uruguay', 'pj' => 3, 'g' => 2, 'e' => 1, 'p' => 0, 'gf' => 6, 'gc' => 1, 'pts' => 5], // «1. URU          3  5  2 1 0     6-1»
            ['pos' => 2, 'equipo' => 'argentina', 'pj' => 3, 'g' => 1, 'e' => 2, 'p' => 0, 'gf' => 7, 'gc' => 2, 'pts' => 4], // «2. ARG          3  4  1 2 0     7-2»
            ['pos' => 3, 'equipo' => 'brasil', 'pj' => 3, 'g' => 0, 'e' => 2, 'p' => 1, 'gf' => 3, 'gc' => 4, 'pts' => 2], // «3. BRA          3  2  0 2 1     3-4»
            ['pos' => 4, 'equipo' => 'chile', 'pj' => 3, 'g' => 0, 'e' => 1, 'p' => 2, 'gf' => 2, 'gc' => 11, 'pts' => 1], // «4. CHI          3  1  0 1 2     2-11»
        ],
        // Club como lo escribe la fuente => club que ya está.
        'clubes' => [
            'San Isidro' => 'san-isidro',
            'Argentino de Quilmes' => 'argentino-de-quilmes',
            'Quilmes' => 'quilmes',
            'River Plate' => 'river-plate',
            'Rosario Central' => 'rosario-central',
            'Tiro Federal (Rosario)' => 'tiro-federal-r',
            'Tigre' => 'tigre',
            'Racing Club' => 'racing-club',
            'Huracán (Buenos Aires)' => 'huracan',
            'Gimnasia y Esgrima (La Plata)' => 'gimnasia-y-esgrima-lp',
            'Porteño' => 'porteno',
        ],
        'planteles' => [
            // [nombre como lo escribe la fuente, club como lo escribe la fuente, ficha]
            'argentina' => [
                ['Gerónimo Badaracco', 'San Isidro', 'geronimo-badaracco'],
                ['Claudio Bincaz', 'San Isidro', 'claudio-bincaz'],
                ['Juan Cabano', 'Argentino de Quilmes', 'juan-cabano'],
                ['Juan Domingo Brown', 'Quilmes', 'juan-domingo-brown'],
                ['Arturo Chiappe', 'River Plate', 'arturo-chiappe'],
                ['Zenón Díaz', 'Rosario Central', 'zenon-diaz'],
                ['Cándido García', 'River Plate', 'candido-garcia'],
                ['Carlos Guidi', 'Tiro Federal (Rosario)', 'carlos-guidi'],
                ['Ennis Hayes', 'Rosario Central', 'ennis-hayes'],
                ['Juan Enrique "Harry" Hayes', 'Rosario Central', 'juan-enrique-hayes'],
                ['Adolfo Heissinger', 'Tigre', 'adolfo-heisinger'], // ✔ Nico, 2026-12-10: la misma persona
                ['Juan Hospital', 'Racing Club', 'juan-hospital'],
                ['Carlos Isola', 'River Plate', 'carlos-isola'],
                ['José Laguna', 'Huracán (Buenos Aires)', 'jose-laguna'],
                ['Alberto Andrés Marcovecchio', 'Racing Club', 'alberto-marcovecchio'], // ✔ Nico, 2026-12-10: la misma persona
                ['Pedro Martínez', 'Huracán (Buenos Aires)', 'pedro-martinez'],
                ['Ricardo Naón', 'Gimnasia y Esgrima (La Plata)', 'ricardo-naon'],
                ['Alberto Bernardino Ohaco', 'Racing Club', 'alberto-ohaco'], // ✔ Nico, 2026-12-10: la misma persona
                ['Francisco Olazar', 'Racing Club', 'francisco-olazar'], // ✔ Nico, 2026-12-10: la misma persona
                ['Juan Nelusco Perinetti', 'Racing Club', 'juan-perinetti'], // ✔ Nico, 2026-12-10: la misma persona
                ['Armando Reyes', 'Racing Club', 'armando-reyes'],
                ['Juan José Rithner', 'Porteño', 'juan-jose-rithner'],
                ['Carlos Tomás Wilson', 'San Isidro', 'carlos-tomas-wilson'],
            ],
            // Campeón: [nombre, club], sin ficha. DT según la fuente: Alfredo Foglino (no se carga).
            'uruguay' => [
                ['Miguel Benincasa', 'River Plate FC'],
                ['José Brachi', 'Nacional'],
                ['Francisco Castellino', 'Nacional'],
                ['Pablo Dacal', 'Nacional'],
                ['Juan Delgado', 'Central'],
                ['Alfredo Foglino', 'Nacional'],
                ['Isabelino Gradín', 'Peñarol'],
                ['Rodolfo Marán', 'Universal'],
                ['Jorge Germán Pacheco', 'Peñarol'],
                ['José Pérez', 'Peñarol'],
                ['José Piendibene', 'Peñarol'],
                ['Angel Romano', 'Nacional'],
                ['Cayetano Saporiti', 'Wanderers'],
                ['Pascual Somma', 'Nacional'],
                ['José Tognola', 'Reformers'],
                ['Antonio Urdinarán', 'Defensor'],
                ['José Vanzzino', 'Nacional'],
                ['Manuel Varela', 'Peñarol'],
                ['Alfredo Zibechi', 'Wanderers'],
            ],
        ],
    ],
];
