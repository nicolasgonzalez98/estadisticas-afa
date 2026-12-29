@extends('layouts.site')

{{--
    /copa/{competencia}: cómo le fue a Argentina en cada edición. Tanda 2c del estilo (2026-12-29): la
    cabecera de las fichas con las cifras y las ediciones en un `<x-desglose>`, la fila entera lleva a
    la edición. Cuentan sólo los oficiales; la columna del campeón aparece sólo si alguna edición lo
    tiene cargado.
--}}

@php
    $kicker = new Illuminate\Support\HtmlString('<a href="'.e(route('copas.index')).'">Copas</a>');
    $n = count($ediciones);
    $conCampeon = collect($ediciones)->contains(fn ($e) => $e['campeon'] !== '');
@endphp

@section('title', $competencia->name.' — Estadísticas Selección Argentina')
@section('description', $competencia->name.': todas las ediciones que jugó la Selección Argentina.')

@section('content')
    <x-cabecera-ficha :titulo="$competencia->name" :kicker="$kicker" :cifras="array_values(array_filter([
        [$n, $n === 1 ? 'edición' : 'ediciones'],
        $balance['pj'] ? [$balance['pj'], $balance['pj'] === 1 ? 'partido oficial' : 'partidos oficiales'] : null,
        $balance['pj'] ? [$balance['g'].'-'.$balance['e'].'-'.$balance['p'], 'ganados, empatados, perdidos'] : null,
        $balance['pj'] ? [$balance['gf'].'-'.$balance['gc'], 'goles a favor y en contra'] : null,
    ]))">
        @if ($periodo || $noOficiales)
            <x-slot:bajada>
                @if ($periodo)Ediciones cargadas: {{ str_contains($periodo, '–') ? 'de '.str_replace('–', ' a ', $periodo) : $periodo }}.@endif
                @if ($noOficiales) Además, {{ $noOficiales }} no {{ $noOficiales === 1 ? 'oficial, que no cuenta' : 'oficiales, que no cuentan' }} en las cifras.@endif
            </x-slot:bajada>
        @endif
    </x-cabecera-ficha>

    <x-desglose titulo="Ediciones" :tablas="[['columna' => 'Edición', 'filas' => $ediciones]]" :extras="[
        ['GF', 'Goles a favor', 'gf', true],
        ['GC', 'Goles en contra', 'gc', true],
        ...($conCampeon ? [['Campeón', 'Campeón', 'campeon', true]] : []),
    ]" />
@endsection
