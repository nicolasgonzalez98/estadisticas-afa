# Dudas abiertas

> Las decisiones que esperan a Nico, como preguntas concretas, y lo que no se pudo afirmar. Cuando
> Nico contesta, se anota la respuesta **con su frase textual y la fecha**, se marca ✅ y se lleva la
> decisión al archivo que corresponda (`CLAUDE.md`, `modelo.md`, `plan-de-trabajo.md`).
>
> Prioridad: **🔴 antes de la etapa 0** · 🟡 antes de la etapa que se indica · ⚪ puede esperar.

## 1. Nombre y dominio

✅ **Nombre: «Estadísticas Selección Argentina»** (✔ Nico, 2026-11-13: «el nombre del proyecto sera
estadisticas seleccion argentina»). Deja afuera «AFA», que es una organización real. Igual, el pie
lleva un aviso visible de sitio no oficial, sin relación con la AFA, y no se usan su escudo ni su
logo.

Queda abierto:
- ✅ **La carpeta se renombra** a `estadisticas-seleccion-argentina/` (✔ Nico, 2026-11-13: «si»). ⏳ Falta
  hacerlo (lo hace Nico, con VS Code cerrado) y después actualizar las rutas de la carpeta madre.
  El 2026-11-28 Nico creó el repo como **`estadisticas-afa`** y confirmó que el renombre de la
  carpeta sigue en pie (✔ «1- si»). El repo puede quedar con el nombre viejo o renombrarse en
  GitHub (redirige solo).
  Pregunta original: ¿la renombramos antes de crear el repo? Conviene hacerlo antes del chunk 0.1:
  después cuesta más (rutas, remotos, docs de la carpeta madre). Si la renombrás, hacelo con VS Code
  cerrado y avisame para actualizar las rutas de la madre.
- 🟡 ¿Dominio propio (`.com.ar`) o subdominio de `nicolasngonzalez.com`?
- La base sigue llamándose `seleccion` (corto y neutro, ya sirve).

## 2. 🔴 Alcance exacto

✅ **Todas las categorías** (✔ Nico, 2026-11-13: «Consultaremos torneo de mayores, menores,
olimpicos, juveniles y mas»). Cambia la propuesta anterior (sólo la mayor): el modelo pasa a tener
una **categoría por equipo** (ver `modelo.md`, «Categorías»).

Lo que falta precisar:
- ⏳ **¿Qué es «y más»?** (Nico, 2026-11-13: «esos dejame ver…») ¿Entran la **femenina** (y sus juveniles), **futsal**, **fútbol playa**, la
  **selección B**, la **disidente** (RSSSF tiene una página; el buscador muestra un partido de 1934
  con Uruguay) y los **partidos de selección o de práctica**? Cada una es una categoría más; conviene
  saberlo antes de la primera migración.
- ✅ **Se arranca por la mayor** (✔ Nico, 2026-11-13: «si»). Propuesta aprobada: la mayor primero (es la que tiene esqueleto completo en RSSSF
  y la que ya trae Archivo Quemero), y las demás categorías como bloques de la etapa 5.
- Oficiales y no oficiales, **separados** dentro de cada categoría (como los amistosos en Archivo
  Quemero). ¿De acuerdo?
- ✅ **Criterio de «oficial»: el de las listas de Pelayes en RSSSF** (✔ Nico, 2026-11-28: «si, me
  sirve»). Oficial = está en `arg-intres` (la lista numerada, que corresponde a la de la FIFA); no
  oficial = está en `arg-unoff-intres` («Other Matches»). `games.official_basis` lo cita en cada
  partido. Historia de la pregunta: RSSSF separa la lista numerada de oficiales de los «not recognized by
  the FIFA». ¿Tomamos ese criterio (el de Pelayes en RSSSF) y lo citamos, o tenés otro (por ejemplo,
  el de la propia AFA)? Cada partido guarda en qué criterio se basa (`games.official_basis`).
  Nico (2026-11-28): «no me acuerdo que te pase como oficial y no oficial ya». Se le explicó: de
  las dos listas de Pelayes que pasó, `arg-intres` («ARGENTINA NATIONAL TEAM ARCHIVE», cuyo pie
  dice que corresponde a la lista oficial reconocida por la FIFA) da los oficiales, y
  `arg-unoff-intres` («List of Other Matches 1901-2008»: contra clubes y combinados) los no
  oficiales. Falta su sí. **No frena las tablas**: `official` y `official_basis` son columnas de
  datos; el criterio se aplica al cargar.
