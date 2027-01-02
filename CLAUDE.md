# Estadísticas Selección Argentina — contexto del proyecto (para agentes Claude)

> Archivo público de **todos los partidos de las selecciones argentinas** (mayor, olímpica, juveniles,
> menores y más), de 1902 a hoy, **cada dato con su fuente**: un sitio para mirarlo y una **API
> pública de sólo lectura** que después va a consumir Archivo Quemero. Idioma de trabajo: **español
> (Argentina), voseo**. Nombres en **inglés en el código**, **español en la UI**.
>
> ✅ **Nombre: «Estadísticas Selección Argentina»** (✔ Nico, 2026-11-13; reemplaza al provisorio
> «Estadísticas AFA»). El sitio **no es oficial** y no puede parecerlo: sin escudo ni logo de la AFA,
> y con aviso de sitio no oficial en el pie. La carpeta todavía se llama `estadisticas-afa/`
> (dudas §1).
>
> 📚 **`docs/`**: lo que guía el proyecto.
> - **[`docs/plan-de-trabajo.md`](docs/plan-de-trabajo.md)**: el roadmap partido en chunks, con qué
>   desbloquea cada uno y **cómo se verifica**. Es el «qué sigue».
> - **[`docs/fuentes.md`](docs/fuentes.md)**: cada fuente con su cobertura, su autor y **qué permite
>   su licencia**, verificado abriéndola. **Leerlo antes de escribir cualquier importador.**
> - **[`docs/modelo.md`](docs/modelo.md)**: el modelo de dominio y por qué. **Leerlo antes de tocar
>   el schema.**
> - **[`docs/mapa-del-sitio.md`](docs/mapa-del-sitio.md)**: las páginas, sus URLs, qué muestra cada
>   una y de qué tablas sale. La categoría es un **filtro** (`?categoria=`), no una sección.
> - **[`docs/api.md`](docs/api.md)**: la API v1, campo por campo, y qué falta en los datos.
> - **[`docs/dudas-abiertas.md`](docs/dudas-abiertas.md)**: las decisiones que esperan a Nico y lo
>   que no se pudo afirmar.
>
> 🧬 **Proyecto hermano: `../archivo-quemero/`** (dado de baja, sólo local). De ahí sale el método,
> el Design System y los primeros datos. ⛔ **No proponer cambios ni deploys ahí** salvo que Nico lo
> pida (la etapa 4 del roadmap lo toca, y arranca sólo con su OK).

## La lección que funda este proyecto

Archivo Quemero estuvo online del 23 al 28/10/2026 y **se dio de baja por un reclamo de Globopedia**,
su fuente principal. Globopedia publicaba *«se acepta la reproducción del contenido siempre que se
cite la fuente»*, el sitio la citaba en cada partido, y aun así la acusaron de plagio y le pidieron
sacar contenido. Lo que se aprende:

1. **Un aviso de licencia permisivo no es un acuerdo.** Si la mayor parte del archivo sale de una
   sola compilación, hay que hablar con el autor **antes** de publicar, no después.
2. **La revisión de fuentes y licencias va antes del deploy, no al final.** Por eso `docs/fuentes.md`
   existe desde la etapa 0, con una columna de licencia y otra de «verificado abriéndola».
3. **El crédito va al autor, visible**, no escondido en un pie (la licencia de RSSSF lo pide así).
4. **No depender de una sola fuente**: cada bloque grande de datos tiene que poder cotejarse con
   otra fuente independiente (libros incluidos).

## 🚨 Reglas duras (heredadas de Archivo Quemero)

- **Nunca se inventa un dato.** Aplica especialmente a Claude. Nada de formaciones, resultados,
  goleadores, minutos ni clubes «de memoria» o «por lógica». Lo que no tiene fuente queda en `NULL`
  o marcado como dudoso. **Un archivo con datos inventados es peor que uno vacío.**
  - Imprecisión con fuente: tolerada (dos fuentes que difieren en un minuto: manda la elegida).
  - Invención sin fuente: prohibida.
  - Cada dato sensible lleva su fuente (`sources` + `fact_sources`, con nivel de confianza).
- **Todo import se anota en el mismo turno.** Si se escribieron filas y no se anotó, el trabajo está
  a medias: una conversación nueva no recuerda nada. Al cerrar un import se actualiza el bloque del
  import en este archivo (qué trajo, **qué no trajo** y qué sorprendió), `docs/dudas-abiertas.md`,
  `../docs/estado-actual.md` y el `commit-msg.txt` que corre Nico. Prueba: si abrís una conversación
  nueva y leés sólo esos archivos, ¿sabés qué hay, qué falta y qué sigue?
- **Backup de la base antes de cualquier operación de riesgo** (import o corrección masiva,
  `migrate`, suite contra MariaDB, comandos destructivos). Dump fechado fuera de lo público (por
  ejemplo `storage/app/backups/`), se comprueba que existe y pesa más de cero, y recién ahí se sigue.
  Si no se puede hacer el backup, la operación **se detiene**. ⛔ Nunca `migrate:fresh`, `db:wipe`
  ni `DROP DATABASE` sobre la base de desarrollo: sólo sobre una base verificada como de pruebas.
- **Las correcciones van en mapas versionados** (`database/data/*.php`), no en la consola: lo que se
  arregla a mano se pierde en el próximo import; lo que está en un mapa se vuelve a aplicar.
- **Snapshot antes de leer**: toda página se baja, se guarda con su `sha256` y se parsea desde el
  disco. Fuentes que bloquean programas (403) se leen a mano; no se esquiva un bloqueo.

## Stack y por qué

| Pieza | Qué | Por qué |
|---|---|---|
| **Laravel 13** | monolito (sitio + API) | Mismo camino que Archivo Quemero e IUDocs en Hostinger |
| **Blade** | sitio público | HTML del servidor = SEO, y Hostinger compartido no corre Node |
| **MariaDB 11.8** | base | ⚠️ **No es MySQL**: `DB_CONNECTION=mariadb`, colación `utf8mb4_unicode_ci`, piso de compatibilidad 10.6, nada de `JSON` para datos que se filtran |
| **Hostinger compartido** | hosting | Restricción de Nico (si el plan admite un segundo sitio: dudas §3) |

Restricciones de Hostinger que condicionan el diseño: **sin procesos persistentes** (colas por cron
o imports por CLI), **sin Node en el servidor** (assets buildeados y versionados), **límite de
inodes**, y **agregados precalculados** en vez de consultas pesadas en vivo.

## Entorno de desarrollo

PHP nativo (Laragon), sólo la base en Docker: el proyecto vive en OneDrive y montar `vendor/` en
Docker sería lento.

- PHP: `C:\laragon\bin\php\php-8.4.3\php.exe` (PHP 8.4, la versión de Hostinger). Si no está en el
  PATH, ver el `CLAUDE.md` de Archivo Quemero.
- **Puertos** (verificados libres el 2026-11-12): app en **http://localhost:8003**, MariaDB en
  **127.0.0.1:3308**. Ya tomados: 8000 IUDocs, 8001 DocuMind, 8002 Archivo Quemero, 3306 MySQL de
  Laragon, 3307 base de Archivo Quemero.
- Base de desarrollo: **`seleccion`**; de pruebas: **`seleccion_test`** (nombres neutros a propósito,
  ver dudas §1).
- Levantar (un comando por línea; PowerShell 5.1 no tiene `&&`). `migrate` hace solo el backup antes
  de correr migraciones pendientes:
  ```
  docker compose up -d --wait
  php artisan migrate
  php artisan serve --port=8003
  ```
- `--wait` siempre: MariaDB tarda ~15 s en aceptar conexiones y antes de eso `artisan` explota con
  «MySQL server has gone away».
- **No usar SQLite en dev**: las cuentas se apoyan en CTEs y funciones de ventana, y SQLite da verdes
  falsos.
- ⛔ **Nunca dos corridas de la suite a la vez** (comparten base y MariaDB empieza a tirar deadlocks
  que parecen un esquema roto).

## Metodología (hereda de la carpeta madre)

- **El schema primero**: migrar miles de filas curadas porque el modelo estaba mal duele.
- **Incremental**: 1-3 componentes y **PARAR** para que Nico pruebe. Cada incremento es funcional de
  punta a punta, con qué probar, con qué comando y qué debería ver.
- **Backend y pantalla juntos** en cada etapa.
- **Se puede publicar incompleto**, pero diciendo honestamente qué falta: los estados vacíos son
  parte del diseño.

### Lo que dejó Archivo Quemero para las páginas (resumen pedido por Nico, 2026-12-10)

Las decisiones de cada pantalla están en `../archivo-quemero/CLAUDE.md`, en bloques con fecha: buscar
«Revisión UX: tandas 0 a 3», «Menos textos aclaratorios», «Filtros con lo que hay», «La ficha del
jugador, primera tanda», «/competencia/{competencia}/{edicion} rediseñada», «La ficha del rival, como
la referencia», «/estadios rediseñado», «/arbitros y /arbitro/{slug} rediseñados» y «/records». Lo que
sólo estaba en la memoria de ese proyecto, y vale acá:
- **Un ajuste va sólo a la página que nombra Nico.** Si toca un componente compartido, se acota con
  una prop o se avisa antes; los cambios generales los pide él aparte.
- **Sin cookies ni avisos de permisos**: Nico no quiere que un sitio nuevo pida permisos (medición sin
  cookies, como Cloudflare Web Analytics).
- **Quejas que se repitieron** (no repetirlas): hacer cosas no pedidas («gastás tokens al pedo»); decir
  «cargué todo» sin cruzar cada fuente con la base; elegir solo entre fechas que no coinciden (siempre
  se pregunta, mostrando lo que dice cada fuente).
- **Lo rechazado allá**: la barrita V/E/D por año en la ficha del rival y esconder los filtros en el
  celular. Lo elegido: filtros en vivo sin recargar, un bloque de cifras por ficha, menos textos
  aclaratorios, índice al costado en récords.

### Cómo seguir estilando (respuesta de Archivo Quemero, 2026-12-28)

La guía página por página está en **[`docs/estilo-desde-archivo-quemero.md`](docs/estilo-desde-archivo-quemero.md)**:
qué componentes de Blade faltan copiar, qué choca con el Design System, qué rechazó Nico allá y cómo
andan los filtros en vivo. Lo que Nico decidió sobre eso (2026-12-28):
- **Cabecera de las fichas**: queda la franja azul con las cifras, **más liviana**: sin la raya celeste
  de abajo, sin la fila «Total» que repite las cifras y, sin foto, sin dibujar nada («Sin foto», no).
- **Ficha técnica**: sólo las filas con dato; lo que falta, en **una sola línea** al final («Sin dato:
  nacimiento, fallecimiento y puesto»).
- **Sin la píldora** Ganó/Empató/Perdió (aunque estaba en el mockup C): los partidos van por año
  (`x-partidos-por-anio`), con el marcador teñido y la raya de color al costado.
- **Ficha técnica en una banda** debajo de la cabecera, no al costado (✔ Nico, 2026-12-29: «queda un
  hueco enorme al costado»; eligió la banda entre banda, adentro de la franja y fija al bajar). Vale
  para jugador, rival y edición; el resto de la ficha va a lo ancho.
- **Orden de las tandas**: 1) listados y filtros en vivo; 2) las fichas hechas (jugador, rival, copa);
  3) páginas nuevas con datos (árbitros, goleadores, canchas); 4) portada (antes, preguntarle qué no
  le gustó de la que se le mostró). Técnicos espera datos: no hay ningún DT cargado.
- Lo que sí eligió en los mockups C y queda: la tarjeta del campeón y las pestañas de los planteles.

### 🎨 Revisión de diseño

El Design System **se copia del de Archivo Quemero** (Nico, 2026-11-12): tokens, componentes, la
página `/estilo` y el test que obliga a pasar por ella. Sólo se cambia lo que es de Huracán (nombre,
logo, color de acento si Nico lo pide). **No se rediseña.**

Antes de decir que una pantalla está lista, se contestan por escrito en la entrega:
1. ¿Abrí la pantalla, o sólo leí el código? Si toca mobile, ¿la angosté?
2. ¿Cada clase nueva se sostiene sola?
3. ¿Inventé un estado que el sistema ya tenía?
4. ¿Se ve el foco con Tab? ¿Los rótulos y errores dicen el problema?
5. ¿Qué toqué de compartido y a qué páginas les pega? (se avisa **antes**)

**`/estilo` manda**: el test del Design System falla si una clase llega a una página sin pasar
antes por ahí.

#### ✅ Paleta: «Azul noche» (✔ Nico, 2026-11-13: «me gusta mas la 2»)

