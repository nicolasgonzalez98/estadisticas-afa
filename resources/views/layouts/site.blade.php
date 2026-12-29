<!DOCTYPE html>
<html lang="es-AR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- SEO: HTML del servidor, y cada página define su title y su description. --}}
    <title>@yield('title', 'Estadísticas Selección Argentina')</title>
    <meta name="description" content="@yield('description', 'Los partidos de las selecciones argentinas, con la fuente de cada dato. Sitio no oficial.')">
    @hasSection('robots')
        <meta name="robots" content="@yield('robots')">
    @endif

    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="Estadísticas Selección Argentina">
    <meta property="og:title" content="@yield('title', 'Estadísticas Selección Argentina')">
    <meta property="og:description" content="@yield('description', 'Los partidos de las selecciones argentinas, con la fuente de cada dato. Sitio no oficial.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="es_AR">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <meta name="theme-color" content="#0b2545">
    {{-- La letra del nombre del sitio (--sa-titular) está alojada en public/fonts/: ninguna visita
         sale a Google Fonts. --}}
    <link rel="preload" href="{{ asset('fonts/playfair-display-sc-900-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    {{-- Sin defer: el tema elegido tiene que estar puesto antes de dibujar la página. --}}
    <script src="{{ \App\Support\Recurso::url('js/tema.js') }}"></script>
    <link rel="stylesheet" href="{{ \App\Support\Recurso::url('css/site.css') }}">
</head>
<body>
    <a class="sa-saltar" href="#contenido">Saltar al contenido</a>

    {{-- La banda azul noche con el nombre, y debajo la barra del menú con la raya celeste
         (paleta «Azul noche», ✔ Nico 2026-11-13). Misma estructura que Archivo Quemero. --}}
    @php($grupos = \App\Support\NavPrincipal::grupos())
    @php($rutaActual = request()->route()?->getName())
    <header class="sa-masthead">
        <div class="sa-masthead__inner">
            <a class="sa-brand" href="/">Estadísticas Selección Argentina</a>
            <span class="sa-masthead__tag">Cada dato, con su fuente</span>

            <button type="button" class="sa-tema sa-tema--banda" aria-label="Cambiar entre el tema claro y el oscuro">
                <x-icono nombre="moon" class="sa-tema__luna" />
                <x-icono nombre="sun" class="sa-tema__sol" />
            </button>
            <button type="button" class="sa-nav__toggle" aria-expanded="false" aria-controls="sa-nav">
                <x-icono nombre="menu-2" class="sa-nav__toggle-abrir" />
                <x-icono nombre="x" class="sa-nav__toggle-cerrar" />
                <span>Menú</span>
            </button>
        </div>

        <div class="sa-navbar">
            <nav class="sa-nav" id="sa-nav" aria-label="Secciones del sitio">
                {{-- El nombre en la barra aparece sólo cuando la banda ya se fue (nav.js). --}}
                <a class="sa-navbar__marca" href="/" tabindex="-1" aria-hidden="true"><span>Estadísticas <span class="sa-navbar__acento">Selección Argentina</span></span></a>
                @foreach ($grupos as $grupo)
                    @if (isset($grupo['items']))
                        @php($activo = collect($grupo['items'])->contains(fn ($h) => in_array($rutaActual, $h['activa_en'], true)))
                        <div class="sa-nav__grupo">
                            <button type="button" class="sa-nav__grupo-head @if ($activo) is-activo @endif"
                                    aria-expanded="false" aria-controls="sa-nav-{{ $loop->index }}">
                                {{ $grupo['title'] }}
                                <span class="sa-nav__flecha" aria-hidden="true"></span>
                            </button>
                            <div class="sa-nav__menu" id="sa-nav-{{ $loop->index }}">
                                @foreach ($grupo['items'] as $item)
                                    @if ($item['href'])
                                        <a href="{{ $item['href'] }}"
                                           @if (in_array($rutaActual, $item['activa_en'], true)) aria-current="page" @endif>
                                            {{ $item['title'] }}
                                        </a>
                                    @else
                                        <span class="is-apagado" aria-disabled="true" title="{{ $item['note'] }}">{{ $item['title'] }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @elseif ($grupo['href'])
                        <a href="{{ $grupo['href'] }}"
                           @if (in_array($rutaActual, $grupo['activa_en'], true)) aria-current="page" @endif>
                            {{ $grupo['title'] }}
                        </a>
                    @else
                        <span class="sa-nav__item is-apagado" aria-disabled="true" title="{{ $grupo['note'] }}">{{ $grupo['title'] }}</span>
                    @endif
                @endforeach
                {{-- El buscador (1.8 del plan, ✔ Nico 2026-12-29: «Campo en la barra»). Sin JS, Enter lleva
                     a /buscar; con JS (`buscador.js`), las sugerencias caen debajo mientras se escribe. En el
                     celular va arriba de todo adentro del menú. --}}
                <form class="sa-buscador" role="search" method="get" action="{{ route('buscar') }}" data-sugerencias="{{ route('buscar.sugerencias') }}">
                    <label class="sa-oculto" for="sa-buscador-q">Buscar jugadores, rivales, copas, clubes, árbitros y estadios</label>
                    <span class="sa-buscador__campo">
                        <x-icono nombre="search" class="sa-buscador__icono" />
                        <input class="sa-buscador__input" type="search" id="sa-buscador-q" name="q" placeholder="Buscar…"
                               maxlength="{{ \App\Support\Buscador::MAXIMO }}" autocomplete="off" spellcheck="false"
                               role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="sa-buscador-lista">
                    </span>
                    <div class="sa-buscador__sugerencias" hidden></div>
                    <p class="sa-oculto" aria-live="polite" data-buscador-estado></p>
                </form>
                <button type="button" class="sa-tema sa-tema--barra" aria-label="Cambiar entre el tema claro y el oscuro">
                    <x-icono nombre="moon" class="sa-tema__luna" />
                    <x-icono nombre="sun" class="sa-tema__sol" />
                </button>
            </nav>
        </div>
    </header>

    <main class="sa-shell" id="contenido" tabindex="-1">
        @yield('content')
    </main>
    <x-pie />

    <script src="{{ \App\Support\Recurso::url('js/nav.js') }}" defer></script>
    {{-- Los formularios de filtros (`.sa-form--filtros`) filtran sin recargar; sin JS andan con su botón. --}}
    <script src="{{ \App\Support\Recurso::url('js/filtros-vivos.js') }}" defer></script>
    {{-- Las sugerencias del buscador de la barra; sin JS, el campo lleva a /buscar con Enter. --}}
    <script src="{{ \App\Support\Recurso::url('js/buscador.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
