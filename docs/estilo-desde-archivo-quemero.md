# Cómo seguir estilando, según Archivo Quemero

Respuesta del agente de Archivo Quemero (2026-12-28). Leí `resources/views/`, `public/css/site.css` y los componentes
de este proyecto, y lo comparé con `../archivo-quemero/`. No toqué nada de ninguno de los dos. Donde dice
«AQ, CLAUDE.md: …» es el título del bloque `## …` en `../archivo-quemero/CLAUDE.md` (buscalo con `grep -n`).
Las clases van con `sa-`: el CSS ya está en tu `site.css`, porque lo copiaste entero.

Antes de empezar, dos cosas que mandan sobre todo lo de abajo:

- **Lo que Nico eligió acá manda sobre lo que hace AQ.** La cabecera azul (`x-cabecera-ficha`), la ficha técnica,
  la portada que rechazó y «nada de scroll horizontal» son decisiones de este proyecto. Abajo digo dónde chocan con
  el Design System, pero no te digo que las cambies sin preguntarle.
- **En AQ cada cambio visual se mostró antes en una muestra** (artifact o HTML con capturas) y Nico eligió. Seguí
  igual: no reemplaces un componente suyo sin mostrarle la alternativa.

---

## Prioridad 1 — Componentes de AQ que te faltan copiar

Tenés el CSS pero no el Blade. Casi todas las páginas que faltan se arman con estos. Copialos de
`../archivo-quemero/resources/views/components/` cambiando `aq-` por `sa-`:

| Componente | Qué es | Lo usan en AQ |
|---|---|---|
| `x-fichas` | Rejilla de cifras (`.sa-stats`, con `--grandes` y `--chicas`; cada ficha es `[rótulo, cifra, clase?, detalle?]`) | todas las fichas |
| `x-historial-tabla` | La tabla «registro» en recuadro: escudo, fila entera como enlace, encabezados que ordenan con `aria-sort` | `/historiales`, `/entrenadores`, `/arbitros`, extranjeros, desgloses |
| `x-goleadores` | Tabla de goleadores con foto (`.sa-goleadores-tabla`, `.sa-goltabla__foto`, `__nombre`, `__goles`, `__puesto`); sin foto, la silueta `user` con `.is-vacio` | ficha de edición, de año, del rival, `/penales` |
| `x-partidos-por-anio` | Acordeón por año (`<details>` nativo) en recuadro `.sa-anios`, cada año con el renglón `.sa-ledger` y el balance en color | fichas de jugador, DT, árbitro, estadio, rival |
| `x-tabla-posiciones` | Tabla con campeón ★, línea punteada de descenso, la fila propia con `--sa-selected`, clasificados con raya verde, zonas con `.sa-toggle` y leyenda | ficha de edición |
| `x-filtros-partidos` | Barra de filtros (`.sa-form--barra`): desplegables con sólo las opciones que tienen partidos | fichas y listados de partidos |
| `x-balance` | Fichas + regla V/E/D de 100 celdas | efemérides |

Con `x-tabla-posiciones` dejás de necesitar `.sa-fila-propia`: la fila propia es `.sa-posicion--propio` y ya está en
tu CSS (AQ, CLAUDE.md: «La tabla de posiciones, variante D»).

---

## Prioridad 2 — Lo tuyo que choca con el Design System

### `x-cabecera-ficha` frente a `.sa-perfil` (choca; decisión de Nico)

En AQ todas las fichas (jugador, DT, árbitro, estadio, rival, competencia, edición, año, XI, títulos, penales) usan
la misma cabecera `.sa-perfil`: un recuadro con la raya de color arriba (3 px), el nombre grande y al costado la ficha
de datos en `<dl>`. Las cifras **no** van en la cabecera: van debajo, en un solo bloque. Está en AQ, CLAUDE.md:
«Ficha de jugador, primera tanda» y «Revisión UX: tanda 1» y «tanda 2».