Elegida entre tres opciones comparadas en el artifact «Paleta Selección Argentina»
(Nico lo borró después; la decisión queda acá). Reemplaza **sólo** los tokens del rojo de
Huracán; fondo, texto, tipografía y los colores de victoria, empate, derrota y tarjetas quedan como en
Archivo Quemero.

| Rol | Token de Archivo Quemero que reemplaza | Claro | Oscuro | Contraste medido |
|---|---|---|---|---|
| Barra de arriba (fondo) | `--aq-masthead-bg` | `#0B2545` | `#0B2545` | texto blanco 15,4:1 · `#FAFAFA` 14,7:1 |
| Texto de la barra | `--aq-on-red-soft` | `#FFFFFF` | `#FAFAFA` | ídem |
| Raya debajo de la barra | (nuevo) | `#74ACDF` | `#74ACDF` | 6,4:1 contra el marino |
| Acento: enlaces, foco, marca | `--aq-red` | `#174A7E` | `#8EC3F0` | 9,1:1 sobre blanco · 9,6:1 sobre `#171717` |
| Lo elegido (fondo) | `--aq-red-soft`, `--aq-selected` | `#E6F1FB` | `#1B3350` | texto 15,5:1 · 12,3:1 |
| Hover del acento | `--aq-red-ink` | ⏳ | ⏳ | se define al copiar, midiendo el contraste |

⛔ **El celeste `#74ACDF` nunca va como color de texto**: mide 2,4:1 sobre blanco y hace falta
4,5:1. Es relleno o raya, siempre con texto oscuro encima o como borde decorativo.

### Commits: los puede hacer Claude

✔ Nico, 2026-11-28: «vos podes hacer commit y push». En este proyecto el agente commitea y
pushea él mismo cuando algo queda aprobado (cambia la regla general de la carpeta madre, que se los
deja a Nico). El mensaje sigue en `commit-msg.txt` con `git commit -F commit-msg.txt`. Sin
atribución a Claude (nada de `Co-Authored-By`). Conventional commits en español. **Sin acentos ni
ñ en el subject.** Repo: `github.com/nicolasgonzalez98/estadisticas-afa`.

## Cargas

**Planteles** (✔ Nico, 2026-12-09: «de ahora en más, guardá el plantel de los que salgan campeón de
una copa… copas de un partido NO, sólo torneos de más de uno»): en cada **torneo** (más de un partido,
como la Copa América) se guarda el plantel de Argentina y el del **campeón** (en 1916, Uruguay) en
`squad_entries`, con su fuente. En las copas de un solo partido (Lipton, Newton, Honor…) no se guardan
planteles. Los jugadores del campeón rival van por nombre, sin ficha (dudas §8), como en las
formaciones. Reemplaza lo del 2026-12-02 («Argentina, campeón y subcampeón»).


Cada tramo cargado (o pasado a un mapa) se anota acá: qué trajo, qué **no** trajo y qué sorprendió.
Las copias de las páginas viven en `storage/app/private/snapshots/` con su `indice.json` (sha256,
autor, de dónde salió cada una). **No se versionan** a propósito: son páginas de otros autores y el
repo puede ser público. Tienen respaldo porque la carpeta se sincroniza con OneDrive.

### Cómo se carga un tramo

`php artisan seleccion:cargar database/data/partidos-XXXX.php` muestra en seco qué crearía (partidos,
equipos, personas, canchas, ediciones, fuentes), las dudas y los problemas que frenan la carga (copia
de la fuente con otro sha256, posible homónimo, número de RSSSF ya usado). Con `--confirmar` hace el
backup, escribe en una transacción y deja el registro en `storage/app/imports/` (no se versiona);
`--deshacer=<registro>` borra los partidos y lo que nadie más usa. Correrlo dos veces no duplica.
`App\Support\CargaDeMapa` tiene la lógica; `CargaDeMapaTest` la prueba con un mapa sintético y
carga el mapa real en `seleccion_test` si están las copias. `MapaDePartidosTest` coteja cada mapa
contra las copias (sha256, renglones literales, jugadores, goles que suman).

**Completar partidos que ya están** (2026-11-29): un mapa con la clave `completar`
(`database/data/detalle-*.php`) suma formaciones, goles con minuto, cancha, árbitro y público a
partidos ya cargados, con el mismo comando (en seco, `--confirmar`, `--deshacer`). Se niega si el
resultado o la fecha no coinciden con la base. Las personas que ya existen se enlazan sólo si el mapa
las nombra en `mismas_personas`; `renombrar` y `alias_de_clubes` aplican decisiones de Nico y se
deshacen. `App\Support\CompletaPartidos`, probado en `CompletaPartidosTest`.

### Registros vigentes (2026-12-29) · para `--deshacer`, en orden inverso

Última recarga completa (nombres de las copas): backup `storage/app/backups/seleccion_20261209_232914_manual.sql.gz`.
En `storage/app/imports/`, en orden de carga: `partidos-1901-1904-20261209_202041.json`,
`detalle-1902-1903-20261209_202042.json`, `partidos-1905-1910-20261209_232920.json` y, recargados el
2026-12-29 por los árbitros (backup previo `seleccion_20261229_193422_antes-de-deshacer.sql.gz`),
`detalle-1905-1910-20261229_193438.json`, `detalle-no-oficiales-1905-1910-20261229_193440.json`,
`partidos-1911-1916-20261229_193442.json`, `partidos-1917-20261229_211649.json` y, recargados el
2026-12-29 por el orden de las formaciones (backup previo `seleccion_20261229_220405_antes-de-deshacer.sql.gz`),
`detalle-1911-1916-20261229_220414.json`, `torneo-copa-america-1916-20261229_220415.json`,
`detalle-no-oficiales-1911-1916-20261229_220417.json`, `detalle-1917-20261229_220602.json` (recargado por los capitanes), y después
`partidos-1918-20261229_221936.json`, `detalle-1918-20261229_222900.json`,
`partidos-1919-20261229_224103.json`,
`torneo-copa-america-1917-20261229_225302.json` (recargado después del detalle de 1918 y con Crocce
enlazado a Marcos Croce) y, recargados el 2027-01-02 con las fotos de la guía, `detalle-1919-20270102_084910.json`
y, del 2027-01-02, `partidos-1920-20270102_091358.json`, `detalle-1920-20270102_094431.json`,
`torneo-copa-america-1919-20270102_094432.json` (recargado después del detalle de 1920 para enlazar a
Scoffano) y `torneo-copa-america-1920-20270102_094433.json`.
Después, `partidos-1921-20270102_110614.json`,
`partidos-no-oficiales-1919-1920-20270102_124144.json`, `detalle-no-oficiales-1919-1920-20270102_124211.json`,
`partidos-1921-20270102_125402.json` (el Chile del 25/09), `detalle-no-oficiales-1919-1920-20270102_125508.json`
(la Liga Cordobesa), `torneo-copa-america-1919-20270102_125521.json` (recargado para enlazar a Faivre; el del
2027-01-02 09:44 ya no sirve) y, recargados con los goles del rival de Mantz, `detalle-1921-20270102_130817.json`
y `torneo-copa-america-1921-20270102_130818.json`.
Los registros que nombran las secciones de abajo y no están en esta lista ya no sirven.
Base: 132 partidos (119 con formación), 286 personas, 79 fuentes, 114 partidos con árbitro, 22 canchas.

### 1921 (partidos, detalle y Copa América) y dos no oficiales de 1919-1920 · ✅ cargado (2027-01-02)

✔ Nico (2027-01-02): «seguí con 1921». Mapas, en orden: `partidos-1921.php` (las dos listas de Pelayes: 5
oficiales, n.º 85 a 89, y 3 no oficiales con clubes de Asunción, Olimpia, Guaraní y Libertad, de los que
Ciullini no da formaciones ni goles; más el **25/09 con Chile**, n.º 87 de la guía, que no está en RSSSF:
oficial por la guía, como el 27/04/1913), `detalle-1921.php` y `torneo-copa-america-1921.php`. Backups
`seleccion_20270102_110614_antes-de-cargar.sql.gz`, `…_124036_antes-de-completar` y los de cada carga
siguiente. El 14/04 lleva la nota [12] de Pelayes («según algunas fuentes, el rival fue un combinado de
Asunción»).
- **Trajo**: los 6 oficiales con las dos formaciones (132 renglones, **en orden en cancha**: la guía en los
  tres amistosos, fotos de Nico; RSSSF en los de la Copa, y el 30/10 Argentina coincide con la AUF), 18 goles:
  los 12 de Argentina con minuto (un penal de Calomino el 14/04) y los 6 del rival en los tres amistosos,
  que la guía no da, del libro de Mantz (✔ Nico: «el libro de Mantz los trae»), sin minuto, los 6 árbitros (de la guía: **Mario Barba** y **Víctor Cabañas
  Saguier**, paraguayos, y Francisco Jiménez, el de 1920, «Francisco J.Jiménez» en la guía; de RSSSF:
  Vallarino ×2 y **Pedro Santos**, brasileño; el 30/10 también la AUF, copia nueva en `snapshots/auf/`), el
  público de los seis (6.000, 8.000 y 3.000 de la guía; 20.000, 25.000 y 35.000 de RSSSF), los capitanes de
  la guía (Polimeni el 07/04 y el 14/04, Matozzi el 25/09, José Alfredo López el 02/10 y Calomino el 16/10 y
  el 30/10), una cancha nueva (**Parque Caballero**, Asunción; la guía: «Club Olimpia en Parque Caballero»),
  5 clubes (Del Plata, Nueva Chicago, Central Córdoba (Rosario), Gimnasia y Esgrima (Mendoza), Vélez
  Sarsfield) y 15 jugadores nuevos. Copa América: campeón y organizador Argentina, la tabla de 4 y el plantel
  de Argentina (16, todos con ficha; Elli y Kiessel no jugaron). Copias de Albicelestes en
  `snapshots/albicelestes/1921/`.
- **Decisiones de Nico**: Dellavalle en **Belgrano (Córdoba)** («la guía dice Talleres, se equivoca»: va en
  la nota de los tres de la Copa); Paraguay del 16/10 **como el libro de Mantz** (la copia de trabajo; RSSSF
  da otra), por apellido; capitanes de la guía. Saruppo va en Sportivo Barracas como la guía (RSSSF:
  Newell's, en la nota y en el plantel). Nombres como la copia («Caldás», «Heissinger», «Mattozzi», «Tassin
  A.» en la guía).
- **No trajo**: los minutos de los goles del rival (la copia le pone 60' a Saavedra, sin cargar hasta que
  Nico lo vea en el libro); el orden de Paraguay y
  de Chile (como la copia); el descanso; los DT (Argentina: Calomino según RSSSF; Paraguay: José Durand
  Laguna) y los partidos entre terceros.
- **No oficiales de 1919-1920** (✔ Nico: «si tenés las formaciones, cargalos»): `partidos-no-oficiales-1919-1920.php`
  y `detalle-no-oficiales-1919-1920.php`, de Ciullini (Pelayes no los lista). **Bangu AC** 1-1, 24/05/1919
  en Río (cancha **Rua Ferrer**, árbitro **J.P. Barbera**, las dos formaciones, el gol de Pastor; el de
  Argentina, sin autor). **Liga Cordobesa** 4-2, 18/07/1920 en la cancha de **Boca Juniors** (nueva): las
  dos formaciones y los 6 goles con minuto; ✔ Nico: «José Clarke» es Edwin Clarcke, «Américo Tesorieri» es
  Tesoriere, el gol de «N.Faivre» es de **Miguel Faivre** (nota pública) y «Antonio Miguel» es De Miguel. 5
  jugadores nuevos; Miguel Faivre (convocado a la Copa 1919) y Alfredo Elli (a la de 1921) ya tienen ficha y
  los planteles los enlazan: por eso los torneos de 1919 y 1921 se cargan **después** de este detalle. En
  la Liga juega «M.Delavalle» (por nombre).
- **Importador**: el nombre de la fuente en `personas` no queda como alias (queda en el renglón), como con
  Cirilo Russ.

### 1920 (partidos, detalle y Copa América) · ✅ cargado (2027-01-02)

