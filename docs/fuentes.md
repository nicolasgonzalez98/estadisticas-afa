# Registro de fuentes

> Qué tiene cada fuente, **verificado abriéndola**, quién es el autor, **qué permite su licencia** y si
> se puede bajar con un programa. **Leerlo antes de escribir cualquier importador.**
>
> Convención de la columna «Verificado»:
> - ✅ **visto**: alguien abrió la página y leyó eso, con fecha;
> - 🟡 **parcial**: se abrió, pero ese dato salió de un resumen o no se llegó a leer entero;
> - ⏳ **sin verificar**: se sabe que existe (buscador, enlace), pero nadie lo abrió.
>
> Lo que no está ✅ **no se usa como hecho**, ni en el código ni en las páginas legales.

## ⚠️ La regla de este registro

Ninguna fila se completa de memoria. **Las fuentes que no son RSSSF las pasa Nico**: hasta que lo
haga, la sección «Otras fuentes» está vacía a propósito.

Una licencia que permite copiar **no reemplaza hablar con el autor** cuando una compilación suya es
la base de un bloque grande del archivo. Es la lección de Globopedia (ver `../CLAUDE.md`, «La lección
que funda este proyecto»): su aviso también permitía reproducir citando, y reclamó igual.

---

## 1. RSSSF (Rec.Sport.Soccer Statistics Foundation)

### Lo general del sitio

| | | Verificado |
|---|---|---|
| **Política de crédito** | La licencia pide reconocer **al autor de cada página**, no al sitio. Texto que se repite al pie: *«You are free to copy this document in whole or part provided that proper acknowledgement is given to the author(s).»* seguido de *«All rights reserved.»* | ✅ textual en `arg-unoff-intres.html` (2026-11-12). En Archivo Quemero, ✅ en `arg60.html` y otras de liga (2026-08) |
| **Cómo se cumple** | Nombre del autor **visible en cada página que use su dato** y en las respuestas de la API (no sólo en un pie general). En Archivo Quemero hubo un test que lo exigía | criterio heredado |
| **Tensión a resolver** | El mismo pie dice «copy … provided that …» y «All rights reserved». Copiar con crédito está permitido; republicar **la compilación entera** como base de un sitio y de una API es una escala que conviene consultar con los autores (dudas §5) | — |
| **`robots.txt`** | `https://www.rsssf.org/robots.txt` responde **404**: no hay reglas publicadas | ✅ 2026-11-12 |
| **Bajar con un programa** | No hay `robots.txt` que lo prohíba. Criterio heredado: snapshot a disco con `sha256`, **1 pedido cada 2-3 s**, User-Agent identificable genérico, y parsear siempre desde el disco | ✅ (404) + criterio |
| **Codificación** | Las páginas salen con mojibake (`Asunci�n`, `H�ctor`): son Latin-1/Windows-1252 leídas como UTF-8. **El parser declara la codificación de entrada** | ✅ 2026-11-12 (las tres páginas abiertas) |

### Páginas de la Selección

