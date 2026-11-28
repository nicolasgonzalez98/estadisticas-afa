# Mapa del sitio

> Qué páginas tiene el sitio, en qué URL, qué muestra cada una y de qué tablas sale. Decidido con
> Nico el 2026-11-13. Los prototipos con que se eligió la navegación estaban en el artifact
> «Navegación por categorías» (Nico lo borró después; las decisiones quedan acá).
>
> ⏳ Nico (2026-11-13): «creo que me olvido cosas pero despues te digo». Lo que sume va acá.

## Decisiones

- ✅ **La categoría es un filtro, no una sección** (✔ Nico, 2026-11-13: «me gustó mas la 1»). Un
  solo menú para todo el sitio. Los listados llevan un selector Mayor · Olímpica · Sub-20 · Sub-17 ·
  …, que arranca en **Mayor**. En la URL va como `?categoria=sub-20`; **sin parámetro, es la Mayor**.
- ✅ **Las fichas que cruzan categorías no llevan selector** (jugador, técnico, club, árbitro,
  estadio): muestran todas las categorías, **una al lado de la otra y sin sumarlas** (ver
  `modelo.md`, «Categorías»).
- ✅ **No hay temporadas**: los partidos se agrupan por año.
- ✅ **Los torneos muestran el país organizador** (✔ Nico, 2026-11-13), salvo que no haya: en
  listados de ediciones, cabecera de una edición y renglón de competencia de la ficha de partido.
  Sale de la fuente (ver `modelo.md`, `edition_hosts`).
- ✅ **Buscador general en la barra** (✔ Nico, 2026-11-13: «dale»): jugadores, técnicos, rivales,
  clubes y competencias.
- Las URLs van en castellano, sin acentos, como en Archivo Quemero. Los slugs son estables: la API
  los expone y Archivo Quemero los va a guardar.
- Un selector de categoría sólo muestra las categorías que tienen datos en esa página. Si hay una
  sola, no se muestra (mismo criterio que los filtros de Archivo Quemero).
- ✅ **Argentina siempre a la izquierda** en la fila de partido y en la ficha, con el marcador en ese
  orden (consecuencia de dudas §13, 2026-11-28). Quién fue local va aparte, sólo si la fuente lo dice.
- ✅ **El balance cuenta sólo los oficiales** (dudas §2). Los no oficiales se listan aparte en cada
  año («Partidos no oficiales») y en el índice se dice cuántos hay.
- ✅ **`/partidos` es un índice de años** (como en Archivo Quemero) y `/partidos/{año}` la lista.

## La barra

```
Estadísticas Selección Argentina                          [ Buscar… ]
Copas · Partidos · Jugadores · Técnicos · Clubes · Rivales · Más ▾
                                                             ├ Goleadores
                                                             ├ Árbitros
                                                             ├ Estadios
                                                             ├ Récords y curiosidades
                                                             └ Fuentes
```

El nombre lleva a la portada. En el celular, la barra colapsa en un menú desplegable, como en
Archivo Quemero.

## Primera versión

