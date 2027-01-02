# Plan de trabajo

> El roadmap (decidido por Nico el 2026-11-12) partido en chunks chicos. Cada chunk se puede probar de
> punta a punta: tiene **qué desbloquea** y **cómo se verifica**. Al cerrar uno se marca ✅ con la
> fecha y se anota en `../CLAUDE.md` («Estado actual») y en `../../docs/estado-actual.md`.
>
> Regla de cada chunk: 1-3 componentes y **parar** para que Nico pruebe. Backend y pantalla juntos.
> Toda operación de riesgo sobre la base lleva **backup antes**.

## Antes de la etapa 0: decisiones de Nico

`docs/dudas-abiertas.md` §1 (nombre), §2 (alcance) y §4 (las demás fuentes). El nombre conviene
tenerlo antes del 0.1, porque lo usan el repo, el `APP_NAME` y la cabecera del sitio.

---

## Etapa 0 · Proyecto, fuentes y Design System

| # | Chunk | Desbloquea | Cómo se verifica |
|---|---|---|---|
| 0.1 ✅ 2026-11-14 | **Repo y Laravel 13 vacío.** Nico crea el repo en GitHub; `composer create-project`, `git init`, `.env` con `DB_CONNECTION=mariadb`, `APP_LOCALE=es`, zona `America/Argentina/Buenos_Aires` | Todo lo demás | `php artisan serve --port=8003` muestra la página de Laravel; `git status` limpio después del primer commit |
| 0.2 ✅ 2026-11-14 | **Base en Docker.** `docker-compose.yml` con `mariadb:11.8` en el puerto 3308, healthcheck, volumen, colación `utf8mb4_unicode_ci`; bases `seleccion` y `seleccion_test` | Migraciones y tests | `docker compose up -d --wait`, `php artisan migrate` sin errores, `SELECT VERSION()` dice MariaDB 11.8 |
| 0.3 ✅ 2026-11-28 | **Backup como comando.** Un comando que hace el dump fechado en `storage/app/backups/`, comprueba que pesa más de cero y lo informa; `phpunit.xml` apunta a `seleccion_test` y el arranque de la suite se niega a correr contra otra base | Cualquier import (regla dura) | Correr el comando y ver el archivo; correr la suite con `DB_DATABASE=seleccion` y ver que se niega |
| 0.4 ✅ 2026-11-14 | **Design System copiado.** De Archivo Quemero: `public/css/site.css`, el layout, los componentes que sirven sin datos de Huracán (recuadro, sección, tabla, dato, vacío, fuente, bandera, ícono, paginación, pie…), `Paises`, `Banderas`, `Iconos`, `public/banderas/`, la página `/estilo` y `DesignSystemTest`. Cambia sólo lo de Huracán: nombre, logo, `marca-huracan`, acento si Nico lo pide (dudas §9) y el prefijo `aq-` (dudas §10) | Todas las pantallas | `/estilo` abre con la base vacía, en claro y oscuro, en 375 px y en escritorio; `DesignSystemTest` en verde; no queda la palabra «Huracán» ni el escudo en el sitio |
| 0.5 | **Registro de fuentes con licencia.** (Las tablas `sources`, `source_snapshots`, `fact_sources` y `external_refs` ya se crearon en el 1.1.) Un comando para guardar una página (snapshot con `sha256` y charset); carga de RSSSF desde `docs/fuentes.md`; página `/fuentes` que lista cada fuente con autor, licencia y fecha de verificación | La etapa 1 y la revisión legal | `/fuentes` muestra las páginas de RSSSF con su autor y el texto de licencia; guardar `16safull.html` deja el archivo y su fila; volver a guardarlo sin cambios no duplica |

## Etapa 1 · El sitio, con la base vacía

✔ Nico, 2026-11-14: «desarrolla la pagina primero!! despues vamos subiendo partidos». Las pantallas
van antes que los datos. Cada página se construye contra la base vacía y tiene que verse bien así:
su **estado vacío dice qué falta**. Los tests de cada página cargan filas de prueba **sólo en
`seleccion_test`** (fábricas con nombres que no se confunden con datos reales); en `seleccion` no
entra nada hasta la etapa 2. Así no se inventa un dato para «ver cómo queda».

