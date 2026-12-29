@extends('layouts.site')

{{--
    /estadio/{slug}: LA FICHA DE UNA CANCHA (tanda 3 del estilo, 2026-12-29), como las otras fichas:
    cabecera con la ciudad y los resultados de Argentina en los oficiales que jugó ahí, la banda con
    lo que sabemos (lo que falta no se dibuja) y los partidos por año; los no oficiales, aparte.
--}}

@php
    $pais = App\Support\Paises::nombre($cancha->country) ?? $cancha->country;
    $kicker = new Illuminate\Support\HtmlString('<a href="'.e(route('estadios.index')).'">Estadios</a>'.($pais ? ' · '.e($pais) : ''));
    $enlace = fn ($g) => new Illuminate\Support\HtmlString('<a href="'.e(route('partidos.show', $g->slug)).'">'.e($g->dateLabel().', '.$g->argentina_goals.'-'.$g->rival_goals.' con '.$g->rival->name).'</a>');
    $datos = array_filter([
        'Club' => $cancha->owner?->name,
        'Capacidad' => $cancha->capacity ? number_format($cancha->capacity, 0, ',', '.') : null,
        'Primer partido' => $enlace($primero),
        'Último partido' => $primero->id !== $ultimo->id ? $enlace($ultimo) : null,
    ]);
    $plural = fn (int $n, string $uno, string $varios) => $n.' '.($n === 1 ? $uno : $varios);
@endphp

@section('title', $cancha->name.' ('.$cancha->city.') — Estadísticas Selección Argentina')
@section('description', 'Los partidos de la Selección Argentina en '.$cancha->name.', '.$cancha->city.', con la fuente de cada dato.')

@section('content')
    <x-cabecera-ficha :titulo="$cancha->name" :kicker="$kicker" :cifras="$balance['pj'] ? [
        [$balance['pj'], $balance['pj'] === 1 ? 'partido oficial' : 'partidos oficiales'],
        [$balance['g'].'-'.$balance['e'].'-'.$balance['p'], 'ganados, empatados, perdidos'],
        [$balance['gf'].'-'.$balance['gc'], 'goles a favor y en contra'],
    ] : []">
        @if ($cancha->city)
            <x-slot:bajada>{{ implode(', ', array_filter([$cancha->city, $pais])) }}</x-slot:bajada>
        @endif
    </x-cabecera-ficha>

    <x-ficha-tecnica titulo="Ficha técnica" :datos="$datos" />

    @if ($oficiales->isNotEmpty())
        <x-recuadro titulo="Los partidos de Argentina" :cifra="$plural($oficiales->count(), 'partido', 'partidos')">
            <x-partidos-por-anio :partidos="$oficiales" />
        </x-recuadro>
    @endif

    @if ($noOficiales->isNotEmpty())
        <x-recuadro titulo="No oficiales" :cifra="$plural($noOficiales->count(), 'partido', 'partidos')">
            <x-slot:bajada>No cuentan en las cifras.</x-slot:bajada>
            <x-partidos-por-anio :partidos="$noOficiales" />
        </x-recuadro>
    @endif
@endsection
