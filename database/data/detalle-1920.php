<?php

/*
 * ⭐ DETALLE DE LOS 6 OFICIALES DE 1920 (completa partidos-1920.php, cargado el 2027-01-02 con sólo el
 * resultado). ✔ Nico, 2027-01-02: «seguí con 1920».
 *
 * Mismo método que detalle-1919.php: se citan la guía de El Gráfico (1997) para la formación de
 * Argentina con clubes, la cancha y los goles, y el libro de Gabriel Mantz para la del rival. La copia de
 * trabajo es la ficha de Albicelestes de cada partido (no se cita), que lista a los jugadores por
 * apellido: el ORDEN EN CANCHA sale de la AUF (los tres con Uruguay por las copas) y de RSSSF (los de la
 * Copa América; el 12/09 coincide con la AUF y el 20/09 con Partidos de la Roja). Capitanes, de la guía
 * (✔ Nico, 2027-01-02: Calomino en cinco y Badalini el 25/09).
 *
 * Nombres como los escribe la copia, salvo los que Nico corrigió con la guía (Antonio De Miguel, Rodolfo
 * Bruzzone: el de la copia queda como alias; Manuel Dellavalle, de Belgrano (Córdoba), y Antonio
 * Sacarella quedan como la copia). Local por la ciudad (✔ Nico); los de la Copa con Uruguay y Brasil, en
 * Viña del Mar, sin local. Uruguay, con «Andrés Ravera» como la AUF (la copia: «Andras»), como Sadi Couture.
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
        // Copa América 1920: orden en cancha de las dos formaciones, árbitro, público y el penal que Legnazzi
        // le atajó a Calomino el 12/09 («61 Legnazzi saved a penalty by Calomino»).
        'rsssf-20safull' => [
            'tipo' => 'sitio',
            'title' => 'RSSSF — Southamerican Championship 1920',
            'url' => 'https://www.rsssf.org/tables/20safull.html',
            'author' => 'Martín Tabeira',
            'attribution' => 'Martín Tabeira (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Martín Tabeira and RSSSF 2000/19. You are free to copy this document in whole or part provided that proper acknowledgement is given to the authors. All rights reserved.',
            'license_checked_on' => '2027-01-02',
            'snapshot' => 'rsssf/20safull.html',
            'sha256' => 'e4f8e86a910acea119bfd7f331a49188776e23bd93ab87166aeb4c156192fea9',
            'copiada_el' => '2027-01-02',
            'copia_nota' => 'Bajada con curl; última actualización según la página: 25 Jul 2019.',
            'nota' => null,
        ],
        // La cancha del 25/07 y del 08/08/1920 (la pasó Nico, 2027-01-02): «El primer partido de la Selección
        // Argentina en este estadio se jugó el 25 de julio de 1920».
        'wikipedia-es-estadio-sportivo-barracas' => [
            'tipo' => 'sitio',
            'title' => 'Wikipedia (español) — Estadio Sportivo Barracas',
            'url' => 'https://es.wikipedia.org/wiki/Estadio_Sportivo_Barracas',
            'author' => null,
            'attribution' => 'Colaboradores de Wikipedia',
            'tier' => 'terciaria',
            'license_text' => 'Creative Commons Atribución-CompartirIgual 4.0 Internacional (CC BY-SA 4.0).',
            'license_checked_on' => '2027-01-02',
            'snapshot' => 'wikipedia/es-estadio-sportivo-barracas.html',
            'sha256' => '5d0d36e36df5182803cc44de48bb01ebb30e048f6a6037f4440a675547f16575',
            'copiada_el' => '2027-01-02',
            'copia_nota' => 'Bajada con curl. Revisión 169610201.',
            'nota' => null,
        ],
        // Nacimiento y fallecimiento de Dellavalle (✔ Nico, 2027-01-02: «cargalos desde wikipedia»):
        // «Miguel Delavalle (Córdoba, Argentina; 1 de diciembre de 1898 – Córdoba, Argentina; 22 de noviembre
        // de 1932)». El club, Belgrano (Córdoba), también de acá.
        'wikipedia-es-miguel-delavalle' => [
            'tipo' => 'sitio',
            'title' => 'Wikipedia (español) — Miguel Delavalle',
            'url' => 'https://es.wikipedia.org/wiki/Miguel_Delavalle',
            'author' => null,
            'attribution' => 'Colaboradores de Wikipedia',
            'tier' => 'terciaria',
            'license_text' => 'Creative Commons Atribución-CompartirIgual 4.0 Internacional (CC BY-SA 4.0).',
            'license_checked_on' => '2027-01-02',
            'snapshot' => 'wikipedia/es-miguel-delavalle.html',
            'sha256' => '766340f6f2c4ee123a2f0becb8884f5570e0c0d9e8d08268a64f48fe7dd536e0',
            'copiada_el' => '2027-01-02',
            'copia_nota' => 'Bajada con curl. Revisión 174742506.',
            'nota' => null,
        ],
        // Chile 1-1 Argentina del 20/09/1920: el gol de Bolados a los 30' y el árbitro.
        'partidosdelaroja-1920-09-20' => [
            'tipo' => 'sitio',
            'title' => 'Partidos de la Roja — [20/09/1920] Chile-Argentina | 1:1',
            'url' => 'https://www.partidosdelaroja.com/1970/01/20091920-chile-argentina-11.html',
            'author' => null,
            'attribution' => 'Partidos de la Roja',
            'tier' => 'secundaria',
            'license_text' => 'Creative Commons Atribución-CompartirIgual 4.0 Internacional (CC BY-SA 4.0). Según el pie de la página.',
            'license_checked_on' => '2027-01-02',
            'snapshot' => 'partidosdelaroja/20091920-chile-argentina-11.html',
            'sha256' => '9a1ba546de9b6b27486b1155ef6640aef234f907f536f3ce4b3274328ee09297',
            'copiada_el' => '2027-01-02',
            'copia_nota' => 'Bajada con curl.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19200718' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19200718)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19200718/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19200718.html',
            'sha256' => '1c2a73321a85ef3045f2444a06f12a2d65bbf79168fb85b25bbbfb8932e7e79b',
            'copiada_el' => '2027-01-02',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19200625' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19200625)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19200625/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19200625.html',
            'sha256' => '5d6dcff725ebbc4281f6f0c64fa672f88b95c56e9e0d3bc7f1bd4183fda856cd',
            'copiada_el' => '2027-01-02',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19200808' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19200808)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19200808/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19200808.html',
            'sha256' => '0ce5edd0a46ab2575689defc6febee5a42f8d5becbc2a78d886709d5f9ea8118',
            'copiada_el' => '2027-01-02',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
        'auf-copa-america-chile-1920uruguay-vs-argentina1920-09-12' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (copa-america-chile-1920uruguay-vs-argentina1920-09-12)',
            'url' => 'https://www.auf.org.uy/copa-america-chile-1920uruguay-vs-argentina1920-09-12/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/copa-america-chile-1920uruguay-vs-argentina1920-09-12.html',
            'sha256' => '4e2475ff122f54c0730d91303a0003b0dfcd294ed00a0e1f1f795503572d54ce',
            'copiada_el' => '2027-01-02',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro y la formación en esta copia.',
            'nota' => null,
        ],
    ],

    // ✔ Nico, 2027-01-02, con la guía. El nombre de la copia queda como alias.
    'nombres' => [
        'Antonio Miguel' => ['nombre' => 'Antonio', 'apellido' => 'De Miguel'], // RSSSF y la AUF: «De Miguel»
        'Roberto Bruzzone' => ['nombre' => 'Rodolfo', 'apellido' => 'Bruzzone'], // RSSSF y la AUF: «Rodolfo»
        // ✔ Nico, 2027-01-02: Manuel, «conocido principalmente como Miguel Dellavalle o Miguel Delavalle»
        // (livefutbol, que no deja bajar la página). Miguel en RSSSF («Miguel DELLAVALLE») y Wikipedia.
        'Manuel Dellavalle' => ['nombre' => 'Manuel', 'apellido' => 'Dellavalle', 'apodo' => 'Miguel'],
    ],

    // ✔ Nico, 2027-01-02: «sí, todos los mismos».
    'mismas_personas' => [
        'atilio-badalini', 'antonio-cortella', 'pedro-calomino', 'julio-libonatti', 'eduardo-uslenghi',
        'americo-tesoriere', 'adolfo-celli', 'edwin-clarcke', 'jorge-calandra',
    ],

    // ✔ Nico, 2027-01-02: «pone que es de Belgrano. Aclara que la guía dice Instituto de Córdoba». Belgrano
    // (Córdoba) como RSSSF («Miguel DELLAVALLE  Belgrano (Córdoba)», 20safull) y Wikipedia («Jugó toda su
    // carrera con el CA Belgrano de 1915 a 1922», copia wikipedia/es-miguel-delavalle.html); la guía (y la
    // copia de trabajo: «Instituto Córdoba») lo ponen en Instituto: va en la nota de los tres partidos.
    'clubes_nuevos' => [
        'Belgrano (Córdoba)' => [],
    ],
    'clubes' => [
        'Tiro Federal' => 'tiro-federal-r', // como en 1911-1916 (✔ Nico)
    ],

    // ✔ Nico, 2027-01-02: «cargalos desde wikipedia».
    'datos_de_personas' => [
        'manuel-dellavalle' => [
            'fuente' => 'wikipedia-es-miguel-delavalle',
            'nacimiento' => '1898-12-01', 'lugar_de_nacimiento' => 'Córdoba, Argentina',
            'fallecimiento' => '1932-11-22', 'lugar_de_fallecimiento' => 'Córdoba, Argentina',
        ],
    ],

    'notas_de_personas' => [
        'manuel-dellavalle' => 'Conocido como Miguel Dellavalle (RSSSF) o Miguel Delavalle (Wikipedia). Jugaba en Belgrano (Córdoba), según RSSSF y Wikipedia; la guía de El Gráfico (1997) lo pone en Instituto (Córdoba).',
    ],

    'completar' => [
        [
            'clave' => '1920-07-18-uruguay',
            'fecha' => '1920-07-18',
            'goles' => [0, 2],
            'copia' => ['albicelestes/1920/1920_uruguay-argentina.html', '126a6251899aeac16b181853131e46a57a28a3fe4232835cbda5a3c096f82a6a'],
            'cancha' => 'Parque Central',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Martín', 'apellido' => 'Aphesteguy', 'pais' => 'UY'], // RSSSF «M.Aphesteguy (URU)»; AUF «Martín Aphesteguy (URU)»
            'publico' => null,
            // Orden en cancha: AUF.
            'capitan' => 'Pedro Calomino', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Octavio Díaz', 'Rosario Central'],
                ['Juan Salvador Presta', 'Porteño'],
                ['Adolfo Celli', 'Newell\'s'],
                ['Francisco Ballart', 'Tiro Federal'],
                ['Antonio Sacarella', 'Lanús'],
                ['Ernesto Scoffano', 'Lanús'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Julio Libonatti', 'Newell\'s'],
                ['José Fausto Lucarelli', 'Banfield'],
                ['Raul Echeverria', 'Estudiantes LP'],
                ['Jorge Calandra', 'Estudiantes LP'],
            ],
            'rival_formacion' => [ // orden: AUF; «Andrés Ravera» como la AUF (la copia: «Andras»)
                'Juan Legnazzi', 'José Benincasa', 'Alfredo Foglino', 'Pascual Ruotta',
                'Juan Delgado', 'Andrés Ravera', 'Pascual Somma', 'Héctor Scarone',
                'José Piendibene', 'Ángel Romano', 'Antonio Campolo',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Héctor Scarone', 'minuto' => 18, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Ángel Romano', 'minuto' => 56, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19200718' => ['referee'],
                'rsssf-honoruru' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1920-07-25-uruguay',
            'fecha' => '1920-07-25',
            'goles' => [1, 3],
            'copia' => ['albicelestes/1920/1920_argentina-uruguay.html', '6347ca634b75eda08be57bd5b478766ed8f410d224a66ba4d2e2efdef2ded0bc'],
            'cancha' => 'Estadio del C. Sportivo Barracas',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Calixto', 'apellido' => 'Gardi', 'pais' => 'AR'], // RSSSF «C.Garde (ARG)»; AUF «Calixto Gardi (ARG)» (la dirección de su ficha dice 0625, la página 25/07/1920)
            'publico' => null,
            // Orden en cancha: AUF.
            'capitan' => 'Pedro Calomino', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Octavio Díaz', 'Rosario Central'],
                ['Antonio Cortella', 'Boca Juniors'],
                ['Adolfo Celli', 'Newell\'s'],
                ['Alberto Latorre Lelong', 'Estudiantes LP'],
                ['Juan Salvador Presta', 'Porteño'],
                ['Norberto Carabelli', 'Huracán'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Julio Libonatti', 'Newell\'s'],
                ['Edwin Clarcke', 'Porteño'],
                ['José Fausto Lucarelli', 'Banfield'],
                ['Antonio Miguel', 'Newell\'s'],
            ],
            'rival_formacion' => [ // orden: AUF
                'Juan Legnazzi', 'José Benincasa', 'Alfredo Foglino', 'Pascual Ruotta',
                'Juan Delgado', 'Andrés Ravera', 'Pascual Somma', 'Héctor Scarone',
                'José Piendibene', 'Ángel Romano', 'Antonio Campolo',
            ],
            // El gol de Clarcke a los 46', como la guía (la AUF: 1').
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Ángel Romano', 'minuto' => 6, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Pascual Somma', 'minuto' => 33, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Edwin Clarcke', 'minuto' => 46, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 85, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19200625' => ['referee'],
                'rsssf-newton-det' => ['referee'],
                'wikipedia-es-estadio-sportivo-barracas' => ['venue'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1920-08-08-uruguay',
            'fecha' => '1920-08-08',
            'goles' => [1, 0],
            'copia' => ['albicelestes/1920/1920_argentina-uruguay-2.html', '07a496aa2faf66159c9773ea01599ddae1a19d5c4e9f222beab60047dacced5c'],
            'cancha' => 'Estadio del C. Sportivo Barracas',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Fernando', 'apellido' => 'Diez', 'pais' => 'AR'], // RSSSF «F.Diez (ARG)»; AUF «Fernando Diez (ARG)»
            'publico' => null,
            // Orden en cancha: AUF.
            'capitan' => 'Pedro Calomino', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Ernesto Kiessel', 'Huracán'],
                ['Antonio Cortella', 'Boca Juniors'],
                ['Florindo Bearzotti', 'Belgrano de Rosario'],
                ['Angel Frumento', 'Banfield'],
                ['Manuel Dellavalle', 'Belgrano (Córdoba)'],
                ['Eduardo Uslenghi', 'Porteño'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Julio Libonatti', 'Newell\'s'],
                ['Atilio Badalini', 'Newell\'s'],
                ['José Fausto Lucarelli', 'Banfield'],
                ['Antonio Miguel', 'Newell\'s'],
            ],
            'rival_formacion' => [ // orden: AUF
                'Juan Legnazzi', 'Antonio Urdinaran', 'Alfredo Foglino', 'Pascual Ruotta',
                'Juan Delgado', 'Andrés Ravera', 'Pascual Somma', 'Ángel Romano',
                'José Piendibene', 'Isabelino Gradin', 'Antonio Campolo',
            ],
            'nota' => 'La guía de El Gráfico (1997) pone a Manuel Dellavalle en Instituto (Córdoba); RSSSF y Wikipedia, en Belgrano (Córdoba).',
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Pedro Calomino', 'minuto' => 86, 'tipo' => 'penal_convertido'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19200808' => ['referee'],
                'rsssf-honorarg' => ['referee'],
                'wikipedia-es-estadio-sportivo-barracas' => ['venue'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1920-09-12-uruguay',
            'fecha' => '1920-09-12',
            'goles' => [1, 1],
            'copia' => ['albicelestes/1920/1920_argentina-uruguay-3.html', '17db9d2a4363678f9342f138822bac0fcf007efcc6cd698a49dbb2f1afa5831e'],
            'cancha' => 'Valparaíso Sporting Club',
            'local' => null, // en Viña del Mar, ninguno de los dos
            'arbitro' => ['nombre' => 'Francisco', 'apellido' => 'Jiménez', 'pais' => 'CL'], // RSSSF «Francisco Jiménez CHI»; AUF ídem
            'publico' => 17000, // RSSSF «(17,000)» y la AUF «Público: 17.000»
            // Orden en cancha: RSSSF y la AUF (coinciden).
            'capitan' => 'Pedro Calomino', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Américo Tesoriere', 'Boca Juniors'],
                ['Antonio Cortella', 'Boca Juniors'],
                ['Florindo Bearzotti', 'Belgrano de Rosario'],
                ['Angel Frumento', 'Banfield'],
                ['Manuel Dellavalle', 'Belgrano (Córdoba)'],
                ['Eduardo Uslenghi', 'Porteño'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Julio Libonatti', 'Newell\'s'],
                ['Atilio Badalini', 'Newell\'s'],
                ['Raul Echeverria', 'Estudiantes LP'],
                ['Antonio Miguel', 'Newell\'s'],
            ],
            'rival_formacion' => [ // orden: RSSSF y la AUF
                'Juan Legnazzi', 'Antonio Urdinaran', 'Alfredo Foglino', 'Pascual Ruotta',
                'Alfredo Zibechi', 'Andrés Ravera', 'Pascual Somma', 'José Pérez',
                'José Piendibene', 'Ángel Romano', 'Antonio Campolo',
            ],
            // Nota del penal: ✔ Nico, 2027-01-02 («sí, citando a RSSSF»).
            'nota' => 'Según RSSSF, Juan Legnazzi le atajó un penal a Pedro Calomino a los 61\'. La guía de El Gráfico (1997) pone a Manuel Dellavalle en Instituto (Córdoba); RSSSF y Wikipedia, en Belgrano (Córdoba).',
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 10, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Raul Echeverria', 'minuto' => 75, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-20safull' => ['referee', 'attendance', 'notes'],
                'auf-copa-america-chile-1920uruguay-vs-argentina1920-09-12' => ['referee', 'attendance'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1920-09-20-chile',
            'fecha' => '1920-09-20',
            'goles' => [1, 1],
            'copia' => ['albicelestes/1920/1920_chile-argentina.html', 'a47a74ea02d0628c454d56ca4b7fb03a107723ee720220b8858e3542ba5f86de'],
            'cancha' => 'Valparaíso Sporting Club',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'João', 'apellido' => 'De María', 'pais' => 'BR'], // RSSSF «João De María BRA»; Partidos de la Roja «João de Maria»
            'publico' => 16000, // RSSSF «(16,000)»
            // Orden en cancha: RSSSF y Partidos de la Roja (coinciden).
            'capitan' => 'Pedro Calomino', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Américo Tesoriere', 'Boca Juniors'],
                ['Antonio Cortella', 'Boca Juniors'],
                ['Florindo Bearzotti', 'Belgrano de Rosario'],
                ['Angel Frumento', 'Banfield'],
                ['Manuel Dellavalle', 'Belgrano (Córdoba)'],
                ['Eduardo Uslenghi', 'Porteño'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Julio Libonatti', 'Newell\'s'],
                ['Atilio Badalini', 'Newell\'s'],
                ['José Fausto Lucarelli', 'Banfield'],
                ['Antonio Miguel', 'Newell\'s'],
            ],
            'rival_formacion' => [ // orden: RSSSF y Partidos de la Roja; nombres como la copia
                'Manuel Guerrero', 'Pedro Vergara', 'Ulises Poirier', 'Humberto Elgueta',
                'Victor Toro', 'Ramon Unzaga', 'Victor Varas', 'Aurelio Dominguez',
                'Hernando Bolados', 'Alfredo France', 'Horacio Munoz',
            ],
            // El gol de Chile: Bolados 30', como RSSSF y Partidos de la Roja (✔ Nico, 2027-01-02); la copia de trabajo se lo da a Aurelio Domínguez, sin minuto.
            'nota' => 'La guía de El Gráfico (1997) pone a Manuel Dellavalle en Instituto (Córdoba); RSSSF y Wikipedia, en Belgrano (Córdoba).',
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Manuel Dellavalle', 'minuto' => 13, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Hernando Bolados', 'minuto' => 30, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-20safull' => ['referee', 'attendance', 'events'],
                'partidosdelaroja-1920-09-20' => ['referee', 'events'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1920-09-25-brasil',
            'fecha' => '1920-09-25',
            'goles' => [2, 0],
            'copia' => ['albicelestes/1920/1920_brazil-argentina.html', 'c7f2847fb6d567b2cd6b0eb705958c27979336c36a5bee02c814025edc3472ee'],
            'cancha' => 'Valparaíso Sporting Club',
            'local' => null, // en Viña del Mar, ninguno de los dos
            'arbitro' => ['nombre' => 'Martín', 'apellido' => 'Aphesteguy', 'pais' => 'UY'], // RSSSF «Martín Aphesteguy URU»
            'publico' => 12000, // RSSSF «(12,000)»
            // Orden en cancha: RSSSF.
            'capitan' => 'Atilio Badalini', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Américo Tesoriere', 'Boca Juniors'],
                ['Antonio Cortella', 'Boca Juniors'],
                ['Florindo Bearzotti', 'Belgrano de Rosario'],
                ['Angel Frumento', 'Banfield'],
                ['Juan Salvador Presta', 'Porteño'],
                ['Roberto Bruzzone', 'Sportivo Palermo'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Julio Libonatti', 'Newell\'s'],
                ['Atilio Badalini', 'Newell\'s'],
                ['Raul Echeverria', 'Estudiantes LP'],
                ['Antonio Miguel', 'Newell\'s'],
            ],
            'rival_formacion' => [ // orden: RSSSF; nombres como la copia
                'Kuntz', 'Telefone', 'Martins', 'Japones',
                'Sisson', 'Fortes', 'Zeze', 'Constantino',
                'Castelhano', 'Junqueira', 'Ismael Alvariza',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Raul Echeverria', 'minuto' => 40, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Julio Libonatti', 'minuto' => 73, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-20safull' => ['referee', 'attendance'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
    ],
];
