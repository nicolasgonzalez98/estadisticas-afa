# Modelo de dominio (v1)

> ✅ **Revisado con Nico el 2026-11-28** (dudas §7, §8 y §13) y migrado en el chunk 1.1. Lo que
> está acá es lo que hay en `database/migrations/`; si cambia una migración, cambia este archivo.
> Antes era la propuesta para revisar con Nico antes de la primera migración (chunk 1.1 del plan). Sale del
> esquema de Archivo Quemero (45 migraciones, probado con ~4.800 partidos) y anota, tabla por tabla,
> qué cambia al mirar **desde Argentina** y no desde Huracán.
>
> Convenciones heredadas: tablas y columnas en inglés; slugs únicos y **estables** (la API los expone
> y Archivo Quemero los va a guardar: un slug publicado no se cambia, y si hace falta se deja una
> redirección); colación `utf8mb4_unicode_ci`; nada de columnas `JSON` para datos que se filtran.

## La diferencia de fondo

En Archivo Quemero la Selección era **un costado** del archivo de un club: tablas `seleccion_*`
pegadas al lado (`seleccion_sedes`, `seleccion_arbitros`, `seleccion_convocados`,
`lineup_entries.source_club`), una competencia de tipo `seleccion` excluida de todas las cuentas,
y sólo los jugadores de Huracán con ficha.

Acá la Selección **es el archivo**. Consecuencias:

1. **Todo partido es de una selección argentina** (una por categoría, ver «Categorías»). La
   pregunta «¿de qué lado jugó Argentina?» se responde con los equipos argentinos de `teams`.
2. **Las tablas `seleccion_*` se disuelven** en las tablas normales: las sedes son `venues`, los
   árbitros son `people`, los convocados son `squad_entries`.
3. **Todos los jugadores de Argentina tienen ficha**, no sólo los de un club.
4. **El club de cada jugador en cada partido es un dato central** (es lo que permite «jugadores que
   estaban en Huracán» en la API), así que pasa de texto suelto a texto + enlace.
5. **La oficialidad se decide partido por partido**, no por edición (ver `games.official`).

## Categorías (✔ Nico, 2026-11-13: mayores, menores, olímpicos, juveniles «y más»)

Cada selección argentina por categoría es **un equipo distinto** en `teams`: «Argentina», «Argentina
Sub-20», «Argentina Olímpica»… Así lo trata también la FIFA (la Sub-20 tiene su propio historial y
sus propios torneos), y así no hay que filtrar por categoría en cada consulta.
- `teams.category`: `mayor`, `olimpica`, `sub_23`, `sub_20`, `sub_17`, `sub_15`, `b`, y las que sume
  la respuesta a dudas §2 (femenina, futsal, playa…). Los rivales llevan la suya: el rival de un
  partido Sub-20 es «Brasil Sub-20».
- `teams.parent_team_id`: apunta a la selección mayor de ese país, para agrupar «todas las
  categorías de Brasil» en la ficha de un rival.
- **Un jugador es una sola persona** en todas las categorías: su ficha junta lo que jugó en la
  Sub-20 y en la mayor, separado por categoría. Es una de las cosas más interesantes que puede
  mostrar el sitio, y la razón para no hacer bases separadas.
- Las cuentas (historiales, totales, la API) **siempre** se separan por categoría. Mezclar un
  partido Sub-17 con uno de la mayor en un mismo total sería un dato falso.

## Identidad

### `teams` (en Archivo Quemero: `clubs` + `national_team`)
`slug`, `name`, `full_name`, `kind` (`seleccion` · `club` · `combinado`), `country`, `city`,
`founded_year`, `notes`.
- **Por qué `kind` y no un booleano**: los rivales de los amistosos viejos son selecciones, clubes
  (Bangu AC) y **combinados** (Liga Cordobesa, Federación Guipuzcoana), que no son ni una cosa ni la
  otra. En Archivo Quemero los combinados quedaban como «club» con `national_team = false`.
- La misma tabla guarda **los clubes de los jugadores** (Racing Club, Porteño, Tiro Federal), que
  casi nunca son rivales. Es una sola tabla porque un club puede ser las dos cosas.
- ⚠️ **País**: Archivo Quemero usa ISO 3166-1 de dos letras. Alcanza para hoy, **no para la historia**:
  Checoslovaquia, la URSS, Yugoslavia o la RDA no tienen código vigente (el caso real ya apareció:
  Teplitzer FK, de Teplitz, en 1922 Checoslovaquia y hoy Chequia). ✅ `country` es un texto de hasta 4
  letras que admite los códigos retirados de ISO 3166-3 (`CSHH`, `SUHH`…), con el mapa de nombres
  en castellano (✔ Nico, 2026-11-28, dudas §7). Vale para `teams`, `venues`, `games`,
  `edition_hosts` y `person_nationalities`.

### `team_aliases`
`team_id`, `name`, `year_from`, `year_to`. Igual que `club_aliases`. Las fuentes escriben los
nombres a su manera y los países cambian de nombre.

