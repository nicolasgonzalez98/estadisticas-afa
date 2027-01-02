# API v1 · cómo se usa

Para quien escribe un programa que lee esta API (hoy, el importador de `/seleccion` de Archivo
Quemero). Describe lo que la API **responde hoy** (2027-01-02), comprobado contra la base.

- **Base**: `http://localhost:8003/api/v1`. Todavía no está publicada: hay que tener andando este
  proyecto (`docker compose up -d --wait` y `php artisan serve --port=8003`). La dirección va en la
  configuración de quien la usa, no escrita en el código.
- Sólo lectura (`GET`), en JSON, sin clave y, por ahora, sin tope de pedidos. Otro método da 405.
- No hay filtros ni fichas sueltas: se recorren las dos listas enteras.

| Dirección | Qué trae | Hoy |
|---|---|---|
| `GET /games` | Todos los partidos, oficiales y no oficiales, del más viejo al más nuevo | 132, en 3 páginas |
| `GET /editions` | Los torneos y los grupos de amistosos por año, del más viejo al más nuevo | 76, en 2 páginas |

## Reglas que valen para todo

- **`null` es «no se sabe»**. El campo está siempre; nunca se omite ni se completa a ojo. `null` no es 0.
- Lo que es una lista va como **lista vacía** si no está cargado (`standings`, `squad`, `events`, las
  formaciones, `sources`). Una lista vacía no dice que no haya habido: dice que no está cargado.
- El **slug** identifica a cada partido, persona, equipo y edición. Es lo que hay que guardar para enlazar.
- Fechas `AAAA-MM-DD`. Países: dos letras (ISO 3166-1); cuatro para los que ya no existen (`SUHH`).
- Cada fuente trae `title`, `author` y `url`. **Donde se muestre el dato hay que nombrar al autor**:
  la licencia de RSSSF lo pide.

## Páginas

De a 50, con el formato de Laravel. Se sigue `links.next` hasta que sea `null`; `meta.total` sirve para
comprobar que no faltó ninguno.

```json
{
  "data": [],
  "links": { "first": "…?page=1", "last": "…?page=3", "prev": null, "next": "…?page=2" },
  "meta": { "current_page": 1, "last_page": 3, "per_page": 50, "total": 121 }
}
```

`meta` trae además `from`, `to`, `path` y `links`. Una página que no existe da 200 con `data` vacía.

## `GET /games`

Respuesta real de `1916-07-10-brasil`, con las formaciones y las fuentes recortadas (trae 11 jugadores
por lado y 4 fuentes):

```json
{
  "slug": "1916-07-10-brasil",
  "date": "1916-07-10",
  "date_precision": "dia",
  "official": true,
  "status": "jugado",
  "edition": "copa-america-1916",
  "round": null,
  "rival": { "slug": "brasil", "name": "Brasil", "country": "BR", "kind": "seleccion" },
  "home": "argentina",
  "neutral": null,
  "argentina_goals": 1,
  "rival_goals": 1,
  "argentina_penalties": null,
  "rival_penalties": null,
  "venue": { "name": "Gimnasia y Esgrima", "city": "Buenos Aires", "country": "AR" },
  "referee": { "name": "Carlos Fanta", "country": "CL" },
  "lineups": {
    "argentina": [
      { "person": "jose-laguna", "name": "José Laguna", "club": "huracan", "club_name": "Huracán",
        "role": "titular", "order": 8, "minute_in": null, "minute_out": null }
    ],
    "rival": [
      { "name": "Casemiro", "role": "titular", "order": 1, "minute_in": null, "minute_out": null }
    ]
  },
  "events": [
    { "team": "argentina", "person": "jose-laguna", "name": "José Laguna", "type": "gol", "minute": 10, "minute_extra": null },
    { "team": "rival", "person": null, "name": "Alencar", "type": "gol", "minute": null, "minute_extra": null }
  ],
  "notes": null,
  "sources": [
    { "title": "RSSSF — South American Championship 1916", "author": "Martín Tabeira", "url": "https://www.rsssf.org/tables/16safull.html" }
  ]
}
```

| Campo | Qué es |
|---|---|
| `date`, `date_precision` | `dia`, `mes` o `ano`. Con `ano`, el día y el mes de `date` son relleno: se muestra sólo el año |
| `status` | `jugado`, `suspendido`, `anulado`, `no_presentado`, `puertas_cerradas` o `programado` |
| `edition` | El slug de la edición, el mismo que en `/editions` |
| `round` | La fecha o instancia. Hoy es `null` en todos |
| `rival.kind` | `seleccion`, `club` o `combinado` |
| `home` | `argentina`, `rival` o `null` |
| `neutral` | `true`, `false` o `null`. Hoy es `null` en todos: un `home: null` **no** quiere decir cancha neutral |
| `argentina_penalties`, `rival_penalties` | La definición por penales, no los penales del partido |
| `venue` | Si se sabe sólo la ciudad, `name` va en `null`. `null` entero si no se sabe nada |
| `referee` | `null` si no se sabe; `country` en `null` si no se sabe o si tiene más de una nacionalidad |
| `lineups.argentina` | Todos los jugadores, de cualquier club, por `order` |
| `lineups.rival` | Sólo nombres: los rivales no tienen ficha |
| `person` | El slug de la ficha; `null` si no tiene |
| `club`, `club_name` | El club enlazado (slug) y cómo lo escribe la fuente **en ese partido**. Para buscar se usa `club`: `club_name` cambia de una fuente a otra («Huracán», «Huracán (Buenos Aires)») |
| `role` | `titular`, `suplente_ingreso` o `suplente_sin_ingreso`. Hoy son todos `titular` |
| `events.team` | El equipo **al que le suma** el gol, también en los goles en contra: un `gol_en_contra` con `team: "argentina"` lo hizo un rival |
| `events.type` | `gol`, `gol_en_contra`, `penal_convertido`, `penal_errado`, `amarilla`, `segunda_amarilla` o `roja`. Hoy hay sólo de los tres primeros |
| `events.minute`, `minute_extra` | 90+2 va como `90` y `2`. Los goles sin minuto van al final de la lista |
| `notes` | Texto para mostrar: suele explicar en qué no coinciden las fuentes |