✔ Nico (2027-01-02): «seguí con 1920». Tres mapas, en orden: `partidos-1920.php` (los 6 oficiales de
Pelayes, n.º 79 a 84; no hay no oficiales), `detalle-1920.php` y `torneo-copa-america-1920.php`. Backups
`seleccion_20270102_091357_antes-de-cargar.sql.gz` y `…_092618_antes-de-completar` (las cargas del detalle
las cargas anteriores del detalle se deshicieron para el club, la nota, el apodo y las fechas de
Dellavalle). Las fechas y los
resultados coinciden con Albicelestes. Tres con Uruguay (Honor Uruguayo, Newton, Honor Argentino) y tres
de la Copa en Viña del Mar.
- **Trajo**: los 6 con las dos formaciones (132 renglones, **en orden en cancha**: la AUF en los tres con
  Uruguay, RSSSF en los de la Copa; el 20/09 coincide con Partidos de la Roja), 13 goles con minuto (un
  penal de Calomino el 08/08), los 6 árbitros (Aphesteguy ×2, Gardi, y nuevos **Fernando Diez**,
  **Francisco Jiménez** y **João De María**), capitanes de la guía (Calomino en cinco, Badalini el 25/09)
  y el público de los tres de la Copa (RSSSF). 15 jugadores nuevos, 4 clubes (**Belgrano (Córdoba)**,
  Lanús, Belgrano de Rosario, Sportivo Palermo) y una cancha, **Estadio del C. Sportivo Barracas** (el
  25/07 y el 08/08; la AUF y Wikipedia, copia `wikipedia/es-estadio-sportivo-barracas.html`). Copa América:
  campeón Uruguay, organizador Chile, la tabla de 4 y los planteles de Argentina (14, todos jugaron) y
  Uruguay (17). Nota del 12/09: Legnazzi le atajó un penal a Calomino a los 61' (RSSSF).
- **Decisiones de Nico**: los que ya estaban son los mismos (Scoffano es el de 1919: el plantel de la Copa
  1919 ahora lo enlaza); **Antonio De Miguel** y **Rodolfo Bruzzone** (la copia: «Antonio Miguel», «Roberto
  Bruzzone», quedan como alias); Sacarella, como la copia; el gol de Clarcke a los **46'** (la guía; la AUF:
  1'); Bolados 30' (Partidos de la Roja y RSSSF); **Manuel Dellavalle**, de **Belgrano (Córdoba)** como
  RSSSF y Wikipedia (copia `wikipedia/es-miguel-delavalle.html`), en las formaciones y en el plantel (✔ Nico:
  «pone que es de Belgrano. Aclara que la guía dice Instituto de Córdoba»): la guía y la copia de trabajo lo
  ponen en Instituto, y eso va en la nota de los tres partidos que jugó y en la de su ficha. Apodo **«Miguel»**: «conocido principalmente como Miguel Dellavalle o Miguel Delavalle»
  (livefutbol, que Nico leyó; devuelve 403 a los programas, sin copia) y así lo escriben RSSSF y Wikipedia.
  Nacimiento (01/12/1898) y fallecimiento (22/11/1932), los dos en Córdoba, de Wikipedia (✔ Nico: «cargalos
  desde wikipedia»): **primera ficha con fechas**. Importador: `CompletaPartidos` acepta `datos_de_personas`
  (nacimiento, fallecimiento y sus lugares, cada campo citado a su fuente; se deshace).
- **No trajo**: el público de los tres con Uruguay, el descanso, los DT (Uruguay: Ernesto Fígoli) y los
  partidos entre terceros (sólo en la tabla).

### 1919 (partidos, detalle y Copa América) · ✅ cargado (2026-12-29)

✔ Nico (2026-12-29): «seguí con 1919». Tres mapas, en orden: `partidos-1919.php` (los 13 oficiales de
Pelayes, n.º 66 a 78; no hay no oficiales), `detalle-1919.php` y `torneo-copa-america-1919.php`. Backups
`seleccion_20261229_224103_antes-de-cargar.sql.gz`, `…_224754_antes-de-completar` y
`…_225302_antes-del-torneo`. En mayo jugaron **dos equipos a la vez**: uno la Copa América en Río y otro
cuatro amistosos en Asunción.
- **Trajo**: los 13 con la formación de Argentina (12 con la del rival: la copia no trae la de Paraguay
  del 24/05), 58 goles (40 con minuto; dos en contra de Argentina el 24/08 y uno de Varela a favor el
  13/05), 9 árbitros (Todd ×2, inglés, con «Robert L. Todd» de alias; Leite de Castro; Aphesteguy;
  Minoli; Ricardo Palma; **Juan José Rithner**, el que jugó; Vallarino; y de la guía Guassone ×2,
  **Francisco Andreu** y **Plutarco Recalde**, paraguayos, y Minoli el 01/06), el público de los tres de
  la Copa (RSSSF; el 13/05 también la AUF) y, de la guía, el de Paraguay y el 01/06 (8.000, 5.000, 5.000,
  8.000 y 30.000), una cancha nueva (**Estadio de Puerto Sajonia**, Asunción), 4
  clubes (Columbian, Eureka, San Lorenzo, Sportivo Almagro), 23 jugadores y 4 árbitros nuevos, Paraguay
  como rival. Notas de Pelayes: el 15/05 terminó a los 52' por lluvia; el 07/09 se suspendió a los 86';
  el 07/12 se definió en tiempo suplementario. Copa América: campeón Brasil (ganó el desempate con
  Uruguay, que no está en la tabla), organizador Brasil, la tabla de 4 y los planteles de Argentina (21)
  y Brasil (21). Nueva competencia **Copa Roberto Cherry** (RSSSF «Cherry Cup»).
- **Orden en cancha**: la AUF (los seis con Uruguay), RSSSF (Copa América) y la guía (los cuatro de
  Paraguay y el de Brasil del 01/06: fotos de Nico, 2027-01-02, que traen también sus capitanes: José
  Alfredo López en Asunción, Carlos Isola el 01/06). Capitanes de los otros ocho, de la guía (✔ Nico,
  2027-01-02): Isola en los tres de la Copa, Harry Hayes el 18/07, Calomino el 24/08 y el 07/12, Olázar
  el 07/09 y Emilio Araya el 19/10. Las formaciones de Paraguay y Brasil (01/06) siguen
  como la copia (por apellido). **Minutos**: los que la guía no da no se cargan aunque los traiga la copia
  (11/05, 21/05 y Clarcke y Matozzi el 01/06; ✔ Nico, 2027-01-02), como el gol de Ohaco de 1917. La
  cancha de Asunción queda «Estadio de Puerto Sajonia» (la guía: «Liga Paraguaya en Puerto Sajonia»; ✔ Nico).
- **Decisiones de Nico**: el n.º 70 va el **21/05** (la guía y Albicelestes; RSSSF: 20/05, en la nota);
  «Copa Roberto Cherry», como la guía; los 29 que ya estaban son los mismos; **Marcos Croce** (1916) es el
  «Marcos Crocce» de la AUF y del plantel de 1917 (se recargó el torneo de 1917 enlazándolo); Rithner
  árbitro es el jugador; la cancha de Río («Estadio Laranjeiras», RSSSF «das Laranjeiras») es el **Campo
  de la Liga Metropolitana**, como en 1908; «Emilio Sande» del plantel es **Ernesto Sande**.
- **Nombres**: Uruguay del 19/10 con los de la AUF donde la copia los trae rotos («Atilio Minol» →
  Atilio Minoli, «Desioeno Seijas» → Desiderio Seijas), como Sadi Couture en 1918.
- **No trajo**: los minutos que la guía no da; la formación y el autor del gol de Paraguay del 24/05; el
  orden de Paraguay y de Brasil (01/06); el descanso; el DT de Brasil (Haroldo Domingues).
- «Juan Germán Cilley» del plantel de la Copa **no es Luis Cilley** (✔ Nico, 2027-01-02): no jugó, va por nombre.

### 1918 (partidos y detalle) · ✅ cargado (2026-12-29)

