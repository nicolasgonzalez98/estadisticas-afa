<?php

/*
 * ⭐ DETALLE DE LOS 6 OFICIALES DE 1918 (completa partidos-1918.php, cargado el 2026-12-29 con sólo el
 * resultado). ✔ Nico, 2026-12-29: «seguí con 1918». Los seis, contra Uruguay.
 *
 * Mismo método que detalle-1917.php: se citan la guía de El Gráfico (1997) para la formación de
 * Argentina con clubes, la cancha y los goles, y el libro de Gabriel Mantz para la del rival; Nico coteja
 * las dos desde la app. La copia de trabajo es la ficha de Albicelestes de cada partido (no se cita; su
 * sha256 queda acá), que lista a los jugadores por apellido: el ORDEN EN CANCHA sale de la AUF (las dos
 * formaciones) y, el 25/08, de la guía (foto de Nico: la AUF repite ahí la formación argentina del 15/08).
 * Árbitros, de la AUF y de RSSSF. Capitanes, de la guía (✔ Nico, 2026-12-29).
 *
 * Nombres de los jugadores como los escribe la copia; club como lo escribe su tabla «Player Details».
 * Local por la ciudad (✔ Nico). «Sadi Couture» como la AUF (la copia: «Sad»; ✔ Nico, 2026-12-29).
 */

