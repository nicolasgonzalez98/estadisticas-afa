<?php

/*
 * ⭐ PARTIDOS DE LA SELECCIÓN MAYOR, 1901-1904 (✔ Nico, 2026-11-14: «los vamos a ir cargando año a año.
 * Carga hasta el año 1904»).
 *
 * Es el MAPA REVISABLE del paso 4 de la carga (docs/plan-de-trabajo.md): lo que dicen las fuentes,
 * copiado tal cual, todavía sin escribir en la base. El importador lo va a leer cuando existan las
 * tablas (etapa 1.1, con el modelo revisado con Nico antes).
 *
 * Fuentes: tres páginas de RSSSF que guardó Nico desde el navegador. Las copias están en
 * storage/app/private/snapshots/rsssf/ (no se versionan) y su sha256 queda acá, para que el importador
 * se niegue a correr si la copia cambió.
 *
 * Reglas (las de Archivo Quemero):
 * - Lo que la fuente no dice queda en null. Un «?» o un «-» de la fuente también es null, con la nota.
 * - Los nombres van como los escribe la fuente (APELLIDO en mayúsculas pasa a «Apellido» sólo en
 *   `nombre`; `crudo` guarda el renglón literal).
 * - El club es el que dice la fuente al lado del jugador, en ese partido.
 * - `nota` es lo que se MUESTRA en la ficha (citado de la fuente o una aclaración sobre ella);
 *   `dudas` es interno: lo lee Nico en la carga en seco y no llega al sitio.
 * - ⚠️ LOCAL Y VISITANTE: RSSSF no los da. La nota 3 de la lista de Pelayes dice «In the results of
 *   the matches, Argentina is mentioned first»: el orden no dice quién fue local. Por eso el mapa
 *   guarda `goles` como [Argentina, rival] y la ciudad, y NO dice quién fue local (dudas §13).
 *
 * Qué NO trae este bloque: el DT (la lista oficial pone «-» en todos los partidos hasta 1924), las
 * formaciones y los goleadores de los dos partidos oficiales (1902 y 1903; ninguna de estas fuentes
 * los da), y el detalle de los dos no oficiales de 1901 y 1902 (la página de Ciullini empieza en 1904).
 */

