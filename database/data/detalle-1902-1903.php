<?php

/*
 * ⭐ DETALLE DE LOS DOS OFICIALES DE 1902 Y 1903 (completa partidos que ya están en la base, cargados
 * desde RSSSF el 2026-11-28 con sólo el resultado).
 *
 * Fuentes (✔ Nico, 2026-11-29, docs/fuentes.md §4):
 * - La guía «Historia de la Selección Argentina de Fútbol» de El Gráfico (1997): fecha, cancha,
 *   formación de Argentina con el club de cada jugador, capitán, goles con minuto, árbitro y público.
 * - El libro «South American Football International Line-Ups & Statistics»: la formación del rival.
 *   Las dos las coteja Nico en sus PDF; Claude no los abre. Se citan sin página.
 * - Wikipedia, que pasó Nico el 2026-11-29: la ficha en inglés del partido de 1902 y la tabla de
 *   todos los Argentina-Uruguay del artículo en español «Clásico del Río de la Plata». Se citan sólo
 *   en lo que coincide con las otras (ver `dudas` de cada partido).
 *
 * Copia de trabajo: la ficha de Albicelestes de cada partido, que se usó para transcribir más rápido
 * (no se cita: no tiene licencia). Su sha256 queda acá para que el importador compruebe que el mapa
 * sale de esa copia. Las copias están en storage/app/private/snapshots/ (no se versionan).
 *
 * Decisiones de Nico (2026-11-29):
 * - Los nombres de los jugadores argentinos van como los escribe Albicelestes; el apellido es la
 *   última palabra. Excepción: Jorge Gibson Brown se queda con ese nombre («Jorge Brown» en la copia).
 * - Los siete jugadores que ya estaban por el partido con Southampton de 1904 son las mismas personas.
 * - Clubes: Barracas Athletic (no confundir con Sportivo Barracas ni con Barracas Central), Belgrano
 *   Athletic y Rosario Athletic. Lo que escriben las fuentes («Barracas», «Belgrano», «Belgrano AC»,
 *   «Rosario AC») queda como alias.
 * - Juan José Moore fue el capitán de Argentina en los dos.
 * - James Oswald Anderson figura como «Juan Osvaldo» en El Gráfico: va como nota, no como nombre.
 *
 * La formación del rival va en filas sin ficha (dudas §8).
 *
 * Claves:
 * - `fuentes`: impresas (título + tipo) o web (url + copia con sha256). `nota` va en cada cita.
 * - `renombrar` / `renombrar_clubes`: fichas que pasan a otro nombre; el de antes queda como alias.
 * - `mismas_personas`: fichas que ya están y son las mismas (no homónimos), con el slug de después.
 * - `personas`: nombre de la copia => ficha, cuando el nombre de la copia no es el de la ficha.
 * - `clubes_nuevos`: clubes que se crean con un nombre distinto del de la copia.
 * - `clubes`: club como lo escribe la copia => equipo (si el nombre difiere, queda como alias).
 * - `notas_de_personas`: nota pública de una ficha.
 * - `datos_de_personas`: nacimiento, fallecimiento y sus lugares de una ficha, citados a `fuente`.
 * - En cada partido, `citas`: fuente => campos que respalda; `nota`, nota pública que se suma a la que
 *   tenga; `ciudad`, la ciudad de la fuente del detalle cuando Nico la elige sobre la de la carga.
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
            'license_text' => null, // publicación impresa: los hechos se usan citándola, el texto no se copia
            'notes' => 'Guía de 1997. Digitalizada en PDF por Nico; el cotejo de cada partido lo hace él.',
            'nota' => 'Cotejado por Nico en el PDF.',
        ],
        'sa-lineups' => [
            'tipo' => 'libro',
            'title' => 'South American Football International Line-Ups & Statistics 1902-2013',
            'publication' => null,
            'author' => 'Gabriel Mantz', // ✔ Nico, 2026-12-08 (editorial y año: si Nico los pasa)
            'attribution' => 'Gabriel Mantz',
            'tier' => 'secundaria',
            'license_text' => null,
            'notes' => 'Libro digitalizado en PDF por Nico; el cotejo de cada partido lo hace él.',
            'nota' => 'Cotejado por Nico en el PDF.',
        ],
        'wikipedia-en-1902' => [
            'tipo' => 'sitio',
            'title' => 'Wikipedia (inglés) — 1902 Uruguay v Argentina football match',
            'url' => 'https://en.wikipedia.org/wiki/1902_Uruguay_v_Argentina_football_match',
            'author' => null,
            'attribution' => 'Colaboradores de Wikipedia',
            'tier' => 'terciaria',
            'license_text' => 'Creative Commons Attribution-ShareAlike 4.0 (CC BY-SA 4.0).',
            'license_checked_on' => '2026-11-29',
            'snapshot' => 'wikipedia/en-1902-uruguay-v-argentina.html',
            'sha256' => '735143e4cabc27db2bed05b05ed36f6f39dd1524ac902cbef3afe74c2869df27',
            'copiada_el' => '2026-11-29',
            'copia_nota' => 'Revisión 1374737225.',
            'nota' => null,
        ],
        'wikipedia-es-clasico' => [
            'tipo' => 'sitio',
            'title' => 'Wikipedia (español) — Clásico del Río de la Plata',
            'url' => 'https://es.wikipedia.org/wiki/Cl%C3%A1sico_del_R%C3%ADo_de_la_Plata',
            'author' => null,
            'attribution' => 'Colaboradores de Wikipedia',
            'tier' => 'terciaria',
            'license_text' => 'Creative Commons Atribución-CompartirIgual 4.0 Internacional (CC BY-SA 4.0).',
            'license_checked_on' => '2026-11-29',
            'snapshot' => 'wikipedia/es-clasico-del-rio-de-la-plata.html',
            'sha256' => 'bb30ec9f87eedbb6974f076284af02d8acb18911bdb14f4d3d44d4e388f94e96',
            'copiada_el' => '2026-11-29',
            'copia_nota' => 'Revisión 176384710. Tabla de todos los partidos entre Argentina y Uruguay.',
            'nota' => null,
        ],
    ],

    // Personas que ya están en la base y cambian al nombre de Albicelestes. El de antes queda como alias.
    'renombrar' => [
        'charles-buchanan' => ['nombre' => 'Carlos', 'apellido' => 'Buchanan'],
        'charles-dickinson' => ['nombre' => 'Carlos Edgard', 'apellido' => 'Dickinson'],
    ],

    'mismas_personas' => [
        'william-leslie', 'juan-jose-moore', 'eugenio-moore', 'carlos-brown',
        'carlos-buchanan', 'carlos-edgard-dickinson', 'jorge-gibson-brown',
    ],

    // ✔ Nico: «Jorge Brown es Jorge Gibson Brown».
    'personas' => [
        'Jorge Brown' => 'jorge-gibson-brown',
    ],

    'notas_de_personas' => [
        'james-oswald-anderson' => 'En la guía de El Gráfico (1997) figura como «Juan Osvaldo Anderson».',
    ],

    // ✔ Nico, 2026-11-29: «Belgrano AC es Belgrano Athletic», «Rosario AC es Rosario Athletic».
    'renombrar_clubes' => [
        'belgrano-ac' => ['nombre' => 'Belgrano Athletic'],
        'rosario-ac' => ['nombre' => 'Rosario Athletic'],
    ],

    'clubes_nuevos' => [
        'Barracas Athletic' => [
            'nombre_completo' => 'Barracas Athletic Club',
            'nota' => 'No es Sportivo Barracas ni Barracas Central, que son otros clubes.',
        ],
    ],

    'clubes' => [
        'Barracas' => 'barracas-athletic',
        'Belgrano' => 'belgrano-athletic',
    ],

    'completar' => [
        // ---------------------------------------------------------------- 1902
        [
            'clave' => '1902-07-20-uruguay',
            'fecha' => '1902-07-20',
            'goles' => [6, 0], // [Argentina, rival]: tiene que coincidir con lo que ya está
            'copia' => ['albicelestes/1902/1902_uruguay-argentina.html', 'c523a354e13d074b7b0bce5d7982097d352a87cedd7bbd29ef808cd8f2a6cbfd'],
            'cancha' => 'Paso del Molino',
            'arbitro' => ['nombre' => 'Roberto W.', 'apellido' => 'Ruud', 'pais' => 'AR'], // «Roberto W. Ruud (Argentina)»
            'publico' => 8000,
            'local' => 'rival',     // Wikipedia (es): «URU»
            'hora' => '14:35',      // Wikipedia (en)
            'capitan' => 'Juan José Moore',
            'capitan_rival' => 'Miguel Nebel', // Wikipedia (en): «Miguel Nebel (c)»

            // [nombre como lo escribe la copia, club]
            'argentina' => [
                ['José Buruca Laforia', 'Barracas'],
                ['William Leslie', 'Quilmes'],
                ['Walter Buchanan', 'Alumni'],
                ['Eduardo Patricio Duggan', 'Belgrano'],
                ['Carlos Buchanan', 'Alumni'],
                ['Ernesto Brown', 'Alumni'],
                ['Edward Morgan', 'Quilmes'],
                ['Juan José Moore', 'Alumni'],
                ['James Oswald Anderson', 'Lomas'],
                ['Carlos Edgard Dickinson', 'Belgrano'],
                ['Jorge Brown', 'Alumni'],
            ],
            // «Miguel Nebel» como en Wikipedia (en) y en la copia de 1903; la de 1902 dice «Migeul».
            'rival_formacion' => [
                'Enrique Sardeson', 'Carlos Carve Urioste', 'Germán Arímalo', 'Miguel Nebel', 'Alberto Peixoto',
                'Luis Carbone', 'Bolívar Céspedes', 'Gonzalo Rincón', 'Juan Sardeson', 'Ernesto Boutón Reyes',
                'Carlos Céspedes',
            ],
            // El gol en contra va del lado al que le suma (Argentina), con el nombre de quien lo hizo.
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Carlos Edgard Dickinson', 'minuto' => 3, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Germán Arímalo', 'minuto' => 31, 'tipo' => 'gol_en_contra'],
                ['lado' => 'argentina', 'autor' => 'Edward Morgan', 'minuto' => 64, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Carlos Carve Urioste', 'minuto' => 66, 'tipo' => 'gol_en_contra'],
                ['lado' => 'argentina', 'autor' => 'James Oswald Anderson', 'minuto' => 71, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Jorge Brown', 'minuto' => 86, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival'],
                // Coincide en todo; da además la hora y el capitán de Uruguay.
                'wikipedia-en-1902' => ['date', 'lineup_argentina', 'lineup_rival', 'events', 'referee', 'attendance', 'kickoff'],
                'wikipedia-es-clasico' => ['date', 'result', 'home_team'],
            ],
            'dudas' => [
                'La cancha: la copia dice «Paso del Molino»; Wikipedia (en) «Albion FC Field», en Paso del Molino, y Wikipedia (es) «Field del Albion», Montevideo. Queda «Paso del Molino» hasta que Nico lo vea en la guía.',
            ],
        ],

        // ---------------------------------------------------------------- 1903
        [
            'clave' => '1903-09-13-uruguay',
            'fecha' => '1903-09-13',
            'goles' => [2, 3],
            'copia' => ['albicelestes/1903/1903_argentina-uruguay.html', '71efce973f3fedcaa6940a993c6676a794d8b0079913cae326cf132989c6d42f'],
            'cancha' => 'Hípica',
            'arbitro' => ['nombre' => 'Roberto W.', 'apellido' => 'Ruud', 'pais' => 'AR'], // ✔ Nico en la guía, 2026-11-30 (la copia no lo da)
            'publico' => 4500, // ✔ Nico en la guía, 2026-11-30 (la copia no lo da)
            'local' => 'argentina', // Wikipedia (es): «ARG»
            'hora' => null,
            'capitan' => 'Juan José Moore',
            'capitan_rival' => null,
            'argentina' => [
                ['Jorge Howard', 'Belgrano'],
                ['Carlos Brown', 'Alumni'],
                ['Walter Buchanan', 'Alumni'],
                ['Emilio Firpo', 'Barracas'],
                ['Carlos Buchanan', 'Alumni'],
                ['Ernesto Brown', 'Alumni'],
                ['Gottlob Weiss', 'Barracas'],
                ['Juan José Moore', 'Alumni'],
                ['Jorge Brown', 'Alumni'],
                ['Carlos Edgard Dickinson', 'Belgrano'],
                ['Eugenio Moore', 'Alumni'],
            ],
            'rival_formacion' => [
                'Amílcar Céspedes', 'Carlos Carve Urioste', 'Ernesto Boutón Reyes', 'Miguel Nebel', 'Luis Carbone',
                'Gaudenolo Pigni', 'Bolívar Céspedes', 'Gonzalo Rincón', 'Carlos Céspedes', 'Alejandro Cordero',
                'Eduardo De Castro',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Carlos Céspedes', 'minuto' => 21, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Jorge Brown', 'minuto' => 51, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Carlos Céspedes', 'minuto' => 58, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Bolívar Céspedes', 'minuto' => 61, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Jorge Brown', 'minuto' => 80, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival'],
                // Sólo lo que coincide: la cancha y los minutos de los goles son otros (ver dudas).
                'wikipedia-es-clasico' => ['date', 'result', 'home_team'],
            ],
            'dudas' => [
                'Wikipedia (es) da otros minutos (C. Céspedes 29\' y 58\', B. Céspedes 73\'; J. Brown 52\' y 84\') y la cancha como «Palermo». Mandan los de la guía; no se cita Wikipedia para goles ni cancha.',
                'La copia no nombra el libro de formaciones (dice «Verified with El Gráfico, AUF»): cotejar la formación de Uruguay con el libro.',
            ],
        ],
    ],
];
