@extends('layouts.site')

{{--
    /jugadores: todos los que jugaron para Argentina, con partidos oficiales, goles y período. Como
    /jugadores de Archivo Quemero (2026-12-28): filtros que filtran sin recargar, el registro en un
    recuadro con los encabezados que ordenan (las clases de `<x-historial-tabla>`) y de a 50.
--}}

@php
    $hayFiltros = $filtros['competencia'] || $filtros['busqueda'];
    $total = $jugadores->total();

    $urlOrden = fn (string $clave) => route('jugadores.index', array_filter([
        'competencia' => $filtros['competencia'],
        'busqueda' => $filtros['busqueda'],
        'orden' => $clave === 'pj' ? null : $clave,
    ]));
    $orden = $filtros['orden'];

    // «1 jugador encontrado», no «1 jugadores encontrados».
    $cifra = $total.' '.($total === 1 ? 'jugador' : 'jugadores').($hayFiltros ? ($total === 1 ? ' encontrado' : ' encontrados') : '');
@endphp

@section('title', 'Jugadores — Estadísticas Selección Argentina')
@section('description', 'Los jugadores de la Selección Argentina, con sus partidos oficiales y sus goles.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Jugadores</h1>
    </article>

    <x-recuadro titulo="Registro de jugadores" :cifra="$cifra">
        {{-- La barra va adentro del recuadro, de borde a borde (`.sa-recuadro > .sa-form--barra`). --}}
        <form class="sa-form sa-form--filtros sa-form--barra" method="get" action="{{ route('jugadores.index') }}">
            @if ($competencias->count() > 1)
                <div class="sa-campo">
                    <label class="sa-label" for="sa-jugadores-competencia">Competencia</label>
                    <select class="sa-select" name="competencia" id="sa-jugadores-competencia">
                        <option value="">Todas las competencias</option>
                        @foreach ($competencias as $c)
                            <option value="{{ $c->slug }}" @selected($filtros['competencia'] === $c->slug)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="sa-campo">
                <label class="sa-label" for="sa-jugadores-busqueda">Buscar jugador</label>
                <input class="sa-select sa-input" type="search" name="busqueda" id="sa-jugadores-busqueda"
                       value="{{ $filtros['busqueda'] }}" placeholder="Nombre o apellido…">
            </div>
            @if ($orden !== 'pj')
                <input type="hidden" name="orden" value="{{ $orden }}">
            @endif
            <button class="sa-boton" type="submit">Buscar</button>
            @if ($hayFiltros || $orden !== 'pj')
                <a class="sa-boton is-suave" href="{{ route('jugadores.index') }}">Limpiar</a>
            @endif
        </form>

        @if ($jugadores->isEmpty())
            <div class="sa-recuadro__margen">
                <x-vacio title="No hay jugadores con estos filtros">
                    @if ($hayFiltros)
                        Probá <a href="{{ route('jugadores.index') }}">sacando los filtros</a>.
                    @else
                        Todavía no hay ninguna formación cargada.
                    @endif
                </x-vacio>
            </div>
        @else
            <x-tabla class="sa-historial__tabla">
                <caption class="sa-oculto">Partidos y goles de cada jugador en los partidos oficiales de Argentina; los no oficiales, aparte.</caption>
                <thead>
                    <tr>
                        <th scope="col" class="sa-historial__col-rival" @if ($orden === 'apellido') aria-sort="ascending" @endif>
                            <a class="sa-historial__orden @if ($orden === 'apellido') is-activo @endif" href="{{ $urlOrden('apellido') }}">
                                Jugador <span aria-hidden="true">{{ $orden === 'apellido' ? '↑' : '↕' }}</span>
                            </a>
                        </th>
                        <th scope="col" class="is-centro" @if ($orden === 'pj') aria-sort="descending" @endif>
                            <a class="sa-historial__orden @if ($orden === 'pj') is-activo @endif" href="{{ $urlOrden('pj') }}">
                                <abbr title="Partidos oficiales jugados">PJ</abbr> <span aria-hidden="true">{{ $orden === 'pj' ? '↓' : '↕' }}</span>
                            </a>
                        </th>
                        <th scope="col" class="is-centro" @if ($orden === 'goles') aria-sort="descending" @endif>
                            <a class="sa-historial__orden @if ($orden === 'goles') is-activo @endif" href="{{ $urlOrden('goles') }}">
                                Goles <span aria-hidden="true">{{ $orden === 'goles' ? '↓' : '↕' }}</span>
                            </a>
                        </th>
                        <th scope="col" class="is-centro sa-historial__det">Período</th>
                        <th scope="col" class="is-centro sa-historial__det">No oficiales</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jugadores as $f)
                        <tr>
                            <th scope="row" class="sa-historial__col-rival">
                                <a class="sa-historial__rival" href="{{ route('jugadores.show', $f->persona->slug) }}">
                                    <span class="sa-historial__nombre">{{ $f->persona->fullName() }}</span>
                                </a>
                                <span class="sa-historial__sub">{{ $f->periodo }}@if ($f->noOficiales) · {{ $f->noOficiales }} no {{ $f->noOficiales === 1 ? 'oficial' : 'oficiales' }}@endif</span>
                            </th>
                            <td class="is-centro sa-historial__pj">{{ $f->pj }}</td>
                            <td class="is-centro">{{ $f->goles }}</td>
                            <td class="is-centro sa-historial__det">{{ $f->periodo }}</td>
                            <td class="is-centro sa-historial__det">{{ $f->noOficiales ?: '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tabla>

            @if ($jugadores->hasPages())
                <div class="sa-recuadro__margen">
                    <x-paginacion :paginator="$jugadores" label="jugadores" :folios="true" />
                </div>
            @endif
        @endif
    </x-recuadro>
@endsection
