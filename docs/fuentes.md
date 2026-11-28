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
| **Albicelestes** · [albicelestes.com](https://albicelestes.com/) («Argentina National Team Archive»). Pasada por Nico el 2026-11-13 | «sobstel» (sobstel.dev), sin nombre completo | Un índice por año de 1902 a 2026 (faltan algunos años en el índice, por ejemplo 1944, 1948 y 1949). Páginas de jugadores, técnicos, rivales, clubes y torneos | Por partido: fecha, competencia, resultado, goles con minuto, formaciones y cambios con minuto, DT de cada lado, tarjetas, cancha, club y cantidad de partidos de cada jugador. **Sin árbitro ni público.** Sin planteles aparte. Cita sus fuentes en `/sources` (11v11, RSSSF, Soccerway, National Football Teams, El Gráfico, libros) y a veces en el partido («Verified with Soccerway, Transfermarkt, ESPN») | ⛔ **No publica ninguna licencia ni términos** (ni en el pie, ni en `/sources`, ni en los partidos). Sin licencia, **todos los derechos quedan reservados**: no se puede republicar. Su `robots.txt` sólo tiene comentarios: hace reserva de derechos (artículo 4 de la Directiva UE 2019/790) pero no tiene ninguna regla escrita | ⛔ No, por esa reserva. Se lee a mano | ✅ 2026-11-13 (portada, `/sources`, un partido de 2026, `/players`, `robots.txt`) |
| **«Historia de la Selección Argentina de Fútbol»**, guía de El Gráfico, 1997. Pasada por Nico el 2026-11-13 | El Gráfico. ⏳ Autores o compiladores, si figuran | ⏳ Hasta 1997 como mucho, por la fecha. Qué categorías y qué años cubre: sin ver | ⏳ Sin ver: no se sabe si trae formaciones, goles con minuto, árbitros o planteles | Publicación impresa con derechos de autor. **Los hechos (fecha, resultado, quién jugó) se pueden usar citándola; el texto, las fotos y las tablas armadas, no se copian** | No aplica (impresa) | ⏳ Nadie la abrió todavía. Tipo `revista`, tier `secundaria`. Sirve como **fuente independiente de RSSSF** para cotejar hasta 1997 (hay que ver si ella misma cita fuentes) |
