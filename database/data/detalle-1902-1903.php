<?php

/*
 * ⭐ DETALLE DE LOS DOS OFICIALES DE 1902 Y 1903 (completa partidos que ya están en la base, cargados
 * desde RSSSF el 2026-11-28 con sólo el resultado).
 *
 * Fuentes (✔ Nico, 2026-11-29, docs/fuentes.md §4):
 * - La guía «Historia de la Selección Argentina de Fútbol» de El Gráfico (1997): fecha, cancha,
 *   formación de Argentina con el club de cada jugador, goles con minuto, árbitro y público.
 * - El libro «South American Football International Line-Ups & Statistics»: la formación del rival.
 * Las dos las coteja Nico en sus PDF; Claude no los abre. Se citan sin página.
 *
 * Copia de trabajo: la ficha de Albicelestes de cada partido, que se usó para transcribir más rápido
 * (no se cita: no tiene licencia). Su sha256 queda acá para que el importador compruebe que el mapa
 * sale de esa copia. Las copias están en storage/app/private/snapshots/albicelestes/ (no se versionan).
 *
 * Decisiones de Nico (2026-11-29):
 * - Los nombres de los jugadores argentinos van como los escribe Albicelestes; el apellido es la
 *   última palabra.
 * - Los siete jugadores que ya estaban por el partido con Southampton de 1904 son las mismas
 *   personas. Tres se renombran a la forma de Albicelestes y el nombre de RSSSF queda como alias.
 * - «Belgrano» (Albicelestes) es el mismo club que «Belgrano AC» (RSSSF): queda como alias.
 *
 * La formación del rival va en filas sin ficha (dudas §8), tal cual la escribe la copia.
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
        ],
        'sa-lineups' => [
            'tipo' => 'libro',
            'title' => 'South American Football International Line-Ups & Statistics 1902-2013',
            'publication' => null,
            'author' => null, // ⏳ autor, editorial y año: si Nico los pasa
            'attribution' => null,
            'tier' => 'secundaria',
            'license_text' => null,
            'notes' => 'Libro digitalizado en PDF por Nico; el cotejo de cada partido lo hace él.',
        ],
    ],

    // El cotejo con los PDF, en cada cita (fact_sources.note).
    'nota_de_cotejo' => 'Cotejado por Nico en el PDF.',

    // Personas que ya están en la base y cambian al nombre de Albicelestes. El de antes queda como alias.
    'renombrar' => [
        'charles-buchanan' => ['nombre' => 'Carlos', 'apellido' => 'Buchanan'],
        'charles-dickinson' => ['nombre' => 'Carlos Edgard', 'apellido' => 'Dickinson'],
        'jorge-gibson-brown' => ['nombre' => 'Jorge', 'apellido' => 'Brown'],
    ],

    // Personas que ya están y son las mismas (no homónimos), con el slug que tienen después de renombrar.
    'mismas_personas' => [
        'william-leslie', 'juan-jose-moore', 'eugenio-moore', 'carlos-brown',
        'carlos-buchanan', 'carlos-edgard-dickinson', 'jorge-brown',
    ],

    // Club como lo escribe la copia => equipo que ya está en la base.
    'alias_de_clubes' => [
        'Belgrano' => 'belgrano-ac',
    ],

    'completar' => [
        // ---------------------------------------------------------------- 1902
        [
            'clave' => '1902-07-20-uruguay',
            'fecha' => '1902-07-20',
            'goles' => [6, 0], // [Argentina, rival]: tiene que coincidir con lo que ya está
            'copia' => ['albicelestes/1902/1902_uruguay-argentina.html', 'c523a354e13d074b7b0bce5d7982097d352a87cedd7bbd29ef808cd8f2a6cbfd'],
            'cancha' => 'Paso del Molino',
            'arbitro' => ['nombre' => 'Roberto W.', 'apellido' => 'Ruud', 'pais' => 'AR'], // «Referee: Roberto W. Ruud (Argentina)»
            'publico' => 8000, // «Attendance: 8000»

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
            'rival_formacion' => [
                'Enrique Sardeson', 'Carlos Carve Urioste', 'Germán Arímalo', 'Migeul Nebel', 'Alberto Peixoto',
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
            'dudas' => [
                'La copia escribe «Migeul Nebel» en 1902 y «Miguel Nebel» en 1903: se guarda tal cual. Cotejar con el libro.',
                'La nacionalidad del árbitro («(Argentina)») sale de la copia: cotejar con la guía.',
            ],
        ],

        // ---------------------------------------------------------------- 1903
        [
            'clave' => '1903-09-13-uruguay',
            'fecha' => '1903-09-13',
            'goles' => [2, 3],
            'copia' => ['albicelestes/1903/1903_argentina-uruguay.html', '71efce973f3fedcaa6940a993c6676a794d8b0079913cae326cf132989c6d42f'],
            'cancha' => 'Hípica',
            'arbitro' => null, // la copia no lo da
            'publico' => null, // la copia no lo da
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
            'dudas' => [
                'La ficha de la copia no nombra el libro de formaciones (dice «Verified with El Gráfico, AUF»): cotejar la formación de Uruguay con el libro.',
                'Árbitro y público: la copia no los da. Si la guía los tiene, se agregan.',
            ],
        ],
    ],
];