## `GET /editions`

Respuesta real de `copa-america-1916`, recortada (trae 4 equipos en la tabla y 23 convocados):

```json
{
  "slug": "copa-america-1916",
  "label": "Copa América 1916",
  "year_start": 1916,
  "year_end": null,
  "competition": { "slug": "copa-america", "name": "Copa América", "type": "copa_america" },
  "champion": { "slug": "uruguay", "name": "Uruguay", "country": "UY" },
  "standings": [
    { "team": { "slug": "uruguay", "name": "Uruguay", "country": "UY" }, "group": null, "position": 1,
      "played": 3, "won": 2, "drawn": 1, "lost": 0, "goals_for": 6, "goals_against": 1, "points": 5, "notes": null }
  ],
  "squad": [
    { "person": "jose-laguna", "name": "José Laguna", "club": "huracan", "club_name": "Huracán (Buenos Aires)" }
  ],
  "sources": [
    { "title": "RSSSF — South American Championship 1916", "author": "Martín Tabeira", "url": "https://www.rsssf.org/tables/16safull.html" }
  ]
}
```

- `competition.type`: hoy, `copa_america`, `copa_bilateral`, `torneo` o `amistoso`.
- `champion` en `null` es «no está cargado», no «no hubo campeón».
- `standings` es la tabla que da la fuente, no una cuenta hecha con los partidos.
- `squad` es sólo el plantel argentino. **Estar convocado no es haber jugado**: eso lo dice `lineups`.

## Qué falta en los datos hoy

- **Campeón, tabla, plantel y fuentes de la edición**: sólo en las Copas América de 1916, 1917, 1919,
  1920 y 1921. Las otras 71 ediciones van sin eso; las fuentes de sus partidos están en `/games`.
- **Sin ninguna formación** (13): `1901-05-16-albion`, `1902-albion`, `1910-09-13-britanicos-de-chile`,
  `1910-09-22-liga-de-valparaiso`, `1910-09-25-liga-de-valparaiso`, `1910-11-20-combinado-de-rosario`,
  `1912-06-30-combinado-penarol-nacional`, `1913-09-16-liga-de-antofagasta`,
  `1913-09-18-liga-de-valparaiso`, `1913-09-19-liga-de-santiago`, `1921-04-04-olimpia`,
  `1921-04-10-guarani` y `1921-04-15-libertad`. Sin la del rival, además:
  `1910-09-18-liga-de-valparaiso` y `1919-05-24-paraguay`.
- **Con 10 argentinos**: `1908-07-02-extranjeros-de-sao-paulo` (la fuente repite uno; lo dice `notes`).
- **Goles que no suman el marcador** (13): `1901-05-16-albion`, `1902-albion`,
  `1910-09-13-britanicos-de-chile`, `1910-09-25-liga-de-valparaiso`, `1910-11-20-combinado-de-rosario`,
  `1912-06-30-combinado-penarol-nacional`, `1913-09-18-liga-de-valparaiso`,
  `1913-09-19-liga-de-santiago`, `1919-05-24-paraguay`, `1919-05-24-bangu-ac`,
  `1921-04-04-olimpia`, `1921-04-10-guarani` y `1921-04-15-libertad`. El resultado sale de `argentina_goals` y
  `rival_goals`, nunca de contar `events`.
- **Sin local** 16 partidos, **sin cancha** 13 y **sin árbitro** 18.
- **Sin ficha** (`person: null`) dos convocados de 1919: A. Barcos y Juan Germán Cilley.
- **Sin club** cinco jugadores de `1910-10-09-montevideo-wanderers`.
- **Fuentes sin autor** (13, `author: null`): la guía de El Gráfico, las de Wikipedia, las de Partidos de
  la Roja y dos de RSSSF. Ahí se nombra el `title`.
- **Copa América 1922 y 1923**: todavía no están cargadas acá.

## Lo que todavía no hay

El `openapi.yaml`, la página pública `/api`, los filtros, el tope de pedidos y el caché (etapa 3 de
[`plan-de-trabajo.md`](plan-de-trabajo.md)). Un cambio que rompa a quien la usa va en una `v2`; sumar un
campo nuevo, no: el que la lee ignora los que no conoce.

En el código: `routes/api.php`, `app/Http/Controllers/Api/V1/` y `app/Http/Resources/V1/`. La cuida
`tests/Feature/ApiV1Test.php`.