- ✅ ¿Desde **1902** o también lo de **1901**? Resuelto el 2026-11-14 por el pedido de Nico («carga
  hasta el año 1904»): entra el 16/05/1901 Argentina 3-2 Albion, **como no oficial**, igual que lo
  lista RSSSF. Los oficiales siguen empezando el 20/07/1902.

## 3. 🔴 Hostinger: ¿el plan admite un segundo sitio?

⏳ Nico (2026-11-13): «Creo que si, deberia chequear... pero mas tarde!». No bloquea el diseño; sí el
chunk 0.1 si la respuesta fuera no.

- ¿Tu plan de Hostinger permite otro sitio (o un subdominio con su propia carpeta y su propia base
  MariaDB)? Hoy ya tiene IUDocs y los fronts estáticos. Si no lo admite, el stack se vuelve a
  discutir antes de escribir código.
- Ojo con los **inodes**: un segundo Laravel con su `vendor/` suma decenas de miles de archivos.

## 4. 🔴 Las demás fuentes

Pasadas hasta ahora (2026-11-13): RSSSF, albicelestes.com (sólo cotejo: no tiene licencia) y la guía
de El Gráfico de 1997 (faltan sus datos, ver `fuentes.md` §4).

✔ Nico, 2026-11-29: **El Gráfico es la fuente de los oficiales de la Mayor hasta 1998** (formación de
Argentina, fecha, estadio y club de cada jugador) y el libro **«South American Football International
Line-Ups & Statistics»** la de la formación del rival; los dos los tiene en PDF. Albicelestes es
herramienta de trabajo y **no se cita**. Es la guía de 1997, y también da goles con minuto, árbitro y público. Los PDF los coteja Nico: Claude no
los abre. ⏳ Autor, editorial y año del libro de formaciones, si Nico los pasa.

**Pasame las otras**: libros,
sitios, archivos de diarios, lo que tengas. Por cada una necesito el título o la URL y, si es un
libro, autores, año y editorial. Las abro, copio la licencia textual y completo la fila; no relleno
nada de memoria. Dos baches que ya se ven y que RSSSF no cubre:
- el **detalle** (formaciones, goles) de los **amistosos oficiales** antes de 1994;
- **de 2016/2018 a hoy**.

## 5. 🟡 Antes del deploy: ¿le escribimos a los autores de RSSSF?

La licencia de RSSSF permite copiar con crédito al autor, pero el mismo pie dice «All rights
reserved», y este sitio va a republicar **la compilación entera** como base de páginas y de una API.
Globopedia también permitía reproducir citando, y reclamó igual.

- ¿Le escribimos antes de publicar a Héctor Darío Pelayes (listas de oficiales y no oficiales),
  Pablo Ciullini (detalle de no oficiales) y Martín Tabeira (Copa América), contándoles el proyecto y
  cómo se los acredita? Recomendación: **sí**, antes de la etapa 6. El mail lo mandás vos.

## 6. ⚪ Escudos de clubes

Los rivales se muestran con bandera y el escudo de la AFA no se usa. Para el **club de cada jugador**
(Racing Club, Porteño…), ¿se muestra sólo el nombre, o querés escudos? Son marcas de cada club; en
Archivo Quemero se usaban. Recomendación: sólo el nombre, al menos hasta el deploy.

## 7. ✅ (etapa 1) Países que ya no existen