```html
<header class="sa-perfil">
  <div class="sa-perfil__principal">
    <p class="sa-kicker"><a href="/jugadores">Jugadores</a></p>
    <div class="sa-perfil__identidad">
      <img class="sa-perfil__foto" src="…" alt="…" width="132" height="165" referrerpolicy="no-referrer">  {{-- sólo si hay foto --}}
      <h1 class="sa-perfil__nombre">Nombre</h1>
    </div>
    <p class="sa-perfil__bajada">Una línea que dice algo nuevo (opcional)</p>
  </div>
  <aside class="sa-perfil__ficha" aria-labelledby="ficha">
    <p class="sa-perfil__rotulo" id="ficha">Ficha personal</p>
    <dl class="sa-perfil__datos"><div><dt>Nacimiento</dt><dd>…</dd></div>…</dl>
    {{-- con pocos datos: .sa-perfil__datos--compactos --}}
  </aside>
</header>
```

Tu `x-cabecera-ficha` choca en tres cosas:

1. **Dos rayas gruesas**: la franja de color de lado a lado más la raya celeste. En AQ la única raya gruesa de la
   pantalla es la de la cabecera (tanda 1).
2. **Las cifras en la cabecera y otra vez abajo**: en el jugador, PJ, goles y G-E-P van arriba y se repiten en el
   total de «Por competencia». En AQ hay un solo bloque de cifras por ficha (tanda 2).
3. **«Sin foto» escrito**: en AQ, sin foto no se dibuja nada en la ficha del jugador (AQ, CLAUDE.md: «La foto en la
   ficha del jugador»). La silueta se usa sólo en la tabla de goleadores (AQ, CLAUDE.md: «Siluetas para los escudos y
   las fotos que faltan»).

Como Nico la eligió, lo que propondría mostrarle es: mantener la franja, sacar «Sin foto» y no repetir las cifras
abajo. Si prefiere el estándar de AQ, se cambia por `.sa-perfil` + el bloque de la prioridad 3.

### `x-ficha-tecnica` (casi igual a `.sa-perfil__ficha`)

Hace lo mismo que el costado de `.sa-perfil`. Dos diferencias:

- **«Sin dato» en cada fila vacía**: AQ no dibuja la fila que falta. Lo que falta va junto, en una sola línea
  («Sin dato: árbitro y hora»), como el casillero `.is-sin-dato` de `x-ficha-partido` (AQ, CLAUDE.md: «Revisión UX,
  página por página: la ficha de partido»). Diez «Sin dato» seguidos en un jugador de 1910 son ruido.
- **Va en una columna aparte** (`.sa-columnas`): en AQ el costado está **adentro** de la cabecera, así el contenido usa
  todo el ancho. Con `.sa-columnas`, las tablas de la derecha quedan en ~600 px, que es justo lo que te obliga a
  esconder columnas en celular.

### `x-resultado` (la píldora Ganó / Empató / Perdió)

AQ decidió **no** poner un rótulo de texto para el resultado: se lee del marcador, teñido, y de la barra de 3 px al
costado de la fila (AQ, CLAUDE.md: «Convenciones de la UI» → «Sin badge de texto»). Donde hace falta una letra, es
V/D con `aria-label` (las series de eliminación directa). Tu tabla de «Sus partidos» del jugador sería un
`x-partidos-por-anio`, que ya trae el color, y la píldora sobra. **No seguro** si Nico la eligió en el mockup o la
agregaste vos.

### `.sa-pestanas` usado como filtro

En AQ `.sa-pestanas` son **saltos a secciones de la misma ficha** (Estadísticas · Títulos · Partidos), texto sobre una
raya fina y subrayado al pasar el mouse (AQ, CLAUDE.md: «Revisión UX, página por página: la ficha del rival»). Para
elegir una opción entre pocas, AQ usa `.sa-toggle` (por ejemplo, Ámbito en `/jugadores` o las zonas de una tabla), y
para filtros, la barra `.sa-form--barra` con desplegables. Usar la misma clase para dos cosas distintas confunde.

