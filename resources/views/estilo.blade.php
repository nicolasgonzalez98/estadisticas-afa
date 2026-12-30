@extends('layouts.site')

@section('title', 'Design System — Estadísticas Selección Argentina')
@section('description', 'Los tokens y los componentes del sitio, en todos sus estados.')
@section('robots', 'noindex')

@php
    // Los ejemplos de esta página llevan nombres sintéticos a propósito («Jugador de ejemplo»,
    // «Competencia de ejemplo»), para que nadie los confunda con datos cargados. Un dato inventado
    // adentro del archivo sería la peor violación de la regla dura.
    $colores = [
        'paper' => 'fondo papel', 'paper-2' => 'papel elevado', 'ink' => 'tinta',
        'ink-2' => 'tinta media', 'ink-soft' => 'tinta suave', 'accent' => 'acento',
        'accent-ink' => 'acento hover', 'accent-soft' => 'acento fondo', 'selected' => 'lo elegido',
        'masthead-bg' => 'banda azul noche', 'masthead-stripe' => 'raya celeste (nunca texto)',
        'rule' => 'regla', 'rule-soft' => 'regla suave', 'hover' => 'hover', 'ok' => 'confirmado',
        'warn' => 'probable', 'doubt' => 'dudoso',
    ];
@endphp

