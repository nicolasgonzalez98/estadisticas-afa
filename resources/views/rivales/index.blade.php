@extends('layouts.site')

{{--
    /rivales: cada rival con su balance en los oficiales; los que sólo jugaron no oficiales, aparte.
    Como /historiales de Archivo Quemero (2026-12-28): la tabla se ordena desde los encabezados y el
    filtro de competencia filtra sin recargar (`.sa-form--filtros`, public/js/filtros-vivos.js).
--}}

@php
    $hayFiltros = $filtros['competencia'] || $filtros['orden'] !== 'partidos';
@endphp

@section('title', 'Rivales — Estadísticas Selección Argentina')
@section('description', 'Los rivales de la Selección Argentina, con el historial de cada uno.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Rivales</h1>
    </article>

    <x-historial-tabla :filas="$conOficiales" :filtros="$filtros" titulo="En partidos oficiales">
        {{-- Un filtro con una sola opción no filtra: aparece con dos competencias o más. --}}
        @if ($competencias->count() > 1)
            <x-slot:barra>
                <form class="sa-form sa-form--filtros sa-form--barra" method="get" action="{{ route('rivales.index') }}">
                    <div class="sa-campo">
                        <label class="sa-label" for="sa-rivales-competencia">Competencia</label>
                        <select class="sa-select" name="competencia" id="sa-rivales-competencia">
                            <option value="">Todas las competencias</option>
                            @foreach ($competencias as $c)
                                <option value="{{ $c->competencia->slug }}" @selected($filtros['competencia'] === $c->competencia->slug)>{{ $c->competencia->name }} ({{ $c->partidos }})</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- El orden elegido en los encabezados viaja oculto, para que filtrar no lo pierda. --}}
                    @if ($filtros['orden'] !== 'partidos')
                        <input type="hidden" name="orden" value="{{ $filtros['orden'] }}">
                    @endif
                    <button class="sa-boton" type="submit">Filtrar</button>
                    @if ($hayFiltros)
                        <a class="sa-boton is-suave" href="{{ route('rivales.index') }}">Limpiar</a>
                    @endif
                </form>
            </x-slot:barra>
        @endif
    </x-historial-tabla>

    @if ($soloNoOficiales->isNotEmpty())
        <x-historial-tabla :filas="$soloNoOficiales" :filtros="$filtros" titulo="Sólo en partidos no oficiales">
            No cuentan en el historial de la Selección.
        </x-historial-tabla>
    @endif
@endsection
