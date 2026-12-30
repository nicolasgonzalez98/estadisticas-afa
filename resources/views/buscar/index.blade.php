@extends('layouts.site')

{{--
    /buscar (1.8 del plan, 2026-12-29): todos los resultados, agrupados por tipo en desplegables
    cerrados (como /copas; ✔ Nico, 2026-12-29: cerrados en toda la app). El formulario de acá filtra en vivo (`.sa-form--filtros`) y hace falta
    también en el celular, donde el campo de la barra queda adentro del menú. No se indexa: cada
    búsqueda es una URL distinta. Ver `App\Support\Buscador`.
--}}

@php
    $cifra = $valida ? $total.' '.($total === 1 ? 'resultado' : 'resultados') : null;
@endphp

@section('title', ($valida ? 'Buscar «'.$q.'»' : 'Buscar').' — Estadísticas Selección Argentina')
@section('description', 'Buscá jugadores, rivales, copas, clubes, árbitros y estadios de la Selección Argentina.')
@section('robots', 'noindex, follow')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Buscador</p>
        <h1 class="sa-score__club">Buscar</h1>
    </article>

    <x-recuadro titulo="Resultados" :cifra="$cifra">
        <form class="sa-form sa-form--filtros sa-form--barra" method="get" action="{{ route('buscar') }}" role="search">
            <div class="sa-campo">
                <label class="sa-label" for="sa-buscar-q">Jugador, rival, copa, club, árbitro o cancha</label>
                <input class="sa-select sa-input" type="search" name="q" id="sa-buscar-q" value="{{ $q }}"
                       maxlength="{{ \App\Support\Buscador::MAXIMO }}" autocomplete="off" placeholder="Por ejemplo, Brown o Uruguay…">
            </div>
            <button class="sa-boton" type="submit">Buscar</button>
        </form>

        @if (! $valida)
            <div class="sa-recuadro__margen">
                <x-vacio title="Escribí qué buscás">Con dos letras alcanza, con o sin acentos.</x-vacio>
            </div>
        @elseif ($grupos->isEmpty())
            <div class="sa-recuadro__margen">
                <x-vacio title="Nada coincide con «{{ $q }}»">Probá con el apellido solo, o con menos letras.</x-vacio>
            </div>
        @else
            @foreach ($grupos as $grupo)
                <details class="sa-desplegable">
                    <summary class="sa-desplegable__head">
                        <span class="sa-desplegable__chevron" aria-hidden="true"></span>
                        <h2 class="sa-desplegable__titulo">{{ $grupo->titulo }}</h2>
                        <span class="sa-desplegable__cifra"><strong>{{ $grupo->total }}</strong> {{ $grupo->total === 1 ? 'resultado' : 'resultados' }}</span>
                    </summary>
                    <ul class="sa-enlaces">
                        @foreach ($grupo->items as $item)
                            <li>
                                <a href="{{ $item->url }}">
                                    <span class="sa-enlaces__nombre">@if ($item->bandera)<x-bandera :codigo="$item->bandera" />@endif{{ $item->nombre }}</span>
                                    @if ($item->detalle)
                                        <span class="sa-enlaces__detalle">{{ $item->detalle }}</span>
                                    @endif
                                    <span class="sa-enlaces__chevron" aria-hidden="true"></span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endforeach
        @endif
    </x-recuadro>
@endsection
