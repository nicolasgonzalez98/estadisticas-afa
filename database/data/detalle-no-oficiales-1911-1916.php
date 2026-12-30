<?php

/*
 * ⭐ DETALLE DE LOS NO OFICIALES DE 1911-1916 (completa partidos cargados el 2026-12-09 desde la «List
 * of Other Matches» de Pelayes, con sólo el resultado). Sigue del «Sigue» de CLAUDE.md (no oficiales
 * 1912-1914 desde Ciullini), con el mismo método que detalle-no-oficiales-1905-1910.php.
 *
 * Fuente única: la ficha de Pablo Ciullini en RSSSF («Argentina National Team - Unofficial Matches -
 * Match Details»), que cita a los diarios La Nación, La Prensa, Clarín y Los Andes. Acá es a la vez la
 * copia de trabajo y la fuente citada. No da capitanes ni público.
 *
 * Nombres: como los escribe la fuente, con «Nombre APELLIDO» pasado a mayúscula inicial. Goles: el
 * autor va como figura en la formación de ese partido («H.Hayes» → «Harry Hayes»); lo que escribe la
 * fuente queda en el comentario. En los partidos sin formación («unknown») los goles van por nombre,
 * sin enlazar a nadie (`sin_ficha`).
 *
 * No están (la fuente no da formaciones, goles ni árbitro): el 30/06/1912 con el combinado
 * Peñarol/Nacional y el 19/09/1913 con la Liga de Santiago. Del 2-1 a la Liga de Valparaíso tampoco da
 * nada, pero lo fecha el 21/09/1913 y Pelayes el 18/09: queda la de Pelayes, con la otra en la nota
 * pública (✔ Nico, 2026-12-29: «18/09, como Pelayes»).
 *
 * Afuera (✔ Nico, 2026-12-29: «dejarlo afuera»): la fuente trae un Argentina 1-1 Uruguay del
 * 01/03/1914 (Gimnasia y Esgrima, formaciones, goles de G.Dannaher y A.Romano, árbitro «Guillermo
 * Jordán») que no está en ninguna de las dos listas de Pelayes.
 */