### `.sa-columnas`, `.sa-campeon`, `.sa-pila`

- **`.sa-columnas`**: ver `x-ficha-tecnica`.
- **`.sa-campeon`**: en AQ el campeón va en la ficha de datos de la cabecera («Campeón: …», con ★ si es el club) y en
  la tabla con la ★. Una tarjeta azul aparte es un estilo nuevo para un dato que ya tiene lugar. **No seguro** si Nico
  la eligió en el mockup (tu CLAUDE.md dice «diseños elegidos por Nico» para la copa).

### Sin scroll horizontal (está bien; AQ lo resolvió igual en la práctica)

Tu regla coincide con lo que AQ hace en las tablas nuevas: `.sa-historial__tabla` esconde columnas debajo de 640 px y
deja Nombre + 1 o 2 cifras. Lo secundario baja **debajo del nombre** con `.sa-historial__sub` (las banderas de
extranjeros: AQ, CLAUDE.md: «`/jugadores/extranjeros` rediseñado»). Usá eso en vez de `.sa-solo-ancho` cuando el dato
importa (club, competencia). La fila de partido (`x-partido-fila`) ya baja el nombre en dos líneas en celular.

---

## Prioridad 3 — Página por página

### Ficha del jugador (`/jugador/{slug}`), hecha

AQ, CLAUDE.md: «Ficha de jugador, primera tanda», «La foto en la ficha del jugador», «Revisión UX: tanda 2».

Orden en AQ:
1. Cabecera `.sa-perfil`.
2. `.sa-pestanas` (saltos a Estadísticas · Títulos · Partidos; Títulos sólo si tiene).
3. Un solo bloque de cifras:

```html
<x-seccion id="estadisticas" title="Trayectoria">
  <div class="sa-trayectoria">
    <x-fichas class="sa-stats--grandes" :fichas="[['Partidos', 19], ['Goles', 7]]" />
    <x-fichas class="sa-stats--chicas" :fichas="[['Titular', …], ['Ingresó', …]]" />
  </div>
  <div class="sa-resultados">
    <div class="sa-resultados__cabeza"> … <span class="sa-resultados__nota">puntos posibles</span></div>
    <ul class="sa-balance__bar" aria-hidden="true">…100 celdas…</ul>
    <x-fichas class="sa-stats--chicas" :fichas="[['Ganados',8],['Empatados',4],['Perdidos',7]]" />
  </div>
</x-seccion>
```

4. «Por competencia» y «Por rival»: en AQ son `x-historial-tabla` en `x-recuadro` (o `.sa-desglose`, que junta las
   dos en un solo recuadro con las columnas alineadas; AQ, CLAUDE.md: «La ficha del rival, más liviana»).
5. Los partidos: `x-recuadro` con `x-filtros-partidos` adentro y `x-partidos-por-anio` (los años arrancan cerrados).

### Ficha del rival (`/rival/{slug}`), hecha

AQ, CLAUDE.md: «La ficha del rival (`/historial/{slug}`), como la referencia», «La ficha del rival, más liviana»,
«Traspasos directos en la ficha del rival», «La ficha del rival muestra la diferencia de partidos».

- Cabecera: «Argentina vs. X», con el escudo (bandera, acá), y al costado el primer y el último partido.
- Pestañas: Resumen · Desglose · Partidos · Goleadores.
- **Resumen**: tres cifras grandes (Partidos, Efectividad por época, Diferencia V-D teñida por su signo con `.sa-dif`)
  + `.sa-resultados` con los goles a favor y en contra.
- **Rachas**: `.sa-rachas`, seis celdas en tres columnas:

```html
<dl class="sa-rachas"><div class="sa-rachas__celda"><dt>Mayor goleada</dt>
  <dd class="sa-rachas__valor">7-0</dd><dd class="sa-rachas__detalle">12/05/1925</dd></div>…</dl>
```