return [

    'fuentes' => [
        'rsssf-arg-intres' => [
            'title' => 'RSSSF — Argentina National Team Archive',
            'url' => 'https://www.rsssf.org/tablesa/arg-intres.html',
            'author' => 'Héctor Darío Pelayes',
            'updated' => '2021-09-30',
            'snapshot' => 'rsssf/arg-intres.html',
            'sha256' => 'c7e57b0db6419db7769897b99a5989bc0e7ec75183cbf81cb2bc5c6c8bf5079d',
            'license_text' => '© Copyright Héctor Darío Pelayes and RSSSF 1998/2021. You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-11-14',
            'charset' => 'ISO-8859-1',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; fecha de captura desconocida.',
        ],
        'rsssf-arg-unoff-intres' => [
            'title' => 'RSSSF — Argentina National Team - List of Other Matches 1901-2008',
            'url' => 'https://www.rsssf.org/tablesa/arg-unoff-intres.html',
            'author' => 'Héctor Darío Pelayes',
            'updated' => '2019-05-02',
            'snapshot' => 'rsssf/arg-unoff-intres.html',
            'sha256' => '4e3cea5ac657cd49219a6e5218200ef891c29381ef54a38c33d9ada5b34c3456',
            'license_text' => '© Copyright Héctor Darío Pelayes and RSSSF 1998/2019. You are free to copy this document in whole or part provided that proper acknowledgement is given to the authors. All rights reserved.',
            'license_checked_on' => '2026-11-14',
            'charset' => 'ISO-8859-1',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; fecha de captura desconocida.',
        ],
        'rsssf-arg-unoff-intres-det' => [
            'title' => 'RSSSF — Argentina National Team - Unofficial Matches - Match Details',
            'url' => 'https://www.rsssf.org/tablesa/arg-unoff-intres-det.html',
            'author' => 'Pablo Ciullini',
            'updated' => '2022-08-09',
            'snapshot' => 'rsssf/arg-unoff-intres-det.html',
            'sha256' => '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634',
            'license_text' => '(C) Copyright Pablo Ciullini and RSSSF 2017/22. You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-11-14',
            'charset' => 'ISO-8859-1',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; fecha de captura desconocida.',
            'notes' => 'La página cita como fuentes los diarios La Nación, La Prensa, Clarín y Los Andes.',
        ],
    ],

    'partidos' => [

        // ---------------------------------------------------------------- 1901
        [
            'clave' => '1901-05-16-albion',
            'fecha' => '1901-05-16', 'precision' => 'dia',
            'ciudad' => 'Montevideo', 'pais' => 'UY', 'cancha' => null,
            'rival' => ['nombre' => 'Albion', 'tipo' => 'club'],
            'competencia' => 'Friendly',
            'goles' => [3, 2], // [Argentina, rival]
            'oficial' => false,
            'base_oficial' => 'Figura en la «List of Other Matches» de Pelayes (sección «With Clubs»), no en la lista numerada de oficiales.',
            'dt' => null, // la fuente pone «-»
            'fuente' => 'rsssf-arg-unoff-intres',
            'ref_externa' => ['proveedor' => 'rsssf-otros-clubes', 'id' => '1'],
            'crudo' => '  1  16-05-1901  Montevideo       Albion [1]             Friendly                   3-2   -',
            'nota' => 'Nota de la fuente: «Algunas fuentes consideran al rival como Combinado de Uruguay».',
            'dudas' => [
                'Nota [1] de la fuente: «Algunas fuentes consideran al rival como Combinado de Uruguay». Se guarda «Albion», como la fuente.',
            ],
        ],

        // ---------------------------------------------------------------- 1902
        [
            'clave' => '1902-albion',
            'fecha' => '1902-01-01', 'precision' => 'ano', // la fuente da «??-??-1902»
            'ciudad' => 'Montevideo', 'pais' => 'UY', 'cancha' => null,
            'rival' => ['nombre' => 'Albion', 'tipo' => 'club'],
            'competencia' => 'Friendly',
            'goles' => [0, 1],
            'oficial' => false,
            'base_oficial' => 'Figura en la «List of Other Matches» de Pelayes (sección «With Clubs»).',
            'dt' => null,
            'fuente' => 'rsssf-arg-unoff-intres',
            'ref_externa' => ['proveedor' => 'rsssf-otros-clubes', 'id' => '2'],
            'crudo' => '  2  ??-??-1902  Montevideo       Albion                 Friendly                   0-1   -',
            'dudas' => [
                'Sin día ni mes: la fuente pone «??-??-1902». El 01/01 es sólo un relleno con precisión «año»; la página no lo muestra como fecha.',
                'No se sabe si fue antes o después del 20/07/1902 (el primer oficial).',
            ],
        ],
        [
            'clave' => '1902-07-20-uruguay',
            'fecha' => '1902-07-20', 'precision' => 'dia',
            'ciudad' => 'Montevideo', 'pais' => 'UY', 'cancha' => null,
            'rival' => ['nombre' => 'Uruguay', 'tipo' => 'seleccion', 'pais' => 'UY'],
            'competencia' => 'Friendly',
            'goles' => [6, 0],
            'oficial' => true,
            'base_oficial' => 'Partido n° 1 de la lista numerada de oficiales de Pelayes (RSSSF).',
            'dt' => null,
            'fuente' => 'rsssf-arg-intres',
            'ref_externa' => ['proveedor' => 'rsssf-oficiales', 'id' => '1'],
            'crudo' => '  1  20-07-1902  Montevideo      Uruguay           Friendly                    6-0  -',
            'dudas' => [],
        ],

        // ---------------------------------------------------------------- 1903
        [
            'clave' => '1903-09-13-uruguay',
            'fecha' => '1903-09-13', 'precision' => 'dia',
            'ciudad' => 'Buenos Aires', 'pais' => 'AR', 'cancha' => null,
            'rival' => ['nombre' => 'Uruguay', 'tipo' => 'seleccion', 'pais' => 'UY'],
            'competencia' => 'Friendly',
            'goles' => [2, 3],
            'oficial' => true,
            'base_oficial' => 'Partido n° 2 de la lista numerada de oficiales de Pelayes (RSSSF).',
            'dt' => null,
            'fuente' => 'rsssf-arg-intres',
            'ref_externa' => ['proveedor' => 'rsssf-oficiales', 'id' => '2'],
            'crudo' => '  2  13-09-1903  Buenos Aires    Uruguay           Friendly                    2-3  -',
            'dudas' => [],
        ],

        // ---------------------------------------------------------------- 1904
        [
            'clave' => '1904-07-09-southampton',
            'fecha' => '1904-07-09', 'precision' => 'dia',
            'ciudad' => 'Buenos Aires', 'pais' => 'AR',
            'cancha' => 'Sociedad Sportiva', // detalle de Ciullini: «[at Sociedad Sportiva, Buenos Aires]»
            'rival' => ['nombre' => 'Southampton', 'tipo' => 'club'],
            'competencia' => 'Friendly',
            'goles' => [0, 8],
            'oficial' => false,
            'base_oficial' => 'Figura en la «List of Other Matches» de Pelayes (sección «With Clubs»).',
            'dt' => null,
            'arbitro' => null, // la fuente pone «Referee: ?.»
            'fuente' => 'rsssf-arg-unoff-intres',
            'fuente_detalle' => 'rsssf-arg-unoff-intres-det',
            'ref_externa' => ['proveedor' => 'rsssf-otros-clubes', 'id' => '3'],
            'crudo' => '  3  09-07-1904  Buenos Aires     Southampton            Friendly                   0-8   -',
            // ✔ Nico, 2026-12-09: «es Edgar Bluff» (el «E.Bluff» de la formación; Wikipedia en inglés tiene un
            // «Edgar Bluff» que llegó al Southampton en 1904, antes de la gira: no se cita).
            'nota' => 'La fuente da los cuatro goles a «T.Bluff», pero en la formación de Southampton el único Bluff es «E.Bluff»: van a su nombre.',

            // Goles: la fuente da autor y cantidad, sin minutos. Todos del rival.
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'E.Bluff', 'cantidad' => 4, 'minuto' => null], // la fuente: «T.Bluff (4)»
                ['lado' => 'rival', 'autor' => 'J.Fraser', 'cantidad' => 2, 'minuto' => null],
                ['lado' => 'rival', 'autor' => 'G.A.Hedley', 'cantidad' => 1, 'minuto' => null],
                ['lado' => 'rival', 'autor' => 'W.Whiting', 'cantidad' => 1, 'minuto' => null],
            ],

            // Formación de Argentina, en el orden de la fuente: [nombre, club de la fuente, renglón literal].
            'argentina' => [
                ['Federico Boardman', 'Rosario AC', 'Federico BOARDMAN [Rosario AC]'],
                ['Carlos Brown', 'Alumni', 'Carlos BROWN [Alumni]'],
                ['William Leslie', 'Quilmes', 'William LESLIE [Quilmes]'],
                ['Charles Buchanan', 'Alumni', 'Charles BUCHANAN [Alumni]'],
                ['Eduardo Jewell', 'Rosario AC', 'Eduardo JEWELL [Rosario AC]'],
                ['Charles Dickinson', 'Belgrano AC', 'Charles DICKINSON [Belgrano AC]'],
                ['Patricio Dillon', 'Alumni', 'Patricio DILLON [Alumni]'],
                ['Juan José Moore', 'Alumni', 'Juan José MOORE [Alumni]'],
                ['Jorge Gibson Brown', 'Alumni', 'Jorge Gibson BROWN [Alumni]'],
                ['Arthur Forrester', 'Belgrano AC', 'Arthur FORRESTER [Belgrano AC]'],
                ['Eugenio Moore', 'Alumni', 'Eugenio MOORE [Alumni]'],
            ],

            // Formación del rival, tal cual la escribe la fuente.
            'rival_formacion' => 'G.Clawley; J.Hoare, D.Gordon; W.Whiting, H.Dainty, A.E.Houlker; C.Webb, G.A.Hedley, E.Bluff, J.Fraser, F.W.Mouncher.',

            'dudas' => [
                'El goleador figura como «T.Bluff (4)» pero en la formación de Southampton está «E.Bluff». ✔ Nico, 2026-12-09: es Edgar Bluff; los goles van a «E.Bluff» y la grafía de los goles queda en la nota.',
                'La fecha la dan dos páginas de RSSSF (Pelayes y Ciullini) y coinciden; no son fuentes independientes entre sí.',
            ],
        ],
    ],
];
