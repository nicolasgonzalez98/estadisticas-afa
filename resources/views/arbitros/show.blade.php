@extends('layouts.site')

{{--
    /arbitro/{slug}: LA FICHA DE UN ÁRBITRO (tanda 3 del estilo, 2026-12-29), como las otras fichas:
    cabecera con los resultados de Argentina en los oficiales que dirigió, la banda con lo que sabemos
    (sin «Sin dato»: lo que falta no se dibuja) y sus partidos por año; los no oficiales, aparte.
--}}

@php
    $kicker = new Illuminate\Support\HtmlString('<a href="'.e(route('arbitros.index')).'">Árbitros</a>');
    $nombre = $persona->fullName();
    $todos = $oficiales->concat($noOficiales)->sortBy('played_on')->values();
    $enlace = fn ($g) => new Illuminate\Support\HtmlString('<a href="'.e(route('partidos.show', $g->slug)).'">'.e($g->dateLabel().', '.$g->argentina_goals.'-'.$g->rival_goals.' con '.$g->rival->name).'</a>');
    $datos = array_filter([
        'Nacionalidad' => $persona->nationalities->map(fn ($n) => App\Support\Paises::nombre($n->country) ?? $n->country)->join(', '),
        'Primer partido' => $enlace($todos->first()),
        'Último partido' => $todos->count() > 1 ? $enlace($todos->last()) : null,
        'También jugó' => $jugo ? new Illuminate\Support\HtmlString('<a href="'.e(route('jugadores.show', $persona->slug)).'">Su ficha de jugador</a>') : null,
        'También figura como' => $persona->aliases->pluck('name')->join(', '),
    ]);
    $plural = fn (int $n, string $uno, string $varios) => $n.' '.($n === 1 ? $uno : $varios);
@endphp

@section('title', $nombre.', árbitro — Estadísticas Selección Argentina')
@section('description', 'Los partidos de la Selección Argentina que dirigió '.$nombre.', con la fuente de cada dato.')

@section('content')
    <x-cabecera-ficha :titulo="$nombre" :kicker="$kicker" :cifras="$balance['pj'] ? [
        [$balance['pj'], $balance['pj'] === 1 ? 'partido oficial dirigido' : 'partidos oficiales dirigidos'],
        [$balance['g'].'-'.$balance['e'].'-'.$balance['p'], 'Argentina: ganados, empatados, perdidos'],
        [$balance['gf'].'-'.$balance['gc'], 'goles a favor y en contra'],
    ] : []" />

    <x-ficha-tecnica titulo="Ficha técnica" :datos="$datos" />

    @if ($oficiales->isNotEmpty())
        <x-recuadro titulo="Partidos dirigidos" :cifra="$plural($oficiales->count(), 'partido', 'partidos')">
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