- **Desglose**: `.sa-desglose`, con la condición (local, visitante, neutral) y la competencia en un recuadro. Las
  competencias con un solo partido van juntas en «Otras competencias (N)».
- **Partidos**: el acordeón por año. **Goleadores**: `x-goleadores`, 5 primeros.
- Tu «Mano a mano» al costado (mayor victoria, peor derrota, en Argentina) es lo que AQ pone en `.sa-rachas`.

### Ficha de una edición (`/copa/{competencia}/{año}`), hecha

AQ, CLAUDE.md: «`/competencia/{competencia}/{edicion}` rediseñada».

- Cabecera `.sa-perfil` con migas, edición anterior y siguiente debajo del nombre (`.sa-periodo__nav`), y al costado:
  Competencia, Temporada, Se jugó, Estado y Campeón.
- Resumen: Partidos jugados (sólo con resultado), Efectividad por época, Diferencia de gol + `.sa-resultados`.
- `x-goleadores`; «Próximos partidos» sólo si quedan; «Partidos disputados» en `x-recuadro` con
  `x-partido-fila :torneo="false"`; la tabla con `x-tabla-posiciones`; el cuadro final con `x-llave` (sólo horizontal;
  ronda por ronda cuando no entra: AQ, CLAUDE.md: «El cuadro final: sólo horizontal»).

### Ficha de una competencia (`/copa/{competencia}`), hecha

AQ, CLAUDE.md: «`/competencias` rediseñado», «`/records` con selector y `/competencia/{slug}` rediseñada».
Cabecera con `.sa-perfil__datos--compactos`; Ediciones, Títulos, Partidos y Efectividad; y «Historial por edición» en
el recuadro de años (`.sa-competencia__ediciones`), con ★ en las que ganó.

### Listados (`/jugadores`, `/rivales`, `/copas`), hechos

- **`/jugadores`**: AQ, CLAUDE.md: «`/jugadores` rediseñado y `<x-recuadro>`». Arriba, el acceso destacado
  `.sa-acceso`; después, el registro en `x-recuadro` con la cifra a la derecha, con `.sa-registro` (`__head`, `__fila`,
  `__puesto` en dos cifras, `__nombre`, `__cifra`) o `x-historial-tabla`. Paginado de a 50 con `x-paginacion :folios`.
- **`/rivales`**: es el `/historiales` de AQ: `x-historial-tabla` (Rival, PJ en negrita, G, E, P, Dif. V-D), con el
  orden desde los encabezados (sin desplegable «Ordenar por») y el filtro de competencia con la cantidad entre
  paréntesis (AQ, CLAUDE.md: «`/historiales` rediseñado»).
- **`/copas`**: es el `/competencias` de AQ: «Temporada actual» como `.sa-enlaces` (nombre, detalle gris, chevron) y
  las competencias en `.sa-desplegable` por grupo.

### Portada (pendiente; ⚠ Nico rechazó tu «tapa de diario»)

AQ usa justamente la tapa de diario (`.sa-portada`): **no la copies**. De la portada de AQ sirve lo que no es la tapa
(AQ, CLAUDE.md: «Revisión UX: tanda 3»): lo vivo arriba (últimos y próximos partidos lado a lado en `x-recuadro`, con
`.sa-fixtures--compacto`; efemérides «Un día como hoy») y el índice de secciones al pie, sin números ni «Próximamente»
(`x-indice`). Sin lema (AQ, CLAUDE.md: «La portada, sin lema»). **No seguro** qué rechazó Nico de tu propuesta: si fue
la tapa o el top 5. Preguntale antes de mostrarle otra.

### Técnicos (`/tecnicos`, `/tecnico/{slug}`), pendiente