✅ **Códigos retirados de ISO 3166-3** (✔ Nico, 2026-11-28: «c) si»). `country` es un texto de
hasta 4 letras: dos para los países de hoy, cuatro para los que ya no existen. Pregunta original:

ISO de dos letras (lo que usa Archivo Quemero) no tiene código para Checoslovaquia, la URSS,
Yugoslavia o la RDA, que fueron rivales de Argentina. ¿Te parece guardar el país con los códigos
retirados de ISO 3166-3 (`CSHH`, `SUHH`, `YUCS`, `DDDE`) y mostrar el nombre de la época? Ver
`modelo.md`, «teams».

## 8. ✅ (etapa 1) ¿Los jugadores rivales tienen ficha?

✅ **Sin ficha** (✔ Nico, 2026-11-28: «d) si»): filas en `lineup_entries` con `raw_name` y
`person_id` nulo. Pregunta original:

Propuesta: las formaciones rivales se guardan **en filas, con el nombre como lo da la fuente y sin
ficha**. Darles ficha a todos los jugadores de todas las selecciones multiplica las identidades a
resolver. ¿De acuerdo?

## 9. ✅ Color de acento

✅ **«Azul noche»** (✔ Nico, 2026-11-13: «me gusta mas la 2»): barra marino `#0B2545` con raya
celeste, acento azul `#174A7E`. Los tokens están en `CLAUDE.md`, «Paleta». Pregunta original:

El Design System de Archivo Quemero tiñe la marca, lo elegido y la barra de arriba con el rojo de
Huracán (`#e30613`). ¿Lo cambiamos? Si sí, ¿por cuál? Se cambian sólo los tokens; no se rediseña.

## 10. ✅ (etapa 0) El prefijo de las clases CSS

✅ **Resuelto el 2026-11-14 con la recomendación (A): `sa-`** (de Selección Argentina). Los tokens
del rojo pasaron a nombres sin color: `--sa-accent`, `--sa-accent-ink`, `--sa-accent-soft`,
`--sa-on-masthead`. Si Nico prefiere otro prefijo, es un reemplazo mecánico.


Todo el Design System usa el prefijo `aq-` (de Archivo Quemero): `.aq-table`, `--aq-red`, etc.
- **Opción A**: renombrarlo al copiar (con el nombre nuevo). Pro: el código no habla de otro
  proyecto. Contra: copiar mejoras de un proyecto al otro deja de ser copiar y pegar.
- **Opción B**: dejar `aq-`. Pro: los dos Design Systems siguen intercambiables. Contra: confunde a
  quien lea el código.
- Recomendación: **A**, con un prefijo neutro, una vez que haya nombre (§1).

## 10 bis. 🟡 El logo

El globo de Archivo Quemero es de Huracán y no se copió. Por ahora el sitio va **sin logo**: el
nombre solo, en la letra de titular, y un favicon provisorio («SA» en un círculo azul noche con la
raya celeste). Prohibido: el escudo y el logo de la AFA (el sitio no es oficial). ¿Querés un logo?
Si sí, se bocetan opciones en un artifact.

## 13. ✅ (etapa 1.1) Local y visitante cuando la fuente no los da

✅ **Opción A** (✔ Nico, 2026-11-28: «a) ok»). Al pasarla a columnas quedó **una sola** forma de
guardar el resultado: `games` tiene `argentina_team_id` / `rival_team_id` y los goles de cada lado
(`argentina_goals`, `rival_goals`, entretiempo y penales igual), más `home_team_id` **nulo salvo
que una fuente lo diga** y `neutral_venue` nulo si no se sabe. La ciudad y el país del partido
van en `games.city` / `games.country`, aunque no se sepa la cancha. Así desaparece el «contra»
de dos formas de guardar el resultado. Pregunta original:

