<?php

/*
 * ⭐ DETALLE DE LOS 33 OFICIALES DE 1911-1916 (completa partidos cargados el 2026-12-09 desde RSSSF, y el
 * 27/04/1913 desde la guía, con sólo el resultado). ✔ Nico, 2026-12-09: «podés continuar con los
 * partidos hasta el último de 1916».
 *
 * Mismo método que detalle-1905-1910.php: se citan la guía de El Gráfico (1997) para la formación de
 * Argentina con clubes, la cancha y los goles, y el libro de Gabriel Mantz para la del rival; Nico coteja
 * las dos desde la app. La copia de trabajo es la ficha de Albicelestes de cada partido (no se cita; su
 * sha256 queda acá). Árbitros y capitanes van aparte, con su fuente.
 *
 * Nombres de los jugadores como los escribe la copia; club como lo escribe su tabla «Player Details».
 * Goles: «[ P penalty ]» es penal convertido y «[ OG own goal ]» gol en contra (va del lado al que le
 * suma). Local por la ciudad (✔ Nico). Generado desde las copias; las identidades las decide Nico.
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
        // Árbitros y público (2026-12-10): los buscó el agente de árbitros de Nico; Claude cotejó cada renglón en
        // estas copias. Nombre completo, el que da la fuente más completa (la AUF); el país, sólo si las fuentes coinciden.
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
        'rsssf-rocadet' => [
            'tipo' => 'sitio',
            'title' => 'RSSSF — Copa Roca - Match Details',
            'url' => 'https://www.rsssf.org/tablesr/rocadet.html',
            'author' => null,
            'attribution' => 'RSSSF',
            'tier' => 'secundaria',
            'license_text' => 'You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-12-10',
            'snapshot' => 'rsssf/rocadet.html',
            'sha256' => '5f72a5d1fa686974ae933555bd49bf9f52ce23e0378fa9f51ac4e4c5ee8137cb',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'rsssf-16safull' => [
            'tipo' => 'sitio',
            'title' => 'RSSSF — South American Championship 1916',
            'url' => 'https://www.rsssf.org/tables/16safull.html',
            'author' => 'Martín Tabeira',
            'attribution' => 'Martín Tabeira (RSSSF)',
            'tier' => 'secundaria',
            'license_text' => '(C) Copyright Martín Tabeira and RSSSF 2000/07. You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.',
            'license_checked_on' => '2026-12-10',
            'snapshot' => 'rsssf/16safull.html',
            'sha256' => 'b7ef17ac64dd6effd4921d99bd4dd9ab4383fd0422460ef0000ec824549d7ce3',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'Guardada por Nico desde el navegador. Árbitros en la sección «Referees» y en el renglón de cada partido.',
            'nota' => null,
        ],
        'partidosdelaroja-1916-07-06' => [
            'tipo' => 'sitio',
            'title' => 'Partidos de la Roja — [06/07/1916] Argentina-Chile | 6:1',
            'url' => 'https://www.partidosdelaroja.com/1970/01/06071916-argentina-chile-61.html',
            'author' => null,
            'attribution' => 'Partidos de la Roja',
            'tier' => 'secundaria',
            'license_text' => 'Creative Commons Atribución-CompartirIgual 4.0 Internacional (CC BY-SA 4.0). Según el pie de la página.',
            'license_checked_on' => '2026-12-10',
            'snapshot' => 'partidosdelaroja/06071916-argentina-chile-61.html',
            'sha256' => '76966c7c5e363dca87c04619fd5c6f9856ceee0061160397eb90b5b62ff2087d',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'Bajada con curl.',
            'nota' => null,
        ],
        'partidosdelaroja-1916-07-12' => [
            'tipo' => 'sitio',
            'title' => 'Partidos de la Roja — [12/07/1916] Argentina-Chile | 1:0',
            'url' => 'https://www.partidosdelaroja.com/1970/01/12071916-argentina-chile-10.html',
            'author' => null,
            'attribution' => 'Partidos de la Roja',
            'tier' => 'secundaria',
            'license_text' => 'Creative Commons Atribución-CompartirIgual 4.0 Internacional (CC BY-SA 4.0). Según el pie de la página.',
            'license_checked_on' => '2026-12-10',
            'snapshot' => 'partidosdelaroja/12071916-argentina-chile-10.html',
            'sha256' => 'ed381987a1996c053e09cddc28583a46f41828eccaa5778edf89923346516dc4',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'Bajada con curl.',
            'nota' => null,
        ],
        'auf-amistosoargentina-vs-uruguay1911-08-15' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistosoargentina-vs-uruguay1911-08-15)',
            'url' => 'https://www.auf.org.uy/amistosoargentina-vs-uruguay1911-08-15/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosoargentina-vs-uruguay1911-08-15.html',
            'sha256' => '643aaccc68b4a08c7e688e88dd8c073628aaa622a38fe849229a14f12df7894c',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19110917' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19110917)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19110917/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19110917.html',
            'sha256' => 'e40f004e2f60cafa729c59662a7e4efd9efd5c243c4f0f622baa43f80c34d733',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19111008' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19111008)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19111008/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19111008.html',
            'sha256' => '7cfbb32a503e028cffa98bb0970080b2e8b6a51b241f7577231607aa395fe45d',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19111022' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19111022)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19111022/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19111022.html',
            'sha256' => '0a2f2f820308e2f4c4ea242f72b4316ff31ecc25ce0a9388be30f2bb1685c19c',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19111029' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19111029)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19111029/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19111029.html',
            'sha256' => 'dbe3f133f6f154908b8b0ceb8c947c497cf22b5cd8f6c99cae33d4eecf8f0388',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistosouruguay-vs-argentina1912-08-15' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistosouruguay-vs-argentina1912-08-15)',
            'url' => 'https://www.auf.org.uy/amistosouruguay-vs-argentina1912-08-15/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosouruguay-vs-argentina1912-08-15.html',
            'sha256' => '156229de2c5f7e53815f9719b811993d62874e457f7c5146ce78431bfcf6c86f',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19120922' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19120922)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19120922/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19120922.html',
            'sha256' => '7a869455ad61d7ade9165692230fc2d7dd4b45429e5385ab1a5481cdf5f6afa1',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19121006' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19121006)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19121006/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19121006.html',
            'sha256' => 'e2b442ee86ece7f8ee3b1b5794dd7c59b7162eba958e8b4fb7001a3fe55477df',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19121201' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19121201)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19121201/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19121201.html',
            'sha256' => '77bead4b8e77d2d865a963d584807a1cbb450bc1ecb08832cb71c26126e3f8d8',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistosoargentina-vs-uruguay1913-04-27' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistosoargentina-vs-uruguay1913-04-27)',
            'url' => 'https://www.auf.org.uy/amistosoargentina-vs-uruguay1913-04-27/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosoargentina-vs-uruguay1913-04-27.html',
            'sha256' => '42116de1c605ab9ffe6b0a718ad958a16a4e80e90784db8ddc30bfc35137fcc4',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19130615' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19130615)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19130615/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19130615.html',
            'sha256' => '5b88f6fdfb1c463a827800d80250338210e9601c1795c57a74ac32a30a0fdbe5',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19130709' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19130709)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19130709/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19130709.html',
            'sha256' => '799384a3678cf46055cde0dbb07a914d2109d08cfcc526bc6a40336b8427fc24',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistosoargentina-vs-uruguay1913-08-15' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistosoargentina-vs-uruguay1913-08-15)',
            'url' => 'https://www.auf.org.uy/amistosoargentina-vs-uruguay1913-08-15/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosoargentina-vs-uruguay1913-08-15.html',
            'sha256' => 'de52af2b3a6030dacac8fa38ab9bf5d7e6440e916c0d5a441beb5edd99a6e419',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19131005' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19131005)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19131005/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19131005.html',
            'sha256' => '47691c7a3af13aadf9632c16310e6fda9a70a0388c48f8cdf6055efb86ae4284',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19150718' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19150718)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19150718/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19150718.html',
            'sha256' => '9441853f7a48940c90a6e3dadf141a33283c4fcba5181ee2cd144f56b580b39e',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19150912' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19150912)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19150912/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19150912.html',
            'sha256' => '64a3f34ab9aa277d31ba8a122b3bad7bac9a6004d1840186719da24f75886840',
            'copiada_el' => '2026-12-29',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19131026' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19131026)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19131026/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19131026.html',
            'sha256' => 'bf2f4c545398470a07ec7e8add37114de2494858e13221216b5ccf3982428bad',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19140830' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19140830)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19140830/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19140830.html',
            'sha256' => '5f5755e9e08668c07a3941f260cd423a2971a044d55537c34764b6bea8252e61',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19140913' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19140913)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19140913/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19140913.html',
            'sha256' => 'cb805a4f04b0c56b9bb245f22bc2bea5fc384667e16ca9e8f9e7c233e13ae199',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistosoargentina-vs-uruguay1915-08-15' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistosoargentina-vs-uruguay1915-08-15)',
            'url' => 'https://www.auf.org.uy/amistosoargentina-vs-uruguay1915-08-15/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosoargentina-vs-uruguay1915-08-15.html',
            'sha256' => '5a50b3d41f1a404f5dd0b1de0a441fc11112860f53e29b839d0a43ee457a118c',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-copa-america-argentina-1916argentina-vs-uruguay1916-07-17' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (copa-america-argentina-1916argentina-vs-uruguay1916-07-17)',
            'url' => 'https://www.auf.org.uy/copa-america-argentina-1916argentina-vs-uruguay1916-07-17/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/copa-america-argentina-1916argentina-vs-uruguay1916-07-17.html',
            'sha256' => '6306287cae80d38b82baa6289fcc0129d59754bceb300a3bb9e758e4a2a415da',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistosouruguay-vs-argentina1916-08-15' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistosouruguay-vs-argentina1916-08-15)',
            'url' => 'https://www.auf.org.uy/amistosouruguay-vs-argentina1916-08-15/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistosouruguay-vs-argentina1916-08-15.html',
            'sha256' => '6c1f0315dc6d9575f7fe7e1a8c6503437922687454ce4b7caa873dc61838fa3d',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19160815' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19160815)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19160815/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19160815.html',
            'sha256' => '6b78b6926557ae970f007b7e2bec0e353f7d7761f41c5c179b65e8039df43136',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19161001' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19161001)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19161001/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19161001.html',
            'sha256' => '112b2dd13666f697019d8ff9b98fc81e7c93f0e4fcb3104369d7e0a8689c132c',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-argentina-vs-uruguay-19161001' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Argentina vs Uruguay (amistoso-argentina-vs-uruguay-19161001)',
            'url' => 'https://www.auf.org.uy/amistoso-argentina-vs-uruguay-19161001/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-argentina-vs-uruguay-19161001.html',
            'sha256' => 'b1d4ed11f04461ce9981422a99b08ada3016aacef8a7cb1a40ba74f2fefb6727',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
        'auf-amistoso-uruguay-vs-argentina-19161029' => [
            'tipo' => 'sitio',
            'title' => 'AUF — Uruguay vs Argentina (amistoso-uruguay-vs-argentina-19161029)',
            'url' => 'https://www.auf.org.uy/amistoso-uruguay-vs-argentina-19161029/',
            'author' => 'Asociación Uruguaya de Fútbol',
            'attribution' => 'Asociación Uruguaya de Fútbol (auf.org.uy)',
            'tier' => 'secundaria',
            'license_text' => null,
            'license_checked_on' => '2026-12-10',
            'notes' => 'La ficha de la AUF dice «* Formulario no oficial» debajo del árbitro.',
            'snapshot' => 'auf/amistoso-uruguay-vs-argentina-19161029.html',
            'sha256' => '53b59e5e5fd3ddd2f879157f4642548053b1177127518d0287e2613887ad34f3',
            'copiada_el' => '2026-12-10',
            'copia_nota' => 'La guardó el agente de árbitros de Nico desde el navegador; se cotejó el renglón del árbitro en esta copia.',
            'nota' => null,
        ],
    ],

    // Decisiones anteriores de Nico: «Jorge Brown» es Jorge Gibson Brown (2026-11-29) y «Harry Hayes»
    // es Juan Enrique «Harry» Hayes (2026-12-08).
    'personas' => [
        'Jorge Brown' => 'jorge-gibson-brown',
        'Harry Hayes' => 'juan-enrique-hayes',
    ],

    // ✔ Nico, 2026-12-09: «son los mismos» (los 18 que ya estaban con el mismo nombre). Los que sólo
    // comparten apellido con alguien (Manuel Malbrán, Alfredo Lorenzo Dickinson, Carlos González, Pedro
    // Rithner, Ennis Hayes, Emilio Fernández) son personas nuevas.
    'mismas_personas' => [
        'jorge-gibson-brown', 'juan-enrique-hayes',
        'alfredo-brown', 'arnoldo-watson-hutton', 'arturo-jacobs', 'carlos-lett', 'carlos-tomas-wilson',
        'elias-fernandez', 'eliseo-brown', 'ernesto-brown', 'haroldo-grant', 'henry-lawrie', 'jose-viale',
        'juan-domingo-brown', 'juan-hospital', 'juan-jose-rithner', 'juan-rossi', 'manuel-paulino-gonzalez',
        'maximiliano-susan', 'zenon-diaz',
        // Arturo Chiappe ya está desde el 27/05/1910 (Partidos de la Roja; ✔ Nico, 2026-12-29).
        'arturo-chiappe',
    ],

    // ✔ Nico, 2026-12-09: el «Parque Belvedere» de la copia es la «Belvedere» de 1909-1910.
    'canchas' => [
        'Parque Belvedere' => 'belvedere',
    ],

    // ✔ Nico, 2026-12-09: los de Rosario llevan «(R)»; los demás, como los escribe la copia
    // («Estudiantes LP» aparte de «Estudiantes», que es Estudiantes (BA)).
    'clubes_nuevos' => [
        'Tiro Federal (R)' => [],
        'Gimnasia y Esgrima (R)' => [],
    ],
    'clubes' => [
        'Tiro Federal' => 'tiro-federal-r',
        'Gimnasia y Esgrima Rosario' => 'gimnasia-y-esgrima-r',
    ],

    'completar' => [
        // ---------------------------------------------------------------- 1911
        [
            'clave' => '1911-08-15-uruguay',
            'fecha' => '1911-08-15',
            'goles' => [0, 2],
            'copia' => ['albicelestes/1911/1911_argentina-uruguay.html', '5f0f0bdb19d18fbfbd6995f206a72d9bdb5070bcb70368eaed167328eccb5f1a'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano', 'pais' => 'AR'], // «Árbitro: Héctor Alfano (ARG)»
            'publico' => 15000, // auf-amistosoargentina-vs-uruguay1911-08-15
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Manuel Malbrán', 'San Isidro'],
                ['Haroldo Grant', 'Belgrano'],
                ['Ernesto Brown', 'Alumni'],
                ['Elías Fernández', 'San Isidro'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Harry Hayes', 'Rosario Central'],
                ['Carlos Lett', 'Alumni'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Carlos Ronzoni', 'José Benincasa', 'Jorge Pacheco',
                'José María Durán', 'Ramón Ríos', 'José Brachi', 'Pablo Dacal',
                'José Piendibene', 'Ángel Romano', 'Pascual Somma',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 84, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Pablo Dacal', 'minuto' => 88, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistosoargentina-vs-uruguay1911-08-15' => ['referee', 'attendance'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1911-09-17-uruguay',
            'fecha' => '1911-09-17',
            'goles' => [3, 2],
            'copia' => ['albicelestes/1911/1911_uruguay-argentina.html', 'a9a56529db05035f176e1520a4317bf17cc4f6adb8757af3b5d299aed85c267a'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Álvaro', 'apellido' => 'Saralegui', 'pais' => 'UY'], // «Árbitro: Alvaro Saralegui (URU)»
            'publico' => 15000, // auf-amistoso-uruguay-vs-argentina-19110917
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Alfredo Lorenzo Dickinson', 'Alumni'],
                ['Cirilo Russ', 'Quilmes'],
                ['Alfredo Peel', 'Alumni'],
                ['Maximiliano Susán', 'Alumni'],
                ['Alfredo Brown', 'Alumni'],
                ['Eliseo Brown', 'Alumni'],
                ['Harry Hayes', 'Rosario Central'],
                ['Elías Fernández', 'San Isidro'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Carlos Ronzoni', 'Martín Aphesteguy', 'Jorge Pacheco',
                'John Harley', 'Ramón Ríos', 'José Brachi', 'Felipe Canavessi',
                'José Piendibene', 'Ángel Romano', 'Pascual Somma',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Alfredo Brown', 'minuto' => 31, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => 54, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Felipe Canavessi', 'minuto' => 58, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Ángel Romano', 'minuto' => 60, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Eliseo Brown', 'minuto' => 75, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19110917' => ['referee', 'attendance'],
                'rsssf-newton-det' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1911-10-08-uruguay',
            'fecha' => '1911-10-08',
            'goles' => [1, 1],
            'copia' => ['albicelestes/1911/1911_uruguay-argentina-2.html', '904abb94d0c3ec19acf58cd2201116b2093deb181813715f03634682582490b6'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'León', 'apellido' => 'Peyrou', 'pais' => 'UY'], // «Árbitro: León Peyrou (URU)»
            'publico' => 12000, // auf-amistoso-uruguay-vs-argentina-19111008
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Alfredo Peel', 'Alumni'],
                ['Ernesto Brown', 'Alumni'],
                ['Alfredo Lorenzo Dickinson', 'Alumni'],
                ['Elías Fernández', 'San Isidro'],
                ['Alfredo Brown', 'Alumni'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Harry Hayes', 'Rosario Central'],
                ['Maximiliano Susán', 'Alumni'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Carlos Ronzoni', 'Martín Aphesteguy', 'Jorge Pacheco',
                'John Harley', 'Ramón Ríos', 'Vicente Módena', 'Pablo Dacal',
                'José Piendibene', 'Felipe Canavessi', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Arnoldo Watson Hutton', 'minuto' => 21, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 68, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19111008' => ['referee', 'attendance'],
                'rsssf-honoruru' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1911-10-22-uruguay',
            'fecha' => '1911-10-22',
            'goles' => [2, 0],
            'copia' => ['albicelestes/1911/1911_argentina-uruguay-2.html', '1a6d31cc9a621c21cc7f4547f37d77a57e99d957055e888569cc025fddfaa76a'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano', 'pais' => 'AR'], // «Árbitro: Héctor Alfano (ARG)»
            'publico' => 18000, // auf-amistoso-argentina-vs-uruguay-19111022
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Alfredo Peel', 'Alumni'],
                ['Maximiliano Susán', 'Alumni'],
                ['Alfredo Lorenzo Dickinson', 'Alumni'],
                ['Elías Fernández', 'San Isidro'],
                ['Antonio Piaggio', 'Porteño'],
                ['Ernesto Brown', 'Alumni'],
                ['Harry Hayes', 'Rosario Central'],
                ['Arnoldo Watson Hutton', 'Alumni'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Edmundo Novoa', 'Miguel Aphesteguy', 'Jorge Pacheco',
                'John Harley', 'Ramón Ríos', 'Vicente Módena', 'Pablo Dacal',
                'José Piendibene', 'Felipe Canavessi', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Antonio Piaggio', 'minuto' => 30, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Antonio Piaggio', 'minuto' => 44, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19111022' => ['referee', 'attendance'],
                'rsssf-honorarg' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1911-10-29-uruguay',
            'fecha' => '1911-10-29',
            'goles' => [0, 3],
            'copia' => ['albicelestes/1911/1911_uruguay-argentina-3.html', 'bcfcefa05bda7c1f98d45122f13b2840e2dac36949a44389924cfd9b9f8ecd16'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'J.', 'apellido' => 'Dall\'Orto', 'pais' => 'UY'], // «Árbitro: Juan Dall Orto (URU)»
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Alumni'],
                ['Juan Domingo Brown', 'Alumni'],
                ['Alfredo Peel', 'Alumni'],
                ['Maximiliano Susán', 'Alumni'],
                ['Alfredo Lorenzo Dickinson', 'Alumni'],
                ['Elías Fernández', 'San Isidro'],
                ['Arnoldo Watson Hutton', 'Alumni'],
                ['Antonio Piaggio', 'Porteño'],
                ['Harry Hayes', 'Rosario Central'],
                ['Henry Lawrie', 'Alumni'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Miguel Aphesteguy', 'Martín Aphesteguy', 'Jorge Pacheco',
                'John Harley', 'Ramón Ríos', 'Vicente Módena', 'Pablo Dacal',
                'José Piendibene', 'Felipe Canavessi', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 13, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 74, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Felipe Canavessi', 'minuto' => 81, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19111029' => ['referee'],
                'rsssf-honoruru' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],

        // ---------------------------------------------------------------- 1912
        [
            'clave' => '1912-08-15-uruguay',
            'fecha' => '1912-08-15',
            'goles' => [0, 2],
            'copia' => ['albicelestes/1912/1912_uruguay-argentina.html', '9a6e38c1f96686a589f6059422910c2793fcae13c31f36ff6b42ffc7a6dbec68'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Álvaro', 'apellido' => 'Saralegui', 'pais' => 'UY'], // «Árbitro: Álvaro Saralegui (URU)»
            'publico' => 18000, // auf-amistosouruguay-vs-argentina1912-08-15
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Quilmes'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['José Morroni', 'San Isidro'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Ernesto Brown', 'Quilmes'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Antonio Ameal', 'River Plate'],
                ['Guillermo Dannaher', 'Tiro Federal'],
                ['Harry Hayes', 'Rosario Central'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Martín Aphesteguy', 'Jorge Pacheco',
                'José María Durán', 'Alfredo Foglino', 'Vicente Módena', 'Pablo Dacal',
                'José Piendibene', 'Carlos Scarone', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Pablo Dacal', 'minuto' => 24, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Carlos Scarone', 'minuto' => 56, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistosouruguay-vs-argentina1912-08-15' => ['referee', 'attendance'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1912-08-25-uruguay',
            'fecha' => '1912-08-25',
            'goles' => [0, 3],
            'copia' => ['albicelestes/1912/1912_uruguay-argentina-2.html', 'ac0cc8c52aec734360c56d5b859878fc82ab37ab78a8d776bc51ba9ff443a06d'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Álvaro', 'apellido' => 'Saralegui', 'pais' => 'UY'], // RSSSF: «Referee: A.Saralegui (URU).»; la guía, Saralegui (✔ Nico, 2026-12-29: es Álvaro Saralegui)
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Quilmes'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Cirilo Russ', 'Quilmes'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Ernesto Brown', 'Quilmes'],
                ['Manuel Paulino González', 'Newell\'s'],
                ['Arnoldo Watson Hutton', 'Belgrano'],
                ['Robert Sidney Buck', 'Quilmes'],
                ['Harry Hayes', 'Rosario Central'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Martín Aphesteguy', 'Jorge Pacheco',
                'José María Durán', 'Alfredo Foglino', 'Vicente Módena', 'Pablo Dacal',
                'José Piendibene', 'Carlos Scarone', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Pablo Dacal', 'minuto' => 33, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Carlos Scarone', 'minuto' => 43, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Ángel Romano', 'minuto' => 77, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-honoruru' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [
                'Árbitro: la AUF da a León Peyrou (URU); RSSSF y la guía, a Saralegui, que es el que va (✔ Nico, 2026-12-29).',
            ],
        ],
        [
            'clave' => '1912-09-22-uruguay',
            'fecha' => '1912-09-22',
            'goles' => [0, 1],
            'copia' => ['albicelestes/1912/1912_argentina-uruguay.html', '3498a7a82b8ca489ed73e377cfa35dc19e9c50c9fefeef3dfc4be144bf895aa2'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => ['nombre' => 'Guillermo A.', 'apellido' => 'Jordan', 'pais' => 'AR'], // «Árbitro: Guillermo Jordán (ARG)»
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Juan José Rithner', 'Porteño'],
                ['Antonio Apraiz', 'Gimnasia y Esgrima BA'],
                ['Arturo Reparaz', 'Gimnasia y Esgrima BA'],
                ['Juan Johnston', 'Argentino de Quilmes'],
                ['Ernesto Sande', 'Independiente'],
                ['Gerónimo Badaracco', 'Argentino de Quilmes'],
                ['Pedro Calomino', 'Argentino de Quilmes'],
                ['Antonio Márquez', 'Porteño'],
                ['Antonio Piaggio', 'Porteño'],
                ['Santiago Sayanes', 'Gimnasia y Esgrima BA'],
                ['Pascual Polimeni', 'Argentino de Quilmes'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Martín Aphesteguy', 'Jorge Pacheco',
                'José María Durán', 'Alfredo Foglino', 'Vicente Módena', 'Pablo Dacal',
                'José Piendibene', 'Carlos Scarone', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Arturo Reparaz', 'minuto' => 79, 'tipo' => 'gol_en_contra'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19120922' => ['referee'],
                'rsssf-honorarg' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1912-10-06-uruguay',
            'fecha' => '1912-10-06',
            'goles' => [3, 3],
            'copia' => ['albicelestes/1912/1912_argentina-uruguay-2.html', '7d15e5a44e58ea9ff8d82745b69c648f116fa89ba469116123ebabd46889dc36'],
            'cancha' => 'Racing Club', // la copia: «Racing Club, Avellaneda, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Avellaneda)
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano', 'pais' => 'AR'], // «Árbitro: Héctor Alfano (ARG)»
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Quilmes'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Cirilo Russ', 'Quilmes'],
                ['Pablo Molina', 'Rosario Central'],
                ['Arnoldo Watson Hutton', 'Belgrano'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Harry Hayes', 'Rosario Central'],
                ['Manuel Paulino González', 'Newell\'s'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Martín Aphesteguy', 'Jorge Pacheco',
                'José María Durán', 'Alfredo Foglino', 'Vicente Módena', 'Pablo Dacal',
                'José Piendibene', 'Carlos Scarone', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Ángel Romano', 'minuto' => 17, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Pablo Dacal', 'minuto' => 38, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Arnoldo Watson Hutton', 'minuto' => 44, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'José Viale', 'minuto' => 61, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'José Viale', 'minuto' => 69, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Carlos Scarone', 'minuto' => 78, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19121006' => ['referee'],
                'rsssf-newton-det' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1912-12-01-uruguay',
            'fecha' => '1912-12-01',
            'goles' => [3, 1],
            'copia' => ['albicelestes/1912/1912_uruguay-argentina-3.html', 'd81e3fb755882cd3832753628b2a67f1f8a15364002e058a948c1f2c5964bfc5'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Juan', 'apellido' => 'Bartolazzi', 'pais' => 'AR'], // «Árbitro: Juan BARTOLAZZI (ARG)»
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Carlos Pearson', 'Quilmes'],
                ['Juan José Bello', 'San Isidro'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Carlos González', 'Newell\'s'],
                ['Alberto Olivari', 'San Isidro'],
                ['Juan Hospital', 'Racing Club'],
                ['Juan Manuel Rogers', 'Provincial'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Manuel Paulino González', 'Newell\'s'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'Francisco Castellino', 'Martín Aphesteguy', 'Jorge Pacheco',
                'José María Durán', 'Alfredo Foglino', 'Antonio Marques Castro', 'Pablo Dacal',
                'Luis Quaglia', 'Carlos Scarone', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Carlos Scarone', 'minuto' => 25, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Manuel Paulino González', 'minuto' => 25, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Marcovecchio', 'minuto' => 92, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'José Viale', 'minuto' => 114, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19121201' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],

        // ---------------------------------------------------------------- 1913
        [
            'clave' => '1913-04-27-uruguay',
            'fecha' => '1913-04-27',
            'goles' => [0, 0],
            'copia' => ['albicelestes/1913/1913_argentina-uruguay.html', 'df223255e4a262ab5904a8e06d267d2e8d817d59f0c209eb9382578d49519466'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => ['nombre' => 'Guillermo A.', 'apellido' => 'Jordan', 'pais' => 'AR'], // «Árbitro: Guillermo JORDAN (ARG)»
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Juan José Rithner', 'Porteño'],
                ['Zenón Díaz', 'Rosario Central'],
                ['Arturo Reparaz', 'Gimnasia y Esgrima BA'],
                ['Juan Johnston', 'Argentino de Quilmes'],
                ['Ernesto Sande', 'Independiente'],
                ['Gerónimo Badaracco', 'Argentino de Quilmes'],
                ['Conrado Grieshaber', 'Tiro Federal'],
                ['Santiago Sayanes', 'Gimnasia y Esgrima BA'],
                ['Guillermo Dannaher', 'Argentino de Quilmes'],
                ['Harry Hayes', 'Rosario Central'],
                ['Pascual Polimeni', 'Argentino de Quilmes'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Martín Aphesteguy', 'Jorge Pacheco',
                'José María Durán', 'Alfredo Foglino', 'Vicente Módena', 'Pablo Dacal',
                'Lucio Gorla', 'Ricardo Vallarino', 'Antonio Farinasso',
            ],
            'goles_detalle' => [
            ],
            'citas' => [
                'auf-amistosoargentina-vs-uruguay1913-04-27' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1913-06-15-uruguay',
            'fecha' => '1913-06-15',
            'goles' => [1, 1],
            'copia' => ['albicelestes/1913/1913_argentina-uruguay-2.html', 'bb3df8a1f0cb8a1ff8725e5eadb41b04d92412ee5f8f27d005c91ba464843317'],
            'cancha' => 'Racing Club', // la copia: «Racing Club, Avellaneda, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Avellaneda)
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano', 'pais' => 'AR'], // «Árbitro: Héctor Alfano (ARG)»
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Arturo Chiappe', 'River Plate'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Ángel Mallen', 'Belgrano'],
                ['José Morroni', 'San Isidro'],
                ['Arturo Jacobs', 'Belgrano'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Manuel Paulino González', 'Newell\'s'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Arnoldo Watson Hutton', 'Belgrano'],
                ['Francisco Taggino', 'Boca Juniors'],
            ],
            'rival_formacion' => [
                'Santiago Demarchi', 'Miguel Aphesteguy', 'Alfredo Granja', 'Jorge Pacheco',
                'José María Durán', 'Savio', 'Ángel Romano', 'Pablo Dacal',
                'Lucio Gorla', 'Pedro Seoane', 'Antonio Farinasso',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Lucio Gorla', 'minuto' => 31, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Manuel Paulino González', 'minuto' => 82, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19130615' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            // ✔ Nico, 2026-12-09: «el alargue duró 7 minutos (suspendido por falta de luz)».
            'nota' => 'Según la guía de El Gráfico, el alargue duró 7 minutos y se suspendió por falta de luz.',
            'dudas' => [
                'La copia cita al libro de Mantz: el partido se paró a los 17 minutos del alargue. Va la guía.',
            ],
        ],
        [
            'clave' => '1913-07-09-uruguay',
            'fecha' => '1913-07-09',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1913/1913_argentina-uruguay-3.html', '3ad6343a1c85edc094239d4ad063d4e06f1660ad0028ddfd9383c5eb2db56642'],
            'cancha' => 'Racing Club', // la copia: «Racing Club, Avellaneda, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Avellaneda)
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano', 'pais' => 'AR'], // «Árbitro: Héctor Alfano (ARG)»
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Arturo Chiappe', 'River Plate'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Alberto Olivari', 'San Isidro'],
                ['Ángel Mallen', 'Belgrano'],
                ['Mario Luis Negri', 'Estudiantil Porteño'],
                ['Horacio Vignoles', 'Belgrano'],
                ['Arnoldo Watson Hutton', 'Belgrano'],
                ['Juan Hospital', 'Racing Club'],
                ['Manuel Paulino González', 'Rosario Central'],
                ['Alfredo Meira', 'San Isidro'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Martín Aphesteguy', 'Jorge Pacheco',
                'José María Durán', 'Savio (60\' Juan Delgado )', 'Vicente Módena', 'Carlos Bastos',
                'José Piendibene (30\' Luis Altamirano )', 'Pedro Seoane', 'Antonio Farinasso',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Carlos Bastos', 'minuto' => 7, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Manuel Paulino González', 'minuto' => 23, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Manuel Paulino González', 'minuto' => 80, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19130709' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1913-08-15-uruguay',
            'fecha' => '1913-08-15',
            'goles' => [4, 0],
            'copia' => ['albicelestes/1913/1913_argentina-uruguay-4.html', 'a8490389d55e985c01129cb9d420ce4c32f0679a5f0e11a96aec66c479b0f3f5'],
            'cancha' => 'Racing Club', // la copia: «Racing Club, Avellaneda, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Avellaneda)
            'arbitro' => ['nombre' => 'José', 'apellido' => 'Susán', 'pais' => 'AR', 'slug' => 'jose-susan-arbitro'], // AUF: «Árbitro: José Susán (ARG)» (✔ Nico, 2026-12-29); ficha aparte del jugador hasta saber si es el mismo
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Arturo Chiappe', 'River Plate'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Ricardo Pepe', 'Racing Club'],
                ['José Morroni', 'San Isidro'],
                ['Alberto Olivari', 'San Isidro'],
                ['Juan Manuel Rogers', 'Provincial'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Donato Abbatángelo', 'Boca Juniors'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Martín Aphesteguy', 'Jorge Pacheco',
                'José María Durán', 'Savio', 'José Pérez', 'Pablo Dacal',
                'José Piendibene', 'Ricardo Vallarino', 'Luis Altamirano',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 32, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 45, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 76, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Maximiliano Susán', 'minuto' => 87, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistosoargentina-vs-uruguay1913-08-15' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [
                'Árbitro: ¿es el José Susán que jugó en 1907-1908 y en la gira de 1912? Pendiente de Nico; mientras, ficha aparte (jose-susan-arbitro).',
            ],
        ],
        [
            'clave' => '1913-08-31-uruguay',
            'fecha' => '1913-08-31',
            'goles' => [2, 0],
            'copia' => ['albicelestes/1913/1913_argentina-uruguay-5.html', '6e937e994404af77dd440ee584be68a82339b42d40b47b9af697dbcd974452f5'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => null, // la copia no lo da (van aparte, con su fuente)
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Juan José Rithner', 'Porteño'],
                ['Zenón Díaz', 'Rosario Central'],
                ['Arturo Reparaz', 'Gimnasia y Esgrima BA'],
                ['Santiago Sayanes', 'Gimnasia y Esgrima BA'],
                ['Ernesto Sande', 'Independiente'],
                ['Gerónimo Badaracco', 'Argentino de Quilmes'],
                ['Juan José Lamas', 'Estudiantes LP'],
                ['Guillermo Dannaher', 'Argentino de Quilmes'],
                ['Harry Hayes', 'Rosario Central'],
                ['Carlos Guidi', 'Tiro Federal'],
                ['Pascual Polimeni', 'Argentino de Quilmes'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Alfredo Granja', 'Jorge Pacheco',
                'Juan Delgado', 'Alfredo Foglino', 'José Pérez', 'Lucio Gorla',
                'José Tognola', 'Antonio Farinasso', 'Julio Landeira',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 76, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Pascual Polimeni', 'minuto' => 81, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1913-10-05-uruguay',
            'fecha' => '1913-10-05',
            'goles' => [0, 1],
            'copia' => ['albicelestes/1913/1913_uruguay-argentina-2.html', 'a2afaaf81e781053ef0e5895c196dbca9f52eb657057f5c867c14dfe8cadef6f'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Hugo', 'apellido' => 'Gondra'], // AUF: «Hugo Gondra (ARG)»; RSSSF: «H.Gronda (URU)» (✔ Nico, 2026-12-29: es Hugo Gondra, el del 26/10/1913). Sin país: las fuentes no coinciden
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Jorge Brown', 'Quilmes'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Arturo Chiappe', 'River Plate'],
                ['Ángel Mallen', 'Belgrano'],
                ['Alberto Olivari', 'San Isidro'],
                ['Elías Fernández', 'San Isidro'],
                ['Manuel Paulino González', 'Newell\'s'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Luis Povey', 'Newell\'s'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Martín Aphesteguy', 'Jorge Pacheco',
                'John Harley', 'Alfredo Foglino', 'Agustín Reta', 'Lucio Gorla',
                'Pablo Dacal', 'Ricardo Vallarino', 'Pedro Zibechi',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Ricardo Vallarino', 'minuto' => 80, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19131005' => ['referee'],
                'rsssf-honoruru' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1913-10-26-uruguay',
            'fecha' => '1913-10-26',
            'goles' => [0, 1],
            'copia' => ['albicelestes/1913/1913_uruguay-argentina-3.html', '15f7f0b6de2ede8d5db5fc5c4dabcf3b5a21c2268fd3bb3d34bcd907bdf98f14'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Hugo', 'apellido' => 'Gondra'], // «Árbitro: Hugo Gondra (ARG)» (sin país: las fuentes no coinciden o no lo dan)
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Carlos Muttoni', 'Racing Club'],
                ['Arturo Chiappe', 'River Plate'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Heriberto Simmons', 'River Plate'],
                ['Ángel Mallen', 'Belgrano'],
                ['Alberto Olivari', 'San Isidro'],
                ['Juan Manuel Rogers', 'Provincial'],
                ['Juan Rossi', 'San Isidro'],
                ['Maximiliano Susán', 'Estudiantes'],
                ['Juan Hospital', 'Racing Club'],
                ['Francisco Taggino', 'Boca Juniors'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Martín Aphesteguy', 'Jorge Pacheco',
                'John Harley', 'Alfredo Foglino', 'Martín Lázaro', 'Lucio Gorla',
                'Pablo Dacal', 'Ricardo Vallarino', 'Luis Altamirano',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Lucio Gorla', 'minuto' => 62, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19131026' => ['referee'],
                'rsssf-newton-det' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],

        // ---------------------------------------------------------------- 1914
        [
            'clave' => '1914-08-30-uruguay',
            'fecha' => '1914-08-30',
            'goles' => [2, 3],
            'copia' => ['albicelestes/1914/1914_uruguay-argentina.html', 'aff589fa2425a88eb90a3645456c7f91edacec45a08956f0d09f964f77a42c3a'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Luis', 'apellido' => 'Farinasso', 'pais' => 'UY'], // «Árbitro: Luis Farinasso (URU)»
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Juan José Rithner', 'Porteño'],
                ['Antonio Bruno', 'Gimnasia y Esgrima BA'],
                ['Rodolfo Martínez', 'Argentino de Quilmes'],
                ['Santiago Sayanes', 'Gimnasia y Esgrima BA'],
                ['Ernesto Sande', 'Independiente'],
                ['Gerónimo Badaracco', 'Argentino de Quilmes'],
                ['Pedro Calomino', 'Argentino de Quilmes'],
                ['Juan Cabano', 'Argentino de Quilmes'],
                ['Pedro Gallardo', 'Independiente de Campana'],
                ['Guillermo Dannaher', 'Argentino de Quilmes'],
                ['Pascual Polimeni', 'Argentino de Quilmes'],
            ],
            'rival_formacion' => [
                'Miguel Ángel Cavallotti', 'José Benincasa', 'Alfredo Granja', 'Fausto Broncini',
                'John Harley', 'Alfredo Foglino', 'Carlos Bastos', 'Pablo Dacal',
                'José Piendibene', 'Ricardo Vallarino', 'Martín Lázaro',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Pedro Calomino', 'minuto' => 12, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Ricardo Vallarino', 'minuto' => 29, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Pablo Dacal', 'minuto' => 49, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Antonio Bruno', 'minuto' => 53, 'tipo' => 'gol_en_contra'],
                ['lado' => 'argentina', 'autor' => 'Guillermo Dannaher', 'minuto' => 81, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19140830' => ['referee'],
                'rsssf-honoruru' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1914-09-13-uruguay',
            'fecha' => '1914-09-13',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1914/1914_argentina-uruguay.html', '0f8c66f9603d9bbca47bce709bb04469d1b554a1844b1e6ee41f42032a366a71'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => ['nombre' => 'Ángel', 'apellido' => 'Landoni'], // «Árbitro: Ángel Landoni (URU)» (sin país: las fuentes no coinciden o no lo dan)
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Juan José Rithner', 'Porteño'],
                ['Diómedes Bernasconi', 'Estudiantes LP'],
                ['Carlos Galup Lanús', 'Estudiantes LP'],
                ['Ricardo Naón', 'Estudiantes LP'],
                ['Pedro Rithner', 'Baradero'],
                ['Santiago Sayanes', 'Gimnasia y Esgrima BA'],
                ['Juan José Lamas', 'Estudiantes LP'],
                ['Delfin Lazcano', 'Estudiantes LP'],
                ['Pedro Gallardo', 'Independiente de Campana'],
                ['Carlos Izaguirre', 'Porteño'],
                ['Francisco Crespo', 'Tigre'],
            ],
            'rival_formacion' => [
                'Cayetano Saporiti', 'José Benincasa', 'Alfredo Granja', 'Fausto Broncini',
                'John Harley', 'Alfredo Foglino', 'José Pérez', 'Pablo Dacal',
                'José Piendibene', 'Ricardo Vallarino', 'Antonio Farinasso',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Pedro Gallardo', 'minuto' => 40, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Ricardo Vallarino', 'minuto' => 51, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Delfin Lazcano', 'minuto' => 72, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19140913' => ['referee'],
                'rsssf-honorarg' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1914-09-20-brasil',
            'fecha' => '1914-09-20',
            'goles' => [3, 0],
            'copia' => ['albicelestes/1914/1914_argentina-brazil.html', 'bf297d8be54987f193ffddb09cbf456be936b80e1275d2f29841ff4736a9b293'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => ['nombre' => 'León', 'apellido' => 'Peyrou', 'pais' => 'UY'], // la guía (✔ Nico, 2026-12-29: «León Peyrou, uruguayo»)
            'publico' => null, // la copia no lo da
            // Orden en cancha: guía (foto de Nico) (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'capitan' => 'Aquiles H Molfino', // ✔ Nico, 2026-12-29: la guía («(c)»)
            'argentina' => [
                ['Carlos Muttoni', 'Independiente'],
                ['Roberto González Escarrá', 'Porteño'],
                ['Arturo Reparaz', 'Gimnasia y Esgrima BA'],
                ['Mariano Aldea', 'Hispano Argentino'],
                ['Aquiles H Molfino', 'Gimnasia y Esgrima BA'],
                ['Santiago Sayanes', 'Gimnasia y Esgrima BA'],
                ['Juan José Lamas', 'Estudiantes LP'],
                ['Roberto Leonardi', 'Estudiantes LP'],
                ['Antonio Piaggio', 'Porteño'],
                ['Carlos Izaguirre', 'Porteño'],
                ['Francisco Crespo', 'Tigre'],
            ],
            'rival_formacion' => [
                'Arthur Friedenreich', 'Silveyra Arnaldo', 'Barto', 'Silvio Lagreca',
                'MARCOS', 'Millon', 'Gustavo Nery', 'Octavio Egydio',
                'Oswaldo Gomes', 'Pernambuco', 'Pindaro',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Carlos Izaguirre', 'minuto' => 41, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Aquiles H Molfino', 'minuto' => 57, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Carlos Izaguirre', 'minuto' => 65, 'tipo' => 'gol'],
            ],
            'citas' => [
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1914-09-27-brasil',
            'fecha' => '1914-09-27',
            'goles' => [0, 1],
            'copia' => ['albicelestes/1914/1914_argentina-brazil-2.html', '425a7470b18da27171cdab543cac28b2efa4208777bca8a79f01df500535fb11'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => ['nombre' => 'A.', 'apellido' => 'Boghert'], // «ver la fuente» (sin país: las fuentes no coinciden o no lo dan)
            'publico' => null, // la copia no lo da
            // Orden en cancha: RSSSF Copa Roca (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Juan José Rithner', 'Porteño'],
                ['Diómedes Bernasconi', 'Estudiantes LP'],
                ['Carlos Galup Lanús', 'Estudiantes LP'],
                ['Ricardo Naón', 'Estudiantes LP'],
                ['Ernesto Sande', 'Independiente'],
                ['Santiago Sayanes', 'Gimnasia y Esgrima BA'],
                ['Juan José Lamas', 'Estudiantes LP'],
                ['Roberto Leonardi', 'Estudiantes LP'],
                ['Antonio Piaggio', 'Porteño'],
                ['Carlos Izaguirre', 'Porteño'],
                ['Francisco Crespo', 'Tigre'],
            ],
            'rival_formacion' => [ // orden en cancha: RSSSF Copa Roca
                'MARCOS', 'Pindaro', 'Gustavo Nery', 'Silvio Lagreca',
                'Rubens Salles', 'Pernambuco', 'Millon', 'Oswaldo Gomes',
                'Barto', 'Arthur Friedenreich', 'Silveyra Arnaldo',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Rubens Salles', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-rocadet' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [
                'La copia da el gol de Brasil (Rubens Salles) sin minuto y ninguno de Argentina.',
            ],
        ],

        // ---------------------------------------------------------------- 1915
        [
            'clave' => '1915-07-18-uruguay',
            'fecha' => '1915-07-18',
            'goles' => [3, 2],
            'copia' => ['albicelestes/1915/1915_uruguay-argentina.html', 'd9019b49db235c6b14f4f60fb5b5314d91b292fc057e680d03e3c1252f9a9866'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Charles', 'apellido' => 'Williams', 'pais' => 'AR'], // la guía y la AUF: «Charles Williams (ARG)»; RSSSF: «C.Williams (URU)» (✔ Nico, 2026-12-29)
            'publico' => null, // la copia no lo da
            // Orden en cancha: AUF (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Arturo Chiappe', 'River Plate'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Alberto Olivari', 'San Isidro'],
                ['Cándido García', 'River Plate'],
                ['Gerónimo Badaracco', 'San Isidro'],
                ['Elías Fernández', 'San Isidro'],
                ['Harry Hayes', 'Rosario Central'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Ennis Hayes', 'Rosario Central'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'José Benincasa', 'Martín Aphesteguy', 'Savio',
                'John Harley', 'Manuel Varela', 'José Pérez', 'Pablo Dacal',
                'José Tognola', 'Isabelino Gradin', 'Martín Lázaro',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Alberto Marcovecchio', 'minuto' => 17, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Pablo Dacal', 'minuto' => 59, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Marcovecchio', 'minuto' => 75, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Martín Lázaro', 'minuto' => 79, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 89, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19150718' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [
                'Árbitro: RSSSF lo da uruguayo («C.Williams (URU)»); la guía y la AUF, argentino, que es lo que va (✔ Nico, 2026-12-29).',
            ],
        ],
        [
            'clave' => '1915-08-15-uruguay',
            'fecha' => '1915-08-15',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1915/1915_argentina-uruguay.html', '8204549a76efca90ae596ba72550570382321be4d99a676e5aa209cd545cfcec'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => ['nombre' => 'Héctor', 'apellido' => 'Alfano', 'pais' => 'AR'], // «Árbitro: Héctor Alfano (ARG)»
            'publico' => null, // la copia no lo da
            // Orden en cancha: AUF (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Juan José Rithner', 'Porteño'],
                ['Arturo Chiappe', 'River Plate'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Alberto Olivari', 'San Isidro'],
                ['Cándido García', 'River Plate'],
                ['Gerónimo Badaracco', 'San Isidro'],
                ['Rodolfo Fraga Petrao', 'River Plate'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Harry Hayes', 'Rosario Central'],
                ['José Viale', 'Newell\'s'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'José Benincasa', 'Manuel Varela', 'Jorge Pacheco',
                'Savio', 'José Vanzzino', 'José Pérez', 'Pablo Dacal',
                'José Piendibene', 'Ángel Romano', 'Martín Lázaro',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 25, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Marcovecchio', 'minuto' => 62, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Harry Hayes', 'minuto' => 75, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistosoargentina-vs-uruguay1915-08-15' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1915-09-12-uruguay',
            'fecha' => '1915-09-12',
            'goles' => [0, 2],
            'copia' => ['albicelestes/1915/1915_uruguay-argentina-2.html', '6b1f97bf3c81dc131f7f89febf49a5384124dc7e0ab1ff2b566df307e1230383'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Charles', 'apellido' => 'Williams', 'pais' => 'AR', 'como_la_fuente' => 'Carlos Williams', 'nota_de_alias' => 'Como lo escribe la AUF (12/09/1915).'], // la guía (✔ Nico, 2026-12-29); AUF: «Carlos Williams (ARG)»; RSSSF: «C.Williams (URU)»
            'publico' => null, // la copia no lo da
            // Orden en cancha: AUF (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Juan José Rithner', 'Porteño'],
                ['Arturo Chiappe', 'River Plate'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Ángel Betular', 'Racing Club'],
                ['Cándido García', 'River Plate'],
                ['Gerónimo Badaracco', 'San Isidro'],
                ['Juan José Lamas', 'Estudiantes LP'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Harry Hayes', 'Rosario Central'],
                ['Juan Hospital', 'Racing Club'],
                ['Pascual Polimeni', 'Argentino de Quilmes'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Dionisio Eguía', 'José Benincasa', 'Alfredo Foglino', 'Alfredo Zibechi',
                'John Harley', 'José Vanzzino', 'José Pérez', 'Pablo Dacal',
                'José Piendibene', 'Carlos Scarone', 'José Brachi',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 2, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'José Piendibene', 'minuto' => 62, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19150912' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events', 'referee'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],

        // ---------------------------------------------------------------- 1916
        [
            'clave' => '1916-07-06-chile',
            'fecha' => '1916-07-06',
            'goles' => [6, 1],
            'copia' => ['albicelestes/1916/1916_argentina-chile.html', 'cfc13c7240bb20d8b1dc4c0d4056ac15634d39956053d359a955b1416b1e4e4a'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => ['nombre' => 'Sidney', 'apellido' => 'Pullen', 'pais' => 'BR'], // «ver la fuente»
            'publico' => 18000, // rsssf-16safull
            // Orden en cancha: Partidos de la Roja (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Carlos Tomás Wilson', 'San Isidro'],
                ['Armando Reyes', 'Racing Club'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Pedro Martínez', 'Huracán'],
                ['Francisco Olázar', 'Racing Club'],
                ['Gerónimo Badaracco', 'San Isidro'],
                ['Adolfo Heisinger', 'Tigre'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Carlos Guidi', 'Tiro Federal'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: Partidos de la Roja
                'Manuel Guerrero', 'Luis Enrique Cardenas', 'Marcos Wittke', 'Enrique Abello',
                'Enrique Teutsch', 'Ramon Unzaga', 'Manuel Jeldes', 'Alfredo France',
                'Enrique Gutierrez', 'Eufemio Fuentes', 'Ángel Báez',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Alberto Ohaco', 'minuto' => 2, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Ángel Báez', 'minuto' => 44, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Juan Domingo Brown', 'minuto' => 60, 'tipo' => 'penal_convertido'],
                ['lado' => 'argentina', 'autor' => 'Juan Domingo Brown', 'minuto' => 62, 'tipo' => 'penal_convertido'],
                ['lado' => 'argentina', 'autor' => 'Alberto Marcovecchio', 'minuto' => 67, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Ohaco', 'minuto' => 75, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Marcovecchio', 'minuto' => 89, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-16safull' => ['referee', 'attendance'],
                'partidosdelaroja-1916-07-06' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1916-07-10-brasil',
            'fecha' => '1916-07-10',
            'goles' => [1, 1],
            'copia' => ['albicelestes/1916/1916_argentina-brazil.html', '7fccd874b69e5744228bfd0075aaa9a0236233ae662cfb7c9bf962e7e5897ae7'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => ['nombre' => 'Carlos', 'apellido' => 'Fanta', 'pais' => 'CL'], // «ver la fuente»
            'publico' => 16000, // rsssf-16safull
            // Orden en cancha: RSSSF 1916 (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Juan José Rithner', 'Porteño'],
                ['Arturo Chiappe', 'River Plate'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Pedro Martínez', 'Huracán'],
                ['Francisco Olázar', 'Racing Club'],
                ['Gerónimo Badaracco', 'San Isidro'],
                ['Adolfo Heisinger', 'Tigre'],
                ['José Laguna', 'Huracán'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Carlos Guidi', 'Tiro Federal'],
                ['Claudio Bincaz', 'San Isidro'],
            ],
            'rival_formacion' => [ // orden en cancha: RSSSF 1916
                'Casemiro', 'Orlando', 'Gustavo Nery', 'Silvio Lagreca',
                'Sidney', 'Galo', 'Luiz Menezes', 'Amilcar',
                'Arthur Friedenreich', 'Alencar', 'Silveyra Arnaldo',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'José Laguna', 'minuto' => 10, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Alencar', 'minuto' => null, 'tipo' => 'gol'],
            ],
            'citas' => [
                'rsssf-16safull' => ['referee', 'attendance'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1916-07-12-chile',
            'fecha' => '1916-07-12',
            'goles' => [1, 0],
            'copia' => ['albicelestes/1916/1916_argentina-chile-2.html', 'dcd55a8c632e327dcb73612e3f71aaf0982ce63a2cdbeac10c7bf37a47afb129'],
            'cancha' => 'Gimnasia y Esgrima', // la copia: «Gimnasia y Esgrima, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Buenos Aires)
            'arbitro' => ['nombre' => 'Patrick', 'apellido' => 'McCarthy'], // «ver la fuente» (sin país: las fuentes no coinciden o no lo dan)
            'publico' => null, // la copia no lo da
            // Orden en cancha: Partidos de la Roja (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Marcos Croce', 'Racing Club'],
                ['Armando Reyes', 'Racing Club'],
                ['Oscar Ivanesevich', 'Estudiantes'],
                ['Pedro Martínez', 'Huracán'],
                ['Francisco Olázar', 'Racing Club'],
                ['Gerónimo Badaracco', 'San Isidro'],
                ['Adolfo Heisinger', 'Tigre'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Juan Hospital', 'Racing Club'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: Partidos de la Roja
                'Jorge Paredes', 'Luis Enrique Cardenas', 'Marcos Wittke', 'Enrique Abello',
                'Enrique González', 'Ramon Unzaga', 'Eufemio Fuentes', 'Enrique Teutsch',
                'Erasmo Vásquez', 'Alfredo France', 'Ángel Báez',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Adolfo Heisinger', 'minuto' => 44, 'tipo' => 'gol'],
            ],
            'citas' => [
                'partidosdelaroja-1916-07-12' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1916-07-17-uruguay',
            'fecha' => '1916-07-17',
            'goles' => [0, 0],
            'copia' => ['albicelestes/1916/1916_argentina-uruguay.html', 'aae2f7f10c41589def2080263eb5b84f959986a8d52842fa653985910dfdf870'],
            'cancha' => 'Racing Club', // la copia: «Racing Club, Avellaneda, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Avellaneda)
            'arbitro' => ['nombre' => 'Carlos', 'apellido' => 'Fanta', 'pais' => 'CL'], // «Árbitro: Carlos Fanta (CHI)»
            'publico' => 17000, // rsssf-16safull
            // Orden en cancha: RSSSF 1916 (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Zenón Díaz', 'Rosario Central'],
                ['Armando Reyes', 'Racing Club'],
                ['Pedro Martínez', 'Huracán'],
                ['Francisco Olázar', 'Racing Club'],
                ['Gerónimo Badaracco', 'San Isidro'],
                ['Adolfo Heisinger', 'Tigre'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ennis Hayes', 'Rosario Central'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: RSSSF 1916
                'Cayetano Saporiti', 'Miguel Benincasa', 'Alfredo Foglino', 'Alfredo Zibechi',
                'Juan Delgado', 'Manuel Varela', 'Pascual Somma', 'José Tognola',
                'José Piendibene', 'Isabelino Gradin', 'Rodolfo Maran',
            ],
            'goles_detalle' => [
            ],
            'citas' => [
                'auf-copa-america-argentina-1916argentina-vs-uruguay1916-07-17' => ['referee'],
                'rsssf-16safull' => ['referee', 'attendance'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1916-08-15-uruguay-avellaneda',
            'fecha' => '1916-08-15',
            'goles' => [3, 1],
            'copia' => ['albicelestes/1916/1916_argentina-uruguay-3.html', 'fea7bea49824a0635141becabdb8e5c293b8e0d7c6f4a27e39d3a73b6c2a8b07'],
            'cancha' => 'Racing Club', // la copia: «Racing Club, Avellaneda, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Avellaneda)
            'arbitro' => ['nombre' => 'Luis', 'apellido' => 'Gil', 'pais' => 'AR'], // «Árbitro: Luis Gil (ARG)»
            'publico' => null, // la copia no lo da
            // Orden en cancha: AUF (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Emilio Fernández', 'Gimnasia y Esgrima LP'],
                ['Zenón Díaz', 'Rosario Central'],
                ['Armando Reyes', 'Racing Club'],
                ['Santiago Sayanes', 'Ferro Carril Oeste'],
                ['Ernesto Sande', 'Independiente'],
                ['Pedro Martínez', 'Huracán'],
                ['Zoilo Canavery', 'Racing Club'],
                ['Alberto Ohaco', 'Racing Club'],
                ['Marius Hiller', 'Gimnasia y Esgrima BA'],
                ['Carlos Guidi', 'Tiro Federal'],
                ['Pascual Polimeni', 'Porteño'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Antonio Marques Castro', 'Antonio Urdinaran', 'Miguel Benincasa', 'Fausto Broncini',
                'John Harley', 'Domingo Melogno', 'José Pérez', 'Pablo Dacal',
                'Antonio Brienza', 'Carlos Scarone', 'Antonio Farinasso',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Antonio Farinasso', 'minuto' => 23, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Ohaco', 'minuto' => 48, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Alberto Ohaco', 'minuto' => 71, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Marius Hiller', 'minuto' => 87, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19160815' => ['referee'],
                'rsssf-newton-det' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1916-08-15-uruguay-montevideo',
            'fecha' => '1916-08-15',
            'goles' => [2, 1],
            'copia' => ['albicelestes/1916/1916_uruguay-argentina.html', '174686c60213458c0a45f9a70a119a854d29e80d7384180a728dea4b981feae1'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'José', 'apellido' => 'Di Lucca', 'pais' => 'UY'], // «Árbitro: José Di Lucca (URU)»
            'publico' => null, // la copia no lo da
            // Orden en cancha: AUF (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Arturo Chiappe', 'River Plate'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Francisco Olázar', 'Racing Club'],
                ['Alberto Felisari', 'Platense'],
                ['Antonio Blanco', 'Rosario Central'],
                ['José Laiolo', 'Rosario Central'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ennis Hayes', 'Rosario Central'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'Manuel Marenco', 'Alfredo Foglino', 'Alfredo Zibechi',
                'Juan Delgado', 'Pascual Pascuarielio', 'Pascual Somma', 'Ángel Romano',
                'José Piendibene', 'Isabelino Gradin', 'Rodolfo Maran',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Isabelino Gradin', 'minuto' => 28, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ennis Hayes', 'minuto' => 35, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'José Laiolo', 'minuto' => 80, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistosouruguay-vs-argentina1916-08-15' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
        [
            'clave' => '1916-10-01-uruguay-avellaneda',
            'fecha' => '1916-10-01',
            'goles' => [7, 2],
            'copia' => ['albicelestes/1916/1916_argentina-uruguay-4.html', '7b390faa3f678ef79688997e7b3cb6128997d630c95621c1cff9079da2c64c3a'],
            'cancha' => 'Racing Club', // la copia: «Racing Club, Avellaneda, Buenos Aires»
            'local' => 'argentina', // ✔ Nico: por la ciudad (Avellaneda)
            'arbitro' => ['nombre' => 'Guillermo A.', 'apellido' => 'Jordan', 'pais' => 'AR'], // «Árbitro: Guillermo Jordan (ARG)»
            'publico' => null, // la copia no lo da
            'argentina' => [
                ['Emilio Fernández', 'Gimnasia y Esgrima LP'],
                ['Juan Domingo Brown', 'Quilmes'],
                ['Juan Cabano', 'Argentino de Quilmes'],
                ['Zoilo Canavery', 'Racing Club'],
                ['Arturo Chiappe', 'River Plate'],
                ['Cándido García', 'River Plate'],
                ['Ennis Hayes', 'Rosario Central'],
                ['Marius Hiller', 'Gimnasia y Esgrima BA'],
                ['Pedro Martínez', 'Huracán'],
                ['Heriberto Simmons', 'River Plate'],
                ['Francisco Taggino', 'River Plate'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Santiago Demarchi', 'José Benincasa', 'Antonio Urdinaran', 'Gregorio Rodriguez',
                'John Harley', 'Pascual Pascuarielio', 'José Pérez', 'Felipe Buffoni',
                'Carlos Mongelar', 'Antonio Farinasso', 'Rodolfo Maran',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Heriberto Simmons', 'minuto' => 7, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Marius Hiller', 'minuto' => 19, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Marius Hiller', 'minuto' => 48, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Felipe Buffoni', 'minuto' => 51, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Juan Cabano', 'minuto' => 60, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ennis Hayes', 'minuto' => 62, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Marius Hiller', 'minuto' => 68, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Ennis Hayes', 'minuto' => 72, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Carlos Mongelar', 'minuto' => 75, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-argentina-vs-uruguay-19161001' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            // ✔ Nico, 2026-12-09: está en la guía. Emilio Fernández es el único Fernández del once.
            'nota' => 'Según la guía de El Gráfico, Emilio Fernández le atajó un penal a Uruguay.',
            'dudas' => [],
        ],
        [
            'clave' => '1916-10-01-uruguay-montevideo',
            'fecha' => '1916-10-01',
            'goles' => [1, 0],
            'copia' => ['albicelestes/1916/1916_uruguay-argentina-2.html', '3b8b1f3f23bb03731a55038aecf93f49a8f8e61b4b18dfe8476d06e1f36dd311'],
            'cancha' => 'Parque Belvedere', // la copia: «Parque Belvedere, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Ángel', 'apellido' => 'Minoli', 'pais' => 'UY'], // «Árbitro: Ángel Minoli (URU)»
            'publico' => null, // la copia no lo da
            // Orden en cancha: AUF (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Zenón Díaz', 'Rosario Central'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Francisco Olázar', 'Racing Club'],
                ['Alberto Felisari', 'Platense'],
                ['Pascual Garré', 'Independiente'],
                ['Atilio Badalini', 'Gimnasia y Esgrima Rosario'],
                ['Alberto Marcovecchio', 'Racing Club'],
                ['Carlos Guidi', 'Tiro Federal'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'Alfredo Granja', 'Alfredo Foglino', 'Pedro Oliveri',
                'Juan Delgado', 'Savio', 'Pascual Somma', 'Isabelino Gradin',
                'José Piendibene', 'Carlos Scarone', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'argentina', 'autor' => 'Atilio Badalini', 'minuto' => 3, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19161001' => ['referee'],
                'rsssf-honoruru' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            // ✔ Nico, 2026-12-09: está en la guía.
            'nota' => 'Según la guía de El Gráfico, Carlos Isola le atajó un penal a Uruguay a los 75\'.',
            'dudas' => [],
        ],
        [
            'clave' => '1916-10-29-uruguay',
            'fecha' => '1916-10-29',
            'goles' => [1, 3],
            'copia' => ['albicelestes/1916/1916_uruguay-argentina-3.html', '99940367028e4ae377788ddd1ef33562912c83470599c252cf29112afe22d6cd'],
            'cancha' => 'Parque Central', // la copia: «Parque Central, Montevideo»
            'local' => 'rival', // ✔ Nico: por la ciudad (Montevideo)
            'arbitro' => ['nombre' => 'Ricardo', 'apellido' => 'Vallarino', 'pais' => 'UY'], // «Árbitro: Ricardo Vallarino (URU)»
            'publico' => null, // la copia no lo da
            // Orden en cancha: AUF (✔ Nico, 2026-12-29; la copia de trabajo los lista por apellido).
            'argentina' => [
                ['Carlos Isola', 'River Plate'],
                ['Zenón Díaz', 'Rosario Central'],
                ['Armando Reyes', 'Racing Club'],
                ['Ernesto Matozzi', 'Estudiantil Porteño'],
                ['Ernesto Sande', 'Independiente'],
                ['Alberto Felisari', 'Platense'],
                ['Elías Fernández', 'San Isidro'],
                ['Carlos Guidi', 'Tiro Federal'],
                ['Harry Hayes', 'Rosario Central'],
                ['Ennis Hayes', 'Rosario Central'],
                ['Juan Perinetti', 'Racing Club'],
            ],
            'rival_formacion' => [ // orden en cancha: AUF
                'Cayetano Saporiti', 'José Benincasa', 'Alfredo Foglino', 'Pedro Oliveri',
                'Savio', 'José Vanzzino', 'Pascual Somma', 'Carlos Mongelar',
                'José Piendibene', 'Isabelino Gradin', 'Ángel Romano',
            ],
            'goles_detalle' => [
                ['lado' => 'rival', 'autor' => 'Isabelino Gradin', 'minuto' => 30, 'tipo' => 'gol'],
                ['lado' => 'argentina', 'autor' => 'Carlos Guidi', 'minuto' => 33, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Carlos Mongelar', 'minuto' => 55, 'tipo' => 'gol'],
                ['lado' => 'rival', 'autor' => 'Isabelino Gradin', 'minuto' => 65, 'tipo' => 'gol'],
            ],
            'citas' => [
                'auf-amistoso-uruguay-vs-argentina-19161029' => ['referee'],
                'el-grafico-1997' => ['date', 'venue', 'lineup_argentina', 'events'],
                'sa-lineups' => ['lineup_rival'],
            ],
            'dudas' => [],
        ],
    ],
];