| Página | URL | Qué muestra | Selector de categoría | Sale de |
|---|---|---|---|---|
| **Portada** | `/` | Resumen y accesos a cada sección. Se boceta aparte | — | agregados |
| **Copas** | `/copas` | Cada competencia, con su cantidad de ediciones y de títulos de Argentina | Sí | `competitions`, `competition_editions` |
| Una competencia | `/copa/{competencia}` | Sus ediciones: año, **país organizador** (con bandera), campeón y puesto de Argentina | Sí | ídem + `standings`, `edition_hosts` |
| Una edición | `/copa/{competencia}/{edicion}` | **País organizador** en la cabecera, campeón, puesto y balance de Argentina, **plantel convocado**, partidos y la tabla de la fuente | No (la edición ya es de una categoría) | `competition_editions`, `squad_entries`, `games`, `standings` |
| **Partidos** ✅ | `/partidos` | Índice: un renglón por año con cuántos partidos hay (y cuántos no oficiales) y el balance de los oficiales | Sí | `games` |
| **Partidos por año** ✅ | `/partidos/{año}` | Los partidos del año, oficiales y no oficiales por separado, y flechas al año anterior y al siguiente (salteando los vacíos). ⏳ Los filtros por competencia, rival y resultado se suman cuando haya años con muchos partidos | Sí | `games` |
| Ficha de partido ✅ | `/partido/{slug}` | Resultado, entretiempo, sede, árbitro, DT, formaciones con el club que da la fuente, goles, tarjetas, cambios, penales, notas y **el bloque de fuentes con el autor**. ⏳ Falta la tanda de penales pateador por pateador (se suma con el primer partido que la tenga) | No | `games`, `lineup_entries`, `game_events`, `shootout_kicks`, `fact_sources` |
| **Jugadores** | `/jugadores` | Registro: buscador, orden por partidos, goles o nombre, de a 50 | Sí | `player_totals` |
| Ficha de jugador | `/jugador/{slug}` | Cifras **por categoría**, oficiales y no oficiales por separado, sus partidos por año con el club de la fuente en cada uno, sus convocatorias | No | `people`, `player_totals`, `lineup_entries`, `squad_entries` |
| **Técnicos** | `/tecnicos` | Registro con partidos y balance | Sí | `coach_spells`, `games` |
| Ficha de técnico | `/tecnico/{slug}` | Sus ciclos por categoría (sin inferir interinos), balance y partidos. Si también jugó, enlace a su ficha de jugador | No | ídem |
| **Clubes** | `/clubes` | Los clubes de origen, ordenados por cuántos jugadores aportaron | Sí | `club_totals` |
| Ficha de club | `/club/{slug}` | Los jugadores que la fuente daba en ese club cuando jugaron, con categoría y años | No | `lineup_entries.source_club_team_id`, `squad_entries` |
| **Rivales** | `/rivales` | Cada rival con PJ, G, E, P y goles | Sí (el rival es de la misma categoría) | `rival_summaries` |
| Ficha de rival | `/rival/{slug}` | Historial, mayores goleadas a favor y en contra, partidos por competencia | No (cada `team` ya es de una categoría); enlaza a las otras categorías del mismo país | `rival_summaries`, `games` |
| **Goleadores** | `/goleadores` | Ranking histórico, filtrable por competencia | Sí | `player_totals`, `game_events` |
| **Árbitros** | `/arbitros` | Quién dirigió a Argentina, con cuántos partidos y qué resultados | Sí | `games.referee_person_id` |
| Ficha de árbitro | `/arbitro/{slug}` | Sus partidos con Argentina, por categoría | No | ídem |
| **Estadios** | `/estadios` | Dónde jugó Argentina, por país y ciudad | Sí | `venues`, `games` |
| Ficha de estadio | `/estadio/{slug}` | Los partidos de Argentina ahí y su balance | No | ídem |
| **Récords y curiosidades** | `/records` | Mayores goleadas, rachas, más partidos, más goles, y los datos curiosos que tengan fuente | Sí | agregados |
| **Fuentes** | `/fuentes` | Cada fuente con su autor, su licencia y la fecha en que se verificó. **Obligatoria**: es como se cumple la licencia de RSSSF | — | `sources` |
| Buscador | `/buscar?q=` | Resultados agrupados por tipo. En la barra, sugerencias mientras se escribe | — | `people`, `teams`, `competitions` |
| Design System | `/estilo` | La referencia de componentes (no va en el menú) | — | — |

⚠️ **Récords y curiosidades**: sólo lo que se puede calcular desde la base o tiene fuente citada.
Un «el más joven en debutar» necesita fechas de nacimiento con fuente; sin eso, no se muestra.

## Segunda vuelta

| Página | URL | Qué muestra |
|---|---|---|
| Un día como hoy | `/un-dia-como-hoy/{dd-mm}` | Los partidos de esa fecha a lo largo de la historia |
| Definiciones por penales | `/penales` | Cada tanda, con sus pateadores |
| Datos que faltan | `/datos-que-faltan` | Lo que el archivo todavía no sabe: partidos sin formación, goles sin autor, árbitros sin enlazar |
| Documentación de la API | `/api` | La referencia de `/api/v1` (etapa 3 del plan) |

## Qué pasa en cada estado

- **Una categoría sin datos**: no aparece en el selector. Si se llega por URL
  (`?categoria=sub-17` sin partidos), la página muestra el estado vacío del Design System, que dice
  qué falta.
- **Una ficha a la que le faltan datos** (partido sin formación, árbitro desconocido): se muestra lo
  que hay y se dice qué falta, nunca se rellena.
- **Un slug que no existe**: 404 del Design System.
