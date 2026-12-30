<?php

/*
 * ⭐ DETALLE DE LOS 7 OFICIALES DE 1917 (completa partidos-1917.php, cargado el 2026-12-29 con sólo el
 * resultado). ✔ Nico, 2026-12-29: «vamos con 1917».
 *
 * Mismo método que detalle-1911-1916.php: se citan la guía de El Gráfico (1997) para la formación de
 * Argentina con clubes, la cancha y los goles, y el libro de Gabriel Mantz para la del rival; Nico coteja
 * las dos desde la app. La copia de trabajo es la ficha de Albicelestes de cada partido (no se cita; su
 * sha256 queda acá). Árbitros y público, con su fuente (RSSSF y la AUF, cotejados en las copias).
 *
 * El 21/10/1917 con Chile (amistoso en Racing, una semana después de la Copa América) no está en la guía
 * (Nico, 2026-12-29: «no me aparece ese partido»): va entero desde Partidos de la Roja, como el
 * 27/05/1910 (✔ Nico: «si tenés la fuente desde esa página, subí lo que diga esa página»). Sigue
 * oficial por la lista de Pelayes (n.º 59).
 *
 * Nombres de los jugadores como los escribe la copia; club como lo escribe su tabla «Player Details».
 * Goles: «[ OG own goal ]» es gol en contra (va del lado al que le suma). Local por la ciudad (✔ Nico);
 * los de la Copa América contra Brasil y Chile, en Montevideo, sin local.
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
        // Copa América 1917: árbitro y público en el renglón de cada partido («(20,000) Carlos Fanta CHI»),
        // y los minutos de los goles de Brasil del 03/10 (✔ Nico, 2026-12-29: «sí, citando a RSSSF»).
        'rsssf-17safull' => [
            'tipo' => 'sitio',
            'title' => 'RSSSF — South American Championship 1917',
            'url' => 'https://www.rsssf.org/tables/17safull.html',
            'author' => 'Martín Tabeira',
            'attribution' => 'Martín Tabeira (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Martín Tabeira and RSSSF 2000/07. You are free to copy this document in whole or part provided that proper acknowledgement is given to the authors. All rights reserved.',
            'license_checked_on' => '2026-12-29',
            'snapshot' => 'rsssf/17safull.html',
            'sha256' => '7d3418e0dd33ee95779c15d7bbee3becc5e3d7ace2e0467b84b6fd7bbe528e91',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; última actualización según la página: 10 Aug 2007.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19170718' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19170718)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19170718/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19170718.html',
            'sha256' => 'a974d15dd7964aa3afa8250e7eb84de69c4476a0d3c011c5b59935800e219979',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19170815' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19170815)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19170815/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19170815.html',
            'sha256' => '1d0d45669a0e806be7f5e071ca50fa551d39aa7e8192f0f1a0df9499479ad90a',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19170902' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19170902)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19170902/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19170902.html',
            'sha256' => '17a8fac283c84d4e94d85d48b618d9baecbf1e6478ea88ec9290e78a9acd8022',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-copa-america-uruguay-1917uruguay-vs-argentina1917-10-14' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (copa-america-uruguay-1917uruguay-vs-argentina1917-10-14)',
            'url' => 'https://www.auf.org.uy/copa-america-uruguay-1917uruguay-vs-argentina1917-10-14/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/copa-america-uruguay-1917uruguay-vs-argentina1917-10-14.html',
            'sha256' => '21c12cd458d44cc855fce773b4136da827ee47f29113b19d34affec4287a2656',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y el público en esta copia.',
            'nota' => null,
        ],
        'partidosdelaroja-1917-10-21' => [
            'tipo' => 'sitio',
            'title' => 'Partidos de la Roja — [21/10/1917] Argentina-Chile | 1:1',
            'url' => 'https://www.partidosdelaroja.com/1970/01/21101917-argentina-chile-11.html',
            'author' => null,
            'attribution' => 'Partidos de la Roja',
            'tier' => 'secundaria',
            'license_text' => 'Creative Commons Atribución-CompartirIgual 4.0 Internacional (CC BY-SA 4.0). Según el pie de la página.',
            'license_checked_on' => '2026-12-29',
            'snapshot' => 'partidosdelaroja/21101917-argentina-chile-11.html',
            'sha256' => 'd05925f11f72b8f4b14f78f876831d9e9c685dadf319d2eef0efc39ece812603',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'Bajada con curl.',
            'nota' => null,
        ],
    ],

    // El nombre de la fuente queda como alias. Partidos de la Roja, 21/10/1917: nombres largos de los que
    // ya están (✔ Nico, 2026-12-29: «son los mismos»; el plantel de RSSSF escribe igual a Calomino y a
    // Mattozzi), como en el 27/05/1910. Alfredo Ángel Martín es el Alfredo Martín de la Copa América;
    // «Juan Alejandro Elordi» va como «Alejandro Elordi» (la AUF y la copia; RSSSF: «A. ELORDI»).
    // «Nicolas Rofrano», sin tilde en la copia (la AUF escribe «Nicolás»).
    'nombres' => [
        'Bleo Pedro Fournol' => ['nombre' => 'Pedro', 'apellido' => 'Calomino'],
        'Ernesto Mattozzi' => ['nombre' => 'Ernesto', 'apellido' => 'Matozzi'],
        'Francisco Carlos Olazar' => ['nombre' => 'Francisco', 'apellido' => 'Olázar'],
        'Alberto Bernardino Ohaco' => ['nombre' => 'Alberto', 'apellido' => 'Ohaco'],
        'Juan Nelusco Perinetti' => ['nombre' => 'Juan', 'apellido' => 'Perinetti'],
        'Nicolas Rofrano' => ['nombre' => 'Nicolás', 'apellido' => 'Rofrano'],
        'Alfredo Ángel Martín' => ['nombre' => 'Alfredo', 'apellido' => 'Martín'],
        'Juan Alejandro Elordi' => ['nombre' => 'Alejandro', 'apellido' => 'Elordi'],
    ],

    // ✔ Nico, 2026-12-29: «son los mismos» (los 16 que ya estaban con el mismo nombre).
    'mismas_personas' => [
        'antonio-blanco', 'pedro-calomino', 'carlos-isola', 'ernesto-matozzi', 'alberto-ohaco',
        'francisco-olazar', 'ricardo-pepe', 'juan-perinetti', 'armando-reyes', 'pedro-martinez',
        'roberto-leonardi', 'alberto-marcovecchio', 'francisco-taggino', 'ennis-hayes', 'carlos-guidi',
        'pascual-garre',
    ],

    'completar' => [
        [
            'clave' => '1917-07-18-uruguay',
            'fecha' => '1917-07-18',
            'goles' => [2, 0],
            'copia' => ['albicelestes/1917/1917_uruguay-argentina.html', '5b63eacddd36ae3d3a2a6f1dc582f3cb133669d485faa540fba74c8095e3e7b7'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Álvaro', 'apellido' => 'Saralegui', 'pais' => 'UY'], // RSSSF «A.Saralegui (URU)»; AUF «Álvaro Saralegui (URU)»
            'publico' => null,
            // Orden en cancha: AUF (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'capitan' => 'Francisco Olázar', // ✔ Nico, 2026-12-29: la guía («(c)»)
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Antonio Ferro', 'Independiente'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Francisco Olázar', 'Racing Club'],
                ['José Ventureira', 'Independiente'],
                ['Miguel Ginebra', 'Huracán'],
                ['Nicolás Vivaldo', 'Racing Club'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Carlos Guidi', 'Tiro Federal'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'Manuel Varela', 'Alfredo Foglino', 'Jorge Pacheco',
                'Gregorio Rodriguez', 'José Vanzzino', 'Pascual Somma', 'Americo Carbone',
                'Carlos Mongelar', 'Isabelino Gradin', 'Rodolfo Maran',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Alberto Marcovecchio', 'minuto' => 30, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Marcovecchio', 'minuto' => 38, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19170718' => ['referee'],
                'rsssf-honoruru' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1917-08-15-uruguay',
            'fecha' => '1917-08-15',
            'goles' => [1, 0],
            'copia' => ['albicelestes/1917/1917_argentina-uruguay.html', 'f07fedc233132b08cb4828540d89185fe8d9f1d01cd627d62efbc2955a8811be'],
            'cancha' => 'Racing Club', // la copia: «Racing Club, Avellaneda, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Avellaneda)
            'arbitro' => ['nombre' => 'Germán', 'apellido' => 'Guassone', 'pais' => 'AR'], // AUF «Germán Guassone (ARG)»
            'publico' => null,
            // Orden en cancha: AUF (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'capitan' => 'Francisco Olázar', // ✔ Nico, 2026-12-29: la guía («(c)»)
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Antonio Ferro', 'Independiente'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Francisco Olázar', 'Racing Club'],
                ['José Ventureira', 'Independiente'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Nicolás Vivaldo', 'Racing Club'],
                ['Roberto Leonardi', 'Estudiantes LP'],
                ['Nicolas Rofrano', 'River Plate'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Alfredo Balmeli', 'Antonio Urdinaran', 'Manuel Varela', 'Jorge Pacheco',
                'Juan Delgado', 'José Vanzzino', 'José Pérez', 'Ángel Romano',
                'Isabelino Gradin', 'Carlos Scarone', 'Rodolfo Maran',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Pedro Calomino', 'minuto' => 5, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19170815' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1917-09-02-uruguay',
            'fecha' => '1917-09-02',
            'goles' => [0, 1],
            'copia' => ['albicelestes/1917/1917_uruguay-argentina-2.html', '4b2d8d12981d23b0525e79455dfac461fb1358db21b7c112014b7051471faecc'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Ricardo', 'apellido' => 'Vallarino', 'pais' => 'UY'], // RSSSF «R.Vallarino (URU)»; AUF «Ricardo Vallarino (URU)»
            'publico' => null,
            // Orden en cancha: AUF (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'capitan' => 'Francisco Olázar', // ✔ Nico, 2026-12-29: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Antonio Ferro', 'Independiente'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Francisco Olázar', 'Racing Club'],
                ['Pedro Martínez', 'Huracán'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Nicolás Vivaldo', 'Racing Club'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Nicolas Rofrano', 'River Plate'],
                ['Francisco Taggino', 'River Plate'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'Antonio Urdinaran', 'Manuel Varela', 'Jorge Pacheco',
                'Gregorio Rodriguez', 'José Vanzzino', 'José Pérez', 'Héctor Scarone',
                'Ángel Romano', 'Carlos Scarone', 'Pascual Somma',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Ángel Romano', 'minuto' => 83, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19170902' => ['referee'],
                'rsssf-newton-det' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'notes'],
                'sa-lineups' => ['lineup_rival'],
            ],
            // ✔ Nico, 2026-12-29: «según la guía del Gráfico aparece que atajó Isola».
            'nota' => 'Según la guía de El Gráfico, Carlos Isola le atajó un penal a Uruguay a los 74\'.',
            'dudas' => [],
        ],
        [
            'clave' => '1917-10-03-brasil',
            'fecha' => '1917-10-03',
            'goles' => [4, 2],
            'copia' => ['albicelestes/1917/1917_argentina-brazil.html', 'd1fe8f02faf01164f4c83c719d6b63f2ad65fcb865f27c7963b8c7d502a01ed9'],
            'cancha' => 'Parque Pereira', // la copia: «Parque Pereira, Montevideo»
            'local' => null, // en Montevideo: ninguno de los dos
            'arbitro' => ['nombre' => 'Carlos', 'apellido' => 'Fanta', 'pais' => 'CL'], // RSSSF «(20,000) Carlos Fanta CHI»
            'publico' => 20000, // rsssf-17safull
            // Orden en cancha: RSSSF 1917 (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'capitan' => 'Francisco Olázar', // ✔ Nico, 2026-12-29: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Armando Reyes', 'Racing Club'],
                ['Antonio Ferro', 'Independiente'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Francisco Olázar', 'Racing Club'],
                ['Ricardo Pepe', 'Racing Club'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Antonio Blanco', 'Rosario Central'],
                ['Alfredo Martín', 'Tigre'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: RSSSF 1917
                'Casemiro', 'Chico Neto', 'Silvio Vidal', 'Adhemar',
                'Silvio Lagreca', 'Galo', 'Isso Caetano', 'Antonio Dias',
                'Amilcar', 'Neco', 'Silveyra Arnaldo',
            ],
            // La copia da los de Brasil sin minuto; RSSSF: «0:1 Neco 8», «1:2 Lagreca 39 p».
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Neco', 'minuto' => 8, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Pedro Calomino', 'minuto' => 15, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Silvio Lagreca', 'minuto' => 39, 'tipo' => 'penal_convertido'],
                ['lado' => 'argentina', 'autor' => 'Alberto Ohaco', 'minuto' => 56, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Ohaco', 'minuto' => 58, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Antonio Blanco', 'minuto' => 80, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-17safull' => ['referee', 'attendance', 'events'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1917-10-06-chile',
            'fecha' => '1917-10-06',
            'goles' => [1, 0],
            'copia' => ['albicelestes/1917/1917_argentina-chile.html', '9cd73ff48f2472fa34cc8823c9b6700f85de5bb4a5f97905f831e3c394ddb8c7'],
            'cancha' => 'Parque Pereira', // la copia: «Parque Pereira, Montevideo»
            'local' => null, // en Montevideo: ninguno de los dos
            'arbitro' => ['nombre' => 'Álvaro', 'apellido' => 'Saralegui', 'pais' => 'UY'], // RSSSF «(15,000) Alvaro Saralegui URU»
            'publico' => 15000, // rsssf-17safull
            // Orden en cancha: RSSSF 1917 (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'capitan' => 'Francisco Olázar', // ✔ Nico, 2026-12-29: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Armando Reyes', 'Racing Club'],
                ['Antonio Ferro', 'Independiente'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Francisco Olázar', 'Racing Club'],
                ['Pedro Martínez', 'Huracán'],
                ['Nicolás Vivaldo', 'Racing Club'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Antonio Blanco', 'Rosario Central'],
                ['Alfredo Martín', 'Tigre'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: RSSSF 1917
                'Manuel Guerrero', 'Francisco Gatica', 'Luis Enrique Cardenas', 'Luis Alberto Garcia',
                'Norberto Guevara', 'Juan Alvarado', 'Horacio Munoz', 'Rodolfo Rojas',
                'Bartolo Munoz', 'Hernando Bolados', 'Julio Paredes',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Luis Alberto Garcia', 'minuto' => 76, 'tipo' => 'gol_en_contra'],
            ],
            'citas' => [
                'rsssf-17safull' => ['referee', 'attendance'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1917-10-14-uruguay',
            'fecha' => '1917-10-14',
            'goles' => [0, 1],
            'copia' => ['albicelestes/1917/1917_uruguay-argentina-3.html', '50677bcf4c2fc32ff0a767cc7835408b3424b7f591cb2e430eb60200cef516d2'],
            'cancha' => 'Parque Pereira', // la copia: «Parque Pereira, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Juan', 'apellido' => 'Livingstone', 'pais' => 'CL'], // RSSSF «(40,000) Juan Livingstone CHI»; AUF «Juan Livingstone (CHI)»
            'publico' => 40000, // rsssf-17safull y la AUF («Público: 40.000»)
            // Orden en cancha: AUF (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'capitan' => 'Francisco Olázar', // ✔ Nico, 2026-12-29: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Antonio Ferro', 'Independiente'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Francisco Olázar', 'Racing Club'],
                ['Pedro Martínez', 'Huracán'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Alfredo Martín', 'Tigre'],
                ['Ennis Hayes', 'Rosario Central'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'Manuel Varela', 'Alfredo Foglino', 'Jorge Pacheco',
                'Gregorio Rodriguez', 'José Vanzzino', 'José Pérez', 'Héctor Scarone',
                'Ángel Romano', 'Carlos Scarone', 'Pascual Somma',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Héctor Scarone', 'minuto' => 62, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-17safull' => ['referee', 'attendance'],
                'auf-copa-america-uruguay-1917uruguay-vs-argentina1917-10-14' => ['referee', 'attendance'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        // ---------------------------------------------------------------- 21/10/1917, desde Partidos de la Roja
        [
            'clave' => '1917-10-21-chile',
            'fecha' => '1917-10-21',
            'goles' => [1, 1],
            'copia' => ['partidosdelaroja/21101917-argentina-chile-11.html', 'd05925f11f72b8f4b14f78f876831d9e9c685dadf319d2eef0efc39ece812603'],
            'cancha' => 'Racing Club', // «Lugar: Cancha de Racing Club» (la fuente pone «Ubicación: Buenos Aires»; Pelayes, Avellaneda)
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Germán', 'apellido' => 'Guassone', 'pais' => 'AR'], // «Árbitro: Germán Guassone» (argentino según la AUF y RSSSF 1917)
            'publico' => null,
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Armando Reyes', 'Racing Club'],
                ['Juan Alejandro Elordi', 'Ferro Carril Oeste'],
                ['Ernesto Mattozzi', 'Estudiantil Porteño'],
                ['Francisco Carlos Olazar', 'Racing Club'],
                ['Juan Madero', 'Estudiantes de Buenos Aires'],
                ['Bleo Pedro Fournol', 'Boca Juniors'],
                ['Alberto Bernardino Ohaco', 'Racing Club'],
                ['Antonio Blanco', 'Rosario Central'],
                ['Alfredo Ángel Martín', 'Tigre'],
                ['Juan Nelusco Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [
                'Luis Alberto García', 'Francisco Gatica', 'Rodolfo Rojas', 'Juan Manuel Alvarado Rojas',
                'Héctor Baeza Díaz', 'Guillermo Cisternas Aranda', 'José Manuel Segundo Jeldes Orozco',
                'Hernando Bolados', 'Bartolo Muñoz Muñoz', 'Horacio Muñoz Muñoz', 'Julio Paredes',
            ],
            // «0-1, Bartolo Muñoz Muñoz · 1-1, Alberto Bernardino Ohaco», sin minutos.
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Bartolo Muñoz Muñoz', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Bernardino Ohaco', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'partidosdelaroja-1917-10-21' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee', 'notes'],
            ],
            // ✔ Nico, 2026-12-29: «agregá que erró Olazar».
            'nota' => 'Francisco Olazar erró un penal (Partidos de la Roja).',
            'dudas' => [
                'Albicelestes (que no se cita) pone «Miguel Madero» y el gol de Ohaco a los 49\'; la fuente, «Juan Madero» y sin minuto.',
                'Descanso 0-1 (la fuente): el importador no lo carga.',
            ],
        ],
    ],
];
