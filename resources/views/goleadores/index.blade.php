@extends('layouts.site')

{{--
    /goleadores: el ranking de goleadores en los partidos oficiales (tanda 3 del estilo, 2026-12-29),
    como /goleadores de Archivo Quemero: filtro de competencia y buscador que filtran sin recargar, el
    ranking en un recuadro y de a 50. Es una tabla con la columna PJ, simple (✔ Nico, 2026-12-29: no le
    gustó «en 22 partidos» al lado de los goles). Abajo, sobre qué está contado si la lista no llega al
    total de goles (`<x-cobertura-goles>`).
--}}

@php
    $hayFiltros = $filtros['competencia'] || $filtros['busqueda'];
    $total = $goleadores->total();
    $cifra = $total.' '.($total === 1 ? 'goleador' : 'goleadores').($filtros['busqueda'] ? ($total === 1 ? ' encontrado' : ' encontrados') : '');
@endphp

@section('title', 'Goleadores — Estadísticas Selección Argentina')
@section('description', 'Los goleadores de la Selección Argentina en los partidos oficiales, con la fuente de cada gol.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Goleadores</h1>
    </article>

    <x-recuadro titulo="Goleadores en partidos oficiales" :cifra="$cifra">
        <form class="sa-form sa-form--filtros sa-form--barra" method="get" action="{{ route('goleadores.index') }}">
            @if ($competencias->count() > 1)
                <div class="sa-campo">
                    <label class="sa-label" for="sa-goleadores-competencia">Competencia</label>
                    <select class="sa-select" name="competencia" id="sa-goleadores-competencia">
                        <option value="">Todas las competencias</option>
                        @foreach ($competencias as $c)
                            <option value="{{ $c->slug }}" @selected($filtros['competencia'] === $c->slug)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="sa-campo">
                <label class="sa-label" for="sa-goleadores-busqueda">Buscar jugador</label>
                <input class="sa-select sa-input" type="search" name="busqueda" id="sa-goleadores-busqueda"
                       value="{{ $filtros['busqueda'] }}" placeholder="Nombre o apellido…">
            </div>
            <button class="sa-boton" type="submit">Buscar</button>
            @if ($hayFiltros)
                <a class="sa-boton is-suave" href="{{ route('goleadores.index') }}">Limpiar</a>
            @endif
        </form>

        @if ($goleadores->isEmpty())
            <div class="sa-recuadro__margen">
                <x-vacio title="No hay goleadores con estos filtros">
                    @if ($hayFiltros)
                        Probá <a href="{{ route('goleadores.index') }}">sacando los filtros</a>.
                    @else
                        Todavía no hay ningún gol cargado con su autor.
                    @endif
                </x-vacio>
            </div>
        @else
            <x-tabla class="sa-historial__tabla sa-historial__tabla--lista">
                <caption class="sa-oculto">Goleadores de Argentina en los partidos oficiales, con los partidos oficiales que jugó cada uno.</caption>
                <thead>
                    <tr>
                        <th scope="col"><abbr title="Puesto">#</abbr></th>
                        <th scope="col" class="sa-historial__col-rival">Jugador</th>
                        <th scope="col" class="is-centro"><abbr title="Partidos oficiales jugados">PJ</abbr></th>
                        <th scope="col">Goles</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($goleadores as $g)
                        <tr>
                            <td>{{ str_pad($g['puesto'], 2, '0', STR_PAD_LEFT) }}</td>
                            <th scope="row" class="sa-historial__col-rival">
                                @if ($g['slug'])
                                    <a class="sa-historial__rival" href="{{ route('jugadores.show', $g['slug']) }}"><span class="sa-historial__nombre">{{ $g['nombre'] }}</span></a>
                                @else
                                    {{ $g['nombre'] }}
                                @endif
                            </th>
                            <td class="is-centro">{{ $g['partidos'] }}</td>
                            <td><strong>{{ $g['goles'] }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tabla>
            <x-cobertura-goles :cobertura="$cobertura" />

            @if ($goleadores->hasPages())
                <div class="sa-recuadro__margen">
                    <x-paginacion :paginator="$goleadores" label="goleadores" :folios="true" />
                </div>
            @endif
        @endif
    </x-recuadro>
@endsection