Apareció al pasar a un mapa los partidos de 1901-1904 (2026-11-14). `modelo.md` decía «local y
visitante como los ordena la fuente», pero las listas de Pelayes **siempre ponen primero a
Argentina** (nota 3 de `arg-intres`: «In the results of the matches, Argentina is mentioned first»)
y sólo dan la ciudad. El orden no dice quién fue local.
- **Opción A** (recomendada): `games` guarda `argentina_goals` / `rival_goals` y el lugar, y
  `home_team_id` queda nulo salvo que una fuente lo diga (las de Copa América de Tabeira sí ordenan
  por local). Pro: no se deduce nada. Contra: dos formas de guardar el resultado.
- **Opción B**: deducir el local por la ciudad (Montevideo → Uruguay). Contra: es deducir, y hay
  partidos en cancha neutral o en la ciudad de un tercero.
- Mientras tanto, el mapa `database/data/partidos-1901-1904.php` guarda `goles` como
  [Argentina, rival] y no dice quién fue local.

## 11. ⚪ La API

- Desde el 2027-01-02 responden `/api/v1/games` y `/api/v1/editions`, sin clave y **sin tope**: hay que
  decidir esto antes de publicarla.

- ¿Abierta sin clave, sólo con tope por IP (propuesta), o con clave gratuita para saber quién la usa?
- ¿Qué tope? Propuesta para arrancar: 60 pedidos por minuto por IP. Se mide en la etapa 3.

## 12. ⚪ Repo

- ¿Público o privado en GitHub? Archivo Quemero es privado. Si el proyecto es para el CV, público
  suma; pero los snapshots de las fuentes **no se versionan** en ningún caso.

---

## Heredadas de Archivo Quemero (se pasan acá en el chunk 1.6)

Las dudas de los partidos de 1916-1923 y de los 4 no oficiales ya están en
`../archivo-quemero/docs/dudas-abiertas.md` §137, §138 y §139 (iniciales de goleadores que no
coinciden con la formación, árbitros sin enlazar, Bassadone en 1922, países y canchas). No se
re-descubren: se traen cuando se carguen esos partidos.

## Sin verificar todavía (no escribir como hechos)

- El aviso de licencia de `arg-intres.html` y de las páginas de la Copa América 1916-1923, textual.
- El autor, la fecha y el aviso del pie de `arg-unoff-intres-det.html` (se toman de Archivo Quemero
  hasta releerlos).
- Hasta dónde llega el índice de oficiales de RSSSF (un resumen dice que hasta el 14/06/2016).
- **Detalle de 1902-1903** (cargado el 2026-11-29, ya con el cotejo de Nico de clubes, capitán,
  árbitro y nombres). ✅ Canchas (✔ Nico, 2026-12-09): **Paso del Molino** en 1902 y **Hípica** en 1903,
  como estaban (Wikipedia dice «Albion FC Field» y «Palermo»: no se la cita para eso). Árbitro (Ruud) y
  público (4500) de 1903, ✔ Nico en la guía el 2026-11-30. Queda: la formación de Uruguay de 1903
  contra el libro.
- ✅ **Southampton 1904, «T.Bluff» o «E.Bluff»** (✔ Nico, 2026-12-09: «es Edgar Bluff»): Ciullini pone
  «T.Bluff (4)» en los goles y «E.Bluff» en la formación; los cuatro goles van a «E.Bluff» y la grafía
  de los goles queda en la nota pública. La pista salió de un artículo de Wikipedia en inglés («Edgar
  Bluff», sin abrir ni guardar; no se cita), por eso el nombre completo no va al sitio.
- **Árbitros y capitanes de los oficiales 1905-1910**: las fichas de Albicelestes de esos años no los
  traen (sólo la de 1902 trae árbitro; «Cap» en su tabla es la cantidad de partidos, no el capitán).
  Hoy hay árbitro en 1902, 1903 y Río 1908 (Ciullini) y capitán en 1902 y 1903. ¿Los trae la guía o
  el libro de Mantz?