| Página | Autor (como figura) | Actualizada | Qué cubre | Qué trae cada partido | Licencia / crédito | Verificado |
|---|---|---|---|---|---|---|
| **«Argentina National Team Archive»** · [`tablesa/arg-intres.html`](https://www.rsssf.org/tablesa/arg-intres.html) | Héctor Darío Pelayes (agradece a Osvaldo José Gorgazzi, Ricardo Ismael Gorosito y otros) | 30/09/2021 | **Partidos oficiales numerados** desde el n.º 1 (20/07/1902). Amistosos, Copa América, Mundiales, Eliminatorias, Copa Roca, Chevallier Boutell, Lipton, Newton y otras | N.º de partido, fecha, sede, rival, competencia, resultado y DT (con «-» en los primeros). **Sin goleadores, formaciones, árbitro ni público** | Crédito al autor: «© Copyright Héctor Darío Pelayes and RSSSF 1998/2021 · You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.» | ✅ 2026-11-14: **leído textual entero** sobre la copia que guardó Nico (`storage/app/private/snapshots/rsssf/arg-intres.html`, sha256 `c7e57b0d…`). Autor, fecha (30 Sep 2021) y licencia confirmados en el pie. Las estadísticas llegan «hasta 2008»; la lista termina en el n.º 960 (14/06/2016, sin resultado). Nota 3: «Argentina is mentioned first» (no dice quién fue local, dudas §13) |
| Páginas por ciclo de DT · `arg-intres9498.html`, `-bielsa`, `-pekerman`, `-basile`, `-maradona`, `-batista`, `-sabella`, `-martino`, `-bauza`, `-sampaoli` | ⏳ | ⏳ | 1994-2018, un ciclo por página (según los títulos de los enlaces) | ⏳ | ⏳ | ⏳ Enlazadas desde el índice (según el resumen); ninguna abierta |
| **Apariciones y goleadores** · [`miscellaneous/arg-recintlp.html`](https://www.rsssf.org/miscellaneous/arg-recintlp.html) | ⏳ | ⏳ | ⏳ | ⏳ | ⏳ | ⏳ Enlace visto en el índice; no abierta. Sirve para **cotejar** totales de jugadores, no como fuente de partidos |
| **«Other Results of Argentina 1901-2008»** · [`tablesa/arg-unoff-intres.html`](https://www.rsssf.org/tablesa/arg-unoff-intres.html) | Héctor Darío Pelayes (agradece a O. J. Gorgazzi, E. M. Imas, R. I. Gorosito, C. F. Yametti, J. M. Risso, Martín Tabeira y George Mirchuk) | 02/05/2019 | **Partidos no oficiales**, en tres listas: con clubes (1901-1999), con combinados (1906-2004) y con clubes y combinados argentinos (1910-1981). Define «Unofficial match (not recognized by the FIFA)» | N.º, fecha (con `??` si no se sabe), sede, rival, competencia, resultado y DT. Sin goleadores ni formaciones | ✅ textual: *«© Copyright Héctor Darío Pelayes and RSSSF 1998/2019 · You are free to copy this document in whole or part provided that proper acknowledgement is given to the authors. · All rights reserved.»* | ✅ 2026-11-12 |
| **«Argentina National Team - Unofficial Matches - Match Details»** · [`tablesa/arg-unoff-intres-det.html`](https://www.rsssf.org/tablesa/arg-unoff-intres-det.html) | Pablo Ciullini (según Archivo Quemero, que la leyó entera) | 09/08/2022 (ídem) | Detalle de los no oficiales, índice por año **1904-2009** | **El más rico**: fecha, ciudad, cancha, resultado (a veces con el del entretiempo), goleadores con minuto (`p` penal, `og` en contra), **formaciones con el club de cada jugador**, cambios con minuto, DT, árbitro, expulsiones y notas. Sin público. Muchos `?` | «(C) Copyright Pablo Ciullini and RSSSF 2017/22 · You are free to copy this document in whole or part provided that proper acknowledgement is given to the author. All rights reserved.» | ✅ 2026-11-14: pie leído sobre la copia de Nico (`arg-unoff-intres-det.html`, sha256 `8bdb4f35…`): autor Pablo Ciullini, 9 Aug 2022. Cita como fuentes los diarios La Nación, La Prensa, Clarín y Los Andes |
| **Copa América 1916, 1917, 1919, 1921, 1922 y 1923** · `tables/16safull.html` … `23safull.html` | Martín Tabeira | 1916: 10/08/2007 (las otras: ver los mapas) | El torneo entero: partidos, planteles («Rosters»), tabla | Fecha, sede, público, árbitro, formaciones de los dos equipos, goleadores con minuto, planteles con club | Crédito al autor (patrón general de RSSSF) | ✅ Leídas y archivadas en Archivo Quemero (2026-11-09/10); son la fuente de sus 6 mapas. ⏳ Aviso de licencia de **estas** páginas: releer textual |
| Selección olímpica · `arg-olymp-intres.html` | ⏳ | ⏳ | ⏳ | ⏳ | ⏳ | ⏳ Enlazada (según el resumen). Fuera del alcance propuesto |
| Selección «B» · [`arg-b-intres-det.html`](https://www.rsssf.org/tablesa/arg-b-intres-det.html) | ⏳ | ⏳ | ⏳ | ⏳ | ⏳ | ⏳ Sólo vista en el buscador. Alcance: dudas §2 |
| Selección disidente · [`arg-diss-intres-det.html`](https://www.rsssf.org/tablesa/arg-diss-intres-det.html) | ⏳ | ⏳ | Partidos de la asociación disidente (el buscador muestra uno de 1934 con Uruguay) | ⏳ | ⏳ | ⏳ Sólo vista en el buscador. Alcance: dudas §2 |
| «Selection Matches» · [`arg-selection.html`](https://www.rsssf.org/tablesa/arg-selection.html) | ⏳ | ⏳ | Partidos de selección o de práctica, no internacionales (según el buscador) | ⏳ | ⏳ | ⏳ Probablemente fuera del alcance |

### Baches ya visibles (a cubrir con otras fuentes)

1. **Detalle de los partidos oficiales antes de 1994.** El índice da sólo resultado y DT. El detalle
   aparece en las páginas de cada torneo (Copa América 1916-1923 ✅; Mundiales y Eliminatorias ⏳).
   **No se encontró todavía una página de detalle de los amistosos oficiales.**
2. **De 2016/2018 a hoy.** El índice termina, según el resumen, en 2016, y las páginas por ciclo en
   Sampaoli (2017-2018). Lo posterior necesita otra fuente.
3. **Público**: casi ninguna página de RSSSF lo trae fuera de los torneos.

---

## 2. Lo que se reusa de Archivo Quemero (ya cotejado contra RSSSF)

| Qué | Dónde | Cuidado |
|---|---|---|
| 6 mapas de la **Copa América 1916-1923**: todos los partidos de Argentina, con formación completa de Argentina y el club de la fuente | `../archivo-quemero/database/data/seleccion-argentina-copa-america-*.php` | El **plantel** (`convocados`) trae **sólo a los de Huracán**: el resto hay que leerlo de nuevo de los snapshots. La formación del rival es **un texto**, no filas. Los `slug` apuntan a personas de Archivo Quemero |
| 1 mapa de **4 amistosos no oficiales** (1919 Bangu, 1920 Liga Cordobesa, 1922 Federación Guipuzcoana y Teplitzer FK) | `…/seleccion-argentina-no-oficiales.php` | Son sólo los que tenían jugadores de Huracán: es una muestra, no un bloque completo |
| Tablas finales y campeones de esas Copas | `…/posiciones.php` y `…/ediciones-resueltas.php` | Cotejadas con los partidos de Argentina en Archivo Quemero |
| Dudas ya abiertas sobre esos partidos | `../archivo-quemero/docs/dudas-abiertas.md` §137-139 | Iniciales de goleadores, árbitros sin enlazar, países y canchas. Se heredan, no se re-descubren |

---

## 3. Recursos gráficos

| Recurso | Licencia | Verificado |
|---|---|---|
| Banderas: [flag-icons](https://github.com/lipis/flag-icons) (`flags/4x3/`), las 55 que vendorizó Archivo Quemero | MIT, © Panayiotis Lipiridis y colaboradores | ✅ según `../archivo-quemero/public/banderas/LEEME.md`. Para países que ya no existen (Checoslovaquia, URSS, Yugoslavia) hay que ver si flag-icons las tiene: ⏳ |
| Íconos: Tabler, vendorizados en Archivo Quemero | MIT | ✅ según `Iconos.php` de Archivo Quemero; releer el LEEME al copiarlos |
| Tipografía del Design System (`Playfair Display SC`) | ⏳ | ⏳ Confirmar la licencia al copiarla |
| **Escudo y logo de la AFA** | Marca registrada de una organización real | ⛔ **No se usan.** Argentina y sus rivales se muestran con bandera, como ya hacía Archivo Quemero con las selecciones |
| Escudos de clubes (para el club de cada jugador) | Marcas de cada club | ⛔ No se usan hasta que Nico lo decida (dudas §6) |

---

## 4. Otras fuentes — ⏳ las pasa Nico

> Vacía a propósito. Por cada fuente que pase Nico se completa una fila con el mismo formato de la
> sección 1: autor, cobertura, qué trae cada partido, **texto de la licencia copiado textual**, si se
> puede bajar con un programa y la fecha en que se verificó abriéndola.

| Fuente | Autor | Cobertura | Qué trae | Licencia | ¿Programa? | Verificado |
|---|---|---|---|---|---|---|
| **Albicelestes** · [albicelestes.com](https://albicelestes.com/) («Argentina National Team Archive»). Pasada por Nico el 2026-11-13. **Herramienta de trabajo, no fuente** (✔ Nico, 2026-11-29: «no es fuente albiceleste! albiceleste me simplifico el laburo») | «sobstel» (sobstel.dev), sin nombre completo | Un índice por año de 1902 a 2026 (el menú saltea años, por ejemplo 1904, 1944, 1948 y 1949; `/1904` da 404). Páginas de jugadores, técnicos, rivales, clubes y torneos | Por partido: fecha, competencia, resultado, goles con minuto, formaciones y cambios con minuto, DT de cada lado, tarjetas, cancha, club y cantidad de partidos de cada jugador argentino. **Las fichas viejas sí traen árbitro y público** (1902: «Referee: Roberto W. Ruud (Argentina)», «Attendance: 8000»; corregido el 2026-11-29, antes decía que no). Sin planteles aparte. Cita sus fuentes en `/sources` y en cada partido (1902: «Verified with El Gráfico, South American Football International Line-Ups & Statistics 1902-2013, AUF, Wikipedia») | ⛔ **No publica ninguna licencia ni términos** (ni en el pie, ni en `/sources`, ni en los partidos): todos los derechos quedan reservados, no se republica. **Por eso no se cita**: cada dato se confirma en la publicación de la que sale y se cita esa (ver «Cómo se trabaja con Albicelestes») | ✅ Sí, despacio (un pedido cada 2 s). Su `robots.txt` no tiene reglas: trae el texto de las «content signals» sin ningún valor, y él mismo dice que así no da ni niega permiso (corregido el 2026-11-29: antes decía «se lee a mano», más estricto de lo que dice el archivo) | ✅ 2026-11-13 (portada, `/sources`, un partido de 2026, `/players`, `robots.txt`) · ✅ 2026-11-29 (`/1902`, `/1902/uruguay-argentina`, `/1904`) |
| **RSSSF · Copa Lipton** · [rsssf.org/tablesl/lipton.html](https://www.rsssf.org/tablesl/lipton.html) | Osvaldo Gorgazzi y José Luis Pierrend (detalles de Anthony Zea y Pablo Ciullini) | Las 28 ediciones, 1905-1992 | Fecha, ciudad, cancha, resultado, ganador y tenedor de la copa en cada edición | ✅ «You are free to copy this document in whole or part provided that proper acknowledgement is given to the authors» | ✅ Sí (copia `rsssf/lipton.html`, sha256 4002f977…, guardada el 2026-12-08) | ✅ 2026-12-08. Da la Lipton 1905 como «Shared» con Argentina de tenedora; la guía, para Uruguay |
| **RSSSF · Copa Newton - Match Details** · [rsssf.org/tablesn/newton-det.html](https://www.rsssf.org/tablesn/newton-det.html) | Pablo Ciullini | Copa Newton, desde 1906 | Fecha, cancha, formaciones, goles y **árbitro** («Referee: X (NAC).») de cada partido | ✅ «(C) Copyright Pablo Ciullini and RSSSF 2019/21. You are free to copy this document in whole or part provided that proper acknowledgement is given to the author» | ✅ Sí (copia `rsssf/newton-det.html`, sha256 7beef287…) | ✅ 2026-12-09. Fecha el partido de Montevideo de 1909 el 19/09 (la guía, 09/09) |
| **RSSSF · Copa Premio Honor Argentino** · [rsssf.org/tablesh/honorarg.html](https://www.rsssf.org/tablesh/honorarg.html) | José Luis Pierrend | Copa de Honor, desde 1908 | Fecha, cancha, formaciones, goles y **árbitro** | ✅ «(C) Copyright José Luis Pierrend and RSSSF 1998/2019. You are free to copy…» | ✅ Sí (copia `rsssf/honorarg.html`, sha256 599adc41…) | ✅ 2026-12-09 |
| **AUF** (Asociación Uruguaya de Fútbol) · fichas históricas, `auf.org.uy/amistoso<local>-vs-<visitante><AAAA-MM-DD>/` (listado en `/historico-partidos/1/pag/N/`) | Asociación Uruguaya de Fútbol | Partidos de Uruguay; no tiene los de 1902 y 1903 | **Árbitro** con nacionalidad, formaciones, goles | ⚠️ La página no muestra aviso de licencia (verificar antes del deploy). Cada ficha dice «* Formulario no oficial» | ✅ Sí (copias en `auf/`, las 6 de la Copa Lipton 1905-1910) | ⏳ 2026-12-09: se usa sólo para el árbitro |
| **Partidos de la Roja** · [partidosdelaroja.com](https://www.partidosdelaroja.com/1970/01/partidos-clase-a.html) | Sin autor indicado (aportes de lectores) | Los partidos clase A de Chile desde 1910 | Lugar, hora, **árbitro y asistentes**, formaciones con club y nombre completo, goles | ✅ «Creative Commons Atribución-CompartirIgual 4.0 Internacional» (pie de la página) | ✅ Sí (copias en `partidosdelaroja/`, bajadas con curl el 2026-12-09) | ✅ 2026-12-09. Escribe los nombres argentinos completos y con otros clubes (p. ej. «John Henry Hayes (Rosario Central)») |
| **Wikipedia (español) · Copa Centenario Revolución de Mayo** · [es.wikipedia.org](https://es.wikipedia.org/wiki/Copa_Centenario_Revoluci%C3%B3n_de_Mayo) | Colaboradores de Wikipedia | Los 3 partidos de 1910 | **Árbitro** («Árbitro(s): …») | ✅ CC BY-SA 4.0 | ✅ Sí (copia `wikipedia/es-copa-centenario-revolucion-de-mayo.html`) | ✅ 2026-12-09 |
| **Wikipedia** (pasada por Nico el 2026-11-29): la ficha en inglés [1902 Uruguay v Argentina football match](https://en.wikipedia.org/wiki/1902_Uruguay_v_Argentina_football_match) y la tabla de todos los Argentina-Uruguay del artículo en español [Clásico del Río de la Plata](https://es.wikipedia.org/wiki/Cl%C3%A1sico_del_R%C3%ADo_de_la_Plata) | Colaboradores de Wikipedia | La ficha: sólo 1902. La tabla: todos los partidos con Uruguay | Ficha: fecha, hora, cancha, árbitro con país, público, goles con minuto, formaciones con capitanes. Tabla: fecha, país, ciudad, estadio, competición, **local**, goles, instancia (sin formaciones) | ✅ CC BY-SA 4.0: los hechos se citan; el texto no se copia | ✅ Sí (copias con sha256 en `snapshots/wikipedia/`, revisiones 1374737225 y 176384710) | ✅ 2026-11-29. ⚠️ **Fuente terciaria**: se cita sólo donde coincide con la guía o el libro. La tabla en español da para 1903 otros minutos y otra cancha, y su resumen se contradice (primer partido el 16/05/1901 y otro dato el 19/07/1902) |
| **El Gráfico** (revista), digitalizada en PDF por Nico. Es la guía **«Historia de la Selección Argentina de Fútbol»** de 1997, pasada el 2026-11-13 (✔ Nico, 2026-11-29) | El Gráfico. ⏳ Autores o compiladores, si figuran | ✔ Nico, 2026-11-29: **fuente de los partidos oficiales de la Mayor hasta 1998** | ✔ Nico, 2026-11-29: formación de Argentina, fecha (con el día), estadio y club de cada jugador argentino. También goles con minuto, árbitro y público (✔ Nico, 2026-11-29) | Publicación impresa con derechos de autor. **Los hechos (fecha, resultado, quién jugó) se pueden usar citándola; el texto, las fotos y las tablas armadas, no se copian** | No aplica (PDF) | ✔ **Coteja Nico en su PDF** (2026-11-29: Claude no abre los PDF, para no gastar). Se cita la guía sin página, con la nota «cotejado por Nico en el PDF». Tipo `revista`, tier `secundaria` |
| **«South American Football International Line-Ups & Statistics 1902-2013»** (libro), digitalizado en PDF por Nico. Así lo nombra Albicelestes en la ficha de 1902; en `/sources` figura como «South American Football International Line-ups and Statistics Volume 1» | **Gabriel Mantz** (✔ Nico, 2026-12-08). ⏳ Editorial y año | ⏳ Por el título, 1902-2013 | ✔ Nico, 2026-11-29: **la formación del rival** | Libro con derechos de autor: los hechos se usan citándolo; las tablas no se copian | No aplica (PDF) | ✔ Coteja Nico en su PDF (Claude no lo abre). ⏳ Editorial y año, si Nico los pasa |

### Cómo se trabaja con Albicelestes (✔ Nico, 2026-11-29)

Albicelestes sirve para **ubicar y transcribir más rápido**, no para citar. Lo que se cita es la publicación de la que sale
el dato, confirmada en el PDF de Nico: **El Gráfico** para la formación de Argentina, la fecha, el estadio y los clubes de los
oficiales de la Mayor hasta 1998, y el **libro de formaciones sudamericanas** para la formación del rival. AUF y Wikipedia, que
también nombra la ficha, Nico las usó para corroborar. Desde el 2026-11-29 Wikipedia sí se cita (fila de arriba), pero sólo donde coincide. Lo que Albicelestes trae y ninguna de las dos
publicaciones confirma, no entra (o entra como dudoso, si Nico lo decide).

Las copias de Albicelestes las baja Nico con Claude en Chrome (un pedido cada 2 s, un archivo por año) y van a
`storage/app/private/snapshots/albicelestes/` con su `indice.json`, como las de RSSSF.
