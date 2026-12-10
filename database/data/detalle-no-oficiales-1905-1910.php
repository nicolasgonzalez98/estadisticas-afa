<?php

/*
 * ⭐ DETALLE DE LOS NO OFICIALES DE 1905-1910 (completa partidos cargados el 2026-12-02 desde la «List
 * of Other Matches» de Pelayes, con sólo el resultado). ✔ Nico, 2026-12-09: «es probable que no se
 * sepan árbitros, formaciones o anotadores, más si son no oficiales, arrancá».
 *
 * Fuente única: la ficha de Pablo Ciullini en RSSSF («Argentina National Team - Unofficial Matches -
 * Match Details»), que cita a los diarios La Nación, La Prensa, Clarín y Los Andes. Acá es a la vez la
 * copia de trabajo y la fuente citada. No da capitanes ni público, y casi nunca minutos.
 *
 * Nombres: como los escribe la fuente, con «Nombre APELLIDO» pasado a mayúscula inicial y las
 * iniciales pegadas separadas («Haroldo M.GRANT» → «Haroldo M. Grant»); el apellido es la última
 * palabra, salvo lo que diga `nombres`. Clubes como los escribe la fuente («Belgrano AC» y «Rosario AC»
 * ya son alias; «Estudiantes BA» y el «Quillmes» de la fuente se mapean abajo).
 * Goles: el autor va como figura en la formación de ese partido («M.Susán» → «Maximiliano Susán», el
 * único Susán M. del once); lo que escribe la fuente queda en el comentario. En los partidos sin
 * formación («unknown») los goles van por nombre, sin enlazar a nadie (`sin_ficha`).
 *
 * Identidades (✔ Nico, 2026-12-09): los nombres que ya estaban son los mismos futbolistas, también los
 * parecidos («después sí, son todos el mismo futbolista»), salvo Frederick Dickinson, que es otra
 * persona. Mariano Reyna, jugador en 1906, es el mismo que arbitró en la gira de 1908.
 *
 * No está el 25/09/1910 (6-2 a la Valparaíso League): la fuente no da formaciones, goles ni árbitro.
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

    // El nombre como lo escribe la fuente queda como alias de la persona.
    'nota_de_alias' => 'Como lo escribe la ficha de Ciullini (RSSSF).',

    // Nombre de la fuente → la persona que ya está. «Charles» ya era alias (✔ Nico, 2026-11-29); los
    // demás, ✔ Nico, 2026-12-09. Frederick Dickinson no está: es otra persona (✔ Nico).
    'personas' => [
        'Charles Dickinson' => 'carlos-edgard-dickinson',
        'Carlos Dickinson' => 'carlos-edgard-dickinson',
        'Charles Buchanan' => 'carlos-buchanan',
        'Harold Ratcliff' => 'haroldo-ratcliff',
        'Juan Doods Brown' => 'juan-domingo-brown', // sic en la fuente (1906)
        'Juan Dodds Brown' => 'juan-domingo-brown',
        'William Campbell' => 'guillermo-campbell',
        'Amadeo Vernet' => 'luis-vernet-amadeo',
        'Carlos Wilson' => 'carlos-tomas-wilson',
        'Haroldo M. Grant' => 'haroldo-grant',
        'Manuel González' => 'manuel-paulino-gonzalez',
        'James H. Lawrie' => 'henry-lawrie',
        'John B. Sheridan' => 'jb-sheridan',
    ],
    // ✔ Nico, 2026-12-09: los que se llaman igual que alguien que ya está son la misma persona.
    'mismas_personas' => [
        'carlos-edgard-dickinson', 'carlos-buchanan', 'haroldo-ratcliff', 'juan-domingo-brown',
        'guillermo-campbell', 'luis-vernet-amadeo', 'carlos-tomas-wilson', 'haroldo-grant',
        'manuel-paulino-gonzalez', 'henry-lawrie', 'jb-sheridan',
        'jose-buruca-laforia', 'carlos-brown', 'zenon-diaz', 'eugenio-moore', 'carlos-lett',
        'jorge-gibson-brown', 'gottlob-weiss', 'arturo-jacobs', 'patricio-browne', 'eliseo-brown',
        'ricardo-malbran', 'maximiliano-susan', 'lucio-burgos', 'alfredo-brown', 'ernesto-brown',
        'edward-morgan', 'jose-viale', 'arnoldo-watson-hutton', 'elias-fernandez', 'juan-olegario-gil',
        'martin-murphy', 'mariano-reyna',
    ],

    'nombres' => [
        'A. Palacio Zino' => ['nombre' => 'A.', 'apellido' => 'Palacio Zino'],
    ],

    'canchas' => [
        'Sociedad Sportiva' => 'campo-de-la-sociedad-sportiva', // ✔ Nico, 2026-12-08: «Campo de la Sociedad Sportiva»
        'Gimnasia y Esgrima' => 'gimnasia-y-esgrima-rosario', // la de Rosario, no la de Buenos Aires
        // ✔ Nico, 2026-12-09: es la misma que la guía llama «Campo de la Liga Metropolitana» (el oficial
        // con Brasil del 09/07/1908 está en las dos fuentes, cada una con su nombre).
        'Campo das Laranjeiras' => 'campo-de-la-liga-metropolitana',
    ],

    'clubes_nuevos' => [
        'Argentino de Quilmes' => [],
    ],
    'clubes' => [
        'Estudiantes BA' => 'estudiantes-ba',
        'Argentino de Quillmes' => 'argentino-de-quilmes', // sic en la fuente (Leal, 1910)
    ],

    'completar' => [
        [
            'clave' => '1905-06-29-nottingham-forest',
            'fecha' => '1905-06-29',
            'goles' => [0, 5],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Sociedad Sportiva',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Guillermo A.', 'apellido' => 'Jordan'], // «Referee: Guillermo Jordán» (✔ Nico, 2026-12-09: es Guillermo A. Jordan)
            'publico' => null,
            'argentina' => [
                ['José Buruca Laforia', 'Alumni'],
                ['Carlos Brown', 'Alumni'],
                ['Zenón Díaz', 'Rosario Central'],
                ['Carlos Dickinson', 'Belgrano AC'],
                ['Harold Ratcliff', 'Belgrano AC'],
                ['Julián H. Parr', 'Rosario AC'],
                ['Eugenio Moore', 'Alumni'],
                ['Carlos Lett', 'Alumni'],
                ['Jorge Gibson Brown', 'Alumni'],
                ['Henry Knight', 'Belgrano AC'],
                ['Gottlob Weiss', 'Alumni'],
            ],
            // «H.Linacre; W.Dudley, C.Craig; C.Clifford, G.Henderson, S.Timmins; A.Spouncer, F.Lessons, T.Davies, A.Holmes, T.Niblo.»
            'rival_formacion' => [
                'H.Linacre', 'W.Dudley', 'C.Craig', 'C.Clifford', 'G.Henderson', 'S.Timmins', 'A.Spouncer', 'F.Lessons', 'T.Davies', 'A.Holmes', 'T.Niblo',
            ],
            // Goles, la fuente: «[A.Spouncer (2), F.Lessons, T.Niblo, A.Holmes]».
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'A.Spouncer', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'A.Spouncer', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'F.Lessons', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'T.Niblo', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'A.Holmes', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1906-07-09-combinado-de-sudafrica',
            'fecha' => '1906-07-09',
            'goles' => [0, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Sociedad Sportiva',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Guillermo A.', 'apellido' => 'Jordan', 'pais' => 'AR'], // «Referee: Guillermo Jordán (Arg).» (✔ Nico, 2026-12-09: es Guillermo A. Jordan)
            'publico' => null,
            'argentina' => [
                ['José Buruca Laforia', 'Alumni'],
                ['Mariano Reyna', 'Alumni'],
                ['Jorge Gibson Brown', 'Alumni'],
                ['Charles Dickinson', 'Belgrano AC'],
                ['Charles Buchanan', 'Alumni'],
                ['Patricio Browne', 'Alumni'],
                ['Juan Stanfield', 'Quilmes'],
                ['Arturo Jacobs', 'Alumni'],
                ['Juan Doods Brown', 'Alumni'],
                ['Carlos Lett', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
            ],
            // «W.Brown; H.Heeley, J.Robinson; W.Schmidt, J.Binckes, T.Chalmers; A.McIntyre, H.Henman, R.Tyler, W.Mason, G.Hartigan.»
            'rival_formacion' => [
                'W.Brown', 'H.Heeley', 'J.Robinson', 'W.Schmidt', 'J.Binckes', 'T.Chalmers', 'A.McIntyre', 'H.Henman', 'R.Tyler', 'W.Mason', 'G.Hartigan',
            ],
            // Goles, la fuente: «[W.Mason 70]».
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'W.Mason', 'minuto' => 70, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1908-07-02-extranjeros-de-sao-paulo',
            'fecha' => '1908-07-02',
            'goles' => [2, 2],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo do Velódromo',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // «Referee: Mariano Reyna (Arg).»
            'publico' => null,
            // La fuente repite a «Eliseo BROWN [Alumni]» (4.º y 10.º renglón): van los diez distintos, en su orden.
            'argentina' => [
                ['William Campbell', 'Alumni'],
                ['Jorge Gibson Brown', 'Alumni'],
                ['Juan Dodds Brown', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['Amadeo Vernet', 'San Isidro'],
                ['Carlos Brown', 'Alumni'],
                ['Rolando Lennie', 'Estudiantes BA'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Lucio Burgos', 'San Isidro'],
                ['Ricardo Malbrán', 'San Isidro'],
            ],
            // «Willis; Tommy, Caton; Gerhardt, Thiele, Steward; Robert, Enfuihrer, Charles Miller, Staoni, Colston.»
            'rival_formacion' => [
                'Willis', 'Tommy', 'Caton', 'Gerhardt', 'Thiele', 'Steward', 'Robert', 'Enfuihrer', 'Charles Miller', 'Staoni', 'Colston',
            ],
            // Goles, la fuente: «[Eliseo Brown, Jorge Brown; Charles Miller (2)]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Jorge Gibson Brown', 'minuto' => null, 'tipo' => 'gol'], // «Jorge Brown»
                ['lado' => 'rival', 'autor' => 'Charles Miller', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Charles Miller', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'nota' => 'La formación de Argentina que da la fuente repite a Eliseo Brown: tiene diez jugadores distintos.',
            'dudas' => [],
        ],
        [
            'clave' => '1908-07-05-extranjeros-de-sao-paulo',
            'fecha' => '1908-07-05',
            'goles' => [6, 0],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo do Velódromo',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'H.', 'apellido' => 'Friese', 'pais' => 'BR'], // «Referee: H.Friese (Bra).»
            'publico' => null,
            'argentina' => [
                ['George Scholefield', 'Belgrano AC'],
                ['Jorge Gibson Brown', 'Alumni'],
                ['Juan Dodds Brown', 'Alumni'],
                ['Patricio Browne', 'Alumni'],
                ['Amadeo Vernet', 'San Isidro'],
                ['Rolando Lennie', 'Estudiantes BA'],
                ['Edward Morgan', 'Quilmes'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Alfredo Brown', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['Ernesto Brown', 'Alumni'],
            ],
            // «Willis; Tonny, Caton; Gerhardt, M. Prado, Stewart; Leo Bellegarde, Robert, Charles Miller, H. Ruffin, Colston.»
            'rival_formacion' => [
                'Willis', 'Tonny', 'Caton', 'Gerhardt', 'M. Prado', 'Stewart', 'Leo Bellegarde', 'Robert', 'Charles Miller', 'H. Ruffin', 'Colston',
            ],
            // Goles, la fuente: «[M.Susán, Ernesto Brown, A.Brown (2), Eliseo Brown (2)]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => null, 'tipo' => 'gol'], // «M.Susán»
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alfredo Brown', 'minuto' => null, 'tipo' => 'gol'], // «A.Brown»
                ['lado' => 'argentina', 'autor' => 'Alfredo Brown', 'minuto' => null, 'tipo' => 'gol'], // «A.Brown»
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1908-07-07-combinado-del-estado-de-sao-paulo',
            'fecha' => '1908-07-07',
            'goles' => [4, 0],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo do Velódromo',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // «Referee: Mariano Reyna (Arg).»
            'publico' => null,
            'argentina' => [
                ['William Campbell', 'Alumni'],
                ['Jorge Gibson Brown', 'Alumni'],
                ['Juan Dodds Brown', 'Alumni'],
                ['Patricio Browne', 'Alumni'],
                ['Ernesto Brown', 'Alumni'],
                ['Rolando Lennie', 'Estudiantes BA'],
                ['Edward Morgan', 'Quilmes'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Alfredo Brown', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['Frederick Dickinson', 'Belgrano AC'],
            ],
            // «J.Miranda; Fernão Sales, Menezes; Robens Salles, Argemiro, J. Carvalho; Leo Bellegarde, H. Ruffin, Aquino, Brown, Joaquim Prado.»
            'rival_formacion' => [
                'J.Miranda', 'Fernão Sales', 'Menezes', 'Robens Salles', 'Argemiro', 'J. Carvalho', 'Leo Bellegarde', 'H. Ruffin', 'Aquino', 'Brown', 'Joaquim Prado',
            ],
            // Goles, la fuente: «[F.Dickinson, M.Susán, A.Brown, Ernesto Brown]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Frederick Dickinson', 'minuto' => null, 'tipo' => 'gol'], // «F.Dickinson»
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => null, 'tipo' => 'gol'], // «M.Susán»
                ['lado' => 'argentina', 'autor' => 'Alfredo Brown', 'minuto' => null, 'tipo' => 'gol'], // «A.Brown»
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1908-07-11-ingleses-de-rio-de-janeiro',
            'fecha' => '1908-07-11',
            'goles' => [7, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo das Laranjeiras',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // «Referee: Mariano Reyna (Arg).»
            'publico' => null,
            // Lennie: la fuente escribe «{Estudiantes BA]».
            'argentina' => [
                ['George Scholefield', 'Belgrano AC'],
                ['Jorge Gibson Brown', 'Alumni'],
                ['Juan Dodds Brown', 'Alumni'],
                ['Rolando Lennie', 'Estudiantes BA'],
                ['Ernesto Brown', 'Alumni'],
                ['Amadeo Vernet', 'San Isidro'],
                ['Alfredo Brown', 'Alumni'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Frederick Dickinson', 'Belgrano AC'],
                ['Eliseo Brown', 'Alumni'],
                ['Lucio Burgos', 'San Isidro'],
            ],
            // «A.Waterman; Calver, J.Robinson; J.Wood, A.Buchan, E.Pullen; H.Hawkey, G.Hime, Hougton, H.Monk, Waymar.»
            'rival_formacion' => [
                'A.Waterman', 'Calver', 'J.Robinson', 'J.Wood', 'A.Buchan', 'E.Pullen', 'H.Hawkey', 'G.Hime', 'Hougton', 'H.Monk', 'Waymar',
            ],
            // Goles, la fuente: «[J.Robinson og, Eliseo Brown (2), L.Burgos, Ernesto Brown (2), M.Susán; H.Monk]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'J.Robinson', 'minuto' => null, 'tipo' => 'gol_en_contra'],
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Lucio Burgos', 'minuto' => null, 'tipo' => 'gol'], // «L.Burgos»
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => null, 'tipo' => 'gol'], // «M.Susán»
                ['lado' => 'rival', 'autor' => 'H.Monk', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1908-07-12-liga-de-rio-de-janeiro',
            'fecha' => '1908-07-12',
            'goles' => [3, 0],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Campo das Laranjeiras',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // «Referee: Mariano Reyna (Arg).»
            'publico' => null,
            'argentina' => [
                ['George Scholefield', 'Belgrano AC'],
                ['Jorge Gibson Brown', 'Alumni'],
                ['Juan Dodds Brown', 'Alumni'],
                ['Rolando Lennie', 'Estudiantes BA'],
                ['Ernesto Brown', 'Alumni'],
                ['Amadeo Vernet', 'San Isidro'],
                ['Alfredo Brown', 'Alumni'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Frederick Dickinson', 'Belgrano AC'],
                ['Eliseo Brown', 'Alumni'],
                ['Lucio Burgos', 'San Isidro'],
            ],
            // «A.Waterman; Victor Etchegaray, J.Robinson; J.Leal, Mutzenbecher, Calver; H.Hawkey, Edwin Cox, Emile Etchegaray, H.Monk, Waymar.»
            'rival_formacion' => [
                'A.Waterman', 'Victor Etchegaray', 'J.Robinson', 'J.Leal', 'Mutzenbecher', 'Calver', 'H.Hawkey', 'Edwin Cox', 'Emile Etchegaray', 'H.Monk', 'Waymar',
            ],
            // Goles, la fuente: «[Ernesto Brown 1, 55, 70]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => 1, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => 55, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => 70, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1908-07-14-combinado-sao-paulo-santos',
            'fecha' => '1908-07-14',
            'goles' => [6, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'C.A.Independiente',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Mariano', 'apellido' => 'Reyna', 'pais' => 'AR'], // «Referee: Mariano Reyna (Arg).»
            'publico' => null,
            'argentina' => [
                ['George Scholefield', 'Belgrano AC'],
                ['Jorge Gibson Brown', 'Alumni'],
                ['Juan Dodds Brown', 'Alumni'],
                ['Rolando Lennie', 'Estudiantes BA'],
                ['Ernesto Brown', 'Alumni'],
                ['Amadeo Vernet', 'San Isidro'],
                ['Alfredo Brown', 'Alumni'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Ricardo Malbrán', 'San Isidro'],
                ['Eliseo Brown', 'Alumni'],
                ['Lucio Burgos', 'San Isidro'],
            ],
            // «Durval; Fernão Salles, Tommy; Mitchell, Argemiro, Rubens; A.Crose, Colston, Voss, Roberts, Perez.»
            'rival_formacion' => [
                'Durval', 'Fernão Salles', 'Tommy', 'Mitchell', 'Argemiro', 'Rubens', 'A.Crose', 'Colston', 'Voss', 'Roberts', 'Perez',
            ],
            // Goles, la fuente: «[Eliseo Brown (2), M.Susán (2), Ernesto Brown (2); Colston]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => null, 'tipo' => 'gol'], // «M.Susán»
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => null, 'tipo' => 'gol'], // «M.Susán»
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ernesto Brown', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Colston', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1909-06-13-tottenham-hotspur',
            'fecha' => '1909-06-13',
            'goles' => [0, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Sociedad Sportiva',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'H.', 'apellido' => 'Torre', 'pais' => 'AR'], // «Referee: H.Torre (Arg)»
            'publico' => null,
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Juan Dodds Brown', 'Alumni'],
                ['Jorge Gibson Brown', 'Alumni'],
                ['Arturo Jacobs', 'Alumni'],
                ['Patricio Browne', 'Alumni'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['José Viale', 'Newell\'s Old Boys'],
                ['Eliseo Brown', 'Alumni'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Alfredo Brown', 'Alumni'],
                ['Gottlob Weiss', 'Alumni'],
            ],
            // «F.Boreham; F.Wilkes, E.Coquet; D.McFarlane, D.Steel, T.Morris; H.Middlemiss, D.Clark, P.McConnor, W.Minter, J.Curtis.»
            'rival_formacion' => [
                'F.Boreham', 'F.Wilkes', 'E.Coquet', 'D.McFarlane', 'D.Steel', 'T.Morris', 'H.Middlemiss', 'D.Clark', 'P.McConnor', 'W.Minter', 'J.Curtis',
            ],
            // Goles, la fuente: «[P.McConnor 46]».
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'P.McConnor', 'minuto' => 46, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1910-05-28-combinado-de-britanicos-residentes',
            'fecha' => '1910-05-28',
            'goles' => [5, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Belgrano Athletic',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano', 'pais' => 'AR'], // «Referee: Héctor Alfano (Arg).»
            'publico' => null,
            // Grant: la fuente escribe «Haroldo M.GRANT».
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Juan Dodds Brown', 'Alumni'],
                ['Jorge Gibson Brown', 'Alumni'],
                ['Maximiliano Susán', 'Estudiantes BA'],
                ['Haroldo M. Grant', 'Belgrano AC'],
                ['Ernesto Brown', 'Alumni'],
                ['José Viale', 'Newell\'s Old Boys'],
                ['Manuel González', 'Newell\'s Old Boys'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['Gottlob Weiss', 'Alumni'],
            ],
            // «A.Scholefield; C.Ferguson, R.Lennie; C.East, S.Parkinson, W.Diggs; D.Hollamby, H.Whaley, P.Golding, S.Leonard, R.Parsons.»
            'rival_formacion' => [
                'A.Scholefield', 'C.Ferguson', 'R.Lennie', 'C.East', 'S.Parkinson', 'W.Diggs', 'D.Hollamby', 'H.Whaley', 'P.Golding', 'S.Leonard', 'R.Parsons',
            ],
            // Goles, la fuente: «[M.González 30, 75, Eliseo Brown 47, 80, A.Watson Hutton 73; H.Whaley 40]».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Manuel González', 'minuto' => 30, 'tipo' => 'gol'], // «M.González»
                ['lado' => 'argentina', 'autor' => 'Manuel González', 'minuto' => 75, 'tipo' => 'gol'], // «M.González»
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => 47, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => 80, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Arnoldo Watson Hutton', 'minuto' => 73, 'tipo' => 'gol'], // «A.Watson Hutton»
                ['lado' => 'rival', 'autor' => 'H.Whaley', 'minuto' => 40, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events', 'referee'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1910-09-13-britanicos-de-chile',
            'fecha' => '1910-09-13',
            'goles' => [5, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => null,
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => null, // la fuente: «?»
            'publico' => null,
            'argentina' => [], // la fuente: «unknown»
            'rival_formacion' => [], // la fuente: «unknown»
            // Goles, la fuente: «[Goodfellow, M.González (3), E.Fernández; ?] (formaciones «unknown», árbitro «?»; «[at Viña del Mar]»)».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Goodfellow', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
                ['lado' => 'argentina', 'autor' => 'M.González', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
                ['lado' => 'argentina', 'autor' => 'M.González', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
                ['lado' => 'argentina', 'autor' => 'M.González', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
                ['lado' => 'argentina', 'autor' => 'E.Fernández', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
            ],
            'goles_sin_autor' => ['rival' => 1],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['events'],
            ],
            'dudas' => [
                'La fuente pone a «Goodfellow» entre los goleadores de Argentina (¿gol en contra sin marcar?). Va como lo escribe.',
            ],
        ],
        [
            'clave' => '1910-09-18-liga-de-valparaiso',
            'fecha' => '1910-09-18',
            'goles' => [3, 0],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => null,
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => null, // la fuente: «?»
            'publico' => null,
            // Sheridan y Lawrie: la fuente escribe «John.B.SHERIDAN» y «James H.LAWRIE».
            'argentina' => [
                ['Carlos Wilson', 'San Isidro'],
                ['Jorge Gibson Brown', 'Alumni'],
                ['Martín Murphy', 'Belgrano AC'],
                ['John B. Sheridan', 'Belgrano AC'],
                ['Patricio Browne', 'Alumni'],
                ['Ernesto Brown', 'Alumni'],
                ['Elías Fernández', 'River Plate'],
                ['James H. Lawrie', 'Alumni'],
                ['Juan Olegario Gil', 'San Isidro'],
                ['Manuel González', 'Newell\'s Old Boys'],
                ['José Viale', 'Newell\'s Old Boys'],
            ],
            'rival_formacion' => [], // la fuente: «unknown»
            // Goles, la fuente: «[J.H.Lawrie, E.Fernández, M.González] (rival «unknown», árbitro «?»; «[at Viña del Mar]»)».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'James H. Lawrie', 'minuto' => null, 'tipo' => 'gol'], // «J.H.Lawrie»
                ['lado' => 'argentina', 'autor' => 'Elías Fernández', 'minuto' => null, 'tipo' => 'gol'], // «E.Fernández»
                ['lado' => 'argentina', 'autor' => 'Manuel González', 'minuto' => null, 'tipo' => 'gol'], // «M.González»
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['lineup_argentina', 'events'],
            ],
            'dudas' => [
                'Ciullini lo pone en Viña del Mar; la lista de Pelayes (y la base), en Valparaíso.',
            ],
        ],
        [
            'clave' => '1910-09-22-liga-de-valparaiso',
            'fecha' => '1910-09-22',
            'goles' => [5, 0],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => null,
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => null, // la fuente: «?»
            'publico' => null,
            'argentina' => [], // la fuente: «unknown»
            'rival_formacion' => [], // la fuente: «unknown»
            // Goles, la fuente: «[J.Gil (2), M.González, J.Sheridan, E.Fernández] (formaciones «unknown», árbitro «?»; «[at Valparaíso]»)».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'J.Gil', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
                ['lado' => 'argentina', 'autor' => 'J.Gil', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
                ['lado' => 'argentina', 'autor' => 'M.González', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
                ['lado' => 'argentina', 'autor' => 'J.Sheridan', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
                ['lado' => 'argentina', 'autor' => 'E.Fernández', 'minuto' => null, 'tipo' => 'gol', 'sin_ficha' => true],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['events'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1910-10-09-montevideo-wanderers',
            'fecha' => '1910-10-09',
            'goles' => [1, 2],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Belvedere',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => null, // la fuente: «?»
            'publico' => null,
            // Club null: la fuente pone «[?]». Leal: «Argentino de Quillmes» (sic). Filipini, Palacio Zino y Britos: «A.FILIPINI», «A.PALACIO ZINO», «J.BRITOS».
            'argentina' => [
                ['José Buruca Laforia', 'Alumni'],
                ['Arnulfo Leal', 'Argentino de Quillmes'],
                ['A. Filipini', null],
                ['Heraclio Montarce', null],
                ['A. Palacio Zino', null],
                ['Casavalle', null],
                ['Domingo Borsalino', 'Estudiantes BA'],
                ['Juan Hospital', 'Racing Club'],
                ['Castaldo', null],
                ['J. Britos', 'Banfield'],
                ['Braulio Ibañez', 'Argentino de Quilmes'],
            ],
            // «Cavallotti; M.Aphestegui, Bertone; Aphestegui, Ross, López; Altamirano, Allende, Bastos, Bastos, Rebagliati.»
            'rival_formacion' => [
                'Cavallotti', 'M.Aphestegui', 'Bertone', 'Aphestegui', 'Ross', 'López', 'Altamirano', 'Allende', 'Bastos', 'Bastos', 'Rebagliati',
            ],
            // Goles, la fuente: «[A.Leal 23; Leal 75og, Bertone 86] (árbitro «?»)».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Arnulfo Leal', 'minuto' => 23, 'tipo' => 'gol'], // «A.Leal»
                ['lado' => 'rival', 'autor' => 'Leal', 'minuto' => 75, 'tipo' => 'gol_en_contra'],
                ['lado' => 'rival', 'autor' => 'Bertone', 'minuto' => 86, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'lineup_argentina', 'lineup_rival', 'events'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1910-11-20-combinado-de-rosario',
            'fecha' => '1910-11-20',
            'goles' => [3, 1],
            'copia' => ['rsssf/arg-unoff-intres-det.html', '8bdb4f353939d8994c3338d9de1b8e21bc0352aea4ba109629e4d3bec12f3634'],
            'cancha' => 'Gimnasia y Esgrima',
            'local' => 'rival', // ✔ Nico, 2026-12-09: «el combinado de Rosario»
            'arbitro' => null, // la fuente: «?»
            'publico' => null,
            'argentina' => [], // la fuente: «unknown»
            'rival_formacion' => [], // la fuente: «unknown»
            // Goles, la fuente: «[?; M.González] (formaciones «unknown», árbitro «?»)».
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'M.González', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'goles_sin_autor' => ['argentina' => 3],
            'citas' => [
                'rsssf-arg-unoff-intres-det' => ['venue', 'events'],
            ],
            'dudas' => [
                'El único goleador que da la fuente, «M.González», es del combinado de Rosario.',
            ],
        ],
    ],
];
