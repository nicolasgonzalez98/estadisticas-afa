<?php

/*
 * ⭐ DETALLE DE 17 OFICIALES DE 1905-1910 Y DEL DE RÍO DE 1908 (completa partidos cargados el 2026-12-02 desde RSSSF con
 * sólo el resultado). ✔ Nico, 2026-12-08: las síntesis de D:\Nicolas\albiceleste.
 *
 * Mismas fuentes y método que detalle-1902-1903.php: se citan la guía de El Gráfico (1997) para la
 * formación de Argentina con clubes, la cancha y los goles, y el libro de formaciones sudamericanas para
 * la del rival; Nico coteja las dos desde la app. La copia de trabajo es la ficha de Albicelestes de cada
 * partido (no se cita; su sha256 queda acá). Las fichas de estos años no traen árbitro, público ni capitán;
 * los capitanes los pasó Nico de la guía (2026-12-09), por número de oficial. Del de
 * Río de 1908, la formación de Brasil, sus goles y el árbitro salen de la ficha de Ciullini (RSSSF).
 * El 27/05/1910 con Chile no está en la guía: todo sale de Partidos de la Roja (✔ Nico, 2026-12-29:
 * «priorizamos la guía del Gráfico y después esta fuente»), y va al final para que los jugadores que ya
 * estaban existan cuando se carga.
 *
 * Nombres de los jugadores como los escribe la copia; club como lo escribe su tabla «Player Details»
 * («Belgrano» ya es alias de Belgrano Athletic). Goles: «[ P penalty ]» es penal convertido y
 * «[ OG own goal ]» gol en contra (va del lado al que le suma).
 *
 * Generado desde las copias; las decisiones de identidad (`mismas_personas`, `personas`, `canchas`)
 * son de Nico.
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
        // Sólo para la nota de la Copa Lipton 1905: quién se quedó con la copa.
        'rsssf-lipton' => [
            'tipo' => 'sitio',
            'title' => 'Copa Lipton',
            'url' => 'https://www.rsssf.org/tablesl/lipton.html',
            'author' => 'Osvaldo Gorgazzi y José Luis Pierrend',
            'attribution' => 'Osvaldo Gorgazzi y José Luis Pierrend (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => 'You are free to copy this document in whole or part provided that proper acknowledgement is given to the authors. All rights reserved.',
            'license_checked_on' => '2026-12-08',
            'snapshot' => 'rsssf/lipton.html',
            'sha256' => '4002f977e393a7328e529d831646d0d234491e3ab94dd96795b45808522c371e',
            'copiada_el' => '2026-12-08',
            'copia_nota' => 'Última actualización según la página: 3 Nov 2022.',
            'nota' => null,
        ],
        // Sólo para el de Río de 1908: la formación de Brasil, sus goles y el árbitro (✔ Nico,
        // 2026-12-09: «Raphael Sampaio ?, E.Etchegaray 34p», de esta página). Ya está en la base desde
        // partidos-1901-1904.php: se reconoce por la URL y por el sha256 de la copia.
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
        // Árbitros de los oficiales (2026-12-09): los encontró el agente de árbitros de Nico; cada renglón se
        // cotejó en estas copias. Los nombres completos de las iniciales, ✔ Nico.
        'rsssf-newton-det' => [
            'tipo' => 'sitio',
            'title' => 'RSSSF — Copa Newton - Match Details',
            'url' => 'https://www.rsssf.org/tablesn/newton-det.html',
            'author' => 'Pablo Ciullini',
            'attribution' => 'Pablo Ciullini (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Pablo Ciullini and RSSSF 2019/21. You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-12-09',
            'snapshot' => 'rsssf/newton-det.html',
            'sha256' => '7beef2878a5ff07f880156508ede9bcb0c78842ac7514caf871a7d723c6dd3a3',
            'copiada_el' => '2026-12-09',
            'copia_nota' => 'Última actualización según la página: 8 Apr 2021. La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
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
            'license_checked_on' => '2026-12-09',
            'snapshot' => 'rsssf/honorarg.html',
            'sha256' => '599adc4114ad4c633d979096520fb579260dc2ff5fbfb1e382e8bdbf9f29f0ea',
            'copiada_el' => '2026-12-09',
            'copia_nota' => 'Última actualización según la página: 29 May 2019. La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'wikipedia-es-centenario' => [
            'tipo' => 'sitio',
            'title' => 'Wikipedia (español) — Copa Centenario Revolución de Mayo',
            'url' => 'https://es.wikipedia.org/wiki/Copa_Centenario_Revoluci%C3%B3n_de_Mayo',
            'author' => null,
            'attribution' => 'Colaboradores de Wikipedia',
            'tier' => 'terciaria',
            'license_text' => 'Creative Commons Atribución-CompartirIgual 4.0 Internacional (CC BY-SA 4.0).',
            'license_checked_on' => '2026-12-09',
            'snapshot' => 'wikipedia/es-copa-centenario-revolucion-de-mayo.html',
            'sha256' => '9aadaeaa9fd1dd7a7764f00daaab8282e0378e61647f3ca6c3dbbed133259a53',
            'copiada_el' => '2026-12-09',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'partidosdelaroja-1910-05-27' => [
            'tipo' => 'sitio',
            'title' => 'Partidos de la Roja — [27/05/1910] Argentina-Chile | 3:1',
            'url' => 'https://www.partidosdelaroja.com/1970/01/27051910-argentina-chile-31.html',
            'author' => null,
            'attribution' => 'Partidos de la Roja',
            'tier' => 'secundaria',
            'license_text' => 'Creative Commons Atribución-CompartirIgual 4.0 Internacional (CC BY-SA 4.0). Según el pie de la página.',
            'license_checked_on' => '2026-12-09',
            'snapshot' => 'partidosdelaroja/27051910-argentina-chile-31.html',
            'sha256' => 'be6e4127931a224fade40fcc7187db5edb34fc8321714344451989769f0c3933',
            'copiada_el' => '2026-12-09',
            'copia_nota' => 'Bajada con curl; mismo sha256 que la copia del agente de árbitros.',
            'nota' => null,
        ],
        'partidosdelaroja-1910-09-11' => [
            'tipo' => 'sitio',
            'title' => 'Partidos de la Roja — [11/09/1910] Chile-Argentina | 0:3',
            'url' => 'https://www.partidosdelaroja.com/1970/01/11091910-chile-argentina-03.html',
            'author' => null,
            'attribution' => 'Partidos de la Roja',
            'tier' => 'secundaria',
            'license_text' => 'Creative Commons Atribución-CompartirIgual 4.0 Internacional (CC BY-SA 4.0). Según el pie de la página.',
            'license_checked_on' => '2026-12-09',
            'snapshot' => 'partidosdelaroja/11091910-chile-argentina-03.html',
            'sha256' => '4897051843b6d1a86841647499162964d5f817f2ff62af66205acda31c936cf5',
            'copiada_el' => '2026-12-09',
            'copia_nota' => 'Bajada con curl; mismo sha256 que la copia del agente de árbitros.',
            'nota' => null,
        ],
        'auf-1905-08-15' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (15/08/1905)',
            'url' => 'https://www.auf.org.uy/amistosoargentina-vs-uruguay1905-08-15/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-09',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosoargentina-vs-uruguay1905-08-15.html',
            'sha256' => '343bad5de173d6fec3e6f375fea94a28696161aa47c41902d7fd60cdbf2312be',
            'copiada_el' => '2026-12-09',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-1906-08-15' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (15/08/1906)',
            'url' => 'https://www.auf.org.uy/amistosouruguay-vs-argentina1906-08-15/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-09',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosouruguay-vs-argentina1906-08-15.html',
            'sha256' => '099baad8ce3f17781e3484697e06afc70e95b90e2ae52420f923c4472c7cb51f',
            'copiada_el' => '2026-12-09',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-1907-08-15' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (15/08/1907)',
            'url' => 'https://www.auf.org.uy/amistosoargentina-vs-uruguay1907-08-15/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-09',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosoargentina-vs-uruguay1907-08-15.html',
            'sha256' => 'cd9815d5ad970802e8053c34531088f01ff948022afccfbda7bf8d79a697ac86',
            'copiada_el' => '2026-12-09',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-1908-08-15' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (15/08/1908)',
            'url' => 'https://www.auf.org.uy/amistosouruguay-vs-argentina1908-08-15/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-09',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosouruguay-vs-argentina1908-08-15.html',
            'sha256' => '817c6ad7b2a25f0d6f724d3fbae53d7d3cba7698181093c8124364341069d63f',
            'copiada_el' => '2026-12-09',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-1909-08-15' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (15/08/1909)',
            'url' => 'https://www.auf.org.uy/amistosoargentina-vs-uruguay1909-08-15/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-09',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosoargentina-vs-uruguay1909-08-15.html',
            'sha256' => 'dfdc364773294a61d5b157cf8672abf2c65fc2ad2c1c4c48937498199532935f',
            'copiada_el' => '2026-12-09',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-1910-08-15' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (15/08/1910)',
            'url' => 'https://www.auf.org.uy/amistosouruguay-vs-argentina1910-08-15/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-09',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosouruguay-vs-argentina1910-08-15.html',
            'sha256' => '1e5d26f6b5e1e03540077b516e6450e6c3ba016ce0888849f29d8ad3e1966774',
            'copiada_el' => '2026-12-09',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
    ],

    // ✔ Nico, 2026-12-08: nombres que corrige sobre el de la copia (que queda como alias).
    'nombres' => [
        'JB Sheridan' => ['nombre' => 'J.B.', 'apellido' => 'Sheridan'],
        'Harry Hayes' => ['nombre' => 'Juan Enrique', 'apellido' => 'Hayes', 'apodo' => 'Harry'],
        // Partidos de la Roja, 27/05/1910: el nombre largo queda como alias (✔ Nico, 2026-12-29).
        'John Henry Hayes' => ['nombre' => 'Juan Enrique', 'apellido' => 'Hayes', 'apodo' => 'Harry'],
        'Alejandro Aníbal Arturo Chiappe' => ['nombre' => 'Arturo', 'apellido' => 'Chiappe'],
        'Maximiliano Antonio Susán' => ['nombre' => 'Maximiliano', 'apellido' => 'Susán'],
        'José N. Viale' => ['nombre' => 'José', 'apellido' => 'Viale'],
        'Santiago Pío Gallino' => ['nombre' => 'Santiago', 'apellido' => 'Gallino'],
        'Haroldo M. Grant' => ['nombre' => 'Haroldo', 'apellido' => 'Grant'],
        'Armando G. Ginocchio' => ['nombre' => 'Armando', 'apellido' => 'Ginocchio'],
    ],

    // ✔ Nico: «Jorge Brown es Jorge Gibson Brown».
    'personas' => [
        'Jorge Brown' => 'jorge-gibson-brown',
    ],

    // ✔ Nico, 2026-12-08: «Arthur Forrester» (Ciullini, 1904) es Arturo Forrester; «Arthur» queda como alias.
    'renombrar' => [
        'arthur-forrester' => ['nombre' => 'Arturo', 'apellido' => 'Forrester'],
    ],

    // ✔ Nico, 2026-12-08: «Los 8 son los mismos» (más Forrester).
    'mismas_personas' => [
        'jose-buruca-laforia', 'carlos-brown', 'jorge-gibson-brown', 'carlos-edgard-dickinson',
        'gottlob-weiss', 'juan-jose-moore', 'carlos-buchanan', 'ernesto-brown', 'arturo-forrester',
        // Los del 27/05/1910 (Partidos de la Roja) son los que ya estaban (✔ Nico, 2026-12-29): los crea
        // este mismo mapa en los partidos de antes, así que no van acá.
    ],

    // ✔ Nico, 2026-12-08: la cancha de 1904 es la misma y lleva el nombre de la copia.
    'renombrar_canchas' => [
        'sociedad-sportiva' => 'Campo de la Sociedad Sportiva',
    ],
    'canchas' => [
        'Campo de la Sociedad Sportiva' => 'campo-de-la-sociedad-sportiva',
    ],

    // ✔ Nico, 2026-12-08: Newell's Old Boys; el Estudiantes de Susán y Tristán González es
    // Estudiantes (BA) (había quedado «Estudiantes (LP)»). Los demás, como los escribe la copia.
    'clubes_nuevos' => [
        'Estudiantes (BA)' => [],
        "Newell's Old Boys" => [],
    ],
    'clubes' => [
        'Estudiantes' => 'estudiantes-ba',
        "Newell's" => 'newells-old-boys',
        'Estudiantes de Buenos Aires' => 'estudiantes-ba', // Partidos de la Roja
        'Belgrano Athletic Club' => 'belgrano-athletic', // Partidos de la Roja
    ],

    'completar' => [
        // ---------------------------------------------------------------- 1905
        [
            'clave' => '1905-08-15-uruguay',
            'fecha' => '1905-08-15',
            'goles' => [0, 0],
            'copia' => ['albicelestes/1905/1905_argentina-uruguay.html', '7797baa4b7ad35bff4d7ed6ae147cdc0dd09bcdca0baa988569682358c8893ae'],
            'cancha' => 'Campo de la Sociedad Sportiva',
            'local' => 'argentina', // ✔ Nico: se juega en Buenos Aires
            'arbitro' => ['nombre' => 'Guillermo A.', 'apellido' => 'Jordan', 'pais' => 'AR'], // «Árbitro: Guillermo A. Jordan (ARG)»
            'publico' => null, // la copia no lo da
            'capitan' => 'Juan José Moore', // ✔ Nico, 2026-12-09: la guía, oficial n.º 3
            'argentina' => [
                ['José Buruca Laforia', 'Alumni'],
                ['Carlos Brown', 'Alumni'],
                ['Jorge Brown', 'Alumni'],
                ['John Burnett Tannahill Rodman', 'Quilmes'],
                ['Patricio Browne', 'Alumni'],
                ['Carlos Edgard Dickinson', 'Belgrano'],
                ['Gottlob Weiss', 'Alumni'],
                ['Juan José Moore', 'Alumni'],
                ['Arturo Forrester', 'Belgrano'],
                ['Carlos Lett', 'Alumni'],
                ['Pablo Frers', 'Belgrano'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Carlos Carve Urioste', 'Ernesto Boutón Reyes', 'Caferino Camacho',
                'Luis Carbone', 'Arturo Rovegno', 'Carlos Cuadra', 'Juan Pena',
                'Aniceto Camacho', 'Alejandro Cordero', 'Cándido Hernández Bentancor',
            ],
            'goles_detalle' => [
            ],
            'citas' => [
                'auf-1905-08-15' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
                'rsssf-lipton' => ['notes'],
            ],
            // ✔ Nico, 2026-12-08: «Copa Lipton 1905 sí, es verdad»; RSSSF dice otra cosa.
            'nota' => 'Según la guía de El Gráfico, la copa quedó para Uruguay pese al empate. RSSSF la da como compartida, con Argentina como tenedora.',
            'dudas' => [
                'Quién se quedó con la copa: la guía (✔ Nico) y la copia dicen Uruguay; RSSSF (Gorgazzi y Pierrend), «Shared» y Argentina «Holder». Van las dos en la nota y no se carga campeón.',
            ],
        ],

        // ---------------------------------------------------------------- 1906
        [
            'clave' => '1906-08-15-uruguay',
            'fecha' => '1906-08-15',
            'goles' => [2, 0],
            'copia' => ['albicelestes/1906/1906_uruguay-argentina.html', '19b9239b40ef69619bda245d22b3d5b90c6a209806558fa1dd434ea056df973e'],
            'cancha' => 'Parque Central',
            'local' => 'rival', // ✔ Nico: se juega en Montevideo
            'arbitro' => ['nombre' => 'Guillermo', 'apellido' => 'McFarlane', 'pais' => 'AR'], // «Árbitro: Guillermo McFarlane (ARG)»
            'publico' => null, // la copia no lo da
            'capitan' => 'Carlos Edgard Dickinson', // ✔ Nico, 2026-12-09: la guía, oficial n.º 4
            'argentina' => [
                ['José Buruca Laforia', 'Alumni'],
                ['Jorge Brown', 'Alumni'],
                ['Zenón Díaz', 'Rosario Central'],
                ['Carlos Edgard Dickinson', 'Belgrano'],
                ['Carlos Buchanan', 'Alumni'],
                ['Patricio Browne', 'Alumni'],
                ['Gottlob Weiss', 'Alumni'],
                ['Alfredo Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Tristan González', 'Estudiantes'],
                ['Eliseo Brown', 'Alumni'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Carlos Carve Urioste', 'Ernesto Boutón Reyes', 'Caferino Camacho',
                'Félix Lourtet', 'Carlos Cibils Juárez', 'Juan Pena', 'Pedro Zibechi',
                'Aniceto Camacho', 'Cándido Hernández Bentancor', 'Alejandro Cordero',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Alfredo Brown', 'minuto' => 28, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Tristan González', 'minuto' => 85, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-1906-08-15' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1906-10-21-uruguay',
            'fecha' => '1906-10-21',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1906/1906_argentina-uruguay.html', '6901ba5f2fb083772af17e6822fa8420ec1dea51977fc48230aaed2abb32d2dc'],
            'cancha' => 'Campo de la Sociedad Sportiva',
            'local' => 'argentina', // ✔ Nico: se juega en Buenos Aires
            'arbitro' => ['nombre' => 'Guillermo A.', 'apellido' => 'Jordan', 'pais' => 'AR'], // «Referee: G.Jordan (ARG).» (✔ Nico, 2026-12-09: el nombre completo)
            'publico' => null, // la copia no lo da
            'capitan' => 'Jorge Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 5 (Jorge Gibson Brown)
            'argentina' => [
                ['Ricardo Coulthurst', 'Quilmes'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Jorge Brown', 'Alumni'],
                ['Carlos Edgard Dickinson', 'Belgrano'],
                ['Carlos Buchanan', 'Alumni'],
                ['Patricio Browne', 'Alumni'],
                ['Gottlob Weiss', 'Alumni'],
                ['Héctor Henman', 'Alumni'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['Wilfredo Stocks', 'Belgrano'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Martín Aphesteguy', 'Juan Carlos Bertone', 'Luis Piñeyro Carve',
                'Francisco Branda', 'Enrique Sardeson', 'Rafael De Miquelerena', 'Juan Pena',
                'Gilberto Peralta', 'Alberto Zumarán', 'Cándido Hernández Bentancor',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Arnoldo Watson Hutton', 'minuto' => 15, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => 80, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Gilberto Peralta', 'minuto' => 87, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-newton-det' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],

        // ---------------------------------------------------------------- 1907
        [
            'clave' => '1907-08-15-uruguay',
            'fecha' => '1907-08-15',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1907/1907_argentina-uruguay.html', '264177e36690d2d396ebd6a5b77c1d8b379e64c8f342b17f7ae51eebbf6aa85a'],
            'cancha' => 'Estudiantes',
            'local' => 'argentina', // ✔ Nico: se juega en Buenos Aires
            'arbitro' => ['nombre' => 'Guillermo E.', 'apellido' => 'Leslie', 'pais' => 'AR'], // «Árbitro: Guillermo E. Leslie (ARG)»
            'publico' => null, // la copia no lo da
            'capitan' => 'Alfredo Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 6
            'argentina' => [
                ['José Buruca Laforia', 'Alumni'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Armando Ginocchio', 'Estudiantes'],
                ['Arturo Jacobs', 'Alumni'],
                ['Haroldo Grant', 'Belgrano'],
                ['Ricardo Bernardo Pertino', 'Porteño'],
                ['Alfredo Brown', 'Alumni'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['José Susán', 'Estudiantes'],
            ],
            'rival_formacion' => [
                'Santiago Demarchi', 'Juan Carlos Bertone', 'Marcos Frommel', 'Caferino Camacho',
                'Francisco Branda', 'Pedro Zúazu', 'Rafael De Miquelerena', 'Juan Pena',
                'Aniceto Camacho', 'Eugenio Mañana', 'Pedro Zibechi',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => 34, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Arturo Jacobs', 'minuto' => 40, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Pedro Zibechi', 'minuto' => 68, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-1907-08-15' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            // ✔ Nico, 2026-12-08: «salió reemplazado por Alfredo Brown, ponelo en nota».
            'nota' => 'José Buruca Laforia se lesionó y salió reemplazado por Alfredo Brown, que atajó el segundo tiempo. La fuente no da el minuto.',
            'dudas' => [
                'El cambio no se carga como tal porque no hay minuto: va como nota.',
            ],
        ],
        [
            'clave' => '1907-10-06-uruguay',
            'fecha' => '1907-10-06',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1907/1907_uruguay-argentina.html', '502da260556f66c29a3d05004cd61a3f00df4dec14314352076d444f8f86c80b'],
            'cancha' => 'Parque Central',
            'local' => 'rival', // ✔ Nico: se juega en Montevideo
            'arbitro' => ['nombre' => 'Cecil B.', 'apellido' => 'Poole', 'pais' => 'UY'], // «Referee: C.Poole (URU).» (✔ Nico, 2026-12-09: el nombre completo)
            'publico' => null, // la copia no lo da
            'capitan' => 'Alfredo Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 7
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Colin Campbell', 'Estudiantes'],
                ['Guillermo Ross', 'Alumni'],
                ['Juan Antonio Murray', 'Quilmes'],
                ['Juan Wood', 'Belgrano'],
                ['Arturo Forrester', 'Belgrano'],
                ['Alfredo Brown', 'Alumni'],
                ['Charles Whaley', 'Belgrano'],
                ['Arturo Jacobs', 'Alumni'],
                ['Ricardo Malbrán', 'San Isidro'],
            ],
            'rival_formacion' => [
                'Santiago Demarchi', 'Juan Fernández De La Sierra', 'Juan Carlos Bertone', 'Luis Piñeyro Carve',
                'Francisco Branda', 'Pedro Zúazu', 'Rafael De Miquelerena', 'Alberto Cantury',
                'Luis Panizzi', 'Alberto Zumarán', 'Pedro Zibechi',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Ricardo Malbrán', 'minuto' => 27, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Pedro Zibechi', 'minuto' => 55, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ricardo Malbrán', 'minuto' => 59, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-newton-det' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],

        // ---------------------------------------------------------------- 1908
        [
            'clave' => '1908-07-09-brasil',
            'fecha' => '1908-07-09',
            'goles' => [3, 2],
            'copia' => ['albicelestes/1908/1908_brazil-argentina.html', '417e8d0cfba7117715ce0ba8ed09697b00be08f24bb15f95502eb66336945302'],
            'cancha' => 'Campo de la Liga Metropolitana', // ✔ Nico, 2026-12-09 (la copia: «Liga Metropolitana, Rio de Janeiro»)
            'local' => 'rival', // ✔ Nico: se juega en Rio de Janeiro
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // Ciullini: «Referee: Mariano Reyna (Arg).»
            'publico' => null,
            'capitan' => 'Jorge Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 8 (Jorge Gibson Brown)
            'argentina' => [
                ['Guillermo Campbell', 'Alumni'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Carlos Edgard Dickinson', 'Belgrano'],
                ['Ernesto Brown', 'Alumni'],
                ['Patricio Browne', 'Alumni'],
                ['Luis Vernet Amadeo', 'San Isidro'],
                ['Alfredo Brown', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['Lucio Burgos', 'San Isidro'],
                ['Maximiliano Susán', 'Estudiantes'],
            ],
            // La copia no da la de Brasil: va la de Ciullini, tal cual la escribe («GUANABARA STATE TEAM:
            // Coggin; V.Etchegaray, Octávio; Leal, Mutzenbecher, Lulu Rocha; F.Ramos, O.Gomes, E.Cox,
            // E.Etchegaray, Raphael Sampaio.»).
            'rival_formacion' => [
                'Coggin', 'V.Etchegaray', 'Octávio', 'Leal', 'Mutzenbecher', 'Lulu Rocha',
                'F.Ramos', 'O.Gomes', 'E.Cox', 'E.Etchegaray', 'Raphael Sampaio',
            ],
            // Los de Argentina, de la guía; los de Brasil, de Ciullini («Raphael Sampaio ?, E.Etchegaray 34p»).
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Lucio Burgos', 'minuto' => 14, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 58, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Lucio Burgos', 'minuto' => 81, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Raphael Sampaio', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'E.Etchegaray', 'minuto' => 34, 'tipo' => 'penal_convertido'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'rsssf-arg-unoff-intres-det' => ['lineup_rival', 'events', 'referee'],
            ],
            'nota' => 'La formación de Brasil, sus dos goles y el árbitro salen de la ficha de Pablo Ciullini (RSSSF). Esa ficha da otros goles de Argentina (V. Etchegaray en contra a los 7\', F. Dickinson a los 17\' y L. Burgos a los 55\'), pone a Frederick Dickinson en lugar de Carlos Edgard Dickinson y llama a la cancha «Campo das Laranjeiras». Acá van la formación y los goles de la guía de El Gráfico.',
            'dudas' => [
                '✔ Nico, 2026-12-09: es el partido 8 de la guía, oficial y contra Brasil. RSSSF lo da como no oficial contra «Guanabara State Team»; la copia, contra «Brazil Rio XI».',
                '✔ Nico, 2026-12-09: los goles de Brasil, de Ciullini. Con ellos van su formación y el árbitro (misma ficha).',
                'Ciullini y la guía no coinciden en los goles de Argentina ni en Dickinson (la copia: Carlos Edgard; Ciullini: «Frederick DICKINSON [Belgrano AC]», que es otra persona: ✔ Nico, 2026-12-09). La cancha es la misma con otro nombre (✔ Nico, 2026-12-09).',
            ],
        ],
        [
            'clave' => '1908-08-15-uruguay',
            'fecha' => '1908-08-15',
            'goles' => [2, 2],
            'copia' => ['albicelestes/1908/1908_uruguay-argentina.html', '9367269d96e944cc7c096dcaa7fcafc6317a2d1c403390980e8bc9354038b37f'],
            'cancha' => 'Parque Central',
            'local' => 'rival', // ✔ Nico: se juega en Montevideo
            'arbitro' => ['nombre' => 'León', 'apellido' => 'Peyrou', 'pais' => 'UY'], // «Árbitro: León Peyrou (URU)»
            'publico' => null, // la copia no lo da
            'capitan' => 'Jorge Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 9 (Jorge Gibson Brown)
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Martin Murphy', 'Belgrano'],
                ['Patricio Browne', 'Alumni'],
                ['Carlos Buchanan', 'Alumni'],
                ['Luis Vernet Amadeo', 'San Isidro'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Alfredo Brown', 'Alumni'],
                ['Ernesto Brown', 'Alumni'],
                ['Juan Rossi', 'San Isidro'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Juan Carlos Bertone', 'Marcos Frommel', 'Carlos Marques Castro',
                'Luis Carbone', 'Caferino Camacho', 'Vicente Módena', 'Pablo Dacal',
                'Alberto Cantury', 'Raúl Ribeiro', 'Alberto Zumarán',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => 22, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Alberto Zumarán', 'minuto' => 28, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 60, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Juan Carlos Bertone', 'minuto' => 75, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-1908-08-15' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1908-09-13-uruguay',
            'fecha' => '1908-09-13',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1908/1908_argentina-uruguay.html', '75dd0bd11642089bfb980911a4e69addd78f798dc0d3ed5619af04cac6be16ff'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'argentina', // ✔ Nico: se juega en Buenos Aires
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // «Referee: M.Reyna (ARG).» (✔ Nico, 2026-12-09: el nombre completo)
            'publico' => null, // la copia no lo da
            'capitan' => 'Alfredo Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 10
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Martin Murphy', 'Belgrano'],
                ['Patricio Browne', 'Alumni'],
                ['Haroldo Ratcliff', 'Belgrano'],
                ['Ernesto Brown', 'Alumni'],
                ['Gottlob Weiss', 'Alumni'],
                ['Alfredo Brown', 'Alumni'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['Maximiliano Susán', 'Estudiantes'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Juan Carlos Bertone', 'Marcos Frommel', 'Caferino Camacho',
                'Luis Carbone', 'Guillermo Manito', 'Vicente Módena', 'Pablo Dacal',
                'Alberto Cantury', 'Alberto Zumarán', 'José Brachi',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => 38, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Arnoldo Watson Hutton', 'minuto' => 68, 'tipo' => 'penal_convertido'],
                ['lado' => 'rival', 'autor' => 'José Brachi', 'minuto' => 82, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-newton-det' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1908-10-04-uruguay',
            'fecha' => '1908-10-04',
            'goles' => [0, 1],
            'copia' => ['albicelestes/1908/1908_argentina-uruguay-2.html', 'd00f4e660fb7ebeb3232580a9f8c40ed2ee4032e775adad333b320dbeaeb09ab'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'argentina', // ✔ Nico: se juega en Buenos Aires
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // «Referee: M.Reyna (ARG).» (✔ Nico, 2026-12-09: el nombre completo)
            'publico' => null, // la copia no lo da
            'capitan' => 'Alfredo Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 11
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Patricio Browne', 'Alumni'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Arturo Jacobs', 'Alumni'],
                ['Gottlob Weiss', 'Alumni'],
                ['Alfredo Brown', 'Alumni'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['José Susán', 'Estudiantes'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Aníbal Zapicán Falco', 'Federico Crocker', 'Caferino Camacho',
                'Luis Carbone', 'Pedro Zúazu', 'Vicente Módena', 'Pablo Dacal',
                'Alberto Cantury', 'Juan Pena', 'José Brachi',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'José Brachi', 'minuto' => 82, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-honorarg' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],

        // ---------------------------------------------------------------- 1909
        [
            'clave' => '1909-08-15-uruguay',
            'fecha' => '1909-08-15',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1909/1909_argentina-uruguay.html', '146b83e5f96eec365b732f0f1e9081896b8b21675a4d40bfddfb55a828535dc6'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'argentina', // ✔ Nico: se juega en Buenos Aires
            'arbitro' => ['nombre' => 'Guillermo A.', 'apellido' => 'Jordan', 'pais' => 'AR'], // «Árbitro: Guillermo A. Jordan (ARG)»
            'publico' => null, // la copia no lo da
            'capitan' => 'Jorge Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 12 (Jorge Gibson Brown)
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Patricio Browne', 'Alumni'],
                ['Ernesto Brown', 'Alumni'],
                ['Arturo Jacobs', 'Alumni'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Eduardo Rothschild', 'San Isidro'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Aníbal Zapicán Falco', 'Juan Carlos Bertone', 'Félix Lourtet',
                'Pedro Zúazu', 'Carlos Ronzoni', 'Vicente Módena', 'Pablo Dacal',
                'Carlos Scarone', 'Alberto Zumarán', 'José Brachi',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Arnoldo Watson Hutton', 'minuto' => 25, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => 26, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Alberto Zumarán', 'minuto' => 88, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-1909-08-15' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1909-09-09-uruguay',
            'fecha' => '1909-09-09', // ✔ Nico: la guía dice 9/9/09 (RSSSF y la copia, 19/09)
            'goles' => [2, 2],
            'copia' => ['albicelestes/1909/1909_uruguay-argentina.html', '762ac456ef25ac37e799f42b6c597d8a6f14d6dab9cc635044b6ae13058c32aa'],
            'cancha' => 'Belvedere',
            'local' => 'rival', // ✔ Nico: se juega en Montevideo
            'arbitro' => ['nombre' => 'J.', 'apellido' => 'Dall\'Orto', 'pais' => 'UY'], // «Referee: J.Dall'Orto (URU).» (la página fecha el partido el 19/09/1909)
            'publico' => null, // la copia no lo da
            'capitan' => 'Jorge Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 13 (Jorge Gibson Brown)
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Harold Lloyd', 'Quilmes'],
                ['Juan Antonio Murray', 'Quilmes'],
                ['JB Sheridan', 'Porteño'],
                ['Elías Fernández', 'River Plate'],
                ['Juan Rossi', 'San Isidro'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Eliseo Brown', 'Alumni'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Aníbal Zapicán Falco', 'Juan Carlos Bertone', 'Alberto García',
                'John Harley', 'Pedro Zúazu', 'Robert Buck', 'Felipe Canavessi',
                'Santiago Raymonda', 'Juan Pena', 'José Brachi',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'José Viale', 'minuto' => 2, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto García', 'minuto' => 9, 'tipo' => 'gol_en_contra'],
                ['lado' => 'rival', 'autor' => 'Santiago Raymonda', 'minuto' => 59, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Robert Buck', 'minuto' => 68, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-newton-det' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1909-10-10-uruguay',
            'fecha' => '1909-10-10',
            'goles' => [3, 1],
            'copia' => ['albicelestes/1909/1909_argentina-uruguay-2.html', 'cf5d48f0c62a49df39fcbc9482baf0bf3b59135ce03a45987722374b9f8e3c81'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'argentina', // ✔ Nico: se juega en Buenos Aires
            'arbitro' => ['nombre' => 'Apeles', 'apellido' => 'Bordabehere', 'pais' => 'UY'], // «Referee: A.Bordabehere (URU).» (✔ Nico, 2026-12-09: el nombre completo)
            'publico' => null, // la copia no lo da
            'capitan' => 'Jorge Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 14 (Jorge Gibson Brown)
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Henry Lawrie', 'Alumni'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Arturo Jacobs', 'Alumni'],
                ['Elías Fernández', 'River Plate'],
                ['Alfredo Brown', 'Alumni'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Miguel Ángel Cavallotti', 'Aníbal Zapicán Falco', 'Juan Carlos Bertone', 'Félix Lourtet',
                'Pedro Zúazu', 'Alberto García', 'Felipe Canavessi', 'José Piendibene',
                'Juan Pena', 'Santiago Raymonda', 'José Brachi',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Alfredo Brown', 'minuto' => 3, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Jorge Brown', 'minuto' => 13, 'tipo' => 'penal_convertido'],
                ['lado' => 'rival', 'autor' => 'Santiago Raymonda', 'minuto' => 35, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alfredo Brown', 'minuto' => 70, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-honorarg' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],

        // ---------------------------------------------------------------- 1910
        // 1910-05-27-chile: ✔ Nico, 2026-12-08: «no aparece en la guía, queda pendiente». La copia tiene
        // formaciones y goles, pero sin una fuente citable no se cargan.
        [
            'clave' => '1910-06-05-chile',
            'fecha' => '1910-06-05',
            'goles' => [5, 1],
            'copia' => ['albicelestes/1910/1910_argentina-chile-2.html', '1a6761626b9a7649044aef005fbb501ad4641566d2d00144389b8d956f1af335'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'argentina', // ✔ Nico: se juega en Buenos Aires
            'arbitro' => ['nombre' => 'León', 'apellido' => 'Peyrou'], // «Árbitro(s): León Peyrou» (Partidos de la Roja: «León Peyrou Imbert»)
            'publico' => null, // la copia no lo da
            'capitan' => 'Jorge Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 16 (Jorge Gibson Brown)
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Armando Ginocchio', 'Newell\'s'],
                ['Ernesto Brown', 'Alumni'],
                ['Arturo Jacobs', 'Alumni'],
                ['Gottlob Weiss', 'Alumni'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ricardo Malbrán', 'San Isidro'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Leonard Gibson', 'J MacWilliams', 'EF Ashe', 'Carlos Hormazábal',
                'Henry Allen', 'Prospero González', 'Joe Robson', 'Colin Campbell',
                'Heriberto Sturgess', 'Juan Hamilton', 'JP Davidson',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'José Viale', 'minuto' => 16, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 26, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 40, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Colin Campbell', 'minuto' => 49, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Gottlob Weiss', 'minuto' => 66, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 82, 'tipo' => 'gol'],
            ],
            'citas' => [
                'wikipedia-es-centenario' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [
                'Competencia: la guía (✔ Nico) y la copia, Copa Centenario; RSSSF, amistoso. Va la de la guía.',
            ],
        ],
        [
            'clave' => '1910-06-12-uruguay',
            'fecha' => '1910-06-12',
            'goles' => [4, 1],
            'copia' => ['albicelestes/1910/1910_argentina-uruguay.html', '2f5b74b375a4bb438df346ccbd06901abe48079fdd796a12b89897bd70bad83e'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'argentina', // ✔ Nico: se juega en Buenos Aires
            'arbitro' => ['nombre' => 'Armando', 'apellido' => 'Bergalli', 'pais' => 'CL'], // «Árbitro(s): Armando Bergalli» (✔ Nico, 2026-12-09: chileno)
            'publico' => null, // la copia no lo da
            'capitan' => 'Jorge Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 17 (Jorge Gibson Brown)
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Armando Ginocchio', 'Newell\'s'],
                ['Ernesto Brown', 'Alumni'],
                ['Arturo Jacobs', 'Alumni'],
                ['Manuel Paulino González', 'Newell\'s'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Harry Hayes', 'Rosario Central'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Juan Carlos Bertone', 'José Benincasa', 'Juan Pena',
                'Martín Aphesteguy', 'Pedro Zúazu', 'Robert Buck', 'Pablo Dacal',
                'José Piendibene', 'Santiago Raymonda', 'José Brachi',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'José Viale', 'minuto' => 16, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 43, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Arnoldo Watson Hutton', 'minuto' => 50, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 58, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 64, 'tipo' => 'gol'],
            ],
            'citas' => [
                'wikipedia-es-centenario' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1910-08-15-uruguay',
            'fecha' => '1910-08-15',
            'goles' => [1, 3],
            'copia' => ['albicelestes/1910/1910_uruguay-argentina.html', '455cff446bdefca8236735699bac0cb9d91a9713cb4c98ecd2a348fc275a89c7'],
            'cancha' => 'Belvedere',
            'local' => 'rival', // ✔ Nico: se juega en Montevideo
            'arbitro' => ['nombre' => 'León', 'apellido' => 'Peyrou', 'pais' => 'UY'], // «Árbitro: León Peyrou (URU)»
            'publico' => null, // la copia no lo da
            'capitan' => 'Jorge Brown', // ✔ Nico, 2026-12-09: la guía, oficial n.º 18 (Jorge Gibson Brown)
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Armando Ginocchio', 'Newell\'s'],
                ['Ernesto Brown', 'Alumni'],
                ['Haroldo Grant', 'Belgrano'],
                ['Elías Fernández', 'River Plate'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Harry Hayes', 'Rosario Central'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Juan Carlos Bertone', 'José Benincasa', 'Jorge Pacheco',
                'Sanz', 'Juan Pena', 'Vicente Módena', 'Pablo Dacal',
                'José Piendibene', 'Carlos Scarone', 'Pedro Zibechi',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Pablo Dacal', 'minuto' => 22, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Pedro Zibechi', 'minuto' => 49, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Carlos Scarone', 'minuto' => 63, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 71, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-1910-08-15' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1910-09-11-chile',
            'fecha' => '1910-09-11',
            'goles' => [3, 0],
            'copia' => ['albicelestes/1910/1910_chile-argentina.html', 'b189116ac6be30d5b53b67bd09d3d6152a5fdb9d42a9c679ba8f835305e28f2f'],
            'cancha' => 'Valparaíso Sporting Club',
            'local' => 'rival', // ✔ Nico: se juega en Viña del Mar
            'arbitro' => ['nombre' => 'John', 'apellido' => 'Hamilton Smith'], // «Árbitro: John Hamilton Smith»
            'publico' => null, // la copia no lo da
            'capitan' => 'Patricio Browne', // ✔ Nico, 2026-12-09: la guía, oficial n.º 19
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Martin Murphy', 'Belgrano'],
                ['JB Sheridan', 'Belgrano'],
                ['Patricio Browne', 'Alumni'],
                ['Ernesto Brown', 'Alumni'],
                ['Elías Fernández', 'River Plate'],
                ['Manuel Paulino González', 'Newell\'s'],
                ['Juan Olegario Gil', 'San Isidro'],
                ['Henry Lawrie', 'Alumni'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Pablo Woitas', 'Bardie', 'Forgie', 'Eddie Lewis',
                'Rene Balbontin', 'Eickoff', 'Brito', 'Loades',
                'Colin Campbell', 'Llantén', 'Frank Simmons',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Henry Lawrie', 'minuto' => 17, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Elías Fernández', 'minuto' => 69, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Manuel Paulino González', 'minuto' => 80, 'tipo' => 'gol'],
            ],
            'citas' => [
                'partidosdelaroja-1910-09-11' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1910-11-13-uruguay',
            'fecha' => '1910-11-13',
            'goles' => [1, 1],
            'copia' => ['albicelestes/1910/1910_argentina-uruguay-2.html', 'bd7064e89ff6fb7e86ab5ca50b1e1f98eb31dfb1055446711e523507f9546058'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'argentina', // ✔ Nico: se juega en Buenos Aires
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano', 'pais' => 'AR'], // «Referee: H.Alfano (ARG).» (✔ Nico, 2026-12-09: el nombre completo)
            'publico' => null, // la copia no lo da
            'capitan' => 'Juan José Rithner', // ✔ Nico, 2026-12-09: la guía, oficial n.º 20
            'argentina' => [
                ['Juan José Rithner', 'Porteño'],
                ['Santiago Gallino', 'Gimnasia y Esgrima BA'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Tomás González', 'Alumni'],
                ['Haroldo Grant', 'Belgrano'],
                ['Luis Vernet Amadeo', 'Gimnasia y Esgrima BA'],
                ['Elías Fernández', 'River Plate'],
                ['Eduardo Rothschild', 'Gimnasia y Esgrima BA'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Manuel Paulino González', 'Newell\'s'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Martín Aphesteguy', 'Jorge Pacheco',
                'John Harley', 'Pedro Zúazu', 'Vicente Módena', 'Luis Quaglia',
                'José Piendibene', 'Carlos Scarone', 'Pedro Seoane',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 49, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Manuel Paulino González', 'minuto' => 65, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-honorarg' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1910-11-27-uruguay',
            'fecha' => '1910-11-27',
            'goles' => [2, 6],
            'copia' => ['albicelestes/1910/1910_argentina-uruguay-3.html', '9d551a95419b133ed06cd0389e00b6691fe79890ec6e650ae22477a077f8182f'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'argentina', // ✔ Nico: se juega en Buenos Aires
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano', 'pais' => 'AR'], // «Referee: H.Alfano (ARG).» (✔ Nico, 2026-12-09: el nombre completo)
            'publico' => null, // la copia no lo da
            'capitan' => 'Juan José Rithner', // ✔ Nico, 2026-12-09: la guía, oficial n.º 21
            'argentina' => [
                ['Juan José Rithner', 'Porteño'],
                ['Santiago Gallino', 'Gimnasia y Esgrima BA'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Tomás González', 'Alumni'],
                ['Haroldo Grant', 'Belgrano'],
                ['Luis Vernet Amadeo', 'Gimnasia y Esgrima BA'],
                ['Elías Fernández', 'River Plate'],
                ['Eduardo Rothschild', 'Gimnasia y Esgrima BA'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Manuel Paulino González', 'Newell\'s'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Leonardo Crossley', 'José Benincasa', 'Martín Aphesteguy', 'Jorge Pacheco',
                'John Harley', 'Pedro Zúazu', 'Vicente Módena', 'Luis Quaglia',
                'José Piendibene', 'Carlos Scarone', 'Pedro Seoane',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Luis Quaglia', 'minuto' => 4, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Pedro Seoane', 'minuto' => 35, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 37, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Carlos Scarone', 'minuto' => 40, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Manuel Paulino González', 'minuto' => 41, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Carlos Scarone', 'minuto' => 44, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Pedro Seoane', 'minuto' => 65, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'José Viale', 'minuto' => 83, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-honorarg' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        // ---------------------------------------------------------------- 27/05/1910, desde Partidos de la Roja
        [
            'clave' => '1910-05-27-chile',
            'fecha' => '1910-05-27',
            'goles' => [3, 1],
            'copia' => ['partidosdelaroja/27051910-argentina-chile-31.html', 'be6e4127931a224fade40fcc7187db5edb34fc8321714344451989769f0c3933'],
            'cancha' => 'Belgrano Athletic', // «Lugar: Cancha de Belgrano Athletic Club» (la misma que Ciullini llama «Belgrano Athletic»)
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Armando', 'apellido' => 'Bergalli', 'pais' => 'CL'], // «Árbitro: Armando Héctor Bergalli» (✔ Nico, 2026-12-29: es ese árbitro, chileno)
            'publico' => null,
            // La fuente pone a Gallino y a Vernet Amadeo en «Gimnasia y Esgrima La Plata»; va el club de la
            // guía en los otros partidos de 1910 (✔ Nico, 2026-12-29: «Buenos Aires, como la guía»).
            'argentina' => [
                ['Enrique Rojo', 'Estudiantes de Buenos Aires'],
                ['Santiago Pío Gallino', 'Gimnasia y Esgrima BA'],
                ['Alejandro Aníbal Arturo Chiappe', 'River Plate'],
                ['Luis Vernet Amadeo', 'Gimnasia y Esgrima BA'],
                ['Haroldo M. Grant', 'Belgrano Athletic Club'],
                ['Armando G. Ginocchio', "Newell's Old Boys"],
                ['Elías Fernández', 'River Plate'],
                ['Maximiliano Antonio Susán', 'Estudiantes de Buenos Aires'],
                ['John Henry Hayes', 'Rosario Central'],
                ['Manuel Paulino González', "Newell's Old Boys"],
                ['José N. Viale', "Newell's Old Boys"],
            ],
            'rival_formacion' => [
                'Leonard Claude Gibson Yelli', 'Carlos Hormazábal Jiménez', 'Luis Alberto Barriga Aranis',
                'William John Hoy McCann', 'Henry Allen Harrison', 'Próspero Segundo González Flores',
                'Arturo Acuña Quezada', 'George Francis Simmons Henshaw', 'Colin Campbell Lazonby',
                'John Philip Davidson Galloway', 'John Hamilton Smith',
            ],
            // «0-1, 11' George Francis Simmons Henshaw · 1-1, 38' José N. Viale · 2-1, 43' Maximiliano Antonio Susán · 3-1, 68' John Henry Hayes»
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'George Francis Simmons Henshaw', 'minuto' => 11, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'José N. Viale', 'minuto' => 38, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Antonio Susán', 'minuto' => 43, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'John Henry Hayes', 'minuto' => 68, 'tipo' => 'gol'],
            ],
            'citas' => [
                'partidosdelaroja-1910-05-27' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee', 'notes'],
            ],
            'nota' => 'A los 30\' Armando Ginocchio erró un penal (Partidos de la Roja). La misma fuente pone a Gallino y a Vernet Amadeo en Gimnasia y Esgrima La Plata; van con el club que les da la guía en los otros partidos de 1910.',
            'dudas' => [
                'Capitán: Nico pasó a Maximiliano Susán (oficial n.º 15 de su lista de la guía), pero la guía no tiene este partido y no hay campo para citar al capitán: queda sin cargar.',
                'Descanso 2-1 (la fuente): el importador no lo carga.',
            ],
        ],
    ],
];