- **1905-1910** (estado al 2026-12-09, después del cotejo de Nico):
  - ✅ Resueltas por Nico (2026-12-08/09): Gran Premio de Honor Argentino en 1908 y 1909 (es **el único
    nombre que cambia**: Copa Lipton, Copa Newton, Copa Honor Argentino 1910 y Copa Centenario
    Revolución de Mayo quedan como están); 27/05/1910 amistoso y 05/06 Copa Centenario; Copa Newton
    1909 el 09/09; el cambio de 1907 va como nota; el partido de Río del 09/07/1908 es el **n.º 8 de la
    guía, oficial y contra Brasil**, en el «Campo de la Liga Metropolitana» (primera excepción al
    criterio de Pelayes de §2); la guía **no dice nada** del desempate de la Copa Honor Argentino 1910
    (sólo que los dos partidos son de esa copa): queda la nota de Pelayes.
  - ✅ **Brasil 1908** (✔ Nico, 2026-12-09): los goles de Brasil salen de Ciullini («Raphael Sampaio ?,
    E.Etchegaray 34p»); con ellos, su formación y el árbitro (Mariano Reyna), de la misma ficha.
    Ciullini y la guía no coinciden en los goles de Argentina (Ciullini: V. Etchegaray en contra 7',
    F. Dickinson 17', L. Burgos 55'; la guía: Burgos 14' y 81', Susán 58'), ni en la cancha («Campo das
    Laranjeiras»), ni en el nombre de Dickinson (la copia: Carlos Edgard; Ciullini: Frederick). Quedan
    los de la guía, con la diferencia en la nota pública. ¿Carlos Edgard o Frederick Dickinson?
  - **Copa Lipton 1905**: la guía dice que la copa quedó para Uruguay; RSSSF (Gorgazzi y Pierrend), que
    fue compartida y Argentina quedó de tenedora. Van las dos en la nota; no se carga campeón. Nico
    (2026-12-09) va a pasar un archivo de la Copa Lipton para aclararlo.
  - ✅ **27/05/1910 con Chile** sigue **oficial** (✔ Nico, 2026-12-09). No figura en la guía: sin
    detalle hasta tener otra fuente.
  - **Estudiantes (BA)**: quedaron así todos los «Estudiantes» de la copia (Ginocchio, Colin Campbell y
    Enrique Rojo incluidos). Si alguno es de La Plata, se separa.
  - **Libro de Gabriel Mantz**: editorial y año.
- ✅ **Capitanes de 1905-1910** (✔ Nico, 2026-12-09: de la guía): cargados en los 18 con formación.
  Queda el n.º 15 (27/05/1910, Maximiliano Susán según Nico): el partido no tiene formación y no está
  en la guía; se carga si aparece una fuente con su formación.
- ✅ **No oficiales 1905-1910** (cargado el 2026-12-09 con las decisiones de Nico: identidades,
  Frederick Dickinson aparte, Mariano Reyna jugador y árbitro, Laranjeiras = Liga Metropolitana, local
  en Rosario el combinado). Quedan:
  - **British of Chile / Británicos de Chile** (13/09/1910): la fuente pone a «Goodfellow» entre los
    goleadores de Argentina. Va como lo escribe.
  - **Liga de Valparaíso** (18/09/1910): Ciullini lo pone en Viña del Mar; Pelayes, en Valparaíso.
  - **25/09/1910** (6-2 a la Liga de Valparaíso): sin detalle en ninguna fuente.
- ✅ **Traducciones y banderas** de los combinados (2026-12-09): Nico no objetó los nombres en
  castellano; sin bandera el Combinado de Sudáfrica y el de Británicos Residentes (✔ Nico). Los clubes,
  sin bandera: Nico va a buscar los escudos (§6).
- ✅ (2026-12-29, cargado entero desde Partidos de la Roja) **27/05/1910 con Chile** (2026-12-09): Partidos de la Roja (CC BY-SA, copia guardada) trae árbitro
  (Armando Héctor Bergalli), formaciones con nombres completos y clubes, y goles. ¿Se usa para
  completar ese partido? Hay que decidir identidades («John Henry Hayes», «Santiago Pío Gallino»…) y
  clubes («Gimnasia y Esgrima La Plata»).