| # | Chunk | Desbloquea | Cómo se verifica |
|---|---|---|---|
| 1.1 ✅ 2026-11-28 | **Migraciones del modelo** (`docs/modelo.md`, revisado con Nico antes) y sus modelos Eloquent, con las categorías desde el principio | Todas las páginas | `php artisan migrate` en una base vacía; un test que crea un partido mínimo con sus dos equipos, una formación y un gol |
| 1.2 | **La barra, el pie y la portada**: menú del mapa del sitio (con «Más ▾» y el colapso en celular), aviso de sitio no oficial en el pie, portada con la base vacía | Navegar | Cada enlace del menú lleva a su página (aunque esté vacía); 375 px; foco visible con Tab |
| 1.3 ✅ 2026-11-28 | **Selector de categoría** (componente compartido) y **Partidos por año** `/partidos/{año}` + **ficha de partido** `/partido/{slug}` con el bloque de fuentes | El corazón del sitio | Base vacía: estado vacío; en el test, un partido de prueba se ve completo y el selector no aparece con una sola categoría |
| 1.4 | **Copas**: `/copas`, `/copa/{competencia}` y `/copa/{competencia}/{edicion}` con país organizador, campeón, plantel y tabla | Navegar por torneo | Ídem; una edición sin organizador no muestra el renglón |
| 1.5 | **Jugadores y técnicos**: registros y fichas (cifras por categoría, sin sumar) | — | Ídem; un jugador de prueba en dos categorías las muestra separadas |
| 1.6 | **Clubes y rivales**: registros y fichas | — | Ídem |
| 1.7 | **Goleadores, árbitros, estadios y récords** | — | Ídem; cada cifra de récords sale de una consulta anotada |
| 1.8 ✅ 2026-12-29 | **Buscador** en la barra y `/buscar` | Encontrar cualquier cosa | Una búsqueda sin resultados lo dice; en el test, un jugador de prueba aparece |

## Etapa 2 · Subir partidos: Copa América 1916-1923

| # | Chunk | Desbloquea | Cómo se verifica |
|---|---|---|---|
| 2.1 ✅ 2026-11-28 (adelantado: se hizo propio, `seleccion:cargar`, en vez de portar los de Archivo Quemero; se probó con 1901-1904) | **Importador en seco y escritor.** Portar `PlanDeSeleccion` y `EscritorDeSeleccion`: lee un mapa, dice qué cargaría (sin escribir), y con `--confirmar` escribe en una transacción y deja un registro para `--deshacer`. Adaptar el formato: la formación del rival pasa de texto a filas; los `slug` de Archivo Quemero no se usan como personas de acá | Cargar datos | En seco sobre el mapa de 1916 lista 3 partidos y las dudas; con `--confirmar` (backup antes) quedan 3 partidos; correrlo otra vez no duplica; `--deshacer` los borra |
| 2.2 | **Agregados**: `player_totals`, `rival_summaries`, `club_totals` y el comando que los reconstruye | Que los registros muestren los datos cargados | Reconstruir dos veces da lo mismo; los totales de un jugador coinciden con contar sus filas |
| 2.3 | **1916 en el sitio**: los 3 partidos, el plantel completo (los «Rosters» del snapshot de `16safull.html`, el mapa sólo trae a los de Huracán), el país organizador y la tabla de la fuente cotejada | Ver el primer torneo real | Uruguay–Argentina dice la suspensión y el bloque de fuentes nombra a Martín Tabeira; el plantel tiene la cantidad que da la fuente; la fila de Argentina de la tabla coincide con sus 3 partidos |
| 2.4 | **1917, 1919, 1921, 1922 y 1923** con el mismo camino, y los 4 no oficiales de Archivo Quemero | Tener un bloque entero | 6 ediciones con todos los partidos de Argentina; cada tabla coteja; los números de partido de RSSSF (`external_refs`) están todos; las dudas §137-139 de Archivo Quemero, revisadas y pasadas a `docs/dudas-abiertas.md`; Huracán en `/club/huracan` lista los mismos jugadores que Archivo Quemero para lo cargado |

## Etapa 3 · API v1 y documentación

