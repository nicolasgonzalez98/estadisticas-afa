<?php

/*
 * ⭐ PARTIDOS DE LA SELECCIÓN MAYOR, 1918 (✔ Nico, 2026-12-29: «seguí con 1918»). Sólo el renglón de
 * cada partido: fecha, ciudad, rival, competencia y resultado. El detalle va en mapas aparte.
 *
 * Fuente: la lista numerada de oficiales de Pelayes en RSSSF (la misma copia). Generado desde los
 * renglones literales; RSSSF no dice quién fue local. 6 oficiales, todos con Uruguay (n.º 60 a 65); la
 * lista de no oficiales de Pelayes no tiene partidos de 1918. Las notas [8] y [3] de Pelayes van como
 * nota pública.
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
    ],

    'partidos' => [
        [
            'clave' => '1918-07-18-uruguay',
            'fecha' => '1918-07-18', 'precision' => 'dia',
            'ciudad' => 'Montevideo', 'pais' => 'UY', 'cancha' => null,
            'rival' => ['nombre' => 'Uruguay', 'tipo' => 'seleccion', 'pais' => 'UY'],
            'competencia' => 'Uruguayan Honour Cup',
            'goles' => [1, 1],
            'oficial' => true,
            'base_oficial' => 'Partido n° 60 de la lista numerada de oficiales de Pelayes (RSSSF).',
            'dt' => null,
            'fuente' => 'rsssf-arg-intres',
            'ref_externa' => ['proveedor' => 'rsssf-oficiales', 'id' => '60'],
            'crudo' => ' 60  18-07-1918  Montevideo      Uruguay           Uruguayan Honour Cup [8]    1-1  -',
            'nota' => 'Según la fuente, los 90 minutos terminaron 1-1 y se jugaron dos tiempos suplementarios de 15 minutos sin cambios. Después se jugaron otros dos, pero al empezar la segunda parte de esa nueva prolongación (minuto 139) el partido se suspendió por falta de luz, con el 1-1. No se completó: se acordó jugar otro partido diez días después.',
            'dudas' => [
                'Nota [8] de Pelayes (en castellano): «Los 90 minutos reglamentarios finalizaron 1-1. Se realizaron 2 tiempos suplementarios de 15 minutos cada uno y se mantuvo invariable el marcador. Como caso extraño en el historial futbolístico, se jugaron otros 2 tiempos suplementarios. Pero, al comenzar la segunda parte de esta nueva prolongación (\'139), por falta de luz, debió suspenderse, manteniéndose el 1-1. No se completaron los minutos que restaban del cotejo suspendido, sino que se convino jugar un segundo partido 10 días después.» (la nota pública la resume).',
            ],
        ],
        [
            'clave' => '1918-07-28-uruguay',
            'fecha' => '1918-07-28', 'precision' => 'dia',
            'ciudad' => 'Montevideo', 'pais' => 'UY', 'cancha' => null,
            'rival' => ['nombre' => 'Uruguay', 'tipo' => 'seleccion', 'pais' => 'UY'],
            'competencia' => 'Uruguayan Honour Cup',
            'goles' => [1, 3],
            'oficial' => true,
            'base_oficial' => 'Partido n° 61 de la lista numerada de oficiales de Pelayes (RSSSF).',
            'dt' => null,
            'fuente' => 'rsssf-arg-intres',
            'ref_externa' => ['proveedor' => 'rsssf-oficiales', 'id' => '61'],
            'crudo' => ' 61  28-07-1918  Montevideo      Uruguay           Uruguayan Honour Cup        1-3  -',
            'dudas' => [],
        ],
        [
            'clave' => '1918-08-15-uruguay',
            'fecha' => '1918-08-15', 'precision' => 'dia',
            'ciudad' => 'Buenos Aires', 'pais' => 'AR', 'cancha' => null,
            'rival' => ['nombre' => 'Uruguay', 'tipo' => 'seleccion', 'pais' => 'UY'],
            'competencia' => 'Argentine Honour Cup',
            'goles' => [0, 0],
            'oficial' => true,
            'base_oficial' => 'Partido n° 62 de la lista numerada de oficiales de Pelayes (RSSSF).',
            'dt' => null,
            'fuente' => 'rsssf-arg-intres',
            'ref_externa' => ['proveedor' => 'rsssf-oficiales', 'id' => '62'],
            'crudo' => ' 62  15-08-1918  Buenos Aires    Uruguay           Argentine Honour Cup [3]    0-0  -',
            'nota' => 'Según la fuente, el partido se definió en tiempo suplementario.',
            'dudas' => [
                'Nota [3] de Pelayes: «Match defined in supplementary time.» (la nota pública es su traducción).',
            ],
        ],
        [
            'clave' => '1918-08-25-uruguay',
            'fecha' => '1918-08-25', 'precision' => 'dia',
            'ciudad' => 'Buenos Aires', 'pais' => 'AR', 'cancha' => null,
            'rival' => ['nombre' => 'Uruguay', 'tipo' => 'seleccion', 'pais' => 'UY'],
            'competencia' => 'Argentine Honour Cup',
            'goles' => [2, 1],
            'oficial' => true,
            'base_oficial' => 'Partido n° 63 de la lista numerada de oficiales de Pelayes (RSSSF).',
            'dt' => null,
            'fuente' => 'rsssf-arg-intres',
            'ref_externa' => ['proveedor' => 'rsssf-oficiales', 'id' => '63'],
            'crudo' => ' 63  25-08-1918  Buenos Aires    Uruguay           Argentine Honour Cup        2-1  -',
            'dudas' => [],
        ],
        [
            'clave' => '1918-09-20-uruguay',
            'fecha' => '1918-09-20', 'precision' => 'dia',
            'ciudad' => 'Montevideo', 'pais' => 'UY', 'cancha' => null,
            'rival' => ['nombre' => 'Uruguay', 'tipo' => 'seleccion', 'pais' => 'UY'],
            'competencia' => 'Lipton Cup',
            'goles' => [1, 1],
            'oficial' => true,
            'base_oficial' => 'Partido n° 64 de la lista numerada de oficiales de Pelayes (RSSSF).',
            'dt' => null,
            'fuente' => 'rsssf-arg-intres',
            'ref_externa' => ['proveedor' => 'rsssf-oficiales', 'id' => '64'],
            'crudo' => ' 64  20-09-1918  Montevideo      Uruguay           Lipton Cup                  1-1  -',
            'dudas' => [],
        ],
        [
            'clave' => '1918-09-29-uruguay',
            'fecha' => '1918-09-29', 'precision' => 'dia',
            'ciudad' => 'Buenos Aires', 'pais' => 'AR', 'cancha' => null,
            'rival' => ['nombre' => 'Uruguay', 'tipo' => 'seleccion', 'pais' => 'UY'],
            'competencia' => 'Newton Cup',
            'goles' => [2, 0],
            'oficial' => true,
            'base_oficial' => 'Partido n° 65 de la lista numerada de oficiales de Pelayes (RSSSF).',
            'dt' => null,
            'fuente' => 'rsssf-arg-intres',
            'ref_externa' => ['proveedor' => 'rsssf-oficiales', 'id' => '65'],
            'crudo' => ' 65  29-09-1918  Buenos Aires    Uruguay           Newton Cup                  2-0  -',
            'dudas' => [],
        ],
    ],
];