- **Árbitros**: «León Peyrou» (AUF, Wikipedia) es «León Peyrou Imbert» en Partidos de la Roja; Wikipedia
  (en y es) escribe «Robert Rudd» / «Robert Whall Rudd» al Ruud de 1902. Quedan como están.
- **1911-1916** (resultados cargados el 2026-12-09):
  - ✅ **Nombres de las copas** (✔ Nico): Gran Premio de Honor Argentino (todos los años) y Uruguayo,
    Copa Presidente Roque Sáenz Peña, Trofeo Círculo de la Prensa; Copa Montevideo, Copa Julio Roca y
    Copa América quedan.
  - ✅ **Selección disidente** (✔ Nico): los 6 están en la guía, también los dos con Brasil de 1914.
  - ✅ **27/04/1913, Argentina 0-0 Uruguay** (✔ Nico: está en la guía): cargado como oficial, citado a
    la guía. La ciudad (Buenos Aires) sale de la copia: a cotejar.
- ✅ **Detalle de los oficiales 1911-1916** (cargado el 2026-12-09 con las decisiones de Nico: mismas
  personas, Belvedere, clubes de Rosario con «(R)», notas de la guía del alargue de 1913 y los penales
  atajados de 1916).
- **Páginas que faltan** (2026-12-09): artifact de Claude «Estadísticas Selección Argentina · páginas
  que faltan» con dos opciones por pantalla, hechas con datos reales: ficha de jugador (A: cifras y
  todos los partidos; B: resumen por competencia, rival y año) y edición de copa (Copa América 1916; A:
  una página larga; B: resumen al costado y planteles en pestañas). Nico elige ahí.
- ✅ **No oficiales 1912-1914** (cargado el 2026-12-29 con las decisiones de Nico del mismo día):
  - ✅ **01/03/1914, Argentina 1-1 Uruguay**: Ciullini lo tiene (formaciones, goles de Dannaher y Romano,
    árbitro Guillermo Jordán) y Pelayes no lo lista en ninguna de las dos listas. ✔ Nico: «dejarlo
    afuera».
  - ✅ **Liga de Valparaíso 1913**: queda el 18/09/1913 de Pelayes (✔ Nico); el 21/09 de Ciullini, en la
    nota pública.
  - ✅ **Ciudad**: el 10/08/1913 (Liga de São Paulo) y el 30/08/1914 (Torino) van en Avellaneda, como
    Ciullini (✔ Nico); el «Buenos Aires» de Pelayes, en la nota pública.
  - ✅ **Identidades** (✔ Nico): Cecil/Cirilo Russ, Mario Luis Negri, Antonio Ameal, Luis Povey, Rolando
    Lennie y los que se llaman igual son los que ya estaban. Nuevo: William Millward. (Zoilo Canaveri
    sólo juega el 1-1 con Uruguay, que quedó afuera.)
  - ✅ **Canchas**: Campo da Rua Guanabara es otra cancha (✔ Nico); Ferro Carril Oeste, nueva.
  - Quedan: el DT de Torino del 30/08/1914 («Coach: V.Pozzo») no tiene dónde guardarse; el 30/06/1912
    (Peñarol/Nacional), el 19/09/1913 (Santiago) y el de Valparaíso no tienen detalle en ninguna fuente.