AQ, CLAUDE.md: «`/entrenadores` y `/entrenador/{slug}` rediseñados», «Fotos de los directores técnicos».
- **Listado**: buscador y `x-historial-tabla` (# · Entrenador · Partidos dirigidos · Títulos), ordenable, de a 50,
  sin notas de cobertura.
- **Ficha**: `.sa-perfil` con foto y nacimiento al costado; Partidos dirigidos, Efectividad por época y Títulos
  obtenidos (sólo si tiene); `.sa-resultados` con puntos posibles; títulos en `.sa-desplegable` (`.sa-titulos`). El
  título se le cuenta al DT del último partido de la edición.
- ⛔ **Sin «ciclos»**: Nico los sacó porque daban mal.
- Si fue jugador: el costado dice «Jugador-entrenador · Jugó N de los M partidos que dirigió», con el enlace (AQ,
  CLAUDE.md: «Jugador-entrenador en la ficha del DT»).

### Goleadores, pendiente

AQ, CLAUDE.md: «`/goleadores` rediseñado». Toggle de ámbito (sólo si hay dos), Competencia, buscador; el registro en
`x-recuadro` (puesto en dos cifras, goles en negrita, partidos en gris). La cobertura, al pie y sólo si faltan autores.

### Árbitros (`/arbitros`, `/arbitro/{slug}`), pendiente

AQ, CLAUDE.md: «`/arbitros` y `/arbitro/{slug}` rediseñados», «Revisión UX: árbitros, goleadores y amistosos».
Listado con la tabla compacta `.sa-historial__tabla--lista` (número chico, nombre a todo el ancho, partidos al borde).
Ficha: `.sa-perfil`, Partidos dirigidos y Efectividad, `.sa-resultados` y el acordeón de partidos. Las cifras son
de todo lo que dirigió; los filtros recortan sólo la lista.

### Estadios, pendiente

AQ, CLAUDE.md: «`/estadios` rediseñado: por país, por provincia y por club». Portada con `.sa-toggle` Por país /
Por provincia y renglones `.sa-ledger` (bandera o contorno de provincia, «N estadios · N partidos»,
`.sa-estadios__cifras`). Ficha: `.sa-perfil` con el escudo del dueño o el sello (`x-sello-cancha`), Partidos y
Efectividad, desgloses «Por condición» y «Por competencia», y los partidos.

### Clubes (`/clubes`, `/club/{slug}`), pendiente

No hay un equivalente exacto en AQ (**no seguro**). Lo más parecido es `/estadios/club/{slug}` (renglones con escudo)
para el listado y la ficha del rival para la ficha: `.sa-perfil` + cifras + `x-historial-tabla` de jugadores
(Jugador, PJ, Goles, Período).

### Récords y curiosidades, pendiente

AQ, CLAUDE.md: «`/records`: récords y curiosidades», «`/records`: el índice al costado vuelve en pantalla ancha».
Desde 900 px, el índice de rankings al costado (`.sa-records__indice`, grupos `.sa-records__grupo`, el elegido teñido,
sticky); debajo de 900 px, un selector de ranking (`.sa-records__solo-movil`) en lugar del índice. Cada ranking en
`x-recuadro`, de a 25, con la misma fila (nombre, sub, extra, cifra; `.sa-records__cifra`, `.sa-records__sub` para
duraciones en dos renglones).

### Fuentes, pendiente

En AQ las fuentes van al pie de cada ficha como etiquetas en una fila, con el ícono `external-link` (AQ, CLAUDE.md:
«Ficha de partido: tanda, cronología, formaciones y fuentes en caja») y en la ficha del jugador (`FuentesDeJugador`).
La página general es `/creditos`. Del buscador general no hay equivalente en AQ (**no seguro**).

---

## Prioridad 4 — Lo que Nico rechazó en AQ (no repetir)

- Bajadas que repiten el título o explican cómo usar la página («Cada nombre lleva a su ficha», «Ordenado por goles»)
  (AQ, CLAUDE.md: «Menos textos aclaratorios», «Revisión UX: los detalles sueltos»).
- Avisos de cobertura donde casi no falta nada; cuando van, al pie y en letra chica.
- La barra chica V/E/D en cada año del acordeón («no me gustó la barrita esa»).
- Plegar los filtros en celular («no ocultes los filtros en mobile»).
- Fondos de color en la tabla de posiciones (eligió ★, línea de descenso y fondo sólo para la fila propia).
- El rojo (el acento, acá el azul) para contar: los números van en tinta y negrita; el acento marca, no cuenta
  (AQ, CLAUDE.md: «Revisión UX: el rojo marca, no cuenta»).
- Monogramas con iniciales para el escudo que falta (va una silueta, o nada en listados ajenos).
- Lema en la portada.
- La píldora con círculo de color en las flechas anterior/siguiente («algo más sobrio»).
- «Completitud» y «Qué falta en este partido» en la ficha de partido; las marcas de confianza a la vista.
- En una serie: «Ganador: …» en la franja, «1 partido» en una serie de un partido, «Todos los cruces vs X».
- La columna «Categoría» en títulos y la columna «Ver historial» en el fixture (el rival ya enlaza).
- Los ciclos de DT.

---

## Prioridad 5 — Filtros en vivo

En AQ: `public/js/filtros-vivos.js`, cargado con `defer` en `layouts/site.blade.php` (AQ, CLAUDE.md: «Filtros en vivo,
sin recargar»).

- **A qué aplica**: todo `<form class="sa-form--filtros">` o `sa-form--indice` que sea **GET**. Un `<select>` filtra
  al cambiar; un buscador, 350 ms después de la última tecla.
- **Qué hace**:
  - trae la página por `fetch` y reemplaza sólo `main.sa-shell`;
  - cambia la URL con `pushState`, o `replaceState` mientras se escribe, para no llenar el historial;
  - conserva el valor, el foco y el cursor del campo activo;
  - atrás y adelante recargan sólo si cambió la ruta o los filtros (saltar a un `#ancla` no recarga);
  - el «Limpiar» es un `a.is-suave` adentro del form.
- **Sin JS**: el script pone `sa-js-filtros` en `<html>` y el CSS esconde el botón «Filtrar» sólo entonces. Sin JS, el
  formulario anda con su botón. Si el `fetch` falla, cae a la navegación normal.
- **CSP**: nada en línea. El script es un archivo; tu layout ya tiene `<main class="sa-shell" id="contenido">`.

Para adaptarlo:

1. Copiá el archivo cambiando `aq-` por `sa-` (selectores, `main.sa-shell` y la clase de `<html>`).
2. Pasá tus filtros de enlaces (`?orden=`, `?donde=`, `?plantel=`) a un `<form method="get" class="sa-form
   sa-form--filtros sa-form--barra">` con `<select>` y un botón «Filtrar». El script no intercepta enlaces sueltos,
   sólo formularios y el «Limpiar». Para el orden de una tabla, AQ no usa filtro: usa los encabezados de
   `x-historial-tabla`, que son enlaces normales.
3. **Sin scroll horizontal**: la barra ya se adapta, porque `.sa-form--barra` pasa a dos columnas en celular y el
   «Orden» ocupa el ancho cuando queda solo. Nico pidió que los filtros no se plieguen en celular, así que van a la
   vista.
4. Si querés filtros en una ficha con años abiertos por defecto, mirá `public/js/anios-perezosos.js` (AQ, CLAUDE.md:
   «Decisiones del paquete D»): carga cada año al abrirlo. Sólo hace falta con cientos de partidos.

---

## Lo que no pude confirmar

- Si `x-resultado`, `.sa-campeon` y `.sa-pestanas` como filtro los eligió Nico en tu mockup o los agregaste vos.
- Qué rechazó Nico de tu portada.
- Si `/clubes` y el buscador tienen equivalente en AQ: no encontré ninguno.
- No abrí tus páginas en el navegador: comparé el código.