@section('content')

    <article class="sa-head">
        <p class="sa-kicker">Documento interno</p>
        <div class="sa-prose">
            <h1 class="sa-score__club">Design System</h1>
            <p>
                Esta página no es parte del archivo: es la herramienta que hace <strong>verificable</strong>
                que todas las páginas usen el mismo sistema. Es el de Archivo Quemero, copiado sin
                rediseñar: cambian el prefijo de las clases (<code>sa-</code>) y la paleta
                («Azul noche»).
            </p>
            <p>
                Dirección visual: <strong>hemeroteca</strong>. No hay tarjetas: la jerarquía se hace con
                reglas horizontales y aire, como en el papel. Serif en los títulos y el resultado, sans en
                los datos densos, y numerales tabulares en todo lo que sea número.
            </p>
            @unless ($hayPartidos)
                <p class="sa-meta">La base está vacía: los componentes se muestran con ejemplos sintéticos.</p>
            @endunless
        </div>
    </article>

    {{-- ---------- Color ---------- --}}
    <x-seccion title="Color" note="Un solo acento: el azul. El protagonista es el dato, no la marca. Todos los colores son tokens: ninguno se escribe suelto en una vista.">
        <ul class="sa-swatches">
            @foreach ($colores as $token => $uso)
                <li>
                    <div class="sa-swatch__chip sa-swatch--{{ $token }}"></div>
                    <p class="sa-swatch__name">--sa-{{ $token }}</p>
                    <p class="sa-swatch__name">{{ $uso }}</p>
                </li>
            @endforeach
        </ul>
        <p class="sa-footnote">
            ⛔ El celeste (<code>--sa-masthead-stripe</code>) mide 2,41:1 sobre blanco y hace falta 4,5:1
            para leer: va sólo como raya o relleno, nunca como color de texto.
        </p>
    </x-seccion>

    {{-- ---------- Contraste ---------- --}}
    <x-seccion title="Contraste, medido"
               note="No es una tabla escrita a mano: mide los colores REALMENTE aplicados en esta página. Si alguien toca un token y rompe el contraste, se ve acá. Probalo en claro y en oscuro.">
        <x-tabla caption="Contraste de los pares críticos del sistema.">
            <thead>
                <tr>
                    <th>Par</th>
                    <th>Muestra</th>
                    <th class="is-num">Contraste</th>
                    <th>Veredicto</th>
                </tr>
            </thead>
            <tbody id="sa-contraste">
                <tr data-fg="--sa-ink" data-bg="--sa-paper">
                    <td>Texto principal</td>
                    <td><span class="sa-contraste__muestra sa-cpar--texto">Aa</span></td>
                    <td class="is-num" data-ratio>—</td>
                    <td data-veredicto></td>
                </tr>
                <tr data-fg="--sa-ink-soft" data-bg="--sa-paper">
                    <td>Texto secundario</td>
                    <td><span class="sa-contraste__muestra sa-cpar--secundario">Aa</span></td>
                    <td class="is-num" data-ratio>—</td>
                    <td data-veredicto></td>
                </tr>
                <tr data-fg="--sa-accent" data-bg="--sa-paper">
                    <td>Enlace</td>
                    <td><span class="sa-contraste__muestra sa-cpar--enlace">Aa</span></td>
                    <td class="is-num" data-ratio>—</td>
                    <td data-veredicto></td>
                </tr>
                <tr data-fg="#ffffff" data-bg="--sa-masthead-bg" data-grande="1">
                    <td>Banda · el nombre <span class="sa-player__note">(texto grande)</span></td>
                    <td><span class="sa-contraste__muestra sa-cpar--marca">Aa</span></td>
                    <td class="is-num" data-ratio>—</td>
                    <td data-veredicto></td>
                </tr>
                <tr data-fg="--sa-on-masthead" data-bg="--sa-masthead-bg">
                    <td>Banda · la bajada</td>
                    <td><span class="sa-contraste__muestra sa-cpar--bajada">Aa</span></td>
                    <td class="is-num" data-ratio>—</td>
                    <td data-veredicto></td>
                </tr>
                <tr data-fg="--sa-ink" data-bg="--sa-selected">
                    <td>Texto sobre lo elegido</td>
                    <td><span class="sa-contraste__muestra sa-cpar--elegido">Aa</span></td>
                    <td class="is-num" data-ratio>—</td>
                    <td data-veredicto></td>
                </tr>
                <tr data-fg="--sa-ok" data-bg="--sa-ok-soft">
                    <td>Badge «confirmado»</td>
                    <td><span class="sa-contraste__muestra sa-cpar--ok">Aa</span></td>
                    <td class="is-num" data-ratio>—</td>
                    <td data-veredicto></td>
                </tr>
                <tr data-fg="--sa-doubt" data-bg="--sa-doubt-soft">
                    <td>Badge «dudoso»</td>
                    <td><span class="sa-contraste__muestra sa-cpar--doubt">Aa</span></td>
                    <td class="is-num" data-ratio>—</td>
                    <td data-veredicto></td>
                </tr>
            </tbody>
        </x-tabla>
    </x-seccion>

    {{-- ---------- Tipografía ---------- --}}
    <x-seccion title="Tipografía" note="Pila del sistema para todo, menos el nombre del sitio, que va en Playfair Display SC alojada acá.">
        <div class="sa-spec">
            <p class="sa-spec__label">Titular — sólo el nombre del sitio</p>
            <p class="sa-portada__nombre">Estadísticas <span class="sa-portada__acento">Selección Argentina</span></p>
        </div>
        <div class="sa-spec">
            <p class="sa-spec__label">Serif — títulos, resultado, números grandes</p>
            <p class="sa-score__club">Equipo de ejemplo 2 – 1 Otro equipo</p>
        </div>
        <div class="sa-spec">
            <p class="sa-spec__label">Sans — datos densos y prosa</p>
            <p class="sa-prose">Formación inicial, goles, minutos, tarjetas y fuentes.</p>
        </div>
        <div class="sa-spec">
            <p class="sa-spec__label">Numerales tabulares — las columnas tienen que alinear</p>
            <x-tabla caption="Ejemplo sintético: no son datos del archivo.">
                <thead>
                    <tr><th>Equipo</th><th class="is-num">PJ</th><th class="is-num">GF</th><th class="is-num">GC</th></tr>
                </thead>
                <tbody>
                    <tr><td>Equipo de prueba A</td><td class="is-num">34</td><td class="is-num">111</td><td class="is-num">9</td></tr>
                    <tr><td>Equipo de prueba B</td><td class="is-num">8</td><td class="is-num">7</td><td class="is-num">44</td></tr>
                </tbody>
            </x-tabla>
        </div>
    </x-seccion>

    {{-- ---------- Estados ---------- --}}
    <x-seccion title="Estados" note="Definidos por token, nunca por pantalla. Pasá el mouse y tabulá con el teclado para verlos.">
        <div class="sa-spec">
            <p class="sa-spec__label">Hover y foco</p>
            <p class="sa-demo">
                <a href="{{ route('styleguide') }}">Un enlace (hover y focus-visible)</a>
                <button type="button">Un botón</button>
                <button type="button" disabled>Un botón deshabilitado</button>
            </p>
        </div>
        <div class="sa-spec">
            <p class="sa-spec__label">Carga — el esqueleto tiene la forma del dato que viene</p>
            <span class="sa-skeleton">cargando el nombre del jugador</span>
        </div>
        <div class="sa-spec">
            <p class="sa-spec__label">Hover de fila (listas y tablas)</p>
            <ul class="sa-players">
                <li><span class="sa-shirt">1</span><span class="sa-player__name">Jugador de ejemplo</span></li>
                <li><span class="sa-shirt">10</span><span class="sa-player__name">Otro jugador de ejemplo</span></li>
            </ul>
        </div>
    </x-seccion>

    {{-- ---------- x-dato ---------- --}}
    <x-seccion title="Componente: dato" note="El componente central del archivo. Un dato que no existe se DICE, nunca se dibuja como 0 ni como guion.">
        <ul class="sa-players">
            <li><span class="sa-player__name">Con valor</span><x-dato value="12.500" /></li>
            <li><span class="sa-player__name">Con valor y sufijo</span><x-dato value="12.500" suffix=" (estimado)" /></li>
            <li><span class="sa-player__name">Sin valor (NULL)</span><x-dato :value="null" /></li>
            <li><span class="sa-player__name">Sin valor, texto propio</span><x-dato :value="null" empty="s/d" /></li>
        </ul>
        <p class="sa-footnote">
            Un <code>0</code> de público significa que no fue nadie a la cancha. «Sin dato» significa
            que no lo sabemos. El archivo no confunde las dos cosas.
        </p>
    </x-seccion>

    {{-- ---------- Badges ---------- --}}
    <x-seccion title="Badges de estado"
               note="Verde lo que está, naranja lo que falta, neutro lo que es trabajo pendiente.">
        <p class="sa-demo">
            <span class="sa-badge sa-badge--disponible">disponible</span>
            <span class="sa-badge sa-badge--en-camino">en camino</span>
            <span class="sa-badge sa-badge--sin-dato">falta el dato</span>
        </p>
    </x-seccion>

    {{-- ---------- x-recuadro ---------- --}}
    <x-seccion title="Componente: recuadro de un registro"
               note="`<x-recuadro>`: título, cifra a la derecha y una bajada opcional; adentro va el listado (lo van a usar jugadores, técnicos, clubes y rivales). Cifras de ejemplo.">
        <x-recuadro titulo="Registro de jugadores" cifra="2 jugadores en el registro">
            <x-slot:bajada>Ordenado por partidos jugados.</x-slot:bajada>
            <ul class="sa-registro">
                <li class="sa-registro__head">
                    <span class="sa-registro__puesto" aria-hidden="true">#</span>
                    <span class="sa-registro__nombre">Jugador</span>
                    <span class="sa-registro__cifra">Partidos</span>
                    <span class="sa-registro__cifra">Goles</span>
                </li>
                <li class="sa-registro__fila">
                    <span class="sa-registro__puesto">01</span>
                    <span class="sa-registro__nombre"><a class="sa-enlace-sobrio" href="#">Jugador de ejemplo</a></span>
                    <span class="sa-registro__cifra">120</span>
                    <span class="sa-registro__cifra is-secundaria">14</span>
                </li>
                <li class="sa-registro__fila">
                    <span class="sa-registro__puesto">02</span>
                    <span class="sa-registro__nombre"><a class="sa-enlace-sobrio" href="#">Otro jugador</a></span>
                    <span class="sa-registro__cifra">98</span>
                    <span class="sa-registro__cifra is-secundaria">0</span>
                </li>
            </ul>
        </x-recuadro>
    </x-seccion>

    {{-- ---------- x-historial-tabla + barra de filtros ---------- --}}
    <x-seccion id="registro-ordenable" title="Componente: registro ordenable y barra de filtros"
               note="Copiados de Archivo Quemero. La barra (`.sa-form--filtros.sa-form--barra`) va adentro del recuadro, de borde a borde, y filtra sin recargar con public/js/filtros-vivos.js; sin JavaScript anda con su botón. Los encabezados de la tabla ordenan (el activo, con su flecha y `aria-sort`). En pantalla angosta quedan el nombre, PJ y Dif. G-P, y lo demás baja debajo del nombre (`.sa-historial__sub`). /rivales usa `<x-historial-tabla>`; /jugadores, las mismas clases. Cifras de ejemplo.">
        <x-historial-tabla :filas="App\Support\EjemplosDeEstilo::historial()" :filtros="['orden' => 'partidos']" titulo="Registro de ejemplo">
            Una línea opcional que dice sobre qué está contada la tabla.
            <x-slot:barra>
                <form class="sa-form sa-form--filtros sa-form--barra" method="get" action="{{ route('styleguide') }}">
                    <div class="sa-campo">
                        <label class="sa-label" for="sa-demo-barra-competencia">Competencia</label>
                        <select class="sa-select" id="sa-demo-barra-competencia">
                            <option>Todas las competencias</option>
                            <option>Competencia de ejemplo (12)</option>
                        </select>
                    </div>
                    <div class="sa-campo">
                        <label class="sa-label" for="sa-demo-barra-busqueda">Buscar jugador</label>
                        <input class="sa-select sa-input" type="search" id="sa-demo-barra-busqueda" placeholder="Nombre o apellido…">
                    </div>
                    <button class="sa-boton" type="button">Buscar</button>
                    <a class="sa-boton is-suave" href="{{ route('styleguide') }}">Limpiar</a>
                </form>
            </x-slot:barra>
        </x-historial-tabla>
        <x-historial-tabla :filas="collect()" titulo="Sin resultados" />
    </x-seccion>

    {{-- ---------- .sa-enlaces + .sa-desplegable ---------- --}}
    <x-seccion title="Lista de enlaces y desplegable"
               note="`.sa-enlaces`: un renglón por destino con detalle gris y chevron (todo el renglón es el enlace). `.sa-desplegable`: un <details> nativo con título, cifra y chevron que gira. Arranca cerrado en toda la app (✔ Nico, 2026-12-29); sólo /estadios abre los países con resultados cuando se busca.">
        <div class="sa-spec">
            <p class="sa-spec__label">Lista de enlaces</p>
            <ul class="sa-enlaces">
                <li><a href="#"><span class="sa-enlaces__nombre">Competencia de ejemplo <span class="sa-badge sa-badge--disponible">disponible</span></span><span class="sa-enlaces__detalle">3 ediciones</span><span class="sa-enlaces__chevron" aria-hidden="true"></span></a></li>
                <li><a href="#"><span class="sa-enlaces__nombre">Otra competencia de ejemplo</span><span class="sa-enlaces__detalle">1 edición</span><span class="sa-enlaces__chevron" aria-hidden="true"></span></a></li>
            </ul>
        </div>
        <div class="sa-spec">
            <p class="sa-spec__label">Desplegables (arrancan cerrados en toda la app)</p>
            <details class="sa-desplegable">
                <summary class="sa-desplegable__head">
                    <span class="sa-desplegable__chevron" aria-hidden="true"></span>
                    <h2 class="sa-desplegable__titulo">Grupo de ejemplo</h2>
                    <span class="sa-desplegable__cifra"><strong>1</strong> competencia</span>
                </summary>
                <ul class="sa-enlaces">
                    <li><a href="#"><span class="sa-enlaces__nombre">Competencia de ejemplo</span><span class="sa-enlaces__detalle">3 ediciones · 9 partidos</span><span class="sa-enlaces__chevron" aria-hidden="true"></span></a></li>
                </ul>
            </details>
            <details class="sa-desplegable">
                <summary class="sa-desplegable__head">
                    <span class="sa-desplegable__chevron" aria-hidden="true"></span>
                    <h2 class="sa-desplegable__titulo">Otro grupo</h2>
                    <span class="sa-desplegable__cifra"><strong>1</strong> competencia</span>
                </summary>
                <ul class="sa-enlaces">
                    <li><a href="#"><span class="sa-enlaces__nombre">Otra competencia de ejemplo</span><span class="sa-enlaces__detalle">1 edición · 2 partidos</span><span class="sa-enlaces__chevron" aria-hidden="true"></span></a></li>
                </ul>
            </details>
        </div>
    </x-seccion>

    {{-- ---------- x-bandera ---------- --}}
    <x-seccion title="Componente: bandera"
               note="Decorativa y siempre pegada al nombre del país: nunca sola, para que un dibujo no sea la única forma de leer el dato. La van a usar los rivales y el país organizador de cada torneo.">
        <div class="sa-spec">
            <p class="sa-spec__label">Un país — <code>public/banderas/{codigo}.svg</code>, vendorizadas desde flag-icons (MIT)</p>
            <p class="sa-demo">
                <span class="sa-nacionalidades__item"><x-bandera codigo="AR" /> Argentina</span>
                <span class="sa-nacionalidades__item"><x-bandera codigo="UY" /> Uruguay</span>
            </p>
        </div>
        <div class="sa-spec">
            <p class="sa-spec__label">Sin bandera cargada — sólo el nombre: no rompe ni deja un cuadrado vacío</p>
            <p class="sa-demo">
                <span class="sa-nacionalidades__item"><x-bandera codigo="ZZ" /> (código sin bandera)</span>
            </p>
        </div>
    </x-seccion>

    {{-- ---------- Marcas y rótulos ---------- --}}
    <x-seccion title="Marcas y rótulos"
               note="Las piezas chicas que aparecen adentro de otras: el rótulo de un grupo, el minuto, la marca de un gol, el DT al pie de una formación.">
        <div class="sa-spec">
            <p class="sa-spec__label">Rótulo de grupo — abre una rejilla o una lista, y no compite con el título</p>
            <p class="sa-rotulo">Cómo participó</p>
        </div>
        <div class="sa-spec">
            <p class="sa-spec__label">Minuto, marca y capitán — dentro de una formación o de un gol</p>
            <p class="sa-demo">
                <span class="sa-minute">66'</span>
                <span class="sa-marca" title="De penal">pen</span>
                <span class="sa-cap" title="Capitán">C</span>
            </p>
        </div>
        <div class="sa-spec">
            <p class="sa-spec__label">Pie de dato — el neutro y el que avisa que algo falta</p>
            <p class="sa-dt"><span class="sa-dt__label">DT:</span> Técnico de ejemplo</p>
            <p class="sa-meta">Dato tomado de la fuente citada.</p>
            <p class="sa-meta sa-meta--alerta">Falta la fuente de este dato.</p>
        </div>
    </x-seccion>

    {{-- ---------- Controles de formulario ---------- --}}
    <x-seccion title="Controles de formulario"
               note="Todos los controles del sitio, juntos. Si dos buscadores no se ven iguales, se ve acá.">
        <div class="sa-spec">
            <p class="sa-spec__label">Campo de texto, desplegable y botones — misma caja, mismo alto de toque</p>
            <div class="sa-form sa-form--filtros">
                <div class="sa-campo">
                    <label class="sa-label" for="sa-demo-buscar">Buscar en el archivo</label>
                    <input class="sa-input" type="search" id="sa-demo-buscar" placeholder="Buscar jugador por nombre…">
                </div>
                <div class="sa-campo">
                    <label class="sa-label" for="sa-demo-select">Competencia</label>
                    <select class="sa-select" id="sa-demo-select">
                        <option>Todas las competencias</option>
                        <option>Competencia de ejemplo</option>
                    </select>
                </div>
                <button class="sa-boton" type="button">Buscar</button>
                <a class="sa-boton is-suave" href="{{ route('styleguide') }}">Limpiar</a>
            </div>
        </div>

        <div class="sa-spec">
            <p class="sa-spec__label">Toggle — lo elegido se tiñe del acento, como todo lo seleccionado. Es la forma que va a tomar el selector de categoría</p>
            <div class="sa-controles">
                <div class="sa-campo">
                    <span class="sa-label" id="sa-demo-toggle">Categoría</span>
                    <div class="sa-toggle" role="group" aria-labelledby="sa-demo-toggle">
                        <span class="sa-toggle__opcion is-active" aria-current="true">Mayor</span>
                        <a class="sa-toggle__opcion" href="{{ route('styleguide') }}">Olímpica</a>
                        <a class="sa-toggle__opcion" href="{{ route('styleguide') }}">Sub-20</a>
                    </div>
                </div>
            </div>
        </div>
    </x-seccion>

    {{-- ---------- x-paginacion ---------- --}}
    <x-seccion title="Componente: paginación"
               note="Anterior / Siguiente y dónde estás, nada más. Sin tira de números: con cien páginas ocupa más que el contenido.">
        <x-paginacion :paginator="$paginaDelMedio" />

        <div class="sa-spec">
            <p class="sa-spec__label">En la primera página — el botón sigue estando, deshabilitado</p>
            <x-paginacion :paginator="$primeraPagina" />
        </div>

        <div class="sa-spec">
            <p class="sa-spec__label">Con folios (`:folios="true"`) — sólo donde saltar a una página tiene sentido</p>
            <x-paginacion :paginator="$paginaLejana" label="jugadores" :folios="true" />
        </div>
    </x-seccion>

    {{-- ---------- x-vacio ---------- --}}
    <x-seccion title="Componente: estado vacío" note="Acá no es un error: es la mitad del archivo. Dice qué falta y cómo se podría conseguir.">
        <x-vacio title="Todavía no hay formaciones de este partido">
            Ninguna de las fuentes consultadas publica los once de este partido. Si tenés el diario, la
            revista o el libro donde figuran, se pueden cargar citando la fuente.
        </x-vacio>
    </x-seccion>

    {{-- ---------- Portada ---------- --}}
    <x-seccion id="secciones" title="Componente: secciones de la portada"
               note="La portada es un directorio (✔ Nico, 2026-12-29): cada sección es una tarjeta que entera es el enlace, con su cifra contada igual que en su página. Dos columnas en el celular, cuatro a lo ancho; la principal ocupa dos. Cifras de ejemplo.">
        <x-secciones :secciones="[
            ['nombre' => 'Sección principal', 'href' => route('styleguide'), 'cifra' => 1234, 'rotulo' => 'partidos', 'detalle' => 'el detalle va en gris', 'principal' => true],
            ['nombre' => 'Otra sección', 'href' => route('styleguide'), 'cifra' => 12, 'rotulo' => 'rótulo de la cifra', 'detalle' => 'con detalle'],
            ['nombre' => 'Sin detalle', 'href' => route('styleguide'), 'cifra' => 1, 'rotulo' => 'rótulo en partidos oficiales'],
        ]" />
    </x-seccion>

    {{-- ---------- Partidos (chunk 1.3) ---------- --}}
    <x-seccion id="selector-categoria" title="Componente: selector de categoría"
               note="Filtro de cada listado (docs/mapa-del-sitio.md). Son enlaces: cada categoría tiene su dirección. Sólo muestra las categorías con datos; con una sola, no aparece.">
        <x-selector-categoria :categorias="$categoriasDeEjemplo" :actual="App\Enums\Category::Mayor" :ruta="fn (array $p) => '#'" />
    </x-seccion>

    <x-seccion title="Índice de años"
               note="/partidos: un renglón por año. El balance cuenta sólo los oficiales, y sin resultados oficiales no se dibuja: «0 victorias» se leería como que nunca ganó.">
        <ul class="sa-ledger sa-ledger--recuadro">
            @foreach ($indiceDeAnios as $fila)
                <li>
                    <a href="#">
                        <span class="sa-ledger__flecha" aria-hidden="true">→</span>
                        <span class="sa-ledger__periodo">{{ $fila['anio'] }}</span>
                        <span class="sa-ledger__regla" aria-hidden="true"></span>
                        <span class="sa-ledger__total">
                            <strong>{{ $fila['total'] }}</strong> {{ $fila['total'] === 1 ? 'partido' : 'partidos' }}
                            @if ($fila['noOficiales'] > 0)
                                <span class="sa-event__meta">· {{ $fila['noOficiales'] }} no oficial</span>
                            @endif
                        </span>
                        <span class="sa-ledger__balance">
                            @if ($fila['g'] + $fila['e'] + $fila['p'] > 0)
                                <span class="sa-balance__g">{{ $fila['g'] }} victoria</span>
                                <span class="sa-balance__sep">·</span>
                                <span class="sa-balance__e">{{ $fila['e'] }} empates</span>
                                <span class="sa-balance__sep">·</span>
                                <span class="sa-balance__p">{{ $fila['p'] }} derrota</span>
                            @else
                                <span class="sa-empty">sin resultados oficiales</span>
                            @endif
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="sa-spec">
            <p class="sa-spec__label">Las flechas entre años (saltean los años sin partidos)</p>
            <nav class="sa-periodo__nav" aria-label="Ejemplo de navegación entre años">
                <a href="#" rel="prev"><span aria-hidden="true">←</span> 1899</a>
                <a href="#" rel="next">1901 <span aria-hidden="true">→</span></a>
            </nav>
        </div>
    </x-seccion>

    <x-seccion id="fila-de-partido" title="Componente: fila de partido"
               note="Argentina siempre a la izquierda y el marcador en ese orden (dudas §13). La barra es cómo le fue a Argentina; sin resultado no se pinta y se escribe «s/d», nunca 0-0. Una selección o un combinado lleva la bandera de su país; un club, nada.">
        <x-recuadro titulo="Partidos de ejemplo" cifra="3 partidos">
            <x-slot:bajada>La bajada del recuadro: una línea que aclara qué hay adentro.</x-slot:bajada>
            <ul class="sa-fixtures">
                <x-partido-fila :game="$partidoCompleto" />
                <x-partido-fila :game="$partidoSinMarcador" />
                <x-partido-fila :game="$partidoMinimo" />
            </ul>
        </x-recuadro>
    </x-seccion>

    <x-seccion id="partidos-por-anio" title="Componente: partidos por año"
               note="Copiado de Archivo Quemero, para las fichas. Un acordeón nativo por año, todos cerrados al llegar; cada año como un renglón de /partidos, y adentro las filas de partido. `nota` suma un renglón al pie de la fila (en la ficha del jugador, su club y sus goles). Sin rótulo de resultado: se lee del marcador y de la barra.">
        <x-recuadro titulo="Sus partidos oficiales" cifra="3 partidos">
            <x-partidos-por-anio :partidos="collect([$partidoMinimo, $partidoSinMarcador, $partidoCompleto])"
                                 :notas="[$partidoCompleto->id => 'Club de ejemplo · 2 goles']" />
        </x-recuadro>
    </x-seccion>

    <x-seccion id="desglose" title="Componente: desglose"
               note="Copiado de Archivo Quemero: el balance por competencia, por rival o por dónde, en un recuadro con una tabla por corte y las columnas alineadas. Si la fila tiene página, toda la fila es el enlace y el nombre va en tinta. Las columnas extra pueden esconderse en pantalla angosta. Sin fila de total: las cifras ya están en la cabecera. Cifras de ejemplo.">
        <x-desglose :tablas="[
            ['columna' => 'Competencia', 'filas' => [
                ['nombre' => 'Competencia de ejemplo', 'url' => route('styleguide'), 'pj' => 5, 'g' => 2, 'e' => 1, 'p' => 2, 'gf' => 7, 'gc' => 6],
                ['nombre' => 'Otra competencia, con un nombre largo que baja de renglón', 'pj' => 1, 'g' => 0, 'e' => 0, 'p' => 1, 'gf' => 0, 'gc' => 2],
            ]],
            ['columna' => 'Rival', 'filas' => [
                ['nombre' => 'Selección de ejemplo', 'url' => route('styleguide'), 'pj' => 6, 'g' => 2, 'e' => 1, 'p' => 3, 'gf' => 7, 'gc' => 8],
            ]],
        ]" :extras="[['GF', 'Goles a favor', 'gf', true], ['GC', 'Goles en contra', 'gc', true]]" />
    </x-seccion>

    @php
        $filaDeRecord = fn (int $puesto, string $nombre, ?string $sub, string $cifra, ?string $extra = null) => [
            'puesto' => $puesto, 'nombre' => $nombre, 'url' => route('styleguide'), 'sub' => $sub,
            'extra' => $extra, 'extraUrl' => $extra ? route('styleguide') : null, 'cifra' => $cifra,
        ];
        $recordSinExtra = new Illuminate\Pagination\LengthAwarePaginator(collect([
            $filaDeRecord(1, 'Jugador de ejemplo', '1900–1912', '12 años y 3 meses'),
            $filaDeRecord(2, 'Otro jugador', '1901–1908', '7 años'),
        ]), 2, 25, 1);
        $recordConExtra = new Illuminate\Pagination\LengthAwarePaginator(collect([
            $filaDeRecord(1, 'Jugador de ejemplo', null, '4', '20/07/1900, 6-0 con Selección de ejemplo'),
            $filaDeRecord(2, 'Otro jugador', null, '3', '13/09/1901, 2-3 con Selección de ejemplo'),
        ]), 2, 25, 1);
    @endphp
    <x-seccion id="records" title="Componente: récords"
               note="Copiado de Archivo Quemero (/records). Desde 900 px, el índice de rankings al costado, agrupado, con el elegido teñido y fijo al bajar; debajo de 900 px el índice se esconde y aparece el selector de ranking. Cada ranking en un recuadro con la misma fila: puesto, nombre con una línea gris, la columna extra si la hay (en el celular, debajo del nombre) y la cifra; una duración va en dos renglones. Sin columna extra la fila entera es el enlace. Lo que falta para que el ranking esté completo va al pie. Datos de ejemplo.">
        <div class="sa-records__marco">
            <nav class="sa-records__indice" aria-label="Rankings de ejemplo">
                <p class="sa-records__grupo">Equipo</p>
                <ul>
                    <li><a href="#records" class="is-activo" aria-current="page">Ranking elegido</a></li>
                    <li><a href="#records">Otro ranking</a></li>
                </ul>
                <p class="sa-records__grupo">Jugadores</p>
                <ul>
                    <li><a href="#records">Un ranking de jugadores</a></li>
                </ul>
            </nav>
            <div class="sa-records__contenido">
                <div class="sa-recuadro sa-records__selector sa-records__solo-movil">
                    <form class="sa-form" method="get" action="{{ route('styleguide') }}">
                        <div class="sa-campo">
                            <label class="sa-label" for="sa-records-ranking-ejemplo">Ranking</label>
                            <select class="sa-select" id="sa-records-ranking-ejemplo">
                                <optgroup label="Equipo"><option selected>Ranking elegido</option><option>Otro ranking</option></optgroup>
                                <optgroup label="Jugadores"><option>Un ranking de jugadores</option></optgroup>
                            </select>
                        </div>
                        <button class="sa-boton" type="button">Ver</button>
                    </form>
                </div>
                @include('records._tabla', [
                    'ranking' => ['titulo' => 'Ranking sin columna extra', 'bajada' => 'La bajada dice qué cuenta.', 'columna' => 'Jugador', 'extra' => null, 'cifra' => 'Tiempo'],
                    'filas' => $recordSinExtra, 'total' => 2, 'nota' => null,
                ])
                @include('records._tabla', [
                    'ranking' => ['titulo' => 'Ranking con columna extra', 'bajada' => 'El jugador y el partido son dos enlaces.', 'columna' => 'Jugador', 'extra' => 'Partido', 'cifra' => 'Goles'],
                    'filas' => $recordConExtra, 'total' => 2, 'nota' => 'Sólo los partidos con el dato cargado: 2 de 3.',
                ])
            </div>
        </div>
    </x-seccion>

    @php
        $grupoDeFuentes = (object) [
            'nombre' => 'Sitio de ejemplo', 'completo' => 'El nombre completo del sitio', 'unidad' => ['página', 'páginas'],
            'fuentes' => 3, 'partidos' => 5,
            'filas' => collect([
                (object) ['titulo' => 'Página de ejemplo', 'url' => '#', 'autor' => 'Autor de ejemplo', 'partidos' => 3,
                    'ediciones' => collect(), 'campos' => 'Fecha, lugar, goles y árbitro',
                    'licencia' => 'You are free to copy this document in whole or part provided that proper acknowledgement is given to the author.',
                    'revisada' => 'el 14/11/2026', 'fichas' => null],
                (object) ['titulo' => 'Fichas de los partidos', 'url' => null, 'autor' => 'Asociación de ejemplo', 'partidos' => 2,
                    'ediciones' => collect(), 'campos' => 'Árbitro', 'licencia' => null,
                    'revisada' => 'entre el 09/12/2026 y el 10/12/2026',
                    'fichas' => collect([(object) ['fecha' => '15/08/1905', 'url' => '#', 'titulo' => 'Ficha de ejemplo'],
                        (object) ['fecha' => '15/08/1906', 'url' => '#', 'titulo' => 'Otra ficha de ejemplo']])],
            ]),
        ];
    @endphp
    <x-seccion id="fuentes" title="Componente: fuentes"
               note="La lista de /fuentes: un desplegable por sitio (como /copas) con un renglón por fuente. El título va afuera, con el autor a la vista al lado (lo pide la licencia de RSSSF); la cifra de partidos a la derecha (en el celular, debajo); qué respalda; y la licencia en chico, con la fecha en que se leyó. Las fichas sueltas de un solo partido con el mismo autor y la misma licencia van juntas, como etiquetas con la fecha de cada partido. Datos de ejemplo.">
        <x-recuadro titulo="Todas las fuentes" cifra="3 fuentes">
            @include('fuentes._grupo', ['grupo' => $grupoDeFuentes])
        </x-recuadro>
    </x-seccion>

    @php
        $sugerenciasDeEjemplo = collect([
            (object) ['clave' => 'rivales', 'titulo' => 'Rivales', 'total' => 1, 'items' => collect([
                (object) ['nombre' => 'Selección de ejemplo', 'detalle' => '1902–1916', 'url' => '#buscador', 'bandera' => 'UY']])],
            (object) ['clave' => 'jugadores', 'titulo' => 'Jugadores', 'total' => 2, 'items' => collect([
                (object) ['nombre' => 'Jugador de ejemplo', 'detalle' => '1902–1913', 'url' => '#buscador', 'bandera' => null],
                (object) ['nombre' => 'Otro jugador de ejemplo', 'detalle' => '1910', 'url' => '#buscador', 'bandera' => null]])],
        ]);
    @endphp
    <x-seccion id="buscador" title="Componente: buscador"
               note="El campo de la barra (✔ Nico, 2026-12-29: «Campo en la barra»), arriba en esta misma página, y sus sugerencias: buscador.js las pide mientras se escribe y las pone debajo del campo, agrupadas por tipo, primero lo que empieza con lo buscado; la última opción lleva a /buscar con todos. Las flechas marcan una opción con el contorno del foco; Enter la abre y Escape cierra. En el celular el campo va arriba de todo adentro del menú. Datos de ejemplo.">
        <div class="sa-buscador__sugerencias sa-buscador__sugerencias--fija">
            @include('buscar._sugerencias', ['q' => 'ejemplo', 'grupos' => $sugerenciasDeEjemplo, 'total' => 3, 'prefijo' => 'sa-sug-ejemplo'])
        </div>
        <div class="sa-spec">
            <p class="sa-spec__label">Sin resultados</p>
            <div class="sa-buscador__sugerencias sa-buscador__sugerencias--fija">
                @include('buscar._sugerencias', ['q' => 'xyz', 'grupos' => collect(), 'total' => 0, 'prefijo' => 'sa-sug-vacia'])
            </div>
        </div>
    </x-seccion>

    <x-seccion id="ficha-de-partido" title="Componente: ficha de partido"
               note="La cabecera de /partido/{slug} (✔ Nico, 2026-12-29: el marcador en la franja azul): el año y la competencia arriba, el marcador con los goleadores debajo de cada equipo (una línea por autor), la fecha, el lugar y «No oficial» si corresponde; a los costados del renglón de arriba, el partido anterior y el siguiente del mismo tipo. Debajo, la banda con sólo los datos que hay y la nota al pie.">
        <x-ficha-partido :game="$partidoCompleto" kicker="Partidos de 1900 · Competencia de ejemplo"
                         :anterior="$partidoMinimo" :siguiente="$partidoSinMarcador" />
        <div class="sa-spec">
            <p class="sa-spec__label">Del que sólo se sabe el año: sin marcador, no oficial, con nota</p>
            <x-ficha-partido :game="$partidoMinimo" />
        </div>
    </x-seccion>

    <x-seccion id="formaciones" title="Componente: formaciones"
               note="Una columna por equipo. El club es el que escribe la fuente en ese partido; los rivales van sin ficha (dudas §8). El DT va entre el once y el banco.">
        <x-formaciones :game="$partidoCompleto" />
        <div class="sa-spec">
            <p class="sa-spec__label">Sin formación cargada</p>
            <x-formaciones :game="$partidoMinimo" />
        </div>
    </x-seccion>

    <x-seccion id="fichas" title="Componentes de las fichas: cabecera y ficha técnica"
               note="La opción C del artifact (✔ Nico, 2026-12-28), más liviana después de la revisión de Archivo Quemero: la cabecera va de lado a lado sin raya abajo ni lugar para la foto, y las cifras no se repiten más abajo. La ficha técnica es una banda a lo ancho debajo de la cabecera (✔ Nico, 2026-12-29: al costado dejaba un hueco); lo que no tenemos va junto en «Sin dato» (`juntar-faltantes`). En la edición de una copa va sin título, con la tarjeta del campeón adelante (slot `destacado`) y sólo lo que sabemos.">
        <x-cabecera-ficha titulo="Jugador de ejemplo" kicker="Jugadores · Selección mayor"
                          :cifras="[[19, 'partidos oficiales'], [7, 'goles'], ['8-4-7', 'ganados, empatados, perdidos'], ['1910–1916', 'con la Selección']]">
            <x-slot:bajada>Representó a: Club de ejemplo</x-slot:bajada>
        </x-cabecera-ficha>
        {{-- La del rival, con la bandera al final del título (`escudo`). --}}
        <x-cabecera-ficha titulo="Argentina vs. Selección de ejemplo" kicker="Rivales"
                          :escudo="new App\Models\Team(['name' => 'Selección de ejemplo', 'kind' => App\Models\Team::SELECCION, 'country' => 'UY'])"
                          :cifras="[[12, 'partidos oficiales'], ['7-3-2', 'ganados, empatados, perdidos']]" />
        <x-ficha-tecnica :datos="['Nombre completo' => 'Jugador de ejemplo', 'Apodo' => 'Ejemplo', 'Debut' => '15/08/1906', 'Nacimiento' => null, 'Puesto' => null]" :juntar-faltantes="true">El pie: de dónde salen los datos.</x-ficha-tecnica>
        <x-ficha-tecnica titulo="" aria-label="Datos de la edición de ejemplo" :datos="['Organizador' => 'Argentina']">
            <x-slot:destacado>
                <div class="sa-campeon"><span class="sa-campeon__rotulo">Campeón</span><strong class="sa-campeon__nombre">Selección de ejemplo</strong><span class="sa-campeon__nota">Argentina: 2.º puesto</span></div>
            </x-slot:destacado>
        </x-ficha-tecnica>
    </x-seccion>

    <x-seccion id="tabla-de-posiciones" title="Componente: tabla de posiciones"
               note="La que publica la fuente, copiada de Archivo Quemero: el campeón con ★ (y la leyenda), la fila de Argentina con el fondo de lo elegido y la fila entera lleva a la ficha del rival. En pantalla angosta quedan #, Selección, PJ y Pts.">
        <x-tabla-posiciones :posiciones="App\Support\EjemplosDeEstilo::posiciones()" :propio="1" :campeon="11" />
    </x-seccion>

    <x-seccion id="planteles-y-goleadores" title="Componentes: plantel y goleadores"
               note="El plantel se elige con `.sa-toggle` en la bajada del recuadro (enlaces `?plantel=`, sin JavaScript), y cada jugador con ficha es la fila entera. Los goleadores de una copa van como ranking (los empatados comparten puesto); /goleadores es una tabla en lista con la columna PJ. Si la lista no llega al total de goles, se dice abajo por qué (en amarillo si faltan autores).">
        <x-recuadro titulo="Planteles" cifra="2 jugadores">
            <x-slot:bajada>
                <div class="sa-toggle" role="group" aria-label="Elegir plantel de ejemplo">
                    <a class="sa-toggle__opcion is-active" aria-current="true" href="{{ route('styleguide') }}">Argentina</a>
                    <a class="sa-toggle__opcion" href="{{ route('styleguide') }}">Selección de ejemplo, campeón</a>
                </div>
            </x-slot:bajada>
            <x-tabla class="sa-historial__tabla">
                <thead><tr><th scope="col" class="sa-historial__col-rival">Jugador</th><th scope="col">Club</th></tr></thead>
                <tbody>
                    <tr><th scope="row" class="sa-historial__col-rival"><a class="sa-historial__rival" href="{{ route('styleguide') }}"><span class="sa-historial__nombre">Jugador con ficha</span></a></th><td>Club de ejemplo</td></tr>
                    <tr><th scope="row" class="sa-historial__col-rival">Jugador del campeón, sin ficha</th><td>Otro club</td></tr>
                </tbody>
            </x-tabla>
        </x-recuadro>
        <x-recuadro titulo="Goleadores de Argentina" cifra="2 jugadores">
            <x-goleadores :goleadores="[['nombre' => 'Jugador de ejemplo', 'slug' => null, 'goles' => 3], ['nombre' => 'Otro jugador', 'slug' => null, 'goles' => 1], ['nombre' => 'Empatado con el anterior', 'slug' => null, 'goles' => 1]]"
                          :cobertura="['goles' => 7, 'conAutor' => 5, 'enContra' => 1]" />
        </x-recuadro>
        <x-recuadro titulo="Goleadores en partidos oficiales" cifra="2 goleadores">
            <x-tabla class="sa-historial__tabla sa-historial__tabla--lista">
                <thead><tr><th scope="col"><abbr title="Puesto">#</abbr></th><th scope="col" class="sa-historial__col-rival">Jugador</th><th scope="col" class="is-centro"><abbr title="Partidos oficiales jugados">PJ</abbr></th><th scope="col">Goles</th></tr></thead>
                <tbody>
                    <tr><td>01</td><th scope="row" class="sa-historial__col-rival"><a class="sa-historial__rival" href="{{ route('styleguide') }}"><span class="sa-historial__nombre">Jugador de ejemplo</span></a></th><td class="is-centro">12</td><td><strong>3</strong></td></tr>
                    <tr><td>02</td><th scope="row" class="sa-historial__col-rival">Jugador sin ficha</th><td class="is-centro">1</td><td><strong>1</strong></td></tr>
                </tbody>
            </x-tabla>
            <x-cobertura-goles :cobertura="['goles' => 4, 'conAutor' => 4, 'enContra' => 0]" />
        </x-recuadro>
    </x-seccion>

    <x-seccion title="Componente: fuentes"
               note="Cada fuente una vez, con el autor visible (lo pide la licencia de RSSSF) y, si respalda sólo una parte, cuál.">
        <ul class="sa-sources">
            <x-fuente :source="$fuenteDeEjemplo">
                <span class="sa-source__note">· resultado y formaciones</span>
            </x-fuente>
        </ul>
    </x-seccion>

    {{-- ---------- x-seccion y x-tabla, variantes ---------- --}}
    <x-seccion title="Sección con cifra" cifra="3" cifra-rotulo="ejemplos"
               note="`cifra` pone un número a la derecha del título. Sin ella, la sección se dibuja como todas las de esta página.">
        <div class="sa-spec">
            <p class="sa-spec__label">Tabla con la primera columna fija (`sticky`) — en pantalla chica es lo único que dice de qué fila estás leyendo</p>
            <x-tabla :sticky="true" caption="Ejemplo sintético: no son datos del archivo.">
                <thead>
                    <tr><th>Equipo</th><th class="is-num">PJ</th><th class="is-num">G</th><th class="is-num">E</th><th class="is-num">P</th><th class="is-num">GF</th><th class="is-num">GC</th></tr>
                </thead>
                <tbody>
                    <tr><td>Equipo de prueba A</td><td class="is-num">6</td><td class="is-num">4</td><td class="is-num">1</td><td class="is-num">1</td><td class="is-num">12</td><td class="is-num">5</td></tr>
                    <tr><td>Equipo de prueba B</td><td class="is-num">6</td><td class="is-num">2</td><td class="is-num">2</td><td class="is-num">2</td><td class="is-num">7</td><td class="is-num">8</td></tr>
                </tbody>
            </x-tabla>
        </div>
    </x-seccion>

    {{-- ---------- x-pie ---------- --}}
    <x-seccion title="Componente: pie del sitio"
               note="Marca y aviso a la izquierda, enlaces y autor a la derecha. Sólo enlaza a páginas que existen; lo más importante es el aviso de sitio no oficial.">
        <x-pie />
        <div class="sa-spec">
            <p class="sa-spec__label">Los enlaces del pie — aparecen solos cuando existe la primera página (ejemplo)</p>
            <ul class="sa-pie__links">
                <li><a href="#">Sección de ejemplo</a></li>
                <li><a href="#">Otra sección</a></li>
            </ul>
        </div>
    </x-seccion>

@endsection

@push('scripts')
<script src="{{ \App\Support\Recurso::url('js/contraste.js') }}" defer></script>
@endpush