- ✅ **Árbitros** (✔ Nico, 2026-12-29, con la guía): Saralegui (25/08/1912), José Susán (15/08/1913),
  Hugo Gondra (05/10/1913, = Gronda), León Peyrou (20/09/1914) y Charles Williams, argentino (1915, alias
  «Carlos»); el 27/05/1910, Bergalli desde Partidos de la Roja con todo el partido. Quedan:
  - **31/08/1913**: RSSSF «C.Aerst (ARG)»; AUF «D. A. Duchini (ARG)». Sin árbitro hasta que Nico decida.
  - **José Susán, árbitro del 15/08/1913**: ¿es el que jugó en 1907-1908 y en la gira de 1912? Mientras,
    ficha aparte (`jose-susan-arbitro`).
  - **Nacionalidad**: Hugo Gondra (RSSSF URU, AUF ARG) y Ángel Landoni (RSSSF ARG, AUF URU) no coinciden;
    A. Boghert (RSSSF), Patrick McCarthy y John Hamilton Smith (Partidos de la Roja) y D. Wanken
    (Ciullini) no tienen país en ninguna fuente.
  - **Capitán del 27/05/1910**: Maximiliano Susán según la lista de Nico, pero la guía no tiene el
    partido; no hay campo para citar al capitán.
- **Árbitros que no coinciden entre fuentes** (tablas del agente de Nico, 2026-12-10; resueltos arriba
  salvo el 31/08/1913):
  - 25/08/1912 (Honor Uruguayo): RSSSF «A.Saralegui (URU)»; AUF «León Peyrou (URU)».
  - 31/08/1913 (Honor Argentino): RSSSF «C.Aerst (ARG)»; AUF «D. A. Duchini (ARG)».
  - 05/10/1913 (Honor Uruguayo): RSSSF «H.Gronda (URU)»; AUF «Hugo Gondra (ARG)». ¿Gronda y Gondra son el
    mismo? (en 1916 RSSSF tiene a «Hugo Gronda ARG» y en Newton 1913 a «H.Gondra (URU)»).
  - 18/07/1915 y 12/09/1915: RSSSF «C.Williams (URU)»; AUF «Charles Williams (ARG)» y «Carlos Williams
    (ARG)». ¿Charles o Carlos? ¿Uruguayo o argentino?
  - 15/08/1913 (Lipton): AUF «José Susán (ARG)». ¿Es el José Susán que jugó en 1907-1908?
  - Sin dato: 20/09/1914 (Brasil) y ninguna fuente para el 27/05/1910 salvo Partidos de la Roja.
  - 1902-1910 (agregados de la AUF): el 12/06/1910 la AUF dice **Carlos Fanta (CHI)** y Wikipedia
    Armando Bergalli (el cargado); la AUF escribe «Robert Whall Rudd» al Ruud de 1902-1903 y «Juan H.
    Dall Orto» al «J. Dall'Orto» de 1909. ¿Se cambia algo?
- **Orden de las formaciones** (2026-12-29): esperan la foto de la guía Argentina del 01/10/1916 en
  Avellaneda (la AUF: Ernesto Sande; la guía según Albicelestes: Cándido García, ¿cuál jugó?) y el orden
  de Brasil del 20/09/1914. (Los capitanes de 1917 ya están: Olázar en los seis de la guía.)
- **1917** (2026-12-29): ✅ identidades (los 16 que ya estaban son los mismos), minutos de Brasil del
  03/10 desde RSSSF, atajada de Isola del 02/09 en la guía, el 21/10 con Chile entero desde Partidos de
  la Roja (no está en la guía) con «Juan Madero» y el penal que erró Olazar (✔ Nico). Quedan:
  - **21/10/1917**: Albicelestes escribe «Miguel Madero» y pone el gol de Ohaco a los 49'; la fuente
    citada, «Juan Madero» y sin minutos. Si la guía u otra fuente lo trae, se completa.
  - **Convocados sin partido** de la Copa América 1917: Eduardo Blanco, Edwin Clarcke y Jaime Chavín
    debutaron en 1918 y Marcos Crocce es Marcos Croce (1916): los cuatro tienen ficha (✔ Nico).
  - **DTs de los rivales** (Ramón Platero, Uruguay; Sylvio Lagreca, Brasil; Julián Bártola, Chile, según
    RSSSF): no hay dónde guardarlos todavía.
- **1918** (2026-12-29): ✅ identidades, José Alfredo López (la AUF: «Arcadio»), Calixto Gardi (RSSSF:
  «C.Garde»), el gol de Laiolo del 18/07 (RSSSF: Rofrano), Sadi Couture, el orden del 25/08 y los
  capitanes, de la guía (✔ Nico). Queda: el público de cinco de los seis (sólo la guía da el del 25/08).