| # | Chunk | Desbloquea | Cómo se verifica |
|---|---|---|---|
| ⏳ | **Adelanto para Archivo Quemero** (2027-01-02): `/api/v1/games` y `/api/v1/editions` ya responden, con los campos de `../archivo-quemero/docs/api-seleccion.md`. El 3.1 tiene que describir lo que ya existe; de 3.2 faltan `/competitions`, los filtros y la licencia de cada fuente | La etapa 4 | `ApiV1Test` y la lista del final de ese documento |
| 3.1 | **Contrato**: `openapi.yaml` escrito antes que el código (recursos, filtros, paginación, formato de error, **bloque `sources` en cada respuesta**). Revisado con Nico | Implementar sin ida y vuelta | El archivo valida con un linter de OpenAPI |
| 3.2 | **Partidos y competencias** `/api/v1/games`, `/api/v1/competitions` (+ ediciones), sólo lectura, paginados, con sus fuentes | Archivo Quemero | Tests de contrato contra el `openapi.yaml`; cada partido trae autor y licencia de su fuente |
| 3.3 | **Jugadores, rivales y clubes** (`/api/v1/clubs/{slug}/players` = «jugadores que estaban en Huracán») | La etapa 4 | Tests de contrato; el ejemplo de Huracán devuelve los mismos jugadores que `/club/huracan` |
| 3.4 | **Tope de pedidos, caché y CORS** (el tope con el caché de base o de archivo: en Hostinger no hay Redis) | Abrir la API | Pasar el tope devuelve 429 con `Retry-After`; respuestas con `ETag` |
| 3.5 | **Página de documentación** `/api` generada desde el `openapi.yaml`, con el Design System | Que se use | La página abre, cada endpoint tiene un ejemplo real |

## Etapa 4 · Archivo Quemero leyendo de la API

⚠️ Toca `../archivo-quemero/`, que está dado de baja: **arranca sólo con el OK explícito de Nico**.

| # | Chunk | Desbloquea | Cómo se verifica |
|---|---|---|---|
| 4.1 | En Archivo Quemero: un cliente de la API y un comando que enlaza cada persona por `external_refs` (proveedor `seleccion`), en seco primero | Que la Selección tenga un solo dueño | El informe en seco enlaza a los quemeros de 1916-1923 sin homónimos dudosos |
| 4.2 | Comparar la API contra las tablas `seleccion_*` de Archivo Quemero (que quedan como copia) | Detectar diferencias | Cero diferencias, o cada una explicada en dudas |
| 4.3 | `/seleccion` de Archivo Quemero leyendo de la API (con la copia local de respaldo) | — | La página se ve igual que antes |

## Etapa 5 · Crecer por bloques

Cada bloque, en este orden: **fuente verificada en `docs/fuentes.md`** → mapa o importador en seco →
backup → carga → cotejo → anotar (incluido lo que el bloque **no** trajo) → revisar las dudas que
sumó. El control de completitud de los oficiales es la numeración de RSSSF.

| # | Bloque | Fuente conocida | Cómo se verifica |
|---|---|---|---|
| 5.1 | Copa América completa (1924 en adelante) | Las páginas de cada torneo de RSSSF (⏳ sin abrir) | Cada edición: todos los partidos de Argentina y la tabla cotejada |
| 5.2 | Mundiales | ⏳ por relevar | Ídem |
| 5.3 | Eliminatorias | ⏳ por relevar | Ídem |
| 5.4 | Amistosos y copas bilaterales oficiales | Índice de RSSSF (resultado y DT); **detalle: sin fuente encontrada todavía** | Números de partido de RSSSF sin huecos en el período |
| 5.5 | No oficiales | `arg-unoff-intres.html` + `arg-unoff-intres-det.html` | Cantidad igual a la lista de Pelayes, o la diferencia explicada |
| 5.6 | De 2016/2018 a hoy | ⏳ fuera de RSSSF: la pasa Nico | Ídem |

## Etapa 6 · Deploy en Hostinger

| # | Chunk | Cómo se verifica |
|---|---|---|
| 6.1 | **Revisión de fuentes y licencias**: cada fuente en uso con su licencia ✅ textual; contacto con los autores de las compilaciones que son base de un bloque (dudas §5) | Ninguna fuente usada con «⏳» en `docs/fuentes.md` |
| 6.2 | Auditorías con las skills `auditoria-legal-web`, `auditoria-seguridad` y `auditoria-lanzamiento` (incluido el aviso de sitio no oficial) | Los checklists sin puntos rojos |
| 6.3 | Subida: dominio o subdominio, base, `public_html`, cron si hace falta, `robots.txt` y sitemap | El sitio y `/api/v1` responden en producción |
| 6.4 | Ficha en `../docs/portfolio-registro.md` y carga en el portfolio como borrador | Nico la revisa y publica |