return [

    'fuentes' => [
        'rsssf-arg-unoff-intres-det' => [
            'tipo' => 'sitio',
            'title' => 'RSSSF — Argentina National Team - Unofficial Matches - Match Details',
            'url' => 'https://www.rsssf.org/tablesa/arg-unoff-intres-det.html',
            'author' => 'Pablo Ciullini',
            'attribution' => 'Pablo Ciullini (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Pablo Ciullini and RSSSF 2017/22. You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-11-14',
            'snapshot' => 'rsssf/arg-unoff-intres-det.html',
            'sha256' => '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; fecha de captura desconocida.',
            'nota' => null,
        ],
    ],

    // El nombre como lo escribe la fuente queda como alias de la persona.
    'nota_de_alias' => 'Como lo escribe la ficha de Ciullini (RSSSF).',

    // Nombre de la fuente → la persona que ya está.
    'personas' => [
        // Ya decididos para esta misma fuente (✔ Nico, 2026-12-09, mapa de 1905-1910).
        'Carlos Wilson' => 'carlos-tomas-wilson',
        'Juan Dodds Brown' => 'juan-domingo-brown',
        'Manuel González' => 'manuel-paulino-gonzalez',
        // «Harry Hayes» ya es alias de Juan Enrique Hayes (✔ Nico, 2026-12-08).
        'Harry Hayes' => 'juan-enrique-hayes',
        // La fuente escribe el mismo apellido de dos formas en la misma gira.
        'Roland Lennie' => 'rolando-lennie',
        // ✔ Nico, 2026-12-29: son la misma persona.
        'Cecil Russ' => 'cirilo-russ', // «Cecil RUSS [Quilmes]» ×5 y «Cirilo RUSS [Quilmes]» ×1, la misma gira de 1912
        'Mario Negri' => 'mario-luis-negri',
        'A. Ameal Pereyra' => 'antonio-ameal',
        'John Luis Povey' => 'luis-povey',
    ],
    // Los de `personas` y los que se llaman igual que alguien que ya está (✔ Nico, 2026-12-29, como en
    // las cargas anteriores: Eliseo Brown, con Quilmes en 1914, es el de Alumni).
    'mismas_personas' => [
        'carlos-tomas-wilson', 'juan-domingo-brown', 'manuel-paulino-gonzalez', 'juan-enrique-hayes',
        'rolando-lennie', 'cirilo-russ', 'mario-luis-negri', 'antonio-ameal', 'luis-povey',
        'jorge-gibson-brown', 'ernesto-brown', 'eliseo-brown', 'maximiliano-susan', 'jose-susan',
        'jose-morroni', 'elias-fernandez', 'guillermo-dannaher', 'arnoldo-watson-hutton', 'jose-viale',
        'arturo-chiappe', 'alberto-ohaco', 'carlos-pearson', 'alberto-olivari', 'pedro-calomino',
        'angel-mallen', 'horacio-vignoles', 'francisco-olazar', 'angel-betular', 'alberto-marcovecchio',
        'juan-hospital', 'francisco-taggino',
        // Árbitros.
        'hector-alfano', 'mariano-reyna',
    ],

    'canchas' => [
        'Gimnasia y Esgrima' => 'gimnasia-y-esgrima', // la de Buenos Aires («[at Gimnasia y Esgrima, Buenos Aires]»)
        // ✔ Nico, 2026-12-09: es la que la guía llama «Campo de la Liga Metropolitana».
        'Campo das Laranjeiras' => 'campo-de-la-liga-metropolitana',
        // «Campo da Rua Guanabara» es otra cancha (✔ Nico, 2026-12-29) y «Ferro Carril Oeste» no estaba:
        // se crean como los escribe la fuente.
    ],

    'clubes' => [
        'Estudiantes BA' => 'estudiantes-ba',
    ],

    'completar' => [
        [
            'clave' => '1912-07-09-swindon-town',
            'fecha' => '1912-07-09',
            'goles' => [0, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano'], // «Referee: Héctor Alfano.»
            'publico' => null,
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Jorge Gibson Brown', 'Quilmes'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Ernesto Brown', 'Quilmes'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['José Morroni', 'San Isidro'],
                ['Elías Fernández', 'San Isidro'],
                ['Guillermo Dannaher', 'Tiro Federal'],
                ['Harry Hayes', 'Rosario Central'],
                ['Arnoldo Watson Hutton', 'Belgrano AC'],
                ['José Viale', "Newell's Old Boys"],
            ],
            // «L.Skiller; H.Kay, J.Walker; W.Tout, M.Lockhead, W.Silto; R.Jefferson, A.McCullock, J.Burkinshaw, A.Bown, S.Lamb.»
            'rival_formacion' => [
                'L.Skiller', 'H.Kay', 'J.Walker', 'W.Tout', 'M.Lockhead', 'W.Silto', 'R.Jefferson', 'A.McCullock', 'J.Burkinshaw', 'A.Bown', 'S.Lamb',
            ],
            // Goles, la fuente: «[R.Jefferson 12]».
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'R.Jefferson', 'minuto' => 12, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1912-09-04-paulistano',
            'fecha' => '1912-09-04',
            'goles' => [3, 4],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo do Velódromo',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // «Referee: Mariano Reyna (Arg).»
            'publico' => null,
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Jorge Gibson Brown', 'Quilmes'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Cecil Russ', 'Quilmes'],
                ['Elías Fernández', 'San Isidro'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ernesto Brown', 'Quilmes'],
                ['José Viale', "Newell's Old Boys"],
            ],
            // «Brito; Astbury, Ciro (José César); Boyes, Rubens Salles, Steward; Minguito, Ribeiro, Décio, Mariano, Friedenreich.»
            'rival_formacion' => [
                'Brito', 'Astbury', 'Ciro (José César)', 'Boyes', 'Rubens Salles', 'Steward', 'Minguito', 'Ribeiro', 'Décio', 'Mariano', 'Friedenreich',
            ],
            // Goles, la fuente: «[H.Hayes (3); Mariano, Décio (3-1p)]»: tres de Décio, uno de penal.
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => null, 'tipo' => 'gol'], // «H.Hayes»
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Mariano', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Décio', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Décio', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Décio', 'minuto' => null, 'tipo' => 'penal_convertido'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1912-09-05-americano',
            'fecha' => '1912-09-05',
            'goles' => [3, 0],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo do Velódromo',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // «Referee: Mariano Reyna (Arg).»
            'publico' => null,
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Jorge Gibson Brown', 'Quilmes'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Cecil Russ', 'Quilmes'],
                ['Elías Fernández', 'San Isidro'],
                ['José Susán', 'Estudiantes BA'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ernesto Brown', 'Quilmes'],
                ['José Viale', "Newell's Old Boys"],
            ],
            // «Hugo; Bertone I, Itaborahy; Bertone II, Octavio, Sebastião; Eneas, Irinem, Pinheiro, Alencar, Mauricio.»
            'rival_formacion' => [
                'Hugo', 'Bertone I', 'Itaborahy', 'Bertone II', 'Octavio', 'Sebastião', 'Eneas', 'Irinem', 'Pinheiro', 'Alencar', 'Mauricio',
            ],
            // Goles, la fuente: «[J.D.Brown 5p, E.Brown 22, J.Viale 87]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Juan Dodds Brown', 'minuto' => 5, 'tipo' => 'penal_convertido'], // «J.D.Brown 5p»
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => 22, 'tipo' => 'gol'], // «E.Brown»
                ['lado' => 'argentina', 'autor' => 'José Viale', 'minuto' => 87, 'tipo' => 'gol'], // «J.Viale»
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1912-09-07-extranjeros-de-sao-paulo',
            'fecha' => '1912-09-07',
            'goles' => [6, 3],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo do Velódromo',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // «Referee: Mariano Reyna (Arg).»
            'publico' => null,
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Jorge Gibson Brown', 'Quilmes'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Cecil Russ', 'Quilmes'],
                ['Elías Fernández', 'San Isidro'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ernesto Brown', 'Quilmes'],
                ['José Viale', "Newell's Old Boys"],
            ],
            // «Deighton; H.Astbury, A.Bertone; J.C.Bertone, R.Thiele, G.Steward; G.Baumgarther, A.J.Colston, Manne, A.Boyes, J.Banks.»
            'rival_formacion' => [
                'Deighton', 'H.Astbury', 'A.Bertone', 'J.C.Bertone', 'R.Thiele', 'G.Steward', 'G.Baumgarther', 'A.J.Colston', 'Manne', 'A.Boyes', 'J.Banks',
            ],
            // Goles, la fuente: «[M.Susán (2), H.Hayes (2), J.Viale, E.Brown; A.J.Colston, J.Banks, Manne]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => null, 'tipo' => 'gol'], // «M.Susán»
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => null, 'tipo' => 'gol'], // «H.Hayes»
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'José Viale', 'minuto' => null, 'tipo' => 'gol'], // «J.Viale»
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => null, 'tipo' => 'gol'], // «E.Brown»
                ['lado' => 'rival', 'autor' => 'A.J.Colston', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'J.Banks', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Manne', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1912-09-08-combinado-del-estado-de-sao-paulo',
            'fecha' => '1912-09-08',
            'goles' => [6, 3],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo do Velódromo',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => null, // la fuente: «?»
            'publico' => null,
            // La fuente no pone el rótulo «ARGENTINA:» antes de la formación.
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Jorge Gibson Brown', 'Quilmes'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Cecil Russ', 'Quilmes'],
                ['Elías Fernández', 'San Isidro'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ernesto Brown', 'Quilmes'],
                ['José Viale', "Newell's Old Boys"],
            ],
            // «H.de Moraes; I.de Lima, Menezes; S.Bicudo, R.Salles, A.Gullo; Formiga, I.Malta, Friedenreich, Aquino, Décio.»
            'rival_formacion' => [
                'H.de Moraes', 'I.de Lima', 'Menezes', 'S.Bicudo', 'R.Salles', 'A.Gullo', 'Formiga', 'I.Malta', 'Friedenreich', 'Aquino', 'Décio',
            ],
            // Goles, la fuente: «[M.Susán 15, 25, E.Brown 32, 50, 81, H.Hayes 60; Friedenreich 18, I.Malta 28, R.Salles 30]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 15, 'tipo' => 'gol'], // «M.Susán»
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 25, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => 32, 'tipo' => 'gol'], // «E.Brown»
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => 50, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => 81, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 60, 'tipo' => 'gol'], // «H.Hayes»
                ['lado' => 'rival', 'autor' => 'Friedenreich', 'minuto' => 18, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'I.Malta', 'minuto' => 28, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'R.Salles', 'minuto' => 30, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1912-09-12-liga-de-rio-de-janeiro',
            'fecha' => '1912-09-12',
            'goles' => [4, 0],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo das Laranjeiras',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano', 'pais' => 'AR'], // «Referee: Héctor Alfano (Arg).»
            'publico' => null,
            // Russ: la fuente escribe «[Quilmes» (sin el corchete de cierre).
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Jorge Gibson Brown', 'Quilmes'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Rolando Lennie', 'Estudiantes BA'],
                ['Cecil Russ', 'Quilmes'],
                ['José Susán', 'Estudiantes BA'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ernesto Brown', 'Quilmes'],
                ['Maximiliano Susán', 'Estudiantes BA'],
            ],
            // «Marcos; Píndaro, Chico Neto; Leal, Mutzenbecher, Gallo; Oswaldo Gomes, Miguel, A.Borgerth, Gabriel, Arnaldo.»
            'rival_formacion' => [
                'Marcos', 'Píndaro', 'Chico Neto', 'Leal', 'Mutzenbecher', 'Gallo', 'Oswaldo Gomes', 'Miguel', 'A.Borgerth', 'Gabriel', 'Arnaldo',
            ],
            // Goles, la fuente: «[E.Brown 2, A.Ohaco 60, H.Hayes 72, 85]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => 2, 'tipo' => 'gol'], // «E.Brown»
                ['lado' => 'argentina', 'autor' => 'Alberto Ohaco', 'minuto' => 60, 'tipo' => 'gol'], // «A.Ohaco»
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 72, 'tipo' => 'gol'], // «H.Hayes»
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 85, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1912-09-14-ingleses-de-rio-de-janeiro',
            'fecha' => '1912-09-14',
            'goles' => [9, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo da Rua Guanabara', // ✔ Nico, 2026-12-29: otra cancha, no la de Laranjeiras
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // «Referee: Mariano Reyna (Arg).»
            'publico' => null,
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Jorge Gibson Brown', 'Quilmes'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Roland Lennie', 'Estudiantes BA'],
                ['Cecil Russ', 'Quilmes'],
                ['José Viale', "Newell's Old Boys"],
                ['Alberto Ohaco', 'Racing Club'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ernesto Brown', 'Quilmes'],
                ['Maximiliano Susán', 'Estudiantes BA'],
            ],
            // «Gotelee; E.Pullen, Swanston; MacGregor, T.Robinson, MacIntyre; Foy, H.Robinson, Brewerton, Raven, S.Pullen.»
            'rival_formacion' => [
                'Gotelee', 'E.Pullen', 'Swanston', 'MacGregor', 'T.Robinson', 'MacIntyre', 'Foy', 'H.Robinson', 'Brewerton', 'Raven', 'S.Pullen',
            ],
            // Goles, la fuente: «[E.Brown (4), H.Hayes (3), M.Susán (2); H.Robinson]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => null, 'tipo' => 'gol'], // «E.Brown»
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => null, 'tipo' => 'gol'], // «H.Hayes»
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => null, 'tipo' => 'gol'], // «M.Susán»
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'H.Robinson', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1912-09-16-combinado-del-estado-de-guanabara',
            'fecha' => '1912-09-16',
            'goles' => [5, 0],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo das Laranjeiras',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'V.', 'apellido' => 'Etchegaray', 'pais' => 'BR'], // «Referee: V.Etchegaray (Bra).»
            'publico' => null,
            // Russ: acá la fuente escribe «Cirilo RUSS» (en los otros partidos de la gira, «Cecil»).
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Jorge Gibson Brown', 'Quilmes'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Rolando Lennie', 'Estudiantes BA'],
                ['Cirilo Russ', 'Quilmes'],
                ['José Viale', "Newell's Old Boys"],
                ['Elías Fernández', 'San Isidro'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ernesto Brown', 'Quilmes'],
                ['Maximiliano Susán', 'Estudiantes BA'],
            ],
            // «M.Carneiro de Mendonca; P.de Carvalho Rodrigues, Chico Netto; A.Lawrence, C.Mutzembecker, Galo; O.Gomes, H.Robinson, A.Brewerton, Sydney; A.Pullen.»
            'rival_formacion' => [
                'M.Carneiro de Mendonca', 'P.de Carvalho Rodrigues', 'Chico Netto', 'A.Lawrence', 'C.Mutzembecker', 'Galo', 'O.Gomes', 'H.Robinson', 'A.Brewerton', 'Sydney', 'A.Pullen',
            ],
            // Goles, la fuente: «[H.Hayes 20, 37, 65, 80, M.Susán 20]» (dos goles a los 20').
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 20, 'tipo' => 'gol'], // «H.Hayes»
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 37, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 65, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 80, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 20, 'tipo' => 'gol'], // «M.Susán»
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [
                'La fuente da dos goles a los 20\' (Hayes y Susán).',
            ],
        ],
        [
            'clave' => '1913-08-10-liga-de-sao-paulo',
            'fecha' => '1913-08-10',
            'goles' => [0, 2],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Racing Club', // «[at Racing Club, Avellaneda]»
            'ciudad' => 'Avellaneda', // ✔ Nico, 2026-12-29: «Avellaneda, como Ciullini» (Pelayes: Buenos Aires)
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'A.', 'apellido' => 'Hutchinson', 'pais' => 'US'], // «Referee: A.Hutchinson (USA)»
            'publico' => null,
            'argentina' => [
                ['Carlos Pearson', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Mario Negri', 'Estudiantil Porteño'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Alberto Olivari', 'San Isidro'],
                ['Pedro Calomino', 'Argentino de Quilmes'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Arnoldo Watson Hutton', 'Belgrano AC'],
                ['A. Ameal Pereyra', 'River Plate'],
                ['José Viale', "Newell's Old Boys"],
            ],
            // «H.de Moraes; Chico Neto, Menezes; A.Bertone, J.Bertone, Thiele; Formiga, M.Alencar, A.Friedenreich, Juvenal, Décio.»
            'rival_formacion' => [
                'H.de Moraes', 'Chico Neto', 'Menezes', 'A.Bertone', 'J.Bertone', 'Thiele', 'Formiga', 'M.Alencar', 'A.Friedenreich', 'Juvenal', 'Décio',
            ],
            // Goles, la fuente: «[Juvenal 33, Décio 35]».
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Juvenal', 'minuto' => 33, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Décio', 'minuto' => 35, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'nota' => 'La lista de Pelayes (RSSSF) lo pone en Buenos Aires; la ficha de Ciullini, en la cancha de Racing Club, en Avellaneda.',
            'dudas' => [],
        ],
        [
            'clave' => '1913-08-17-liga-de-sao-paulo',
            'fecha' => '1913-08-17',
            'goles' => [2, 0],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Gimnasia y Esgrima', // «[at Gimnasia y Esgrima, Buenos Aires]»
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'O.', 'apellido' => 'Bicudo', 'pais' => 'BR'], // «Referee: O.Bicudo (Bra).»
            'publico' => null,
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['William Millward', 'Belgrano AC'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Angel Mallen', 'Belgrano AC'],
                ['Alberto Olivari', 'San Isidro'],
                ['Horacio Vignoles', 'Belgrano AC'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Arnoldo Watson Hutton', 'Belgrano AC'],
                ['John Luis Povey', "Newell's Old Boys"],
                ['José Viale', "Newell's Old Boys"],
            ],
            // «C.Amaral; Chico Netto, J.Cardoso Menezes; A.Bertone, J.C.Bertone, R.Thiele; A.Friedenreich, I.Malta, Décio, M.Alencar, Formiga.»
            'rival_formacion' => [
                'C.Amaral', 'Chico Netto', 'J.Cardoso Menezes', 'A.Bertone', 'J.C.Bertone', 'R.Thiele', 'A.Friedenreich', 'I.Malta', 'Décio', 'M.Alencar', 'Formiga',
            ],
            // Goles, la fuente: «[J.Viale 71, M.Susán 84]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'José Viale', 'minuto' => 71, 'tipo' => 'gol'], // «J.Viale»
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 84, 'tipo' => 'gol'], // «M.Susán»
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            // La fuente no da nada de este partido: sólo se suma la nota con su fecha.
            'clave' => '1913-09-18-liga-de-valparaiso',
            'fecha' => '1913-09-18',
            'goles' => [2, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => null, // «[at Valparaíso]»
            'local' => null,
            'arbitro' => null, // la fuente: «?»
            'publico' => null,
            'argentina' => [], // la fuente: «unknown»
            'rival_formacion' => [], // la fuente: «unknown»
            'goles_detalle' => [], // la fuente: «[?; ?]»
            'goles_sin_autor' => ['argentina' => 2, 'rival' => 1],
            'citas' => [],
            'nota' => 'La ficha de Ciullini (RSSSF) lo fecha el 21/09/1913; la lista de Pelayes, el 18/09/1913.',
            'dudas' => [
                'Fecha: Pelayes, 18/09/1913; Ciullini, 21/09/1913 (después del de Santiago del 19/09). Queda la de Pelayes (✔ Nico, 2026-12-29).',
            ],
        ],
        [
            'clave' => '1913-09-16-liga-de-antofagasta',
            'fecha' => '1913-09-16',
            'goles' => [3, 0],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => null, // «[at Viña del Mar]»
            'local' => 'rival', // ✔ Nico: por la ciudad (como los de Chile de 1910)
            'arbitro' => ['nombre' => 'D.', 'apellido' => 'Wanken'], // «Referee: D.Wanken»
            'publico' => null,
            'argentina' => [], // la fuente: «unknown»
            'rival_formacion' => [], // la fuente: «unknown»
            // Goles, la fuente: «[A.Chiappe, L.C.Bownas, A.Ohaco]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'A.Chiappe', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
                ['lado' => 'argentina', 'autor' => 'L.C.Bownas', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
                ['lado' => 'argentina', 'autor' => 'A.Ohaco', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1914-07-11-exeter-city',
            'fecha' => '1914-07-11',
            'goles' => [0, 0],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Ferro Carril Oeste', // «[at Ferro Carril Oeste, Buenos Aires]»
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano'], // «Referee: Héctor Alfano.»
            'publico' => null,
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Jorge Gibson Brown', 'Quilmes'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Francisco Olazar', 'Racing Club'],
                ['Alberto Olivari', 'San Isidro'],
                ['Elías Fernández', 'San Isidro'],
                ['Manuel González', "Newell's Old Boys"],
                ['Harry Hayes', 'Rosario Central'],
                ['Arnoldo Watson Hutton', 'Belgrano AC'],
                ['José Viale', "Newell's Old Boys"],
            ],
            // «R.Pym; J.Fort, S.Strettle; J.Rigby, J.Lagan, W.Smith; H.Holt, F.Marshall, J.Whittaker, W.Lovett, F.Goodwin.»
            'rival_formacion' => [
                'R.Pym', 'J.Fort', 'S.Strettle', 'J.Rigby', 'J.Lagan', 'W.Smith', 'H.Holt', 'F.Marshall', 'J.Whittaker', 'W.Lovett', 'F.Goodwin',
            ],
            'goles_detalle' => [],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1914-08-30-torino',
            'fecha' => '1914-08-30',
            'goles' => [2, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Racing Club', // «[at Racing Club, Avellaneda]»
            'ciudad' => 'Avellaneda', // ✔ Nico, 2026-12-29: «Avellaneda, como Ciullini» (Pelayes: Buenos Aires)
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano'], // «Referee: Héctor Alfano.»
            'publico' => null,
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Arturo Chiappe', 'River Plate'],
                ['Juan Dodds Brown', 'Quilmes'],
                ['Ángel Betular', 'Racing Club'],
                ['Francisco Olazar', 'Racing Club'],
                ['Eliseo Brown', 'Quilmes'],
                ['Elías Fernández', 'San Isidro'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Juan Hospital', 'Racing Club'],
                ['Arnoldo Watson Hutton', 'Belgrano AC'],
                ['Francisco Taggino', 'Boca Juniors'],
            ],
            // «G.Morando; C.Capra, H.Bachmann; A.Valobra, E.Peterli, C.Lovati; G.Debernardi, E.Mosso, A.Tomaselli, A.Arioni, E.Arioni.»
            // La fuente da además el DT de Torino («Coach: V.Pozzo»): todavía no hay dónde guardarlo.
            'rival_formacion' => [
                'G.Morando', 'C.Capra', 'H.Bachmann', 'A.Valobra', 'E.Peterli', 'C.Lovati', 'G.Debernardi', 'E.Mosso', 'A.Tomaselli', 'A.Arioni', 'E.Arioni',
            ],
            // Goles, la fuente: «[A.Marcovecchio 22, 42; E.Mosso 57]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Alberto Marcovecchio', 'minuto' => 22, 'tipo' => 'gol'], // «A.Marcovecchio»
                ['lado' => 'argentina', 'autor' => 'Alberto Marcovecchio', 'minuto' => 42, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'E.Mosso', 'minuto' => 57, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'nota' => 'La lista de Pelayes (RSSSF) lo pone en Buenos Aires; la ficha de Ciullini, en la cancha de Racing Club, en Avellaneda.',
            'dudas' => [],
        ],
    ],
];
