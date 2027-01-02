<?php

/*
 * ⭐ DETALLE DE LOS DOS NO OFICIALES DE 1919-1920 (completa partidos-no-oficiales-1919-1920.php). ✔ Nico,
 * 2027-01-02: «si tenés las formaciones, cargalos».
 *
 * Fuente única: la ficha de Pablo Ciullini en RSSSF, como en detalle-no-oficiales-1911-1916.php (copia de
 * trabajo y fuente citada a la vez). Nombres como los escribe la fuente, con «Nombre APELLIDO» pasado a
 * mayúscula inicial. No da capitanes ni público.
 *
 * Identidades del 18/07/1920 (✔ Nico, 2027-01-02): «José CLARKE» es Edwin Clarcke, «Américo TESORIERI» es
 * Américo Tesoriere, el gol de «N.Faivre» es de Miguel Faivre (el único Faivre de la formación; el mismo
 * convocado a la Copa América 1919) y «Antonio MIGUEL» es Antonio De Miguel, como en 1920.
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
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; fecha de captura desconocida.',
            'nota' => null,
        ],
    ],

    'nota_de_alias' => 'Como lo escribe la ficha de Ciullini (RSSSF).',

    // Nombre de la fuente → la persona que ya está.
    'personas' => [
        'Francisco Olazar' => 'francisco-olazar',
        'Juan Nelusco Perinetti' => 'juan-perinetti', // ya es alias (Partidos de la Roja, 1917)
        'José Clarke' => 'edwin-clarcke',
        'Américo Tesorieri' => 'americo-tesoriere',
        'Antonio Miguel' => 'antonio-de-miguel', // ya es alias (1920)
    ],
    // Los once de Bangú ya jugaron la Copa América 1919 o antes, con el mismo nombre.
    'mismas_personas' => [
        'francisco-olazar', 'juan-perinetti', 'carlos-isola', 'roberto-castagnola', 'armando-reyes',
        'eduardo-uslenghi', 'pedro-martinez', 'pedro-calomino', 'jose-laiolo', 'alfredo-martin',
        'carlos-izaguirre',
        // La Liga Cordobesa: los de arriba y los que ya estaban con el mismo nombre.
        'edwin-clarcke', 'americo-tesoriere', 'antonio-de-miguel', 'antonio-cortella', 'alberto-latorre-lelong',
        'nicolas-vivaldo',
    ],

    'canchas' => [
        // «[at Boca Juniors, Buenos Aires]»: no estaba, se crea como la escribe la fuente.
    ],

    'completar' => [
        [
            'clave' => '1919-05-24-bangu-ac',
            'fecha' => '1919-05-24',
            'goles' => [1, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Rua Ferrer', // «[at Rua Ferrer, Río de Janeiro]»
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'J.P.', 'apellido' => 'Barbera'], // «Referee:  J.P.Barbera.»
            'publico' => null,
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Roberto Castagnola', 'Racing Club'],
                ['Armando Reyes', 'Racing Club'],
                ['Francisco Olazar', 'Racing Club'],
                ['Eduardo Uslenghi', 'Porteño'],
                ['Pedro Martínez', 'Huracán'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['José Laiolo', 'River Plate'],
                ['Alfredo Martín', 'Boca Juniors'],
                ['Carlos Izaguirre', 'Porteño'],
                ['Juan Nelusco Perinetti', 'Racing Club'],
            ],
            // «Mattos; Luiz Antonio, Leitão; Adherbal, Joppert, Claudionor; Waldemar, Pastor, Patrick, Feliciano, Antenor.»
            'rival_formacion' => [
                'Mattos', 'Luiz Antonio', 'Leitão', 'Adherbal', 'Joppert', 'Claudionor', 'Waldemar', 'Pastor', 'Patrick', 'Feliciano', 'Antenor',
            ],
            // Goles, la fuente: «[?; Pastor]»: el de Argentina, sin autor.
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Pastor', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'goles_sin_autor' => ['argentina' => 1, 'rival' => 0],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1920-07-18-liga-cordobesa',
            'fecha' => '1920-07-18',
            'goles' => [4, 2],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Boca Juniors', // «[at Boca Juniors, Buenos Aires]»
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => null, // «Referee: ?.»
            'publico' => null,
            'argentina' => [
                ['Américo Tesorieri', 'Boca Juniors'],
                ['Antonio Cortella', 'Boca Juniors'],
                ['Nicolás Insúa', 'Huracán'],
                ['Alberto Latorre Lelong', 'Estudiantes LP'],
                ['Dionisio Becaas', 'Boca Juniors'],
                ['Alfredo Elli', 'Boca Juniors'],
                ['Miguel Faivre', 'Porteño'],
                ['Antonio Valente', 'Huracán'],
                ['José Clarke', 'Porteño'],
                ['Nicolás Vivaldo', 'Porteño'],
                ['Antonio Miguel', "Newell's Old Boys"],
            ],
            // «A.Brissio; L.Dalves, F.Rossetti; A.Figueroa, M.Delavalle, A.Lutri; D.Gauna, H.Salvatelli, G.Sosa, E.Pieri, L.Bustos.»
            // «M.Delavalle» va por nombre, como todo el rival.
            'rival_formacion' => [
                'A.Brissio', 'L.Dalves', 'F.Rossetti', 'A.Figueroa', 'M.Delavalle', 'A.Lutri', 'D.Gauna', 'H.Salvatelli', 'G.Sosa', 'E.Pieri', 'L.Bustos',
            ],
            // Goles, la fuente: «[N.Vivaldo 38, 40, J.Clarke 44, N.Faivre 65; H.Salvatelli 49, E.Pieri 71]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Nicolás Vivaldo', 'minuto' => 38, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Nicolás Vivaldo', 'minuto' => 40, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'José Clarke', 'minuto' => 44, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'H.Salvatelli', 'minuto' => 49, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Miguel Faivre', 'minuto' => 65, 'tipo' => 'gol'], // «N.Faivre» (✔ Nico)
                ['lado' => 'rival', 'autor' => 'E.Pieri', 'minuto' => 71, 'tipo' => 'gol'],
            ],
            'nota' => 'La ficha de Ciullini (RSSSF) da el gol de los 65\' a «N.Faivre»; en la formación está Miguel Faivre.',
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events'],
            ],
            'dudas' => [],
        ],
    ],
];