- **1919** (2026-12-29): ✅ fecha del n.º 70 (21/05, la guía), Copa Roberto Cherry, identidades, Croce,
  Rithner, la cancha de Río y Sande (✔ Nico). Quedan:
  - ✅ Orden, capitanes, árbitros y público de los cuatro de Paraguay y el del 01/06, de la guía; los
    minutos que la guía no da, afuera (✔ Nico, 2027-01-02).
  - ✅ Capitanes de los 13, de la guía (✔ Nico, 2027-01-02).
  - **Libro de Mantz** (opcional): orden de Paraguay y de Brasil (01/06) y la formación de Paraguay y el
    autor de su gol del 24/05.
  - ✅ Juan Germán Cilley no es Luis Cilley (✔ Nico, 2027-01-02): va por nombre en el plantel.
- **1920** (2027-01-02): ✅ identidades (Scoffano es el de 1919), De Miguel, Rodolfo Bruzzone, Sacarella, el
  gol de Clarcke a los 46' (la guía; la AUF: 1'), Bolados 30', la cancha de Barracas y capitanes (✔ Nico).
  Quedan:
  - **Dellavalle**: va en Belgrano (Córdoba), como RSSSF y Wikipedia (✔ Nico); la guía lo pone en Instituto
    (nota en sus tres partidos y en su ficha). ✅ Manuel, apodo «Miguel» (✔ Nico, 2027-01-02, con livefutbol). ✅ Nacimiento y
    fallecimiento, de Wikipedia (✔ Nico). livefutbol agrega «Pueblo Alberdi» (no se cargó: sin copia).
  - El público de los tres con Uruguay (ni la AUF ni RSSSF lo dan).
- **1921** (2027-01-02). ✅ Cargado con las fotos de la guía y las decisiones de Nico (Dellavalle en Belgrano,
  Paraguay del 16/10 como Mantz, capitanes, el Chile del 25/09 oficial por la guía, la Liga Cordobesa).
  Quedan:
  - ✅ Los **goles del rival que la guía no da** (Paraguay 07/04 y 14/04, Chile 25/09), del libro de Mantz
    (✔ Nico), sin minuto. ¿Mantz le da el minuto 60' al gol de Saavedra, como la copia de trabajo?
  - **Saruppo**: va en Sportivo Barracas como la guía; RSSSF lo pone en Newell's (nota pública).
  - **Francisco Jiménez**: la guía escribe «Francisco J.Jiménez (Chile)» el 25/09/1921; se lo enlazó al
    árbitro chileno de 1920 (mismo nombre y país) con el de la guía como alias.
- **Partidos que la AUF tiene y la base no** (aparecieron en la búsqueda del agente): Argentina-Uruguay
  del 30/04/1911, 25/02/1912, 13/07/1913, 15/11/1914, 22/11/1914 y 28/03/1915. ¿Están en la guía?
  ¿Oficiales?
- **Páginas, decisiones de Nico (2026-12-28)**: en las dos pantallas le gusta más la disposición B,
  combinada con lo de A (opción C en el artifact). Ficha de jugador: «Representó a: {clubes}» en vez de
  «Club en sus partidos», con foto y ficha técnica (nacimiento, lugar y más); estilo más personal (si no
  convence, Nico busca una referencia). Copas: «invicta» sólo si Argentina salió campeón. Falta: de
  dónde salen nacimiento, fallecimiento, puesto y fotos (fuentes por definir).
- **Páginas (2026-12-28)**: ✔ Nico eligió las opciones C de jugador y de copa; la de copa sin la tabla de
  árbitros. En el artifact, nuevas para elegir: portada (tapa de diario, con las cifras del archivo,
  goleadores, más partidos y rivales, índice al pie) y ficha de rival (Uruguay, con el estilo de las C).