### `people`
`slug`, `first_name`, `last_name`, `display_name`, `nickname`, `born_on`, `died_on`, nacionalidad,
`notes`. Igual que Archivo Quemero, con sus lecciones:
- `first_name` puede faltar (fuentes viejas con sólo el apellido).
- **Nunca se enlaza a una persona por parecido de nombre**: dos homónimos se listan como candidatos.
- Jugadores, DT y árbitros son la misma tabla (hay jugadores que después dirigieron).
- `person_aliases` (`apodo`, `parcial`, `variante`, `error_de_fuente`) y `person_positions`, igual.

### `venues` (en Archivo Quemero: `venues` + `seleccion_sedes`)
`slug`, `name`, `city`, `country`, `capacity`, `owner_team_id`, `notes`. Vuelve a ser una sola tabla.

## Competencias

### `competitions`
`slug`, `name`, `type`, `organizer`, `notes`.
- `type` cambia por completo: `copa_america`, `mundial`, `eliminatorias`, `copa_bilateral` (Lipton,
  Newton, Roca, Chevallier Boutell…), `amistoso` y otros que aparezcan. El índice de RSSSF ya usa
  esas categorías.
- `organizer`: `conmebol`, `fifa`, `bilateral`, `ninguno`.

### `competition_editions` (en Archivo Quemero colgaban de `seasons`)
`slug`, `competition_id`, `year_start`, `year_end`, `label`, `format`, `champion_team_id`, `notes`.
- ✅ **País organizador** (✔ Nico, 2026-11-13: «en torneos, al menos que no haya, ponemos tambien el
  pais organizador»): tabla aparte **`edition_hosts`** (`competition_edition_id`, `country`,
  `sort_order`, `source_id`), porque hay ediciones con más de un organizador. Se muestra en toda
  página de torneo; si la edición no tiene (los amistosos agrupados por año) o la fuente no lo da, no
  se muestra nada. ⚠️ **Sale de la fuente, no se deduce de los estadios**: que todos los partidos se
  jueguen en una ciudad no prueba quién organizó.
- **Sin `seasons`**: una edición de la Selección no vive en una temporada de liga. Las Eliminatorias
  duran años (por eso `year_start`/`year_end`).
- Los amistosos se agrupan por año («Amistosos 1920»), igual que Archivo Quemero.
- **Sin `official` en la edición** (ver `games.official`).

### `stages`
`competition_edition_id`, `name`, `sort_order`, `knockout`. Igual.

### `standings` (en Archivo Quemero: `posiciones`)
`competition_edition_id`, `stage_id`, `team_id`, `position`, `played`, `won`, `drawn`, `lost`,
`goals_for`, `goals_against`, `points`, `notes`. Se **importa y se cita** la tabla de la fuente, y
se coteja la fila de Argentina contra sus partidos (como `aq:cargar-posiciones`). No se calcula
desde los partidos: no se cargan los partidos entre terceros.

## Partidos

### `games`
`slug`, `competition_edition_id`, `stage_id`, `round_label`, `played_on`, `date_precision`
(`dia`/`mes`/`ano`), `kickoff_at`, **`argentina_team_id`**, **`rival_team_id`**, **`home_team_id`**,
`neutral_venue`, `venue_id`, **`city`**, **`country`**, `argentina_goals`, `rival_goals`,
`argentina_halftime_goals`, `rival_halftime_goals`, `argentina_penalties`, `rival_penalties`,
`referee_person_id`, `attendance`, `attendance_estimated`, `status`, `unscored_outcome`,
`argentina_coach_person_id`, `rival_coach_person_id`, **`official`**, **`official_basis`**, `notes`.
- ✅ **Argentina y rival, no local y visitante** (✔ Nico, 2026-11-28, dudas §13). Las listas de
  RSSSF siempre ponen primero a Argentina y no dicen quién fue local. `home_team_id` es **nulo
  salvo que una fuente lo diga** (Tabeira, en la Copa América, ordena por local: Uruguay–Argentina
  1916 tiene a Uruguay de local) y tiene que ser uno de los dos equipos (lo controla el modelo).
  `neutral_venue` nulo = no se sabe. No se deduce el local por la ciudad.
- **`city` y `country` en el partido**: las fuentes viejas dan la ciudad y no la cancha
  («Montevideo»). Sin estas columnas habría que inventar una cancha para guardar el lugar.
- **`official` por partido**: RSSSF separa los oficiales (lista numerada) de los no oficiales
  («not recognized by the FIFA») y dentro de un mismo año hay de los dos. `official_basis` dice con
  qué criterio y qué fuente (dudas §2).
- `status`: los de Archivo Quemero (`jugado`, `suspendido`, `anulado`, `no_presentado`,
  `puertas_cerradas`, `programado`). Un partido que se suspendió y siguió otro día (Uruguay–Argentina
  1916) se modela como en Archivo Quemero: una ficha con la nota.
- Resultado del entretiempo como columna (los mapas ya lo traen como `medio_tiempo`).