return [

    'fuentes' => [
        'el-grafico-1997' => [
            'tipo' => 'revista',
            'title' => 'Historia de la Selección Argentina de Fútbol',
            'publication' => 'El Gráfico',
            'author' => null,
            'attribution' => 'El Gráfico',
            'tier' => 'secundaria',
            'license_text' => null,
            'notes' => 'Guía de 1997. Digitalizada en PDF por Nico; el cotejo de cada partido lo hace él.',
            'nota' => 'Cotejado por Nico en el PDF.',
        ],
        'sa-lineups' => [
            'tipo' => 'libro',
            'title' => 'South American Football International Line-Ups & Statistics 1902-2013',
            'publication' => null,
            'author' => 'Gabriel Mantz', // ✔ Nico, 2026-12-08
            'attribution' => 'Gabriel Mantz',
            'tier' => 'secundaria',
            'license_text' => null,
            'notes' => 'Libro digitalizado en PDF por Nico; el cotejo de cada partido lo hace él.',
            'nota' => 'Cotejado por Nico en el PDF.',
        ],
        'rsssf-newton-det' => [
            'tipo' => 'sitio',
            'title' => 'RSSSF — Copa Newton - Match Details',
            'url' => 'https://www.rsssf.org/tablesn/newton-det.html',
            'author' => 'Pablo Ciullini',
            'attribution' => 'Pablo Ciullini (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Pablo Ciullini and RSSSF 2019/21. You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-12-10',
            'snapshot' => 'rsssf/newton-det.html',
            'sha256' => '7beef2878a5ff07f880156508ede9bcb0c78842ac7514caf871a7d723c6dd3a3',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'rsssf-honoruru' => [
            'tipo' => 'sitio',
            'title' => 'RSSSF — Copa Premio Honor Uruguayo',
            'url' => 'https://www.rsssf.org/tablesh/honoruru.html',
            'author' => null,
            'attribution' => 'RSSSF',
            'tier' => 'secundaria',
            'license_text' => 'You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-12-10',
            'snapshot' => 'rsssf/honoruru.html',
            'sha256' => 'e7103e3452f6b641a51eb1083c9b0a3df698907c1c061eb3dbc745cc2ca9f00b',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'rsssf-honorarg' => [
            'tipo' => 'sitio',
            'title' => 'RSSSF — Copa Premio Honor Argentino',
            'url' => 'https://www.rsssf.org/tablesh/honorarg.html',
            'author' => 'José Luis Pierrend',
            'attribution' => 'José Luis Pierrend (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright José Luis Pierrend and RSSSF 1998/2019. You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-12-10',
            'snapshot' => 'rsssf/honorarg.html',
            'sha256' => '599adc4114ad4c633d979096520fb579260dc2ff5fbfb1e382e8bdbf9f29f0ea',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19180718' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19180718)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19180718/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19180718.html',
            'sha256' => 'd987bc9c9a42ac9f4b5d96c15f9267f9c07ee460b047c877922fcadd54842cb7',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19180728' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19180728)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19180728/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19180728.html',
            'sha256' => '54c4d8468f0e6949b5228705d5277216a76b38b5252ea8ccf2deec1b016e3665',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19180815' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19180815)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19180815/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19180815.html',
            'sha256' => '00134d71c7b6074990478f77b6660dfbcec2f8cc2561b0c9de9b7770c2b45998',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19180825' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19180825)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19180825/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19180825.html',
            'sha256' => '27d3d3390be4454aed5e6d30e8522fba192a65aaff14cf43ec69486a9aaeb972',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistosouruguay-vs-argentina1918-09-20' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistosouruguay-vs-argentina1918-09-20)',
            'url' => 'https://www.auf.org.uy/amistosouruguay-vs-argentina1918-09-20/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosouruguay-vs-argentina1918-09-20.html',
            'sha256' => 'c8523f75bbed8492e890d7e96cab5863883e59fa73887f049a836720daaccc75',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19180929' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19180929)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19180929/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19180929.html',
            'sha256' => 'f8e5776249d033603f717969d6744b7cc8f7d740f0561e50d848bbfb76c7c4c1',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
    ],

    // El nombre de la copia queda como alias (como en 1917).
    'nombres' => [
        'Nicolas Rofrano' => ['nombre' => 'Nicolás', 'apellido' => 'Rofrano'],
    ],

    // «Harry Hayes» es Juan Enrique «Harry» Hayes (✔ Nico, 2026-12-08).
    'personas' => [
        'Harry Hayes' => 'juan-enrique-hayes',
    ],

    // ✔ Nico, 2026-12-29: «son los mismos» (los que ya estaban con el mismo nombre).
    'mismas_personas' => [
        'antonio-blanco', 'pedro-calomino', 'ennis-hayes', 'carlos-isola', 'alfredo-martin',
        'ernesto-matozzi', 'juan-perinetti', 'armando-reyes', 'geronimo-badaracco', 'francisco-olazar',
        'nicolas-vivaldo', 'antonio-ferro', 'candido-garcia', 'jose-laiolo', 'alberto-ohaco',
        'nicolas-rofrano', 'juan-enrique-hayes',
    ],

    'completar' => [
        [
            'clave' => '1918-07-18-uruguay',
            'fecha' => '1918-07-18',
            'goles' => [1, 1],
            'copia' => ['albicelestes/1918/1918_uruguay-argentina.html', 'b8d2669550210ff699a6a4a57b813db64a63928e37253ba06f0fc0d0bf139166'],
            'cancha' => 'Parque Pereira', // la copia: «Parque Pereira, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Álvaro', 'apellido' => 'Saralegui', 'pais' => 'UY'], // RSSSF «A.Saralegui (URU)»; AUF «Álvaro Saralegui (URU)»
            'publico' => null,
            // Orden en cancha: AUF. La AUF escribe «Arcadio López»: es José Alfredo López (✔ Nico, 2026-12-29).
            'capitan' => 'Francisco Olázar', // ✔ Nico, 2026-12-29: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Antonio Ferro', 'Independiente'],
                ['Armando Reyes', 'Racing Club'],
                ['Antonio Cortella', 'Defensores de Belgrano'],
                ['Francisco Olázar', 'Racing Club'],
                ['José Alfredo López', 'Boca Juniors'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['José Laiolo', 'River Plate'],
                ['Harry Hayes', 'Rosario Central'],
                ['Nicolas Rofrano', 'River Plate'],
                ['Jaime Chavín', 'Huracán'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'José Benincasa', 'Alfredo Foglino', 'Ricardo Medina',
                'Alfredo Zibechi', 'José Vanzzino', 'Americo Carbone', 'Ángel Romano',
                'José Piendibene', 'Isabelino Gradin', 'Antonio Campolo',
            ],
            'goles_detalle' => [
                // La guía y la copia: Laiolo (✔ Nico, 2026-12-29); RSSSF (honoruru): «N.Rofrano 5».
                ['lado' => 'argentina', 'autor' => 'José Laiolo', 'minuto' => 5, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Isabelino Gradin', 'minuto' => 7, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19180718' => ['referee'],
                'rsssf-honoruru' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1918-07-28-uruguay',
            'fecha' => '1918-07-28',
            'goles' => [1, 3],
            'copia' => ['albicelestes/1918/1918_uruguay-argentina-2.html', '4ba02cc9784dd79dd642cc13a9f31a4d3cf94d823ddfddd269aee93b49e30904'],
            'cancha' => 'Parque Pereira', // la copia: «Parque Pereira, Montevideo»
            'local' => 'rival',
            'arbitro' => ['nombre' => 'Ángel', 'apellido' => 'Minoli', 'pais' => 'UY'], // RSSSF «A.Minoli (URU)»; AUF «Ángel Minoli (URU)»
            'publico' => null,
            // Orden en cancha: AUF (también ahí «Arcadio López»).
            'capitan' => 'Alberto Ohaco', // ✔ Nico, 2026-12-29: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Antonio Ferro', 'Independiente'],
                ['Antonio Schiaretta', 'Sportivo Barracas'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Cándido García', 'River Plate'],
                ['José Alfredo López', 'Boca Juniors'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['José Laiolo', 'River Plate'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Nicolas Rofrano', 'River Plate'],
                ['Alfredo Martín', 'Boca Juniors'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'José Benincasa', 'Alfredo Foglino', 'Ricardo Medina',
                'Alfredo Zibechi', 'José Vanzzino', 'Americo Carbone', 'Héctor Scarone',
                'Ángel Romano', 'Isabelino Gradin', 'Pascual Somma',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Héctor Scarone', 'minuto' => 7, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Ángel Romano', 'minuto' => 9, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Cándido García', 'minuto' => 23, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Ángel Romano', 'minuto' => 64, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19180728' => ['referee'],
                'rsssf-honoruru' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1918-08-15-uruguay',
            'fecha' => '1918-08-15',
            'goles' => [0, 0],
            'copia' => ['albicelestes/1918/1918_argentina-uruguay.html', '99dddf20c66036755370d6286192027fa6b5a8004c006ec4dd836dddb54eff4f'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            // ✔ Nico, 2026-12-29: «Calixto Gardi». AUF «Calixto Gardi (ARG)»; RSSSF «C.Garde (ARG)».
            'arbitro' => ['nombre' => 'Calixto', 'apellido' => 'Gardi', 'pais' => 'AR', 'como_la_fuente' => 'C.Garde', 'nota_de_alias' => 'Como lo escribe RSSSF (Copa Premio Honor Argentino).'],
            'publico' => null,
            // Orden en cancha: AUF.
            'capitan' => 'Ernesto Matozzi', // ✔ Nico, 2026-12-29: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Roberto Castagnola', 'Racing Club'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Eduardo Blanco', 'Rosario Central'],
                ['Gerónimo Badaracco', 'San Isidro'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Alfredo Martín', 'Boca Juniors'],
                ['Edwin Clarcke', 'Porteño'],
                ['Ennis Hayes', 'Rosario Central'],
                ['Juan Francia', "Newell's"],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'José Benincasa', 'Alfredo Foglino', 'Juan Delgado',
                'Alfredo Zibechi', 'José Vanzzino', 'José Pérez', 'Héctor Scarone',
                'Ángel Romano', 'Isabelino Gradin', 'Pascual Somma',
            ],
            'goles_detalle' => [],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19180815' => ['referee'],
                'rsssf-honorarg' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1918-08-25-uruguay',
            'fecha' => '1918-08-25',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1918/1918_argentina-uruguay-2.html', '8cf6b6165de5fedc7e3e89c788dcf69fb7c90446217f90c95328a122e86959c7'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»; la guía: «Estadio: Gimnasia y Esgrima (12.000)»
            'local' => 'argentina',
            'arbitro' => ['nombre' => 'Calixto', 'apellido' => 'Gardi', 'pais' => 'AR'], // la guía «Ref: Calixto Gardi (Argentina)»; AUF ídem; RSSSF «C.Garde (ARG)»
            'publico' => 12000, // la guía (foto de Nico)
            // Orden en cancha: la guía (foto de Nico, 2026-12-29). La AUF repite acá la formación argentina
            // del 15/08; su formación de Uruguay sí coincide con la copia.
            'capitan' => 'Ernesto Matozzi', // la guía: «Mattozzi, E. (c)»
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Antonio Cortella', 'Defensores de Belgrano'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Mario Busso', 'Atlanta'],
                ['José Alfredo López', 'Boca Juniors'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Antonio Blanco', 'Rosario Central'],
                ['Alfredo Martín', 'Boca Juniors'],
                ['Ennis Hayes', 'Rosario Central'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'José Benincasa', 'Alfredo Foglino', 'Juan Delgado',
                'Alfredo Zibechi', 'Sadi Couture', 'José Pérez', 'Héctor Scarone',
                'Ángel Romano', 'Isabelino Gradin', 'Pascual Somma',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Alfredo Martín', 'minuto' => 10, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alfredo Martín', 'minuto' => 14, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Pascual Somma', 'minuto' => 18, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19180825' => ['referee'],
                'rsssf-honorarg' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1918-09-20-uruguay',
            'fecha' => '1918-09-20',
            'goles' => [1, 1],
            'copia' => ['albicelestes/1918/1918_uruguay-argentina-3.html', '0d07783d72cbe36955d3ff875304d953c7db839e93ab8a78b0618ce04bd2d39f'],
            'cancha' => 'Parque Pereira', // la copia: «Parque Pereira, Montevideo»
            'local' => 'rival',
            'arbitro' => ['nombre' => 'Emilio', 'apellido' => 'Scoteguazza', 'pais' => 'UY'], // AUF «Emilio Scoteguazza (URU)»
            'publico' => null,
            // Orden en cancha: AUF.
            'capitan' => 'Ernesto Matozzi', // ✔ Nico, 2026-12-29: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Roberto Castagnola', 'Racing Club'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Eduardo Blanco', 'Rosario Central'],
                ['Gerónimo Badaracco', 'San Isidro'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Antonio Blanco', 'Rosario Central'],
                ['Alfredo Martín', 'Boca Juniors'],
                ['Ennis Hayes', 'Rosario Central'],
                ['Jorge Calandra', 'Estudiantes LP'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'José Benincasa', 'Alfredo Foglino', 'Juan Delgado',
                'Alfredo Zibechi', 'José Vanzzino', 'José Pérez', 'Héctor Scarone',
                'Carlos Scarone', 'Isabelino Gradin', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Jorge Calandra', 'minuto' => 50, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Carlos Scarone', 'minuto' => 61, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistosouruguay-vs-argentina1918-09-20' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1918-09-29-uruguay',
            'fecha' => '1918-09-29',
            'goles' => [2, 0],
            'copia' => ['albicelestes/1918/1918_argentina-uruguay-3.html', '8d5ef588eedd1c1e91d82f60974e3dce818ca143f4a349bcc1468a771f32cad7'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina',
            'arbitro' => ['nombre' => 'Germán', 'apellido' => 'Guassone', 'pais' => 'AR'], // RSSSF «G.Guassone (ARG)»; AUF «Germán Guassone (ARG)»
            'publico' => null,
            // Orden en cancha: AUF.
            'capitan' => 'Ernesto Matozzi', // ✔ Nico, 2026-12-29: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Roberto Castagnola', 'Racing Club'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Francisco Olázar', 'Racing Club'],
                ['Gerónimo Badaracco', 'San Isidro'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Antonio Blanco', 'Rosario Central'],
                ['Nicolás Vivaldo', 'Racing Club'],
                ['Ennis Hayes', 'Rosario Central'],
                ['Jorge Calandra', 'Estudiantes LP'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'Santiago Anzuberro', 'Alfredo Foglino', 'Sadi Couture',
                'Alfredo Zibechi', 'José Vanzzino', 'José Pérez', 'Héctor Scarone',
                'Ángel Romano', 'Isabelino Gradin', 'Antonio Campolo',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Nicolás Vivaldo', 'minuto' => 22, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Antonio Blanco', 'minuto' => 35, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19180929' => ['referee'],
                'rsssf-newton-det' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
    ],
];
