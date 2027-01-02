<?php

/*
 * ⭐ DETALLE DE LOS OFICIALES DE 1921 (completa partidos-1921.php, cargado el 2027-01-02 con sólo el
 * resultado). ✔ Nico, 2027-01-02: «seguí con 1921».
 *
 * Mismo método que detalle-1920.php: se citan la guía de El Gráfico (1997) para la formación de
 * Argentina con clubes y los goles, y el libro de Gabriel Mantz para la del rival. La copia de trabajo es
 * la ficha de Albicelestes de cada partido (no se cita), que lista a los jugadores por apellido: el ORDEN
 * EN CANCHA sale de la guía (el 07/04, el 14/04 y el 25/09, fotos de Nico) y de RSSSF (los tres de la Copa América; el 30/10
 * Argentina coincide con la AUF). Capitanes, de la guía (✔ Nico, 2027-01-02: Polimeni el 07/04 y el 14/04, Matozzi el 25/09, José
 * Alfredo López el 02/10 y Calomino el 16/10 y el 30/10).
 *
 * El 07/04 y el 25/09 (Chile, n.º 87 de la guía, no está en RSSSF), todo de la guía (fotos de Nico,
 * 2027-01-02), con la formación del rival de Mantz. Los goles del rival, que la guía no da, del libro de Mantz (✔ Nico, 2027-01-02).
 *
 * Clubes: los de la guía. Dellavalle va en Belgrano (Córdoba), como RSSSF y Wikipedia (✔ Nico, 2027-01-02:
 * «Belgrano es. La guía dice Talleres, se equivoca»): la guía, en la nota de cada partido. Saruppo, en
 * Sportivo Barracas como la guía; RSSSF lo pone en Newell's (nota).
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
        // Copa América 1921: orden en cancha de las dos formaciones, cancha, árbitro y público.
        'rsssf-21safull' => [
            'tipo' => 'sitio',
            'title' => 'RSSSF — Southamerican Championship 1921',
            'url' => 'https://www.rsssf.org/tables/21safull.html',
            'author' => 'Martín Tabeira',
            'attribution' => 'Martín Tabeira (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Martín Tabeira and RSSSF 2000/16. You are free to copy this document in whole or part provided that proper acknowledgement is given to the authors. All rights reserved.',
            'license_checked_on' => '2027-01-02',
            'snapshot' => 'rsssf/21safull.html',
            'sha256' => '05a4f6919a5052681f08542ce3d98b7e8e2f6459e0376859f1cd18f15c1aead8',
            'charset' => 'ISO-8859-1',
            'copiada_el' => '2026-11-14',
            'copia_nota' => 'Guardada por Nico desde el navegador; última actualización según la página: 11 Feb 2016.',
            'nota' => null,
        ],
        'auf-copa-america-argentina-1921argentina-vs-uruguay1921-10-30' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (copa-america-argentina-1921argentina-vs-uruguay1921-10-30)',
            'url' => 'https://www.auf.org.uy/copa-america-argentina-1921argentina-vs-uruguay1921-10-30/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/copa-america-argentina-1921argentina-vs-uruguay1921-10-30.html',
            'sha256' => '5c2cdd7bdcb38d21c5c97c7e81cdf5168edf5a4c88d20f6e7b0a7ebdb69e85b9',
            'copiada_el' => '2027-01-02',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejaron el árbitro, el público y la formación en esta copia.',
            'nota' => null,
        ],
    ],

    // Los que ya estaban (los mismos de 1919 y 1920).
    'mismas_personas' => [
        'guillermo-magistretti', 'antonio-cortella', 'rodolfo-bruzzone', 'eduardo-uslenghi', 'pedro-calomino',
        'edwin-clarcke', 'pascual-polimeni', 'americo-tesoriere', 'adolfo-celli', 'florindo-bearzotti',
        'jose-alfredo-lopez', 'manuel-dellavalle', 'julio-libonatti', 'raul-echeverria', 'jaime-chavin',
        'juan-salvador-presta',
        // El 25/09: los que se llaman igual (✔ Nico, como en las cargas
        // anteriores; Emilio Fernández es el de 1916), y el árbitro Francisco Jiménez de 1920.
        'emilio-fernandez', 'humberto-juan-recanatini', 'ernesto-matozzi',
        'luis-celico', 'adolfo-heisinger', 'alberico-zabaleta', 'francisco-jimenez',
    ],

    'clubes_nuevos' => [
        'Del Plata' => [],
        'Nueva Chicago' => [],
        'Central Córdoba (Rosario)' => [],
        'Gimnasia y Esgrima (Mendoza)' => [],
        'Vélez Sarsfield' => [],
    ],

    'completar' => [
        [
            'clave' => '1921-04-07-paraguay',
            'fecha' => '1921-04-07',
            'goles' => [1, 3],
            'copia' => ['albicelestes/1921/1921_paraguay-argentina.html', '9cb24cac2a1cc35f259df3a849f57b315fb8511aa26590ce4d9c06b2f4192e1f'],
            'cancha' => 'Parque Caballero',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Mario', 'apellido' => 'Barba', 'pais' => 'PY'], // la guía «Ref: Mario Barba (Paraguay)»
            'publico' => 6000, // la guía «(6.000)»
            // Orden en cancha: la guía (foto de Nico, 2027-01-02).
            'capitan' => 'Pascual Polimeni', // la guía «(c)» (foto de Nico, 2027-01-02)
            'argentina' => [
                ['Guillermo Magistretti', 'Sportivo Palermo'],
                ['Antonio Cortella', 'Boca Juniors'],
                ['Pablo Bertolini', 'Sportivo Palermo'],
                ['Odilón Lizárraga', 'Sportivo Palermo'],
                ['Rodolfo Bruzzone', 'Del Plata'],
                ['Eduardo Uslenghi', 'Sportivo Palermo'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Alfredo Tassin', 'Sportivo Palermo'],
                ['Edwin Clarcke', 'Sportivo Palermo'],
                ['Pedro Corbella', 'Sportivo Palermo'],
                ['Pascual Polimeni', 'Sportivo Palermo'],
            ],
            'rival_formacion' => [ // orden: como la copia (por apellido)
                'Wilfredo Carreras', 'Manuel Fleitas Solich', 'Ramon \'Ramonete\' González', 'Dario Lima',
                'Medina', 'Cesar Mena Porta', 'Angel Portaluppi', 'Arsenio Rodriguez',
                'Daniel Schaerer', 'Geronimo Uriarte', 'Agustin Zelada',
            ],
            // La guía: «Gol: Corbella 25'»; no da los de Paraguay: Uriarte y Schaerer dos, del libro de Mantz (✔ Nico, 2027-01-02), sin minuto. «Tassin A.» en la guía; Alfredo, como la copia. Cancha: la guía «Estadio: Club Olimpia en Parque Caballero».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Pedro Corbella', 'minuto' => 25, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Geronimo Uriarte', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Daniel Schaerer', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Daniel Schaerer', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival', 'events'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1921-04-14-paraguay',
            'fecha' => '1921-04-14',
            'goles' => [2, 2],
            'copia' => ['albicelestes/1921/1921_paraguay-argentina-2.html', 'b00525164fa91ede00eca4727b82fddade8b7349ab83e68a5e4c965217abf027'],
            'cancha' => 'Parque Caballero',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Víctor', 'apellido' => 'Cabañas Saguier', 'pais' => 'PY'], // la guía «Ref: Victor Cabañas Saguier (Paraguay)»
            'publico' => 8000, // la guía «(8.000)»
            // Orden en cancha: la guía (foto de Nico, 2027-01-02).
            'capitan' => 'Pascual Polimeni', // la guía «(c)» (foto de Nico, 2027-01-02)
            'argentina' => [
                ['Guillermo Magistretti', 'Sportivo Palermo'],
                ['Antonio Cortella', 'Boca Juniors'],
                ['Pablo Bertolini', 'Sportivo Palermo'],
                ['Ludovico Bidoglio', 'Sportivo Palermo'],
                ['Rodolfo Bruzzone', 'Del Plata'],
                ['Eduardo Uslenghi', 'Sportivo Palermo'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Pablo Bosso', 'Boca Juniors'],
                ['Edwin Clarcke', 'Sportivo Palermo'],
                ['Pedro Corbella', 'Sportivo Palermo'],
                ['Pascual Polimeni', 'Sportivo Palermo'],
            ],
            'rival_formacion' => [ // orden: como la copia (por apellido)
                'Isidoro Benitez Casco', 'Wilfredo Carreras', 'Manuel Fleitas Solich', 'Ramon \'Ramonete\' González',
                'Cesar Mena Porta', 'Angel Portaluppi', 'Arsenio Rodriguez', 'Daniel Schaerer',
                'Geronimo Uriarte', 'Agustin Zelada', 'Narciso Zelada',
            ],
            // La guía: «Goles: Clarcke 4', Calomino 55' penal»; no da los de Paraguay: los dos de Gerónimo Uriarte, del libro de Mantz (✔ Nico, 2027-01-02), sin minuto. Cancha: la guía «Estadio: Club Olimpia en Parque Caballero»; la copia «Parque Caballero».
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Edwin Clarcke', 'minuto' => 4, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Pedro Calomino', 'minuto' => 55, 'tipo' => 'penal_convertido'],
                ['lado' => 'rival', 'autor' => 'Geronimo Uriarte', 'minuto' => null, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Geronimo Uriarte', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival', 'events'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1921-09-25-chile',
            'fecha' => '1921-09-25',
            'goles' => [4, 1],
            'copia' => ['albicelestes/1921/1921_chile-argentina.html', 'a695a75c3c9304b1e2eba70b9994ec81e171d204c4b554634de20a1303ae26b5'],
            'cancha' => 'Valparaíso Sporting Club',
            'local' => 'rival', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Francisco', 'apellido' => 'Jiménez', 'pais' => 'CL', 'como_la_fuente' => 'Francisco J. Jiménez'], // la guía «Ref: Francisco J.Jiménez (Chile)»: el de 1920
            'publico' => 3000, // la guía «(3.000)»
            // Orden en cancha: la guía (foto de Nico, 2027-01-02).
            'capitan' => 'Ernesto Matozzi', // la guía «(c)»; ✔ Nico, 2027-01-02
            'argentina' => [
                ['Emilio Fernández', 'Gimnasia y Esgrima LP'],
                ['Pedro Omar', 'San Lorenzo'],
                ['Humberto Juan Recanatini', 'Sportivo Almagro'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['José Boffi', 'Vélez Sarsfield'],
                ['Luis Celico', 'Atlanta'],
                ['Adolfo Heisinger', 'Tigre'],
                ['Albérico Zabaleta', 'Racing Club'],
                ['Gerardo Caldas', 'Defensores de Belgrano'],
                ['Manuel Seoane', 'Independiente'],
                ['Manuel Pardal', 'Platense'],
            ],
            'rival_formacion' => [ // orden: como la copia
                'Guillermo Bernal', 'Victor Zavala', 'Ulises Poirier', 'Humberto Elgueta',
                'Victor Toro', 'Enrique Teuche', 'Guillermo Saavedra', 'Juan Legarreta',
                'Eufemio Fuentes', 'Alfredo France', 'Aurelio Domínguez',
            ],
            // La guía: «Goles: Seoane 15', 70' y 73', Caldás 85'»; no da el de Chile: Guillermo Saavedra, del libro de Mantz (✔ Nico, 2027-01-02); la copia de trabajo le pone 60', sin cargar hasta que Nico lo vea en el libro. Nombres como la copia («Caldás», «Heissinger», «Mattozzi» y «José Boffi» en la guía; la copia: José Luis Boffi).
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Manuel Seoane', 'minuto' => 15, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Manuel Seoane', 'minuto' => 70, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Manuel Seoane', 'minuto' => 73, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Gerardo Caldas', 'minuto' => 85, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Guillermo Saavedra', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival', 'events'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1921-10-02-brasil',
            'fecha' => '1921-10-02',
            'goles' => [1, 0],
            'copia' => ['albicelestes/1921/1921_argentina-brazil.html', 'd283856a4c62cbc4b53bd446a362704f76d40dfdb81003e67885d96f7d469f44'],
            'cancha' => 'Estadio del C. Sportivo Barracas',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Ricardo', 'apellido' => 'Vallarino', 'pais' => 'UY'], // RSSSF «Ricardo Vallarino URU»
            'publico' => 20000, // RSSSF «(20,000)»
            // Orden en cancha: RSSSF.
            'capitan' => 'José Alfredo López', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Américo Tesoriere', 'Boca Juniors'],
                ['Adolfo Celli', 'Newell\'s'],
                ['Florindo Bearzotti', 'Belgrano de Rosario'],
                ['José Alfredo López', 'Boca Juniors'],
                ['Manuel Dellavalle', 'Belgrano (Córdoba)'],
                ['Emilio Solari', 'Nueva Chicago'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Julio Libonatti', 'Newell\'s'],
                ['Gabino Sosa', 'Central Córdoba (Rosario)'],
                ['Raul Echeverria', 'Estudiantes LP'],
                ['Jaime Chavín', 'Huracán'],
            ],
            'rival_formacion' => [ // orden: RSSSF; nombres como la copia
                'Kuntz', 'Telefone', 'Barata', 'Lais',
                'Alfredinho', 'Dino', 'Zeze', 'Candiota',
                'Nono', 'Ernesto Duarte Machado', 'Orlando',
            ],
            'nota' => 'La guía de El Gráfico (1997) pone a Manuel Dellavalle en Talleres (Córdoba); RSSSF y Wikipedia, en Belgrano (Córdoba).',
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Julio Libonatti', 'minuto' => 27, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'lineup_argentina', 'events'],
                'rsssf-21safull' => ['venue', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1921-10-16-paraguay',
            'fecha' => '1921-10-16',
            'goles' => [3, 0],
            'copia' => ['albicelestes/1921/1921_argentina-paraguay.html', '1795ce110aa4b43b6b63b4bbb9ca405bcd8703f95ba65d26296ca397c5e25703'],
            'cancha' => 'Estadio del C. Sportivo Barracas',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Ricardo', 'apellido' => 'Vallarino', 'pais' => 'UY'], // RSSSF «Ricardo Vallarino URU»
            'publico' => 25000, // RSSSF «(25,000)»
            // Orden en cancha: RSSSF.
            'capitan' => 'Pedro Calomino', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Américo Tesoriere', 'Boca Juniors'],
                ['Adolfo Celli', 'Newell\'s'],
                ['Florindo Bearzotti', 'Belgrano de Rosario'],
                ['Juan Salvador Presta', 'Porteño'],
                ['Manuel Dellavalle', 'Belgrano (Córdoba)'],
                ['Emilio Solari', 'Nueva Chicago'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Julio Libonatti', 'Newell\'s'],
                ['Blas Saruppo', 'Sportivo Barracas'],
                ['Raul Echeverria', 'Estudiantes LP'],
                ['Vicente González', 'Gimnasia y Esgrima (Mendoza)'],
            ],
            'rival_formacion' => [ // orden: como la copia (por apellido). ✔ Nico, 2027-01-02: la del libro de Mantz, como la copia; RSSSF da otra (Radice - Paredes, González - Delgado, Fleitas Solich, Benítez Casco - Schaerer, Lima, López, Rivas, Vera)
                'Modesto Denis', 'Luciano Capdevila', 'Carlos Elizeche Benitez', 'Enrique Erico',
                'Manuel Fleitas Solich', 'Ildefonso Lopez', 'Cesar Mena Porta', 'J Miranda',
                'Venancio Paredes', 'Gerardo Rivas', 'Daniel Schaerer',
            ],
            'nota' => 'La guía de El Gráfico (1997) pone a Manuel Dellavalle en Talleres (Córdoba); RSSSF y Wikipedia, en Belgrano (Córdoba). RSSSF pone a Blas Saruppo en Newell\'s Old Boys; la guía, en Sportivo Barracas.',
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Julio Libonatti', 'minuto' => 43, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Blas Saruppo', 'minuto' => 71, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Raul Echeverria', 'minuto' => 76, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'lineup_argentina', 'events'],
                'rsssf-21safull' => ['venue', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1921-10-30-uruguay',
            'fecha' => '1921-10-30',
            'goles' => [1, 0],
            'copia' => ['albicelestes/1921/1921_argentina-uruguay.html', 'de0dcb44b12ba7745087bc566f625be7d696e63edfe94f95dc59cea4a88b7ba4'],
            'cancha' => 'Estadio del C. Sportivo Barracas',
            'local' => 'argentina', // ✔ Nico: por la ciudad
            'arbitro' => ['nombre' => 'Pedro', 'apellido' => 'Santos', 'pais' => 'BR'], // RSSSF «Pedro Santos BRA»; AUF «Pedro Santos (BRA)»
            'publico' => 35000, // RSSSF «(35,000)» y la AUF «Público: 35.000»
            // Orden en cancha: RSSSF (Argentina coincide con la AUF).
            'capitan' => 'Pedro Calomino', // ✔ Nico, 2027-01-02: la guía
            'argentina' => [
                ['Américo Tesoriere', 'Boca Juniors'],
                ['Adolfo Celli', 'Newell\'s'],
                ['Florindo Bearzotti', 'Belgrano de Rosario'],
                ['José Alfredo López', 'Boca Juniors'],
                ['Manuel Dellavalle', 'Belgrano (Córdoba)'],
                ['Emilio Solari', 'Nueva Chicago'],
                ['Pedro Calomino', 'Boca Juniors'],
                ['Julio Libonatti', 'Newell\'s'],
                ['Blas Saruppo', 'Sportivo Barracas'],
                ['Raul Echeverria', 'Estudiantes LP'],
                ['Vicente González', 'Gimnasia y Esgrima (Mendoza)'],
            ],
            'rival_formacion' => [ // orden: RSSSF; nombres como la copia
                'Manuel Beloutas', 'José Benincasa', 'Alfredo Foglino', 'Fausto Broncini',
                'Alfredo Zibechi', 'Juan Molinari', 'Pascual Somma', 'Norberto Casanello',
                'José Piendibene', 'Ángel Romano', 'Antonio Campolo',
            ],
            'nota' => 'La guía de El Gráfico (1997) pone a Manuel Dellavalle en Talleres (Córdoba); RSSSF y Wikipedia, en Belgrano (Córdoba). RSSSF pone a Blas Saruppo en Newell\'s Old Boys; la guía, en Sportivo Barracas.',
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Julio Libonatti', 'minuto' => 57, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'lineup_argentina', 'events'],
                'rsssf-21safull' => ['venue', 'referee', 'attendance'],
                'sa-lineups' => ['lineup_rival'],
                'auf-copa-america-argentina-1921argentina-vs-uruguay1921-10-30' => ['referee', 'attendance'],
            ],
            'dudas' => [],
        ],
    ],
];
