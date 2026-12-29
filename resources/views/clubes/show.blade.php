@extends('layouts.site')

{{--
    /club/{slug}: LA FICHA DE UN CLUB (2026-12-29, ✔ Nico: «seguí con clubes»), como las otras fichas:
    la cabecera con lo que el club dio en los oficiales, la banda con lo que sabemos (lo que falta no se
    dibuja) y sus jugadores: los que la fuente daba en el club cuando jugaron (docs/mapa-del-sitio.md).
    Los que con el club jugaron sólo no oficiales, aparte.
--}}

@php
    $kicker = new Illuminate\Support\HtmlString('<a href="'.e(route('clubes.index')).'">Clubes</a>');
    $enlace = fn ($g) => new Illuminate\Support\HtmlString('<a href="'.e(route('partidos.show', $g->slug)).'">'
        .e($g->dateLabel().($g->hasScore() ? ', '.$g->argentina_goals.'-'.$g->rival_goals : '').' con '.$g->rival->name).'</a>');
    $datos = array_filter([
        'Primer partido' => $enlace($primero),
        'Último partido' => $ultimo ? $enlace($ultimo) : null,
        'También figura como' => $club->aliases->pluck('name')->join(', '),
    ]);
    $plural = fn (int $n, string $uno, string $varios) => $n.' '.($n === 1 ? $uno : $varios);
@endphp

@section('title', $club->name.' — Estadísticas Selección Argentina')
@section('description', 'Los jugadores que '.$club->name.' dio a la Selección Argentina, con sus partidos y goles.')

@section('content')
    <x-cabecera-ficha :titulo="$club->name" :kicker="$kicker" :cifras="$resumen['jugadores'] ? [
        [$resumen['jugadores'], $resumen['jugadores'] === 1 ? 'jugador en partidos oficiales' : 'jugadores en partidos oficiales'],
        [$resumen['presencias'], $resumen['presencias'] === 1 ? 'presencia' : 'presencias'],
        [$resumen['goles'], $resumen['goles'] === 1 ? 'gol' : 'goles'],
    ] : []" />

    <x-ficha-tecnica titulo="Ficha técnica" :datos="$datos">El club de cada jugador es el que da la fuente en cada partido.</x-ficha-tecnica>

    @foreach ([['Jugadores', $jugadores, true], ['Sólo en no oficiales', $soloNoOficiales, false]] as [$titulo, $filas, $oficial])
        @continue($filas->isEmpty())
        <x-recuadro :titulo="$titulo" :cifra="$plural($filas->count(), 'jugador', 'jugadores')">
            @unless ($oficial)
                <x-slot:bajada>No cuentan en las cifras.</x-slot:bajada>
            @endunless
            <x-tabla class="sa-historial__tabla">
                <caption class="sa-oculto">{{ $titulo }} de {{ $club->name }} en la selección, con sus partidos{{ $oficial ? ' y goles' : '' }}.</caption>
                <thead>
                    <tr>
                        <th scope="col" class="sa-historial__col-rival">Jugador</th>
                        <th scope="col" class="is-centro"><abbr title="{{ $oficial ? 'Partidos oficiales' : 'Partidos no oficiales' }} jugados siendo del club">PJ</abbr></th>
                        @if ($oficial)
                            <th scope="col" class="is-centro sa-historial__det">Goles</th>
                        @endif
                        <th scope="col" class="is-centro sa-historial__det">Período</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($filas as $f)
                        <tr>
                            <th scope="row" class="sa-historial__col-rival">
                                <a class="sa-historial__rival" href="{{ route('jugadores.show', $f['persona']->slug) }}">
                                    <span class="sa-historial__nombre">{{ $f['persona']->fullName() }}</span>
                                </a>
                                <span class="sa-historial__sub">{{ implode(' · ', array_filter([$oficial && $f['goles'] ? $plural($f['goles'], 'gol', 'goles') : null, $f['periodo']])) }}</span>
                            </th>
                            <td class="is-centro sa-historial__pj">{{ $f['pj'] }}</td>
                            @if ($oficial)
                                <td class="is-centro sa-historial__det">{{ $f['goles'] }}</td>
                            @endif
                            <td class="is-centro sa-historial__det">{{ $f['periodo'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tabla>
        </x-recuadro>
    @endforeach
@endsection
