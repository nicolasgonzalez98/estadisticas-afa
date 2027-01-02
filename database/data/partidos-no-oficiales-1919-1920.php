<?php

/*
 * ⭐ DOS NO OFICIALES QUE PELAYES NO LISTA (✔ Nico, 2027-01-02: «si tenés las formaciones, cargalos»).
 * Sólo el renglón de cada partido; el detalle va en detalle-no-oficiales-1919-1920.php.
 *
 * Fuente: la ficha de Pablo Ciullini en RSSSF («Unofficial Matches - Match Details»), la misma copia de
 * los no oficiales de 1904-1916. Ninguno de los dos está en la «List of Other Matches» de Pelayes, que no
 * trae no oficiales en 1919 ni en 1920. RSSSF no dice quién fue local.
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
            'charset' => 'ISO-8859-1',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; fecha de captura desconocida.',
        ],
    ],

    'partidos' => [
        [
            'clave' => '1919-05-24-bangu-ac',
            'fecha' => '1919-05-24', 'precision' => 'dia',
            'ciudad' => 'Río de Janeiro', 'pais' => 'BR', 'cancha' => null,
            'rival' => ['nombre' => 'Bangu AC', 'tipo' => 'club'],
            'competencia' => 'Friendly',
            'goles' => [1, 1],
            'oficial' => false,
            'base_oficial' => 'No oficial: lo trae la ficha de Ciullini (RSSSF, «FRIENDLY»); no figura en las listas de Pelayes. Se carga por decisión de Nico (2027-01-02).',
            'dt' => null,
            'fuente' => 'rsssf-arg-unoff-intres-det',
            'crudo' => 'ARGENTINA 1-1 BANGU AC [at Rua Ferrer, Río de Janeiro]',
            'dudas' => [],
        ],
        [
            'clave' => '1920-07-18-liga-cordobesa',
            'fecha' => '1920-07-18', 'precision' => 'dia',
            'ciudad' => 'Buenos Aires', 'pais' => 'AR', 'cancha' => null,
            'rival' => ['nombre' => 'Liga Cordobesa', 'tipo' => 'combinado', 'pais' => 'AR'],
            'competencia' => 'Friendly',
            'goles' => [4, 2],
            'oficial' => false,
            'base_oficial' => 'No oficial: lo trae la ficha de Ciullini (RSSSF, «FRIENDLY»); no figura en las listas de Pelayes. Se carga por decisión de Nico (2027-01-02).',
            'dt' => null,
            'fuente' => 'rsssf-arg-unoff-intres-det',
            'crudo' => 'ARGENTINA 4-2 LIGA CORDOBESA [at Boca Juniors, Buenos Aires]',
            'dudas' => [],
        ],
    ],
];