### `lineup_entries`
`game_id`, `team_id`, `person_id`, `raw_name`, **`source_club`**, **`source_club_team_id`**,
`shirt_number`, `role` (`titular`, `suplente_ingreso`, `suplente_sin_ingreso`), `minute_in`,
`minute_in_extra`, `minute_out`, `minute_out_extra`, `position`, `captain`, `source_order`, `notes`.
- **`source_club`**: el club **tal cual lo escribe la fuente** al lado del nombre, en ese partido.
  Manda sobre cualquier otra cosa que sepamos de la carrera del jugador (regla de Nico en Archivo
  Quemero): si no coincide, es una duda, no se corrige sola.
- **`source_club_team_id`** (nuevo): el enlace a `teams` cuando se sabe con certeza qué club es.
  Nulo si hay dudas (homónimos como los varios «Huracán» que RSSSF distingue por ciudad).
- **El rival también va en filas**, con `raw_name` y sin persona (en Archivo Quemero era un texto en
  una línea). ✅ Los jugadores rivales **no tienen ficha** (✔ Nico, 2026-11-28, dudas §8).

### `game_events`
`game_id`, `team_id`, `person_id`, `raw_name`, `related_person_id`, `type` (`gol`, `gol_en_contra`,
`penal_convertido`, `penal_errado`, `amarilla`, `segunda_amarilla`, `roja`, `cambio` si se decide
no derivarlo de las formaciones), `minute`, `minute_extra`, `notes`. Igual. Un gol con inicial que
no coincide con la formación **no se asigna** hasta confirmarlo (caso «J.Chiesa» 1922).

### `shootout_kicks` y `game_co_coaches`
Iguales a Archivo Quemero.

### `squad_entries` (en Archivo Quemero: `seleccion_convocados`, sólo quemeros)
`competition_edition_id`, `person_id`, `raw_name`, `source_club`, `source_club_team_id`,
`shirt_number`, `position`, `source_id`. **Estar convocado no es jugar**: va aparte de
`lineup_entries`. Acá entra el plantel completo.

### `coach_spells`
`person_id`, `team_id` (Argentina), `started_on`, `ended_on`, `notes`. Los ciclos se pueden derivar
de los partidos, pero en Archivo Quemero apareció el problema del **interino que la fuente no ve**
(la fuente anota el DT del ciclo, no el del banco ese día): se guarda el dato de la fuente y no se
infiere.

## Fuentes (igual que Archivo Quemero, con una columna nueva)

### `sources`
`type` (`libro`, `diario`, `revista`, `archivo`, `sitio`, `planilla`, `oficial`), `tier`
(`primaria`/`secundaria`/`terciaria`), `derives_from_source_id`, `title`, `author`, `publication`,
`published_on`, `edition_date`, `page`, `url`, `consulted_on`, `notes`, y **nuevas**:
`license_text` (copiado textual), `license_checked_on`, `attribution` (cómo hay que nombrar al
autor). Son nuevas porque el sitio es público: la licencia deja de ser una nota y pasa a ser algo
que la página y la API tienen que mostrar.
- `derives_from_source_id`: una fuente que sale de otra **no la corrobora** (en Archivo Quemero,
  la Wikipedia en inglés de 1928 tenía como única referencia a RSSSF).

### `fact_sources`
`source_id`, `subject` (morph), `field` (nulo = el registro entero), `stated_value` (lo que dijo la
fuente, aunque no sea lo que quedó), `confidence` (`confirmado`, `probable`, `dudoso`), `note`. Es lo
que permite que **cada respuesta de la API traiga sus fuentes**.

### `source_snapshots`
`source_id`, `url`, `url_hash`, `http_status`, `content_sha256`, `storage_path`, `content_type`,
`charset`, `bytes`, `fetched_at`. Igual: misma URL con otro `sha256` = la fuente se editó.

### `external_refs`
`provider`, `subject` (morph), `external_id`, `external_label`. Igual. Usos acá:
- el **número de partido de RSSSF** (`provider = rsssf-oficiales`, `external_id = 1` para el
  20/07/1902). Es el control de completitud: si faltan números, falta un partido;
- en sentido contrario, **Archivo Quemero** va a guardar en su `external_refs` (proveedor
  `seleccion`) el slug de cada persona de acá.

## Agregados precalculados (Hostinger)

Se reconstruyen con un comando después de cada import, nunca en vivo:
- `rival_summaries`: el historial de Argentina contra cada rival (PJ, G, E, P, goles, mayor
  goleada a favor y en contra, partidos con datos incompletos). Gemelo de `h2h_summaries`.
- `player_totals`: partidos, goles, primer y último partido por jugador, separando oficiales y no
  oficiales.
- `club_totals`: cuántos jugadores y partidos aportó cada club según `source_club_team_id` (es el
  recurso «clubes» de la API).

## Lo que NO se modela por ahora

- Partidos entre terceros (las tablas se importan, no se calculan).
- Las categorías que todavía no están confirmadas (femenina, futsal, playa, disidente): el modelo
  las admite, pero no se cargan hasta que Nico las confirme (dudas §2).
- Usuarios y backoffice: Archivo Quemero tenía Filament en su stack; acá la carga es por mapas y
  comandos. Si hace falta un backoffice, se decide aparte.