✔ Nico (2026-12-29): «seguí con 1918». Dos mapas: `partidos-1918.php` (los 6 oficiales de Pelayes,
n.º 60 a 65, todos con Uruguay; las notas [8] y [3] de Pelayes, traducidas: el 18/07 se jugaron dos
alargues más y se suspendió a los 139' por falta de luz; el 15/08 se definió en tiempo suplementario) y
`detalle-1918.php`. Backups `seleccion_20261229_221936_antes-de-cargar.sql.gz` y
`seleccion_20261229_222859_antes-de-completar.sql.gz`. Las fechas y los resultados coinciden con
Albicelestes.
- **Trajo**: los 6 con las dos formaciones (132 renglones, **en orden en cancha**: la AUF, y el 25/08
  la guía, foto de Nico, porque la AUF repite ahí la formación argentina del 15/08), 13 goles con
  minuto, los 6 árbitros (Saralegui, Ángel Minoli, **Calixto Gardi** ×2, **Emilio Scoteguazza** y
  Guassone), los 6 capitanes (de la guía: Olázar el 18/07, Ohaco el 28/07, Matozzi los otros cuatro) y
  el público del 25/08 (12.000, la guía). 12 personas nuevas (10 jugadores y 2 árbitros) y 3 clubes
  (Defensores de Belgrano, Sportivo Barracas, Atlanta). 6 copias nuevas de la AUF en `snapshots/auf/`
  (mismo sha256 que el índice del agente).
- **Decisiones de Nico**: los que ya estaban con el mismo nombre son los mismos; «Arcadio López» de la
  AUF es **José Alfredo López**; el árbitro es **Calixto Gardi** («C.Garde» de RSSSF, alias); el gol de
  los 5' del 18/07 es de **Laiolo** (la guía; RSSSF se lo da a Rofrano); **Sadi Couture**, como la AUF
  (Albicelestes: «Sad»).
- **No trajo**: el público de los otros cinco (ni la AUF ni RSSSF lo dan), el descanso y los DT.
- **Copa América 1917**: Eduardo Blanco, Edwin Clarcke y Jaime Chavín, convocados que no jugaron la
  Copa, debutan en 1918: el plantel ahora los enlaza a su ficha (queda sin ficha sólo Marcos Crocce), y
  por eso `torneo-copa-america-1917` se carga **después** de `detalle-1918`.

### Orden en cancha de las formaciones de 1914-1917 · ✅ recargado (2026-12-29)

Nico vio que las formaciones de 1917 estaban en orden alfabético: desde el 20/09/1914 las fichas de
Albicelestes listan a los jugadores **por apellido**, no por posición, y se copiaron así (también en el
detalle de 1911-1916). ⚠️ **Al armar un detalle desde Albicelestes, el orden NO se toma de la copia**:
se toma de una fuente con el orden en cancha (la guía, la AUF, RSSSF, Partidos de la Roja). ✔ Nico: «con
el orden de AUF/RSSSF». Se reordenaron 20 partidos en `detalle-1911-1916.php` y `detalle-1917.php` (los
mismos 11, sólo el orden; cada lista lo comprobó y cada partido anota de dónde sale su orden): la AUF
(1915, los de Uruguay de 1916 y cuatro de 1917), RSSSF (Copa Roca 1914, Copa América 1916 y 1917),
Partidos de la Roja (los de Chile de 1916; RSSSF pone a Rithner de arquero el 06/07/1916, la guía y Partidos
de la Roja a Wilson) y la guía (20/09/1914, foto de Nico). Capitanes de la guía: Aquiles Molfino
(20/09/1914) y Francisco Olazar (los seis oficiales de 1917 que están en la guía). Se recargó la cadena desde el detalle de 1911-1916.
- **Quedan por apellido** (esperan foto de la guía): Argentina del 01/10/1916 en Avellaneda (la AUF trae a
  Ernesto Sande donde la guía, según Albicelestes, trae a Cándido García) y Brasil del 20/09/1914 (ninguna
  fuente copiada da su orden).

### 1917 (partidos, detalle y Copa América) · ✅ cargado (2026-12-29)

✔ Nico (2026-12-29): «vamos con 1917». Tres mapas, en orden: `partidos-1917.php` (los 7 oficiales de
la lista de Pelayes, n.º 53 a 59; no hay no oficiales entre 1915 y 1920), `detalle-1917.php` y
`torneo-copa-america-1917.php`. Backups `seleccion_20261229_211648_antes-de-cargar.sql.gz` y
`seleccion_20261229_213233_antes-de-completar.sql.gz` (la primera carga del detalle, `…_213233`, se
deshizo para que los nombres largos quedaran como alias). Las fechas y los resultados coinciden con
Albicelestes.
- **Trajo**: los 7 con las dos formaciones (154 renglones), 14 goles (12 con minuto; un penal de Lagreca
  y un gol en contra de Luis Alberto García), los 7 árbitros (Saralegui ×2, Germán Guassone ×2, Vallarino,
  Carlos Fanta y Juan Livingstone, todos con país) y el público de los tres de la Copa (RSSSF; el 14/10,
  también la AUF). Cancha nueva: **Parque Pereira** (Montevideo). 10 personas nuevas. Copa América:
  campeón y organizador Uruguay, la tabla de 4 y los planteles de Argentina (21) y Uruguay (28).
- **Mismo método que 1911-1916**: Albicelestes como copia de trabajo (no se cita), la guía y el libro de
  Mantz citados; árbitros de RSSSF (Copa Newton, Honor Uruguayo, `17safull`) y de la AUF (4 copias nuevas
  en `snapshots/auf/`, mismo sha256 que el índice del agente).
- **Decisiones de Nico**: los 16 que ya estaban con el mismo nombre son los mismos; los minutos de los
  goles de Brasil del 03/10 (Neco 8', Lagreca 39' de penal), de RSSSF; la atajada de Isola del 02/09 está
  en la guía (nota); el **21/10/1917 con Chile no está en la guía** y va entero desde Partidos de la Roja
  (✔ Nico: «subí lo que diga esa página»), como el 27/05/1910: formaciones, goles sin minuto, cancha
  (Racing), árbitro Guassone y el penal que erró Olazar (nota). Sigue oficial por Pelayes.
- **Nombres**: los largos de Partidos de la Roja (Bleo Pedro Fournol, Juan Nelusco Perinetti, Alberto
  Bernardino Ohaco, Francisco Carlos Olazar, Ernesto Mattozzi) quedan como alias de los que ya estaban;
  «Juan Alejandro Elordi» va como **Alejandro Elordi** (la AUF y Albicelestes) y «Nicolas Rofrano» como
  **Nicolás Rofrano** (la AUF). **Juan Madero**, como RSSSF, la AUF y Partidos de la Roja (Albicelestes
  escribe «Miguel»).
- **No trajo**: el minuto del gol de Ohaco y el de Bartolo Muñoz del 21/10 (Albicelestes pone 49' a
  Ohaco, pero no se cita), el descanso, capitanes, el DT de Uruguay (Ramón Platero) y de Brasil (Sylvio
  Lagreca) y los partidos entre terceros (sólo en la tabla).
- **Sorprendió**: RSSSF da a Calomino como «Bleo Pedro Fournol»; cuatro convocados de la Copa nunca
  jugaron (Eduardo Blanco, Edwin Clarcke, Marcos Crocce, Jaime Chavín).
- **Importador**: `CargaDeTorneo` acepta en el plantel de Argentina un convocado sin ficha (`null`): va por
  nombre, con su club enlazado.

### Árbitros que faltaban y el 27/05/1910 · ✅ recargado (2026-12-29)

✔ Nico (2026-12-29), con la guía de El Gráfico. Se tocaron `detalle-1905-1910.php` y
`detalle-1911-1916.php` y se recargaron los seis tramos desde el detalle de 1905-1910 (registros arriba).
- **Árbitros** (32 de los 33 oficiales de 1911-1916; los 21 de 1905-1910): 25/08/1912 **Álvaro
  Saralegui** (RSSSF y la guía; la AUF da a León Peyrou); 15/08/1913 **José Susán** (AUF, argentino), en
  una ficha **aparte** del jugador (`jose-susan-arbitro`) hasta que Nico diga si es el mismo; 05/10/1913
  **Hugo Gondra** (AUF; RSSSF escribe «H.Gronda»: es el mismo del 26/10/1913); 20/09/1914 **León Peyrou**,
  uruguayo (la guía); 18/07 y 12/09/1915 **Charles Williams**, argentino (la guía y la AUF), con
  «Carlos Williams» (AUF, 12/09) como alias: ninguna fuente dice que «Charles» sea apodo, así que no se
  carga como tal. Copias nuevas de la AUF en `snapshots/auf/` (4, mismo sha256 que el índice del agente).
- **27/05/1910 con Chile**, todo de Partidos de la Roja (la guía no lo tiene; ✔ Nico: «priorizamos la
  guía y después esta fuente»): las dos formaciones, 4 goles con minuto, la cancha (Belgrano Athletic) y
  el árbitro **Armando Bergalli**, chileno. Los nombres largos (John Henry Hayes, Alejandro Aníbal Arturo
  Chiappe, Maximiliano Antonio Susán…) van a las fichas que ya estaban y quedan como alias (✔ Nico);
  Gallino y Vernet Amadeo con Gimnasia y Esgrima de Buenos Aires, como la guía en 1910 (la fuente dice La
  Plata: nota pública); el penal errado de Ginocchio (30'), en la nota. Arturo Chiappe y Enrique Rojo
  pasan a existir desde este partido.
- **No trajo**: el árbitro del 31/08/1913 (RSSSF «C.Aerst», AUF «D. A. Duchini»: sin decidir); el capitán
  del 27/05/1910 (Maximiliano Susán según la lista de Nico, pero la guía no tiene el partido y no hay
  campo para citar al capitán); el descanso 2-1.
- **Importador**: `CompletaPartidos` acepta en el árbitro `slug` (ficha aparte de un homónimo) y
  `como_la_fuente` (alias), y **frena la carga** si un árbitro se llama como alguien que jugó para
  Argentina y el mapa no lo decidió. El nombre de la fuente queda como alias también en fichas que ya
  estaban.

### No oficiales 1911-1916 (detalle) · ✅ cargado (2026-12-29)

Sigue del «Sigue» (no oficiales 1912-1914 desde Ciullini), con las decisiones de Nico del mismo día.
Mapa `database/data/detalle-no-oficiales-1911-1916.php`, armado a mano desde la ficha de Ciullini
(`rsssf/arg-unoff-intres-det.html`, la misma copia y fuente de 1905-1910). Backup
`seleccion_20261229_190447_antes-de-completar.sql.gz`, registro
`detalle-no-oficiales-1911-1916-20261229_190448.json` (la primera carga, `…_190046`, se deshizo para
sumar la ciudad).
- **Trajo**: 13 de los 16 no oficiales de 1912-1914. 12 con las dos formaciones (264 renglones, todos
  con club), 58 goles (29 con minuto, 2 penales: Juan Domingo Brown y Décio) y árbitro en 12
  (Héctor Alfano ×4, Mariano Reyna ×4, V. Etchegaray, A. Hutchinson, O. Bicudo y D. Wanken); el de la
  Liga de Antofagasta, sólo goles por nombre y árbitro. Personas nuevas: William Millward y 4 árbitros;
  canchas nuevas: **Campo da Rua Guanabara** (Río) y **Ferro Carril Oeste** (Buenos Aires).
- **Decisiones de Nico** (2026-12-29): «Cecil Russ» (×5; una vez «Cirilo») es **Cirilo Russ**; Mario
  Negri, «A.Ameal Pereyra» y John Luis Povey son **Mario Luis Negri**, **Antonio Ameal** y **Luis
  Povey**; los que se llaman igual son los mismos (Eliseo Brown, con Quilmes en 1914, es el de Alumni);
  Rua Guanabara es **otra cancha**, no la de Laranjeiras; la **Liga de Valparaíso** queda el **18/09/1913**
  de Pelayes (Ciullini: 21/09, en la nota pública); el 10/08/1913 y el 30/08/1914 van en **Avellaneda**
  como dice Ciullini (Pelayes: Buenos Aires, en la nota); el **Argentina 1-1 Uruguay del 01/03/1914**
  que trae Ciullini y Pelayes no lista **queda afuera**.
- **No trajo**: el 30/06/1912 (combinado Peñarol/Nacional) y el 19/09/1913 (Liga de Santiago), de los
  que la fuente no da nada; de Valparaíso, sólo la nota; el DT de Torino («Coach: V.Pozzo»: no hay dónde
  guardarlo); capitanes y público.
- **Sorprendió**: dos goles a los 20' el 16/09/1912 (Hayes y Susán); Ciullini escribe «Rolando» y
  «Roland» Lennie en la misma gira; en el 6-3 del 08/09/1912 falta el rótulo «ARGENTINA:».
- **Importador**: `CompletaPartidos` acepta `ciudad` (la del detalle, cuando Nico la elige; se
  deshace) y saltea un partido del que el mapa sólo trae una nota si la nota ya está (así correrlo dos
  veces no la repite).

### Árbitros y público de los oficiales 1911-1916 · ✅ cargado (2026-12-10)

✔ Nico (2026-12-10): «fijate que cargué árbitros nuevos». Su agente armó tablas de árbitros de 1902 a
2026 en `D:\Nicolas\albiceleste\arbitros-*.md`, con las copias en `_fuentes-arbitros` y sus sha256 en
`indice-auf.txt`, `indice-rsssf.txt` e `indice-albicelestes.txt`. Claude cotejó cada renglón en las
copias, las pasó a `snapshots/` (`auf/` ×22, `rsssf/honoruru.html`, `rsssf/rocadet.html`,
`partidosdelaroja/` ×2) y sumó en `detalle-1911-1916.php` el árbitro de **26 de los 33** oficiales y el
público de 10 (AUF y RSSSF 1916), cada uno citado a su fuente. Se recargaron `detalle-1911-1916` y el
torneo de 1916 (backup `seleccion_20261210_011112_manual.sql.gz`; registros
`detalle-1911-1916-20261210_011119.json` y `torneo-copa-america-1916-20261210_011120.json`).
- **Criterio**: el nombre completo, el de la fuente más completa (la AUF escribe «Álvaro Saralegui»
  donde RSSSF pone «A.Saralegui»); el país, sólo si las fuentes coinciden (Gondra, Landoni, Boghert y
  McCarthy van sin país). «J.Dall'Orto» de RSSSF es el mismo de 1909 (mismo renglón); la AUF lo escribe
  «Juan Dall Orto».
- **No trajo**: 7 oficiales sin árbitro: 5 con fuentes que no coinciden y 2 sin dato (dudas).

### Copa América 1916 (torneo) · ✅ cargado (2026-12-10)

Mapa `database/data/torneo-copa-america-1916.php`, desde «South American Championship 1916» de
Martín Tabeira (RSSSF, copia `rsssf/16safull.html`). Nuevo importador `App\Support\CargaDeTorneo`
(clave `torneo` en `seleccion:cargar`: en seco, `--confirmar` con backup, `--deshacer`). Backup
`seleccion_20261210_010437_antes-del-torneo.sql.gz`, registro
`torneo-copa-america-1916-20261210_010438.json` (va después de `detalle-1911-1916`).
- **Trajo**: campeón Uruguay, organizador Argentina, la tabla de 4 (2 puntos por partido ganado,
  comprobado en la carga) y los planteles de Argentina (23, enlazados a sus fichas) y del campeón
  (Uruguay, 19, por nombre y con el club como texto). Cita la fuente en la edición (`champion`,
  `hosts`, `standings`, `squads`) y en cada renglón de plantel.
- **Decisiones de Nico**: se guardan el plantel de Argentina y el del campeón de cada torneo de más de
  un partido; Heissinger, Marcovecchio, Ohaco, Olazar y Perinetti como los escribe RSSSF son los que ya
  estaban (2026-12-10).
- **No trajo**: el DT de Uruguay (Alfredo Foglino según la fuente: no hay dónde guardarlo todavía); los
  partidos entre terceros (sólo están en la tabla). Todavía no hay página que lo muestre (1.4, Nico
  elige el diseño en el artifact).

### 1911-1916 (detalle de los oficiales) · ✅ cargado (2026-12-09)

Mapa `database/data/detalle-1911-1916.php`, generado desde las 33 fichas de Albicelestes de 1911-1916
(copiadas de `D:\Nicolas\albiceleste` a `snapshots/albicelestes/1911…1916/`). Mismo método que
1905-1910: cita la guía (formación de Argentina con club, cancha, goles) y el libro de Mantz (la del
rival). Backup `seleccion_20261209_234113_antes-de-completar.sql.gz`, registro
`detalle-1911-1916-20261209_234116.json` (va después de `partidos-1911-1916` en el orden de carga).
- **Trajo**: 33 partidos con las dos formaciones (726 renglones), 96 goles, cancha y local por ciudad;
  78 personas y 15 clubes nuevos, 1 cancha (Racing Club). Base: 89 partidos (66 con formación), 172
  personas.
- **Decisiones de Nico**: los 18 que ya estaban con el mismo nombre son los mismos; los que sólo
  comparten apellido (Manuel Malbrán, Alfredo Lorenzo Dickinson, Carlos González, Pedro Rithner, Ennis
  Hayes, Emilio Fernández) son personas nuevas (✔ Nico: «son todas distintas personas»); «Parque Belvedere» es Belvedere; **Tiro Federal (R)** y
  **Gimnasia y Esgrima (R)**; «Estudiantes LP» aparte de «Estudiantes» (BA). Notas de la guía: el
  alargue del 15/06/1913 duró 7 minutos (falta de luz); el 01/10/1916 Emilio Fernández (Avellaneda) y
  Carlos Isola (Montevideo, 75') atajaron un penal.
- **No trajo**: árbitros, capitanes y público (van aparte); el gol de Brasil del 27/09/1914, sin minuto.

### Nombres de las copas · ✅ recargado (2026-12-09)

✔ Nico, cotejando con la guía: **toda** «Copa Honor Argentino» es el **Gran Premio de Honor
Argentino**, sin importar el año (1908-1914), y la «Copa Honor Uruguayo» es el **Gran Premio de Honor
Uruguayo** (1911-1916); «Copa Roque Sáenz Peña» → **Copa Presidente Roque Sáenz Peña**; «Trofeo
Circular» (RSSSF: «Press Circle Cup») → **Trofeo Círculo de la Prensa**. Copa Montevideo, Copa Julio
Roca y Copa América quedan con el nombre de Albicelestes. Se cambió en `CargaDeMapa::COMPETENCIAS` y
se recargaron partidos 1905-1910, sus dos detalles y partidos 1911-1916. Los dos con Brasil de 1914
(de la selección disidente) están en la guía: son oficiales (✔ Nico).

### Árbitros de los oficiales 1905-1910 · ✅ cargado (2026-12-09)

Los buscó un agente aparte (prompt de Claude; tabla en `D:\Nicolas\albiceleste\arbitros-1902-1910.md`,
copias en `_fuentes-arbitros`). Claude cotejó cada renglón en las copias y las pasó a `snapshots/`
(`rsssf/newton-det.html`, `rsssf/honorarg.html`, `auf/` ×6, `wikipedia/es-copa-centenario…` y
`partidosdelaroja/` ×3, éstas bajadas con curl, mismo sha256). 10 fuentes nuevas en
`detalle-1905-1910.php`, cada una citada sólo para `referee`.
- **Trajo**: árbitro en 17 oficiales; con 1902, 1903 y Río, 20 de 21. Guillermo A. Jordan (3),
  Guillermo McFarlane, Guillermo E. Leslie, Cecil B. Poole, León Peyrou (3), Mariano Reyna (2 más),
  J. Dall'Orto, Apeles Bordabehere, Armando Bergalli, John Hamilton Smith y Héctor Alfano (2).
- **Decisiones de Nico**: nombres completos de las iniciales de RSSSF (G.Jordan, C.Poole, M.Reyna,
  A.Bordabehere, H.Alfano); Bergalli es chileno; el «Guillermo Jordán» de Ciullini (no oficiales de
  1905 y 1906) es Guillermo A. Jordan.
- **No trajo**: el del 27/05/1910 (sólo lo da Partidos de la Roja, que trae también formaciones y
  goles de ese partido: queda para decidir). AUF no tiene aviso de licencia (fuentes.md).
- **Sorprendió**: Partidos de la Roja escribe «León Peyrou Imbert» y nombres argentinos completos con
  otros clubes; RSSSF `tables/10sa.html` pone nombres después del público sin decir que son árbitros
  (no se usó).

### No oficiales 1905-1910 (detalle) + nombres en castellano y banderas · ✅ cargado (2026-12-09)

✔ Nico (2026-12-09): «arrancá». Mapa `database/data/detalle-no-oficiales-1905-1910.php`, armado a
mano desde la ficha de Ciullini (`rsssf/arg-unoff-intres-det.html`, única fuente y copia). Se
recargaron los cuatro tramos anteriores (por las traducciones) y se sumó éste.
- **Trajo**: 15 de los 16 no oficiales de 1905-1910: 11 con las dos formaciones, 1 con la de Argentina
  sola (18/09/1910), 3 sin formación; 62 goles (14 con minuto) y 4 sin autor; 10 con árbitro
  (Guillermo Jordán, Mariano Reyna, H. Friese, H. Torre, Héctor Alfano); 20 personas nuevas, 3 clubes
  (Argentino de Quilmes, Racing Club, Banfield), 4 canchas (Campo do Velódromo, C.A.Independiente,
  Belgrano Athletic, Gimnasia y Esgrima de Rosario).
- **No trajo**: el 25/09/1910 (la fuente no da nada); capitanes, público y casi todos los minutos.
- **Decisiones de Nico**: los nombres iguales o parecidos a los que ya estaban son las mismas personas
  (William Campbell → Guillermo Campbell, Juan Dodds Brown → Juan Domingo Brown, Amadeo Vernet → Luis
  Vernet Amadeo, Carlos Wilson → Carlos Tomás Wilson, etc.), salvo **Frederick Dickinson**, que es otra
  persona; **Mariano Reyna** jugó en 1906 y arbitró la gira de 1908; «Campo das Laranjeiras» es el
  **Campo de la Liga Metropolitana**; en Rosario (20/11/1910) es local el combinado.
- **Sorprendió**: en el 2-2 del 02/07/1908 la fuente repite a Eliseo Brown (van 10, con nota pública);
  en el 5-1 a Británicos de Chile pone a «Goodfellow» entre los goleadores de Argentina; el 1-2 con
  Montevideo Wanderers lo jugó un equipo casi sin jugadores de la mayor, con clubes «[?]».
- **Nombres en castellano** (✔ Nico, 2026-12-09: «están en inglés, traducilos»): los combinados de
  RSSSF van traducidos (Extranjeros de São Paulo, Combinado del Estado de São Paulo, Ingleses de Río de
  Janeiro, Liga de Río de Janeiro, Combinado São Paulo/Santos, Combinado de Sudáfrica, Combinado de
  Británicos Residentes, Británicos de Chile, Liga de Valparaíso, Combinado de Rosario), con el nombre
  de RSSSF como alias; los slugs de esos partidos cambiaron (`1910-09-18-liga-de-valparaiso`). Los
  clubes (Albion, Southampton, Nottingham Forest, Tottenham Hotspur, Montevideo Wanderers) no se tocan.
- **Banderas** (✔ Nico: «poné las banderas de los países»): Uruguay, Chile y Brasil tienen país; los
  combinados llevan el de donde son (los de São Paulo, Río y Santos: Brasil; los de Chile y Valparaíso:
  Chile; Rosario: Argentina). `<x-escudo>` muestra bandera en selecciones **y combinados**. Sin
  bandera (✔ Nico, 2026-12-09): Combinado de Sudáfrica («nada») y Combinado de Británicos Residentes
  («sin bandera, listo el nombre»). Los clubes siguen sin nada: Nico va a buscar los escudos (dudas §6).
- **Importador**: `CargaDeMapa` acepta en el rival `pais` y `como_la_fuente` (alias). `CompletaPartidos`
  acepta club `null` (la fuente pone «[?]»), goles con `sin_ficha` (partidos sin formación: quedan por
  nombre) y `nota_de_alias`; un partido con goles ya cargados también se saltea.
- **Capitanes de los oficiales 1905-1910** (✔ Nico, 2026-12-09, por número de oficial de la lista
  de 21): 3 Moore; 4 Dickinson; 5, 8, 9, 12, 13, 14, 16, 17, 18 Jorge Gibson Brown; 6, 7, 10, 11
  Alfredo Brown; 15 Maximiliano Susán; 19 Patricio Browne; 20 y 21 Juan José Rithner. Todos están en
  la formación de su partido. **Cargados** en `detalle-1905-1910.php` (✔ Nico: «la misma guía del
  Gráfico»; quedan cubiertos por la cita de la guía a la formación de Argentina, como Moore en
  1902-1903): 18. El 15 es el 27/05/1910, que no tiene formación ni está en la guía: queda afuera.

### Recarga completa de 1901-1910 (2026-12-09) · registros vigentes

✔ Nico (2026-12-09): «es Edgar Bluff». Los 4 goles del Southampton 1904 pasan de «T.Bluff» a
**«E.Bluff»** (el de la formación) en `partidos-1901-1904.php`, con la grafía de la fuente en la nota
pública. Para que llegue a la base se deshicieron y volvieron a cargar los cuatro tramos, en orden
inverso y después en orden. Backup `storage/app/backups/seleccion_20261209_190858_manual.sql.gz`.
Quedó igual que antes (40 partidos, 8 fuentes, 6 copias, 66 personas). Registros: ver «Registros
vigentes» arriba.
- **Confirmado** (✔ Nico, 2026-12-09): el 27/05/1910 con Chile sigue oficial.
- **Árbitros y capitanes** de los oficiales: las fichas de Albicelestes de 1905-1910 no los traen. Hay
  árbitro en 1902, 1903 y Río 1908, y capitán en 1902 y 1903 (dudas).

### 1905-1910 · correcciones del cotejo de Nico · ✅ recargado (2026-12-08)

✔ Nico (2026-12-08), mirando la app contra la guía. Se deshicieron y se volvieron a cargar los tres
tramos (detalle 1902-1903, partidos 1905-1910 y detalle 1905-1910). Backup previo
`storage/app/backups/seleccion_20261208_230546_manual.sql.gz`; registros nuevos
`detalle-1902-1903-20261208_230559.json`, `partidos-1905-1910-20261208_230600.json` y
`detalle-1905-1910-20261208_230612.json` (en `storage/app/imports/`).
- **Fuentes**: el libro de formaciones es de **Gabriel Mantz** (editorial y año, pendientes). Nueva
  fuente RSSSF «Copa Lipton» (Gorgazzi y Pierrend, copia `rsssf/lipton.html`), citada sólo para la
  nota de 1905.
- **Competencias**: 1908 y 1909 «Argentine Honour Cup» pasan a **Gran Premio de Honor Argentino**
  (el 2026-12-09 se extendió a todos los años, 1910 incluido). 1910 con Chile, según la guía: el 27/05
  amistoso y el 05/06 Copa Centenario (RSSSF los da al revés).
- **Fechas**: el de Montevideo de la Copa Newton 1909 pasa al **09/09/1909** (la guía; RSSSF y la copia
  dicen 19/09): slug `1909-09-09-uruguay`, con nota pública.
- **27/05/1910 con Chile**: no figura en la guía → queda sin detalle (pendiente); sigue oficial por Pelayes.
- **Partido 8 de la guía**: el de Río del 09/07/1908 (✔ Nico, 2026-12-09: «es el partido 8, es
  oficial y contra Brasil»). Pasó a **oficial**, rival **Brasil** (selección; slug
  `1908-07-09-brasil`) y cancha **Campo de la Liga Metropolitana**. RSSSF lo da como no oficial contra
  «Guanabara State Team» (queda en la nota pública y en `official_basis`): es la primera excepción al
  criterio de Pelayes. Detalle citado a la guía: formación de Argentina y los 3 goles argentinos; los 2
  de Brasil sin autor (`goles_sin_autor`). Después (✔ Nico, 2026-12-09: «Raphael Sampaio ?,
  E.Etchegaray 34p», de Ciullini) se sumaron de la ficha de Ciullini (`rsssf-arg-unoff-intres-det`,
  la misma copia de 1901-1904) los 2 goles de Brasil (Sampaio sin minuto, Etchegaray de penal a los
  34'), su formación y el árbitro **Mariano Reyna** (Arg). Ciullini da otros goles de Argentina (V.
  Etchegaray en contra 7', F. Dickinson 17', L. Burgos 55'), otra cancha («Campo das Laranjeiras») y
  «Frederick» Dickinson: quedan los de la guía, con la diferencia en la nota pública. Backup
  `seleccion_20261209_190403_manual.sql.gz`. Registros vigentes: `partidos-1905-1910-20261209_105516.json`
  y `detalle-1905-1910-20261209_190407.json`.
- **Confirmado sin cambios** (✔ Nico, 2026-12-09): canchas de 1902 (Paso del Molino) y 1903 (Hípica);
  el Gran Premio de Honor Argentino es el único nombre de copa que cambia; la guía no dice nada del
  desempate de la Copa Honor Argentino 1910. Southampton 1904: Nico ve «T. Bluff» (fuente por
  confirmar); sigue con las dos grafías de Ciullini. → Resuelto en la recarga del 2026-12-09: es E.Bluff.
- **Clubes y nombres**: el Estudiantes de Susán y Tristán González es **Estudiantes (BA)** (no LP).
  «JB Sheridan» → **J.B. Sheridan**; «Harry Hayes» → **Juan Enrique Hayes**, apodo «Harry» (el de la
  copia queda como alias).
- **Local**: por la ciudad (✔ Nico: «si jugamos en Buenos Aires… es local Argentina»).
- **Notas**: Copa Lipton 1905, la guía dice que la copa quedó para Uruguay y RSSSF que fue compartida
  (no se carga campeón); 1907, Buruca Laforia salió reemplazado por Alfredo Brown (sin minuto).
- **Importador**: `CompletaPartidos` acepta `nombres` (nombre corregido con apodo; el de la copia queda
  como alias), `nota` por partido (se suma a la que ya tenga y se deshace) y `goles_sin_autor`.
  `CargaDeMapa::COMPETENCIAS` suma «Gran Premio de Honor Argentino».

### 1905-1910 (detalle de los oficiales) · ✅ cargado en la base (2026-12-08)

✔ Nico (2026-12-08): las síntesis de `D:\Nicolas\albiceleste`. Mapa: `database/data/detalle-1905-1910.php`
(generado desde las 18 fichas de Albicelestes, copias en `snapshots/albicelestes/`). Backup
`storage/app/backups/seleccion_20261208_222747_antes-de-completar.sql.gz`, registro
`storage/app/imports/detalle-1905-1910-20261208_222749.json`. Se citan la guía de El Gráfico (formación
de Argentina con club, cancha, goles) y el libro de formaciones (la del rival), «Cotejado por Nico en
el PDF.»; Albicelestes no se cita.
- **Trajo**: los 18 oficiales con las dos formaciones (396 renglones), 62 goles con minuto (penales
  convertidos y un gol en contra de Alberto García en 1909) y la cancha. 44 personas, 7 clubes, 6
  canchas, 90 citas.
- **Decisiones de Nico**: los 8 que ya estaban (Buruca Laforia, Carlos Brown, Jorge Gibson Brown,
  Carlos Edgard Dickinson, Gottlob Weiss, Juan José Moore, Carlos Buchanan, Ernesto Brown) son los
  mismos; «Arthur Forrester» (1904) pasa a **Arturo Forrester** (Arthur queda como alias); la cancha de
  1904 pasa a **Campo de la Sociedad Sportiva**; clubes **Estudiantes (LP)** y **Newell's Old Boys**
  (con «Estudiantes» y «Newell's» como alias); los demás como los escribe la copia (Gimnasia y
  Esgrima BA, River Plate, Rosario Central, San Isidro, Porteño).
- **No trajo**: árbitro, público, local, capitanes y DT (las fichas de estos años no los dan); el
  cambio de arquero de 1907 (Alfredo Brown atajó el segundo tiempo, sin minuto).
- **Sorprendió**: Albicelestes pone el 27/05/1910 como amistoso y el 05/06 como Copa Centenario;
  RSSSF al revés (queda RSSSF hasta que Nico lo vea en la guía). El gol de Chile del 27/05 no tiene
  minuto. Según la copia, la Copa Lipton 1905 quedó para Uruguay pese al 0-0 (sin cargar).
- **Importador**: `CompletaPartidos` ahora reconoce clubes por sus alias, enlaza los penales
  convertidos y acepta `canchas` y `renombrar_canchas` (se deshacen).

### 1905-1910 · ✅ cargado en la base (2026-12-02), sólo el resultado

✔ Nico (2026-12-02): «las fichas de oficiales y no oficiales hasta 1910», antes de la Copa América
1916. Mapa: `database/data/partidos-1905-1910.php` (generado desde los renglones literales de las dos
listas de Pelayes). Backup `storage/app/backups/seleccion_20261202_014031_antes-de-cargar.sql.gz`,
registro `storage/app/imports/partidos-1905-1910-20261202_014032.json`.
- **Trajo**: 35 partidos. 18 oficiales (n.º 3 a 20: Copa Lipton, Copa Newton, Copa Honor Argentino,
  Copa Centenario Revolución de Mayo 1910 y amistosos con Chile) y 17 no oficiales (3 con clubes:
  Nottingham Forest, Tottenham Hotspur, Montevideo Wanderers; 12 con combinados, incluida la gira por
  Brasil de 1908 y la de Chile de 1910; 2 con combinados argentinos). 15 equipos y 19 ediciones. Las
  notas 1-3 de Pelayes van traducidas como nota pública (alargue de 1905, primera camiseta albiceleste
  en 1908, tiempo suplementario el 13/11/1910).
- **No trajo**: formaciones, goles, cancha, árbitro ni público (van en los mapas de detalle: oficiales
  desde Albicelestes citado a la guía y al libro; no oficiales desde Ciullini); el país de los rivales.
- **Decisiones**: los nombres de las copas en castellano son los de Albicelestes (el de RSSSF es la
  clave en `CargaDeMapa::COMPETENCIAS`); los rivales van como los escribe RSSSF («Valparaíso League»).
- **Sorprendió**: la copa de 1910 se llama «South America Cup» y «Centenary Cup» en la misma página;
  el 1-1 del 13/11/1910 «se definió en tiempo suplementario» y el 27/11 se jugó otro (2-6);
  Albicelestes tiene un «Brazil-Argentina» de 1908 como no oficial que RSSSF no lista con ese rival.

### 1902-1903 (detalle) · ✅ cargado en la base (2026-11-29), con las correcciones de Nico

✔ Nico: «cargalo y lo cotejo yo desde la app» (2026-11-29). La primera carga se deshizo y se volvió a
hacer con sus correcciones del cotejo. Mapa: `database/data/detalle-1902-1903.php`. Backup
`storage/app/backups/seleccion_20261130_110040_antes-de-completar.sql.gz`, registro
`storage/app/imports/detalle-1902-1903-20261130_110040.json` (`--deshacer=` ese nombre lo revierte).
Fuentes citadas: guía de El Gráfico de 1997 y libro de formaciones sudamericanas («Cotejado por Nico
en el PDF.»), más dos de Wikipedia que pasó Nico, con copia y sha256 en
`storage/app/private/snapshots/wikipedia/`: la ficha en inglés del partido de 1902 y la tabla del
artículo en español «Clásico del Río de la Plata». Transcripto desde las fichas de Albicelestes, que
no se citan.
- **Trajo**: formación de los dos lados (Argentina con club; Uruguay en filas sin ficha), goles con
  minuto (1902: 6, dos en contra; 1903: 5), cancha (Paso del Molino, Hípica), capitán de Argentina
  (Juan José Moore en los dos, ✔ Nico) y local (Wikipedia es). Árbitro Roberto W. Ruud, argentino, en los dos (el de 1903 lo
  vio Nico en la guía el 2026-11-30, igual que el público de 1903: 4500). En 1902 además público 8000, hora 14:35 y capitán de Uruguay Miguel Nebel (Wikipedia
  en). 4 fuentes, 10 personas, 2 clubes nuevos, 2 canchas, 44 renglones, 11 goles, 27 citas.
- **Decisiones de Nico aplicadas**: los 7 jugadores de 1904 son los mismos; Carlos Buchanan y Carlos
  Edgard Dickinson (antes Charles, quedan como alias); **Jorge Gibson Brown** conserva ese nombre
  («Jorge Brown» en la copia); clubes **Barracas Athletic** (Barracas Athletic Club; no es Sportivo
  Barracas ni Barracas Central), **Belgrano Athletic** y **Rosario Athletic**, con «Barracas»,
  «Belgrano», «Belgrano AC» y «Rosario AC» como alias. James Oswald Anderson lleva la nota «En la guía
  de El Gráfico (1997) figura como "Juan Osvaldo Anderson"». En las formaciones el club se muestra
  con el nombre del archivo; lo que escribe la fuente queda en el `title`.
- **No trajo**: la hora de 1903; DT; números de camiseta; autor, editorial y año del
  libro de formaciones.
- **Sorprendió**: Wikipedia (es) da para 1903 otros minutos (29', 58', 73'; 52', 84') y la cancha
  «Palermo»: no se la cita para eso. Para 1902 la cancha figura como «Albion FC Field» / «Field del
  Albion» en Paso del Molino (dudas). Su propio resumen pone el primer partido el 16/05/1901 y la
  mayor goleada el 19/07/1902: no es confiable sola.

### 1901-1904 · ✅ cargado en la base (2026-11-28)

✔ Nico: «los vamos a ir cargando año a año. Carga hasta el año 1904» (2026-11-14) y «dale, vamos con
eso» / «con los partidos» (2026-11-28). Mapa: `database/data/partidos-1901-1904.php`. Cargado el
2026-11-28 con backup `storage/app/backups/seleccion_20261128_152038_antes-de-cargar.sql.gz` y registro
`storage/app/imports/partidos-1901-1904-20261128_152038.json`. Creó: 5 partidos, 3 fuentes con su copia,
8 equipos (Argentina, Uruguay, Albion, Southampton y los clubes Rosario AC, Alumni, Quilmes y
Belgrano AC), 11 personas, 1 cancha (Sociedad Sportiva), la competencia «Amistosos» y sus ediciones
1901 a 1904. Cotejo contra el mapa: resultados, oficialidad, 22 renglones de formación y 8 goles en el
de Southampton, y los números de RSSSF (oficiales 1 y 2, otros clubes 1 a 3).
- **Trajo**: 5 partidos. Oficiales (lista numerada de Pelayes): 20/07/1902 Argentina 6-0 Uruguay en
  Montevideo (n.º 1) y 13/09/1903 Argentina 2-3 Uruguay en Buenos Aires (n.º 2). No oficiales («Other
  Matches» de Pelayes, con clubes): 16/05/1901 Argentina 3-2 Albion (Montevideo), «??-??-1902»
  Argentina 0-1 Albion (Montevideo) y 09/07/1904 Argentina 0-8 Southampton (Sociedad Sportiva, Buenos
  Aires), este último con formación de Argentina con clubes, formación de Southampton y goleadores
  sin minuto (detalle de Ciullini).
- **No trajo**: el DT de ninguno (la fuente pone «-»); formaciones, goleadores, cancha y árbitro de los
  dos oficiales; el detalle de los no oficiales de 1901 y 1902 (Ciullini empieza en 1904); el día y el
  mes del Albion de 1902; el árbitro del de Southampton («?»); el país de los clubes (no se deduce de la
  ciudad del partido) y los números de camiseta.
- **Decisiones de la carga**: el club de cada jugador se enlaza a un equipo con el nombre **tal cual lo
  escribe la fuente** («Alumni», «Rosario AC»); dentro de un mismo mapa, el mismo nombre escrito igual
  es la misma persona. Las notas públicas van en `nota` del mapa (la de Pelayes sobre el Albion de 1901,
  citada textual, y la de Bluff); `dudas` no llega al sitio.
- **Sorprendió**: RSSSF no dice quién fue local (dudas §13); el goleador «T.Bluff (4)» figura como
  «E.Bluff» en la formación; el rival de 1901 podría ser un combinado de Uruguay según «algunas
  fuentes» (nota de Pelayes).
- **Copias guardadas** (de la carpeta `cye futbol/Seleccion Argentina` de Nico): `arg-intres`,
  `arg-unoff-intres`, `arg-unoff-intres-det` y las Copas América 1916, 1917, 1919, 1921, 1922 y 1923
  (`16safull` … `23safull`), cada una con su `.md` de consulta.

## Estado actual

**Etapa 0 en curso** (2026-11-14). Nico: «desarrolla la pagina primero!! despues vamos subiendo
partidos» → el plan se reordenó: la **etapa 1 es el sitio con la base vacía** y la carga de la
Copa América 1916-1923 pasó a la etapa 2.

- ✅ **0.1** Laravel 13.42 vacío (`APP_LOCALE=es`, zona de Buenos Aires, `DB_CONNECTION=mariadb`).
  Se descartaron el `CLAUDE.md` y el `AGENTS.md` que trae Laravel 13 (piden instalar PHP 8.5 y
  Laravel Boost; acá va el PHP 8.4 de Hostinger). Repo creado por Nico el 2026-11-28:
  `github.com/nicolasgonzalez98/estadisticas-afa` (con el nombre viejo de la carpeta).
- ✅ **0.2** `docker-compose.yml` con `mariadb:11.8` (11.8.9) en `127.0.0.1:3308`, bases
  `seleccion` y `seleccion_test` en `utf8mb4_unicode_ci`. El proyecto de Compose se llama
  **`seleccion`** a propósito: así el volumen sobrevive al renombre de la carpeta.
- ✅ **0.4** Design System copiado de Archivo Quemero (2026-11-14): `public/css/site.css` entero
  con prefijo **`sa-`** y la paleta «Azul noche» (hovers medidos: `#0e3560` en claro, 11,84:1;
  `#bbdcf7` en oscuro, 12,54:1), el layout con la banda, la raya celeste y el menú del mapa del
  sitio (`App\Support\NavPrincipal`: las entradas sin ruta salen **apagadas** y se encienden solas
  cuando exista la página), el pie con el aviso de sitio no oficial, la portada con su estado
  vacío, `/estilo` y `DesignSystemTest` (trinquete **sin deuda**: ninguna clase llega a una página
  sin pasar por `/estilo`). Sin logo (dudas §10 bis). Los bloques del CSS que sólo usaban páginas
  de Archivo Quemero siguen ahí: se sacan a medida que se armen las páginas.
- ✅ **0.3** Backup (2026-11-28): `php artisan seleccion:backup` deja un dump fechado en
  `storage/app/backups/` (no se versiona) y comprueba que terminó entero (`App\Support\Backup`,
  que los imports van a llamar solos). Además, en local, **`migrate` hace el backup solo** antes de
  correr migraciones pendientes (si falla, no migra); `migrate:fresh`, `db:wipe`, `refresh` y
  `reset` están **prohibidos** fuera de `seleccion_test` (`DB::prohibitDestructiveCommands`, en
  `AppServiceProvider`); y la suite **se niega a arrancar** si no apunta a `seleccion_test`
  (`tests/TestCase.php`).
- ✅ **1.1** Las tablas del modelo (2026-11-28), con `docs/modelo.md` revisado con Nico (dudas §7,
  §8 y §13): 4 migraciones (fuentes, identidad, competencias, partidos; 23 tablas) y sus modelos.
  Lo distinto de Archivo Quemero: `games` guarda **Argentina y rival** (`argentina_team_id`,
  `argentina_goals`…) con `home_team_id` nulo salvo que la fuente lo diga, y `city`/`country` del
  partido aunque no haya cancha; `country` admite códigos de 4 letras (países que ya no existen);
  la categoría es texto con `App\Enums\Category`; las tablas polimórficas guardan nombres cortos
  (`Relation::enforceMorphMap`). `App\Models\Game` no deja guardar un local que no sea uno de los
  dos, un partido sin `official_basis` ni un «resultado sin marcador» con marcador. `ModeloTest`
  arma un partido completo en `seleccion_test`. La base de desarrollo tiene las tablas, **vacías**.
- ✅ **1.3** Partidos (2026-11-28): `/partidos` (índice de años), `/partidos/{año}` (oficiales y no
  oficiales por separado, flechas que saltean los años vacíos) y `/partido/{slug}` (cuadro con
  marcador, goleadores y datos; formaciones con el club de la fuente; fuentes con el autor). El
  selector de categoría (`<x-selector-categoria>`) es compartido y sólo aparece con más de una.
  Argentina siempre a la izquierda; el balance cuenta sólo los oficiales. Componentes nuevos:
  `partido-fila`, `ficha-partido`, `formaciones`, `fuente`, `escudo` (bandera para selecciones,
  nada para clubes), `icono-evento`; todos en `/estilo` con ejemplos armados en memoria
  (`App\Support\EjemplosDeEstilo`, nunca en la base). `PartidosTest`. El criterio de «oficial»
  quedó decidido (✔ Nico: el de las listas de Pelayes, dudas §2).
- ✅ **Carga de 1901-1904** (2026-11-28): `seleccion:cargar` (adelanta el 2.1) y los 5 partidos en la
  base de desarrollo (ver «Cargas»). Ya se ven en `/partidos`.
- ✅ **Detalle de 1902-1903** (2026-11-29): modo «completar» del importador y formaciones, goles con
  minuto, cancha, capitanes y local de los dos oficiales en la base, con las correcciones del cotejo
  de Nico (ver «Cargas»).
- ✅ **1905-1910** (2026-12-02): 35 partidos con su resultado (ver «Cargas»).
- ✅ **Detalle de los oficiales de 1905-1910** (2026-12-08): formaciones, goles y cancha (ver «Cargas»).
- ✅ **Correcciones del cotejo de 1905-1910** (2026-12-08): Gran Premio de Honor Argentino, fechas,
  local, Estudiantes (BA), el partido de Río de 1908 y Gabriel Mantz (ver «Cargas»).
- ✅ **No oficiales 1905-1910** (2026-12-09): detalle de Ciullini, combinados en castellano y banderas
  de selecciones y combinados (ver «Cargas»).
- ✅ **Capitanes de los oficiales 1905-1910** (2026-12-09), de la guía (ver «Cargas»).
- ✅ **Árbitros de los oficiales 1905-1910** (2026-12-09): 20 de 21 con árbitro (ver «Cargas»).
- ✅ **1911-1916** (2026-12-09): 48 partidos con su resultado (ver «Cargas»). Sigue su detalle
  (oficiales desde Albicelestes citado a la guía y al libro; no oficiales desde Ciullini; árbitros).
- ✅ **Copa América 1916** (2026-12-10): tabla, campeón, organizador y planteles (ver «Cargas»).
- ✅ **1.5 Ficha de jugador** `/jugador/{slug}` (2026-12-28, la opción C del artifact que eligió Nico):
  cabecera azul noche de lado a lado con las cifras y «Representó a: {clubes}», ficha técnica al costado
  (nacimiento y foto dicen «Sin dato»/«Sin foto» hasta tener fuente) y, a la derecha, por competencia,
  por rival y sus partidos oficiales (los no oficiales se dicen aparte). Componentes nuevos en `/estilo`:
  `<x-cabecera-ficha>`, `<x-ficha-tecnica>`, `<x-resultado>` y el par `.sa-columnas`. `JugadorTest`.
  Los nombres de Argentina en las formaciones enlazan a su ficha (✔ Nico).
- ✅ **1.4 Edición de copa** `/copa/{competencia}/{año}` y **1.6 ficha de rival** `/rival/{slug}`
  (2026-12-28, diseños elegidos por Nico). Copa: campeón (tarjeta azul), organizador, balance y la
  tabla de la fuente al costado; partidos de Argentina, planteles en pestañas (`?plantel=`, sin JS) y
  goleadores de Argentina; «invicta» sólo si Argentina fue campeón; sin tabla de árbitros. Rival:
  cabecera con el historial, «mano a mano» (mayor victoria, peor derrota, en Argentina y afuera según
  el local), por competencia y todos los partidos, filtro `?donde=argentina|afuera`; los no oficiales
  aparte. Clases nuevas en `/estilo`: `.sa-campeon`, `.sa-pila`, `.sa-fila-propia`, `.sa-pestanas` con
  `aria-current`. `CopaYRivalTest`. La portada del artifact no le gustó; club y técnico, en el artifact.
- ✅ **Listados y enlaces** (2026-12-28, ✔ Nico: «seguí por esos enlaces»): `/jugadores` (orden por
  partidos, goles o apellido con `?orden=`), `/rivales` (oficiales y, aparte, los que sólo jugaron no
  oficiales), `/copas` y `/copa/{competencia}` (ediciones con campeón, G-E-P y organizador). Se
  encienden solos en el menú. Enlaces: rival y edición en la ficha del partido, competencia y rival en
  la del jugador, competencia en la del rival, tabla y migas en la de la copa. `App\Support\Balance`
  arma el G-E-P. `ListadosTest`.
- ✅ **Sin scroll horizontal** (✔ Nico, 2026-12-28): `html { overflow-x: clip }` y las tablas entran en
  el ancho (sin `min-width`); en pantalla angosta las columnas secundarias llevan `.sa-solo-ancho` y se
  esconden. Los enlaces sobre la cabecera azul van en el color del texto con raya celeste.
- ✅ **Tanda 1 del estilo: listados y filtros** (2026-12-28, ✔ Nico: «me gustó»). Filtros en
  vivo copiados de Archivo Quemero (`public/js/filtros-vivos.js`, en el layout: sólo actúa sobre
  `form.sa-form--filtros`). `/rivales` con `<x-historial-tabla>` (orden desde los encabezados:
  Rival, PJ, G, Dif. G-P; filtro de competencia, que esconde los no oficiales). `/jugadores` con las
  mismas clases, buscador (sin acentos, también por alias), competencia y de a 50. `/copas` en
  desplegables por grupo (Torneos, Copas bilaterales, Amistosos; `CopaController::GRUPOS`). La barra de
  filtros va adentro del recuadro. `ListadosTest`. Quedan con `.sa-pestanas` como filtro el `?donde=`
  del rival y el `?plantel=` de la copa: van en la tanda de las fichas.
- ✅ **Tanda 2a del estilo: la ficha del jugador** (2026-12-28, ✔ Nico: «me gustó»; pero no le gustan
  «Por competencia» y «Por rival», que se rehacen en la 2b), con las
  tres decisiones de Nico. `<x-cabecera-ficha>` sin la raya celeste de abajo ni lugar para foto (le
  pega también al rival, como decidió Nico); sin la fila «Total». `<x-ficha-tecnica>` con
  `juntar-faltantes` (sólo el jugador: el rival y la edición siguen con «Sin dato» por fila hasta su
  tanda); «Sin dato» en gris y cursiva, como en la ficha del partido; el fallecimiento cuenta como
  dato que falta sólo si jugó antes de 1930. Los partidos, en `<x-partidos-por-anio>` (copiado de
  Archivo Quemero, años cerrados) y `<x-partido-fila>` con `nota` («Rosario Central · 1 gol»). Siguen
  2b (rival) y 2c (copa).
- ✅ **Tanda 2b del estilo: la ficha del rival y el desglose** (2026-12-28, ✔ Nico: «bárbaro»). `<x-desglose>` nuevo (copiado del desglose de Archivo Quemero): un recuadro con una tabla
  por corte, columnas alineadas, fila entera como enlace y nombres en tinta. Reemplaza «Por
  competencia» y «Por rival» del jugador (a Nico no le gustaron) y «Por competencia» del rival (sólo
  con más de una competencia). En el rival: los filtros «Dónde» y «Competencia» son un formulario que
  filtra en vivo adentro del recuadro de los partidos, ofrecen sólo lo que tiene partidos y recortan
  sólo la lista; partidos y no oficiales por año (`<x-partidos-por-anio>`); «mano a mano» no dibuja lo
  que no corresponde (Chile no tiene «peor derrota»). Queda `.sa-pestanas` como filtro sólo en
  `?plantel=` de la copa (2c), y `<x-resultado>` sólo en la copa.
- ✅ **Ficha técnica en banda** (2026-12-29, ✔ Nico): `<x-ficha-tecnica>` es una banda a lo ancho con
  los datos en columnas (de a dos en el celular) y un slot `destacado`; jugador y rival dejan de usar
  `.sa-columnas`, que se borró.
- ✅ **Tanda 2c del estilo: la copa** (2026-12-29, ✔ Nico: «commiteá»). Edición: cabecera de las fichas
  con las cifras de Argentina (sólo oficiales) y la edición anterior y la siguiente; banda «La edición»
  con la tarjeta del campeón y lo que falta junto («Sin dato: campeón y organizador» en las copas de un
  partido; los amistosos, sin banda) → ✔ Nico: «borrá ese título» y «si no hay dato de campeón u
  organizador, no muestres nada»: la banda va sin título y sin «Sin dato», y sin datos no aparece;
  amistosos y `/copa/{competencia}`, «perfecto»; `<x-tabla-posiciones>` (copiada de Archivo Quemero: ★ del campeón,
  fila de Argentina, bandera); partidos con `<x-partido-fila :torneo="false">` y los no oficiales
  aparte; plantel con `.sa-toggle`; `<x-goleadores>` como ranking, con la nota si la lista no llega al
  total («de 3 falta el autor», en amarillo). Competencia: cabecera con cifras y las ediciones en
  `<x-desglose>` (columna Campeón sólo si alguna lo tiene). Se borraron `<x-resultado>`, `.sa-pila`,
  `.sa-fila-propia` y el `aria-current` de `.sa-pestanas` (ya nadie las usa).
- ✅ **Tanda 3 del estilo: goleadores, árbitros y estadios** (2026-12-29, ✔ Nico: «commiteá»). Se
  encienden solos en «Más». `/goleadores`: tabla de los oficiales (#, Jugador, PJ simple y Goles; ✔ Nico:
  «que sea una columna… PJ», no «en N partidos»; los empatados comparten puesto, también en la copa con
  `<x-goleadores>`), filtro de competencia y buscador en vivo, de a 50, y la nota de cobertura
  (`<x-cobertura-goles>`, la misma de la copa) (hoy: 98 de 104, 3 en contra y 3 sin autor, los del
  27/05/1910). `/arbitros`: registro como /rivales con país (con bandera, ✔ Nico), PJ, G-E-P y período; los que dirigieron sólo
  no oficiales, aparte. `/arbitro/{slug}`: cabecera, banda (nacionalidad, primer y último partido,
  «También jugó» con enlace a su ficha si jugó para Argentina, como Mariano Reyna) y «Partidos dirigidos»
  por año (✔ Nico: más neutral que «Sus partidos con Argentina»).
  `/estadios`: por país en desplegables **cerrados** con bandera y un buscador en vivo por nombre o
  ciudad que abre los países con resultados (✔ Nico); al pie, cuántos partidos no tienen
  cancha (23). `/estadio/{slug}`: como la del árbitro (club y capacidad, si se saben). La ficha del
  partido enlaza árbitro y cancha. `GoleadoresArbitrosEstadiosTest`.
- ✅ **Tanda 5 del estilo: /partidos, /partidos/{año} y la ficha del partido** (2026-12-29, ✔ Nico:
  «commiteá»; ✔ Nico: «seguí con lo que falte de diseño»). `/partidos`: el índice de años en un `<x-recuadro>` «Año por año» con su
  cifra («89 partidos en 16 años»), kicker «Selección mayor» como los otros listados y la nota de qué
  cuenta, corta y al pie, con el crédito a Pelayes. `/partidos/{año}`: la cabecera de las fichas como la
  edición de una copa (cifras de los oficiales del año y ← año anterior · año siguiente →; sin oficiales,
  sin cifras); los no oficiales dicen «No cuentan en las cifras.». `/partido/{slug}` (✔ Nico: «Marcador
  en la franja azul», entre tres opciones): `<x-ficha-partido>` es ahora la franja de las fichas con el
  año y la competencia arriba (centrados), el marcador (Argentina a la izquierda, banderas, resultado
  grande), los goleadores debajo de cada equipo sin cajas (los íconos en espejo, junto al marcador) y
  la fecha, la ciudad y «No oficial» si corresponde; debajo, la banda de datos (cancha, árbitro, local,
  hora, público: sólo los que hay, sin «Sin dato» ni «Tipo: Oficial») con la nota del partido al pie;
  las formaciones, en un recuadro. Se borraron `.sa-ficha*` y `.sa-ficha-intro*`. `<x-ficha-tecnica>`:
  sin datos, la banda es sólo el pie (le pega a todas las fichas sólo si no tienen datos). `PartidosTest`.
- ✅ **Tanda 4 del estilo: la portada** (2026-12-29, ✔ Nico: «commiteá»). ✔ Nico eligió «Secciones con
  su cifra» (de la del artifact, «ya ni me acuerdo» qué no le gustó). `/` lleva la cabecera de siempre
  (Selección mayor, el nombre y «Por ahora, los partidos de 1901 a 1916, cada uno con su fuente», con
  los años de la base) y `<x-secciones>`: una tarjeta por sección que tiene página, que entera es el
  enlace (Partidos ocupa dos columnas), con la cifra **contada igual que en su página**
  (`PortadaController`: 89 partidos, 11 competencias, 159 jugadores, 3 rivales, 39 goleadores, 25
  árbitros, 14 canchas). Las secciones sin página no aparecen; con la base vacía, el estado vacío. Sin
  tapa de diario, top 5 ni lema. Se sacaron del CSS la tapa (`.sa-portada`, menos el titular que
  muestra /estilo), `.sa-indice` y `.sa-fixtures--compacto`. `PortadaTest`.
- ✅ **Bandera en el título del rival** (2026-12-29, ✔ Nico: «la bandera o el escudo al final del
  nombre del rival», sólo en el título de la ficha): `<x-cabecera-ficha>` acepta `escudo` (un Team) y
  pega la bandera a la última palabra (`.sa-cabecera__marca`, no se separa al partirse el título en el
  celular). Clubes y equipos sin país, como siempre. La regla de quién lleva bandera pasó a
  `Team::bandera()`, que usa también `<x-escudo>` (sin cambio de comportamiento).
- ✅ **Clubes** (2026-12-29, ✔ Nico: «seguí con clubes» y «commiteá»). Se encienden solos en el menú.
  Sale de las formaciones de Argentina: el club de cada renglón es el que da la fuente
  (`source_club_team_id`); las convocatorias sin formación (`squad_entries`) no cuentan. `/clubes`:
  tabla con Club, Jugadores (distintos, en oficiales), Presencias, Goles (sin goles en contra) y
  Período; aparte, los que sólo aparecen en no oficiales (hoy: 29 clubes y 2, Rosario Athletic y
  Banfield). Cotejo: las presencias suman 583 (todos los renglones oficiales de Argentina tienen club)
  y los goles, 98 (los mismos de /goleadores). `/club/{slug}`: cabecera con las tres cifras, banda con
  primer y último partido (de cualquier jugador del club, no oficiales incluidos) y «También figura
  como» (los alias), y la tabla de jugadores (PJ, goles y período en oficiales) con los de sólo no
  oficiales aparte. La ficha del jugador enlaza los clubes de «Representó a:». Portada: tarjeta
  Clubes, y Partidos ocupa dos columnas sólo si así completa filas de 4 (con 8 tarjetas ya no).
  Sin escudos (dudas §6). `ClubesTest`.
- ✅ **Récords** `/records` (2026-12-29, ✔ Nico: «seguí con récords» y «commiteá»). Copiado de Archivo
  Quemero (`App\Support\RegistroDeRecords`): el índice de rankings al costado desde 900 px (en el
  celular, un selector que cambia en vivo) y la tabla del elegido, de a 25, con puesto compartido en los
  empates. Cuentan los oficiales. 12 rankings: Equipo (mayores goleadas, peores derrotas, partidos con
  más goles, invictos, victorias seguidas, sin ganar, derrotas seguidas) y Jugadores (trayectorias, gol
  en el debut, 3+ goles en un partido, goles más rápidos, más veces capitán). Cada racha tiene su página
  `/records/racha/{ranking}/{primer-partido}` con sus partidos («Invicto de 8 partidos»). Lo que falta
  va al pie, contado: partidos sin formación (53 de 54), goles sin autor (los 3 del 27/05/1910) y
  capitanes (20 de 54). Cotejo con Pelayes: las 4 derrotas seguidas de 1911-1912 coinciden; invicto y
  victorias seguidas dan uno más porque cuentan Río 1908 (oficial por decisión de Nico). Afuera, por
  falta de datos: tarjetas, cambios, edades, jugadores por DT; «más partidos» y «más goles» ya son
  /jugadores y /goleadores. Sin tarjeta en la portada. Clase nueva `.sa-records__tabla` (la columna
  extra en una línea); `.sa-records__estadio` pasó a `.sa-records__selector` y se borró
  `.sa-records__ficha`. `RecordsTest`.
- ⏳ **Técnicos espera a 1924** (✔ Nico, 2026-12-29: «Esperar a 1924»): Pelayes pone «-» como DT en
  todos los oficiales hasta 1923; el primero es Ángel Vázquez (1924-25). La página se diseña cuando haya
  DTs cargados; mientras, sigue apagada en el menú.
- ✅ **Fuentes** `/fuentes` (2026-12-29, ✔ Nico: «seguí con fuentes» y «commiteá»). Es como se cumple
  la licencia de RSSSF: cada fuente de `sources` con su autor a la vista, qué respalda, cuántos
  partidos y su licencia con la fecha en que se leyó (`App\Support\RegistroDeFuentes`). Agrupadas por
  sitio en desplegables abiertos, como /copas (RSSSF, Asociación Uruguaya de Fútbol, Wikipedia,
  Partidos de la Roja; sin dirección, «Libros y revistas»), del que respalda más partidos al que menos.
  El título va sin el nombre del sitio adelante («RSSSF — Copa Newton» → «Copa Newton»). Las fichas
  sueltas de un solo partido con el mismo autor y la misma licencia van en un renglón, como etiquetas
  con la fecha (las 28 de la AUF: «No publican aviso de licencia»). La licencia va como está guardada,
  sin comillas (las de Wikipedia y Partidos de la Roja no son textuales). Las notas internas de cada
  fuente no se muestran. Al pie, los partidos sin fuente, sólo si hay (hoy, ninguno: 89 de 89). Kicker
  «Créditos»; sin tarjeta en la portada; se enciende sola en el menú y en el pie. Clases nuevas
  `.sa-fuentes*` en `/estilo` (las etiquetas reusan `.sa-sources`). `FuentesTest`.
- ✅ **Buscador** (1.8 del plan, 2026-12-29, ✔ Nico: «Campo en la barra» y «commiteá»). Un campo en la
  barra del menú, a la derecha, en todas las páginas (en el celular, arriba de todo adentro de «Menú»):
  desde 2 letras, `public/js/buscador.js` pide `/buscar/sugerencias?q=` y muestra hasta 4 por grupo
  (patrón combobox: flechas, Enter y Escape; el foco se queda en el campo) y «Ver los N resultados».
  `/buscar?q=` muestra todo, agrupado en desplegables, filtra en vivo y no se indexa. Busca jugadores
  (con formación de Argentina), rivales, copas, clubes (de las formaciones), árbitros y estadios (por
  nombre o ciudad): sólo lo que tiene página. Cada palabra tiene que estar en el nombre o en un alias;
  sin acentos ni mayúsculas lo resuelve la colación de MariaDB (en SQL, no en PHP). Primero lo que
  empieza con lo buscado, también entre grupos («uru»: Uruguay antes que Buruca); después, más
  partidos. El detalle es el período, la ciudad o las ediciones. `App\Support\Buscador`,
  `BuscadorController`, `buscar.index` y `buscar._sugerencias`. Ícono `search.svg` de Tabler. Para que
  la barra fija no se parta en dos renglones, el nombre del sitio en la barra al bajar (`is-pegada`)
  ya no aparece por debajo de 1100 px. Clases nuevas `.sa-buscador*` en `/estilo`. `BuscadorTest`.
- ✅ **No oficiales 1911-1916** (2026-12-29): detalle de Ciullini de 13 de los 16, con las decisiones de
  Nico (identidades, fecha de Valparaíso, Avellaneda, Rua Guanabara, el 1-1 con Uruguay de 1914 afuera).
  Ver «Cargas».
- ✅ **Árbitros que faltaban y el 27/05/1910** (2026-12-29, ✔ Nico con la guía): todos los oficiales con
  árbitro menos el 31/08/1913; el 27/05/1910 entero desde Partidos de la Roja. Ver «Cargas».
- ✅ **1917** (2026-12-29): los 7 oficiales con detalle y la Copa América (tabla, campeón y planteles);
  el 21/10 con Chile, desde Partidos de la Roja. Ver «Cargas».
- ✅ **Flechas en la ficha del partido** (2026-12-29, ✔ Nico: «arriba, en la franja» y «sólo los del mismo
  tipo»): `/partido/{slug}` lleva al partido anterior y al siguiente de la misma categoría y del mismo tipo
  (oficial con oficial, no oficial con no oficial), en el orden de `/partidos/{año}`, a los costados del
  renglón del año y la competencia («← 02/09/1917 · Uruguay», «Chile · 06/10/1917 →»); en el celular,
  debajo de ese renglón. `<x-ficha-partido>` acepta `anterior` y `siguiente`; clase nueva
  `.sa-cabecera__vecinos` en `/estilo`. `PartidosTest`.
- ✅ **Desplegables cerrados** (2026-12-29, ✔ Nico: «que todo aparezca contraído… cerrado en toda la app»):
  `.sa-desplegable` arranca cerrado en /copas, /fuentes, /buscar y /estilo; /estadios ya lo hacía (abre los
  países con resultados sólo cuando se busca). `ListadosTest`.
- ✅ **Orden en cancha de 1914-1917** (2026-12-29): las formaciones copiadas por apellido de Albicelestes,
  reordenadas con la AUF, RSSSF, Partidos de la Roja y la guía. Ver «Cargas».
- ✅ **1918** (2026-12-29): los 6 oficiales con Uruguay, con detalle, orden en cancha y capitanes. Ver
  «Cargas».
- ✅ **1919** (2026-12-29): los 13 oficiales con detalle y la Copa América (campeón Brasil). Ver «Cargas».
- ✅ **1920** (2027-01-02): los 6 oficiales con detalle y la Copa América (campeón Uruguay). Ver «Cargas».
- ✅ **1921** (2027-01-02): los 6 oficiales con detalle (el Chile del 25/09, sólo en la guía) y la Copa América
  (campeón Argentina); Bangú 1919 y la Liga Cordobesa 1920, no oficiales de Ciullini. Ver «Cargas».
- ✅ **API v1, adelanto de la etapa 3** (2027-01-02, ✔ Nico: «hacé el commit y el push»): `GET /api/v1/games` y
  `GET /api/v1/editions`, sólo lectura y sin clave, de a 50 con el formato de Laravel, para `/seleccion` de
  Archivo Quemero. Cómo se usa y qué falta en los datos: [`docs/api.md`](docs/api.md) (**se actualiza con
  cada carga**); el pedido original, `../archivo-quemero/docs/api-seleccion.md`. `routes/api.php`,
  `Api\V1\GameController` y `EditionController`, `App\Http\Resources\V1`. `author` es sólo el autor que
  firma (null si no se conoce), no el crédito del sitio; los renglones sin ficha van con `person: null`.
  69 de las 73 ediciones salen con `sources: []`: sólo las 4 Copas América tienen citas propias. Faltan el
  `openapi.yaml`, la página de documentación, el tope de pedidos y el caché. `ApiV1Test`.
- Sigue: 1922 (y de ahí hasta 1923, con las Copas América de esos años: etapa 2.4 del plan); el árbitro
  del 31/08/1913 y los capitanes de 1911-1917 (esperan la guía de Nico). Pendiente de Nico: renombrar la
  carpeta.
