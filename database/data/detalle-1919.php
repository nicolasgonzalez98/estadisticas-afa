<?php

/*
 * ⭐ DETALLE DE LOS 13 OFICIALES DE 1919 (completa partidos-1919.php, cargado el 2026-12-29 con sólo el
 * resultado). ✔ Nico, 2026-12-29: «seguí con 1919».
 *
 * Mismo método que detalle-1918.php: se citan la guía de El Gráfico (1997) para la formación de
 * Argentina con clubes, la cancha y los goles, y el libro de Gabriel Mantz para la del rival; Nico coteja
 * las dos desde la app. La copia de trabajo es la ficha de Albicelestes de cada partido (no se cita; su
 * sha256 queda acá), que lista a los jugadores por apellido: el ORDEN EN CANCHA sale de la AUF (los seis
 * con Uruguay) y de RSSSF (los de la Copa América); el de los cuatro de Paraguay y el de Brasil del 01/06,
 * de la guía (fotos de Nico, 2027-01-02), que da también sus capitanes, árbitros y público; los capitanes de los otros ocho, también de la guía (✔ Nico). Los minutos que
 * la guía no da no se cargan, aunque la copia los traiga (✔ Nico, 2027-01-02). Las formaciones de Paraguay
 * y de Brasil del 01/06 van como la copia (por apellido): el libro de Mantz no se cotejó.
 *
 * En mayo jugaron dos equipos a la vez: uno la Copa América en Río y otro cuatro amistosos en Asunción.
 * Nombres de los jugadores como los escribe la copia; club como lo escribe su tabla «Player Details».
 * Local por la ciudad (✔ Nico); los de la Copa con Uruguay y Chile, en Río, sin local. La cancha de Río
 * es el Campo de la Liga Metropolitana (✔ Nico, 2026-12-29), como en 1908.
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
        // Copa América 1919: orden en cancha de las dos formaciones, árbitro, público y los minutos de los
        // goles de Brasil del 18/05 («1:0 Héitor Domingues 22, 2:0 Amílcar 57, … 3:1 Millon 77»).
        'rsssf-19safull' => [
            'tipo' => 'sitio',
            'title' => 'RSSSF — Southamerican Championship 1919',
            'url' => 'https://www.rsssf.org/tables/19safull.html',
            'author' => 'Martín Tabeira',
            'attribution' => 'Martín Tabeira (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Martín Tabeira and RSSSF 2000/13. You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-12-29',
            'snapshot' => 'rsssf/19safull.html',
            'sha256' => '7908ea1f44388b42512db56c5fb0160711672ad72ce29fae137ab48368e6f6ce',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; última actualización según la página: 4 Jan 2013.',
            'nota' => null,
        ],
        'auf-copa-america-brasil-1919uruguay-vs-argentina1919-05-13' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (copa-america-brasil-1919uruguay-vs-argentina1919-05-13)',
            'url' => 'https://www.auf.org.uy/copa-america-brasil-1919uruguay-vs-argentina1919-05-13/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/copa-america-brasil-1919uruguay-vs-argentina1919-05-13.html',
            'sha256' => '58234122ef7be7fdcb2d7ca1dfae27f756c94d75d7b39e8a8de2f8e4f0a19700',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19190718' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19190718)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19190718/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19190718.html',
            'sha256' => '0494b0addb528a36b7ccb6a67a7d7417d57c292941bdd45bfab4fe4c5f478ad0',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19190824' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19190824)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19190824/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19190824.html',
            'sha256' => 'ccbd06fe01f39faaec2180f35be993eb4d380b39b74caece4a50c88b0048374e',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistosoargentina-vs-uruguay1919-09-07' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistosoargentina-vs-uruguay1919-09-07)',
            'url' => 'https://www.auf.org.uy/amistosoargentina-vs-uruguay1919-09-07/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosoargentina-vs-uruguay1919-09-07.html',
            'sha256' => '54d1f3ef7ed5f16f85fbad534e359ddae1a7ba90c91264d58228a99ce468ba76',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19191019' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19191019)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19191019/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19191019.html',
            'sha256' => '03effc92b8a927afc9b24c9ac89ae5ff64c3719f9f1acf222130b7dbb4dc6a2c',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19191207' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19191207)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19191207/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19191207.html',
            'sha256' => 'be96d31ab774a0c2036490e76544b42d1c9d92e7e978fad6acd14d29f1061b93',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
    ],

    // El nombre de la copia queda como alias (como en 1917 y 1918).
    'nombres' => [
        'Nicolas Rofrano' => ['nombre' => 'Nicolás', 'apellido' => 'Rofrano'],
    ],

    // «Harry Hayes» es Juan Enrique «Harry» Hayes (✔ Nico, 2026-12-08).
    'personas' => [
        'Harry Hayes' => 'juan-enrique-hayes',
    ],

    // ✔ Nico, 2026-12-29: «sí, todos los mismos». Marcos Croce (12/07/1916) es el «Marcos Crocce» de la
    // AUF y del plantel de la Copa América 1917. Juan José Rithner, el árbitro del 19/10, es el que jugó.
    'mismas_personas' => [
        'pedro-calomino', 'carlos-isola', 'roberto-castagnola', 'edwin-clarcke', 'carlos-izaguirre',
        'alfredo-martin', 'pedro-martinez', 'ernesto-matozzi', 'juan-perinetti', 'armando-reyes',
        'atilio-badalini', 'jaime-chavin', 'antonio-cortella', 'nicolas-vivaldo', 'alberto-marcovecchio',
        'francisco-olazar', 'jose-laiolo', 'nicolas-rofrano', 'francisco-taggino', 'mario-busso',
        'delfin-lazcano', 'jose-alfredo-lopez', 'pascual-polimeni', 'jose-laguna', 'juan-francia',
        'ennis-hayes', 'juan-enrique-hayes', 'adolfo-heisinger', 'juan-madero', 'marcos-croce',
        'juan-jose-rithner',
    ],

    'canchas' => [
        'Estadio Laranjeiras' => 'campo-de-la-liga-metropolitana', // ✔ Nico, 2026-12-29; RSSSF «das Laranjeiras»
    ],

    'clubes' => [
        'Gimnasia y Esgrima Rosario' => 'gimnasia-y-esgrima-r',
    ],

    'completar' => [
        [
            'clave' => '1919-05-11-paraguay',
            'fecha' => '1919-05-11',
            'goles' => [5, 1],
            'copia' => ['albicelestes/1919/1919_paraguay-argentina.html', '9661af015b1f70512343092a81ac59c33d27df7ba829db685dc56f089da89e29'],
            'cancha' => 'Estadio de Puerto Sajonia',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Germán', 'apellido' => 'Guassone', 'pais' => 'AR'], // la guía «Ref: Germán Guassone (Argentina)»
            'publico' => 8000, // la guía
            // Orden en cancha: la guía (foto de Nico, 2027-01-02).
            'capitan' => 'José Alfredo López', // la guía «(c)» (foto de Nico, 2027-01-02)
            'argentina' => [
                ['Américo Tesoriere', 'Boca Juniors'],
                ['Roberto Sancet', 'Gimnasia y Esgrima LP'],
                ['Humberto Juan Recanatini', 'San Isidro'],
                ['José Alfredo López', 'Boca Juniors'],
                ['Mario Busso', 'Boca Juniors'],
                ['Luis Celico', 'Atlanta'],
                ['Alberto Bianatti', 'Eureka'],
                ['José Laguna', 'Huracán'],
                ['Juan Carlos Adet', 'Columbian'],
                ['Alberto Ochandío', 'Estudiantes'],
                ['Pascual Polimeni', 'Porteño'],
            ],
            'rival_formacion' => [ // orden: como la copia (por apellido)
                'Lazaro \'Mbaraca\' Avila', 'Manuel Fleitas Solich', 'Rufino Gorostiaga', 'Alfonso Massi',
                'Cesar Mena Porta', 'Miguel Angel Mena Porta', 'Venancio Paredes', 'Angel Portaluppi',
                'Arsenio Rodriguez', 'José D Talavera', 'Emiliano Valdez',
            ],
            // La guía da los goles sin minuto; los de la copia de trabajo no se cargan (✔ Nico, 2027-01-02).
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Pascual Polimeni', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'José Laguna', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'José Laguna', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Ochandío', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Ochandío', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'José D Talavera', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-05-13-uruguay',
            'fecha' => '1919-05-13',
            'goles' => [2, 3],
            'copia' => ['albicelestes/1919/1919_uruguay-argentina.html', 'a5367f6665e63d9f3ec52a876e50a0d73214f90052f2722fc918a816fb134d1b'],
            'cancha' => 'Estadio Laranjeiras',
            'local' => null, // en Río, ninguno de los dos
            'arbitro' => ['nombre' => 'Robert Lindsey', 'apellido' => 'Todd', 'pais' => 'GB', 'como_la_fuente' => 'Robert L. Todd', 'nota_de_alias' => 'Como lo escribe RSSSF (Copa América 1919).'], // RSSSF «Robert L. Todd ENG»; AUF «Robert Lindsey Todd (ENG)»
            'publico' => 18000, // RSSSF «(18,000)» y la AUF «Público: 18.000»
            // Orden en cancha: AUF y RSSSF (coinciden).
            'capitan' => 'Carlos Isola', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Antonio Cortella', 'Boca Juniors'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Eduardo Uslenghi', 'Porteño'],
                ['Pedro Martínez', 'Huracán'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['José Laiolo', 'River Plate'],
                ['Edwin Clarcke', 'Porteño'],
                ['Carlos Izaguirre', 'Porteño'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden: AUF y RSSSF
                'Cayetano Saporiti', 'Manuel Varela', 'Alfredo Foglino', 'Juan Delgado',
                'Alfredo Zibechi', 'José Vanzzino', 'José Pérez', 'Héctor Scarone',
                'Carlos Scarone', 'Isabelino Gradin', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Carlos Scarone', 'minuto' => 19, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Héctor Scarone', 'minuto' => 23, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Carlos Izaguirre', 'minuto' => 34, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Manuel Varela', 'minuto' => 79, 'tipo' => 'gol_en_contra'],
                ['lado' => 'rival', 'autor' => 'Isabelino Gradin', 'minuto' => 85, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-19safull' => ['referee', 'attendance'],
                'auf-copa-america-brasil-1919uruguay-vs-argentina1919-05-13' => ['referee', 'attendance'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-05-15-paraguay',
            'fecha' => '1919-05-15',
            'goles' => [3, 0],
            'copia' => ['albicelestes/1919/1919_paraguay-argentina-2.html', '3a7ee3fa6ecf4b4375eae3876ce6a3a0348d2ee066e71403d358f4259e64f604'],
            'cancha' => 'Estadio de Puerto Sajonia',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Germán', 'apellido' => 'Guassone', 'pais' => 'AR'], // la guía
            'publico' => 5000, // la guía
            // Orden en cancha: la guía (foto de Nico, 2027-01-02).
            'capitan' => 'José Alfredo López', // la guía «(c)» (foto de Nico, 2027-01-02)
            'argentina' => [
                ['Américo Tesoriere', 'Boca Juniors'],
                ['Carlos Alberto Gallo', 'Estudiantes LP'],
                ['Humberto Juan Recanatini', 'San Isidro'],
                ['José Alfredo López', 'Boca Juniors'],
                ['Mario Busso', 'Boca Juniors'],
                ['Luis Celico', 'Atlanta'],
                ['Delfin Lazcano', 'Estudiantes LP'],
                ['Ernesto Vieyro', 'Columbian'],
                ['Alberto Ochandío', 'Estudiantes'],
                ['Juan Carlos Adet', 'Columbian'],
                ['Pascual Polimeni', 'Porteño'],
            ],
            'rival_formacion' => [ // orden: como la copia (por apellido)
                'Lazaro \'Mbaraca\' Avila', 'Manuel Fleitas Solich', 'Rufino Gorostiaga', 'Alfonso Massi',
                'Cesar Mena Porta', 'Miguel Angel Mena Porta', 'Venancio Paredes', 'Angel Portaluppi',
                'Arsenio Rodriguez', 'José D Talavera', 'Emiliano Valdez',
            ],
            // La guía y la copia dan los goles sin minuto.
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Delfin Lazcano', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Ochandío', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Juan Carlos Adet', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-05-18-brasil',
            'fecha' => '1919-05-18',
            'goles' => [1, 3],
            'copia' => ['albicelestes/1919/1919_brazil-argentina.html', 'eefe4847a3266f6e420dc6ffbdc8824588ed7aebfe4923bf48b5d6f7c7596064'],
            'cancha' => 'Estadio Laranjeiras',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Robert Lindsey', 'apellido' => 'Todd', 'pais' => 'GB'], // RSSSF «Robert L. Todd ENG»
            'publico' => 22000, // RSSSF «(22,000)»
            // Orden en cancha: RSSSF.
            'capitan' => 'Carlos Isola', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Roberto Castagnola', 'Racing Club'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Eduardo Uslenghi', 'Porteño'],
                ['Pedro Martínez', 'Huracán'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Enrique Brichetto', 'Boca Juniors'],
                ['Edwin Clarcke', 'Porteño'],
                ['Carlos Izaguirre', 'Porteño'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden: RSSSF; nombres como la copia («MARCOS» en mayúsculas)
                'Marcos', 'Pindaro', 'Bianco', 'Pereira Sergio',
                'Amilcar', 'Fortes', 'Millon', 'Neco',
                'Arthur Friedenreich', 'Heitor Domingues', 'Silveyra Arnaldo',
            ],
            // La copia da los de Brasil sin minuto; RSSSF: «1:0 Héitor Domingues 22, 2:0 Amílcar 57, 2:1 Izaguirre 65, 3:1 Millon 77».
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Heitor Domingues', 'minuto' => 22, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Amilcar', 'minuto' => 57, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Carlos Izaguirre', 'minuto' => 65, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Millon', 'minuto' => 77, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-19safull' => ['referee', 'attendance', 'events'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-05-21-paraguay',
            'fecha' => '1919-05-21',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1919/1919_paraguay-argentina-4.html', 'b67e895d4e8c36f477b063324afb2d17b8aca86b35d418a0ba9f130d4adc8f1a'],
            'cancha' => 'Estadio de Puerto Sajonia',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Francisco', 'apellido' => 'Andreu', 'pais' => 'PY'], // la guía «Ref: Francisco Andreu (Paraguay)»
            'publico' => 5000, // la guía
            // Orden en cancha: la guía (foto de Nico, 2027-01-02).
            'capitan' => 'José Alfredo López', // la guía «(c)» (foto de Nico, 2027-01-02)
            'argentina' => [
                ['Américo Tesoriere', 'Boca Juniors'],
                ['Carlos Alberto Gallo', 'Estudiantes LP'],
                ['Humberto Juan Recanatini', 'San Isidro'],
                ['José Alfredo López', 'Boca Juniors'],
                ['Mario Busso', 'Boca Juniors'],
                ['Luis Celico', 'Atlanta'],
                ['Alberto Bianatti', 'Eureka'],
                ['José Laguna', 'Huracán'],
                ['Alberto Ochandío', 'Estudiantes'],
                ['Juan Carlos Adet', 'Columbian'],
                ['Pascual Polimeni', 'Porteño'],
            ],
            'rival_formacion' => [ // orden: como la copia (por apellido)
                'Lazaro \'Mbaraca\' Avila', 'Manuel Fleitas Solich', 'Rufino Gorostiaga', 'Alfonso Massi',
                'Cesar Mena Porta', 'Miguel Angel Mena Porta', 'Venancio Paredes', 'Angel Portaluppi',
                'Arsenio Rodriguez', 'José D Talavera', 'Emiliano Valdez',
            ],
            // La guía da los goles sin minuto; los de la copia de trabajo no se cargan (✔ Nico, 2027-01-02).
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Miguel Angel Mena Porta', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Juan Carlos Adet', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Ochandío', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-05-22-chile',
            'fecha' => '1919-05-22',
            'goles' => [4, 1],
            'copia' => ['albicelestes/1919/1919_argentina-chile.html', 'd933132de94b59d80312a5920c1461b58a61fadc9c2b3fd48d23a31916f55567'],
            'cancha' => 'Estadio Laranjeiras',
            'local' => null, // en Río, ninguno de los dos
            'arbitro' => ['nombre' => 'Joaquim Antônio', 'apellido' => 'Leite de Castro', 'pais' => 'BR'], // RSSSF «Joaquim Antônio Leite de Castro BRA»
            'publico' => 15000, // RSSSF «(15,000)»
            // Orden en cancha: RSSSF.
            'capitan' => 'Carlos Isola', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Roberto Castagnola', 'Racing Club'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Roberto Felices', 'Gimnasia y Esgrima LP'],
                ['Pedro Martínez', 'Huracán'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Alfredo Martín', 'Boca Juniors'],
                ['Edwin Clarcke', 'Porteño'],
                ['Carlos Izaguirre', 'Porteño'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden: RSSSF; nombres como la copia
                'Manuel Guerrero', 'Pedro Gatica', 'Ulises Poirier', 'Hector Baeza',
                'Carlos González', 'Aurelio Dominguez', 'Carlos Del Rio', 'Horacio Munoz',
                'Eufemio Fuentes', 'Alfredo France', 'Guillermo Frez',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Edwin Clarcke', 'minuto' => 10, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Carlos Izaguirre', 'minuto' => 13, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Edwin Clarcke', 'minuto' => 23, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Alfredo France', 'minuto' => 33, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Edwin Clarcke', 'minuto' => 62, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-19safull' => ['referee', 'attendance'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-05-24-paraguay',
            'fecha' => '1919-05-24',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1919/1919_paraguay-argentina-5.html', '4789ca7ec257569093c2f35b961645ffbf96374563c732fcc90f134597ebb8ae'],
            'cancha' => 'Estadio de Puerto Sajonia',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Plutarco', 'apellido' => 'Recalde', 'pais' => 'PY'], // la guía «Ref: Plutarco Recalde (Paraguay)»
            'publico' => 8000, // la guía
            // Orden en cancha: la guía (foto de Nico, 2027-01-02).
            'capitan' => 'José Alfredo López', // la guía «(c)» (foto de Nico, 2027-01-02)
            'argentina' => [
                ['Américo Tesoriere', 'Boca Juniors'],
                ['Carlos Alberto Gallo', 'Estudiantes LP'],
                ['Ernesto Vieyro', 'Columbian'],
                ['José Alfredo López', 'Boca Juniors'],
                ['Mario Busso', 'Boca Juniors'],
                ['Luis Celico', 'Atlanta'],
                ['Alberto Bianatti', 'Eureka'],
                ['José Laguna', 'Huracán'],
                ['Alberto Ochandío', 'Estudiantes'],
                ['Juan Carlos Adet', 'Columbian'],
                ['Pascual Polimeni', 'Porteño'],
            ],
            'rival_formacion' => [],
            // Ni la guía ni la copia traen la formación de Paraguay ni el autor de su gol.
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Alberto Bianatti', 'minuto' => 74, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Ochandío', 'minuto' => 79, 'tipo' => 'gol'],
            ],
            'goles_sin_autor' => ['rival' => 1],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee', 'attendance'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-06-01-brasil',
            'fecha' => '1919-06-01',
            'goles' => [3, 3],
            'copia' => ['albicelestes/1919/1919_brazil-argentina-2.html', 'c431031c19f88a7d48b92d1d3f2b836fe8168dce9bee1036acdc3fe5df752fbe'],
            'cancha' => 'Estadio Laranjeiras',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Ángel', 'apellido' => 'Minoli', 'pais' => 'UY'], // la guía «Ref: Angel Minoli (Uruguay)»
            'publico' => 30000, // la guía
            // Orden en cancha: la guía (foto de Nico, 2027-01-02).
            'capitan' => 'Carlos Isola', // la guía «(c)» (foto de Nico, 2027-01-02)
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Roberto Castagnola', 'Racing Club'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Eduardo Uslenghi', 'Porteño'],
                ['Pedro Martínez', 'Huracán'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['José Laiolo', 'River Plate'],
                ['Edwin Clarcke', 'Porteño'],
                ['Nicolas Rofrano', 'River Plate'],
                ['Francisco Taggino', 'River Plate'],
            ],
            'rival_formacion' => [ // orden: como la copia (por apellido)
                'Martins', 'Arlindo I', 'Bianco', 'Carregal',
                'Dionisio', 'Domingues Haroldo', 'Heitor Domingues', 'Lais',
                'Millon', 'Palamone', 'Picagli',
            ],
            // La guía da sólo el minuto de Laiolo (80'); los de la copia de trabajo no se cargan (✔ Nico, 2027-01-02). Los de Brasil, sin minuto.
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Edwin Clarcke', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ernesto Matozzi', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'José Laiolo', 'minuto' => 80, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Arlindo I', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Arlindo I', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Domingues Haroldo', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-07-18-uruguay',
            'fecha' => '1919-07-18',
            'goles' => [1, 4],
            'copia' => ['albicelestes/1919/1919_uruguay-argentina-2.html', '3c9bc3b619b5905e6f935ba63667ecec2f9e3be0c38d3d9040918383d9850b44'],
            'cancha' => 'Parque Pereira',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Martín', 'apellido' => 'Aphesteguy', 'pais' => 'UY'], // RSSSF «M.Aphesteguy (URU)»; AUF «Martín Aphesteguy (URU)»
            'publico' => null,
            // Orden en cancha: AUF.
            'capitan' => 'Harry Hayes', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Guillermo Magistretti', 'Tigre'],
                ['Juan Madero', 'Estudiantes'],
                ['Agustin Alberti', 'Huracán'],
                ['Luis Cilley', 'San Isidro'],
                ['Eduardo Uslenghi', 'Porteño'],
                ['Pedro Martínez', 'Huracán'],
                ['Adolfo Heisinger', 'Tigre'],
                ['Carlos Izaguirre', 'Porteño'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ennis Hayes', 'Rosario Central'],
                ['Juan Francia', 'Newell\'s'],
            ],
            'rival_formacion' => [ // orden: AUF
                'Vicente Clavijo', 'Manuel Varela', 'Alfredo Foglino', 'Juan Delgado',
                'Alfredo Zibechi', 'Pascual Ruotta', 'Pascual Somma', 'Héctor Scarone',
                'José M Villar', 'Ángel Romano', 'Omar Perez',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Héctor Scarone', 'minuto' => 1, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Omar Perez', 'minuto' => 17, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Héctor Scarone', 'minuto' => 22, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Ángel Romano', 'minuto' => 24, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ennis Hayes', 'minuto' => 83, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19190718' => ['referee'],
                'rsssf-honoruru' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-08-24-uruguay',
            'fecha' => '1919-08-24',
            'goles' => [1, 2],
            'copia' => ['albicelestes/1919/1919_uruguay-argentina-3.html', '358991ce349bbc4b8096c99ee0d78e87414a0ae0c7f96eb2be223b1b511e1913'],
            'cancha' => 'Parque Pereira',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Ángel', 'apellido' => 'Minoli', 'pais' => 'UY'], // RSSSF «A.Minoli (URU)»; AUF «Ángel Minoli (URU)»
            'publico' => null,
            // Orden en cancha: AUF (que escribe «Marcos Crocce»).
            'capitan' => 'Pedro Calomino', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Marcos Croce', 'Racing Club'],
                ['Roberto Castagnola', 'Racing Club'],
                ['Humberto Juan Recanatini', 'San Isidro'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Francisco Olázar', 'Racing Club'],
                ['Jacobo Urso', 'San Lorenzo'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Albérico Zabaleta', 'Racing Club'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Nicolás Vivaldo', 'Racing Club'],
                ['Inocencio Alzua', 'San Isidro'],
            ],
            'rival_formacion' => [ // orden: AUF
                'Vicente Clavijo', 'Abraham Rebori', 'Alfredo Foglino', 'Pascual Ruotta',
                'Alfredo Zibechi', 'José Vanzzino', 'José Pérez', 'Ángel Romano',
                'José Piendibene', 'José M Villar', 'Omar Perez',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Humberto Juan Recanatini', 'minuto' => 16, 'tipo' => 'gol_en_contra'],
                ['lado' => 'rival', 'autor' => 'Roberto Castagnola', 'minuto' => 27, 'tipo' => 'gol_en_contra'],
                ['lado' => 'argentina', 'autor' => 'Francisco Olázar', 'minuto' => 55, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19190824' => ['referee'],
                'rsssf-newton-det' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-09-07-uruguay',
            'fecha' => '1919-09-07',
            'goles' => [1, 2],
            'copia' => ['albicelestes/1919/1919_argentina-uruguay.html', '368543917981b9e9ee1d766a8f943720e4853c20da9cb58590b9aa523df85aea'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Ricardo', 'apellido' => 'Palma', 'pais' => 'AR'], // AUF «Ricardo Palma (ARG)»
            'publico' => null,
            // Orden en cancha: AUF.
            'capitan' => 'Francisco Olázar', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Emilio Araya', 'Gimnasia y Esgrima Rosario'],
                ['Roberto Castagnola', 'Racing Club'],
                ['Humberto Juan Recanatini', 'San Isidro'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Francisco Olázar', 'Racing Club'],
                ['Enrique Macchiavello', 'Racing Club'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Atilio Badalini', 'Newell\'s'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Alberto Ochandío', 'Estudiantes'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden: AUF
                'Vicente Clavijo', 'Manuel Varela', 'Alfredo Foglino', 'Pascual Ruotta',
                'Alfredo Zibechi', 'José Vanzzino', 'Americo Carbone', 'Héctor Scarone',
                'Ángel Romano', 'Isabelino Gradin', 'Pascual Somma',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Héctor Scarone', 'minuto' => 30, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Héctor Scarone', 'minuto' => 42, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Atilio Badalini', 'minuto' => 56, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistosoargentina-vs-uruguay1919-09-07' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-10-19-uruguay',
            'fecha' => '1919-10-19',
            'goles' => [6, 1],
            'copia' => ['albicelestes/1919/1919_argentina-uruguay-2.html', '7cd6c2a78d853e34d336a3993e6e26e6633ab0e5adca7064490a707e3db8f371'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Juan José', 'apellido' => 'Rithner', 'pais' => 'AR'], // RSSSF «J.J.Rithner (ARG)»; AUF «Juan José Rithner (ARG)»; es el que jugó de 1910 a 1916 (✔ Nico, 2026-12-29)
            'publico' => null,
            // Orden en cancha: AUF. Uruguay con los nombres de la AUF donde la copia los trae rotos («Atilio Minol», «Desioeno Seijas»).
            'capitan' => 'Emilio Araya', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Emilio Araya', 'Gimnasia y Esgrima Rosario'],
                ['Carlos Alberto Gallo', 'Estudiantes LP'],
                ['Humberto Juan Recanatini', 'Sportivo Almagro'],
                ['Antonio Cortella', 'Boca Juniors'],
                ['Eduardo Uslenghi', 'Porteño'],
                ['Ernesto Celli', 'Newell\'s'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Julio Libonatti', 'Newell\'s'],
                ['Atilio Badalini', 'Newell\'s'],
                ['Nicolás Vivaldo', 'Porteño'],
                ['Jaime Chavín', 'Huracán'],
            ],
            'rival_formacion' => [ // orden: AUF
                'Manuel Beloutas', 'Atilio Minoli', 'Alfredo Foglino', 'Desiderio Seijas',
                'Alfredo Zibechi', 'Pascual Ruotta', 'Pascual Somma', 'Americo Carbone',
                'Arturo Fraga', 'Ángel Romano', 'Rodolfo Maran',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Julio Libonatti', 'minuto' => 11, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ernesto Celli', 'minuto' => 63, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Nicolás Vivaldo', 'minuto' => 68, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Arturo Fraga', 'minuto' => 72, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Jaime Chavín', 'minuto' => 73, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Julio Libonatti', 'minuto' => 80, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Julio Libonatti', 'minuto' => 83, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19191019' => ['referee'],
                'rsssf-honorarg' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1919-12-07-uruguay',
            'fecha' => '1919-12-07',
            'goles' => [2, 4],
            'copia' => ['albicelestes/1919/1919_uruguay-argentina-4.html', 'aab0d22d052e1dee1e8a295a9f637bcf0705ca4023f60db22c88b723668e85eb'],
            'cancha' => 'Parque Pereira',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Ricardo', 'apellido' => 'Vallarino', 'pais' => 'UY'], // AUF «Ricardo Vallarino (URU)»
            'publico' => null,
            // Orden en cancha: AUF.
            'capitan' => 'Pedro Calomino', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Emilio Araya', 'Gimnasia y Esgrima Rosario'],
                ['Carlos Alberto Gallo', 'Newell\'s'],
                ['Adolfo Celli', 'Newell\'s'],
                ['Ernesto Celli', 'Newell\'s'],
                ['Eduardo Uslenghi', 'Porteño'],
                ['Pedro Martínez', 'Huracán'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Julio Libonatti', 'Newell\'s'],
                ['Atilio Badalini', 'Newell\'s'],
                ['Alfredo Martín', 'Boca Juniors'],
                ['Jaime Chavín', 'Huracán'],
            ],
            'rival_formacion' => [ // orden: AUF
                'Vicente Clavijo', 'José Benincasa', 'Alfredo Foglino', 'Pascual Ruotta',
                'Alfredo Zibechi', 'José Vanzzino', 'José Pérez', 'Héctor Scarone',
                'José Piendibene', 'Ángel Romano', 'Antonio Campolo',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 18, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 47, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Julio Libonatti', 'minuto' => 51, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Héctor Scarone', 'minuto' => 58, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Atilio Badalini', 'minuto' => 67, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 79, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19191207' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
    ],
];
