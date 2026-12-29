@extends('layouts.site')

{{--
    /clubes: LOS CLUBES DE ORIGEN (2026-12-29, ✔ Nico: «seguí con clubes»), ordenados por cuántos
    jugadores dieron (docs/mapa-del-sitio.md). El registro con las clases de /rivales y /arbitros: la
    fila entera lleva a la ficha, los jugadores en negrita y el resto, en el celular, debajo del nombre.
    Cuentan los oficiales; los clubes que sólo dieron jugadores en no oficiales van aparte. Sin escudos
    (dudas §6).
--}}

@php
    $plural = fn (int $n, string $uno, string $varios) => $n.' '.($n === 1 ? $uno : $varios);
@endphp

@section('title', 'Clubes — Estadísticas Selección Argentina')
@section('description', 'Los clubes que dieron jugadores a la Selección Argentina, con sus presencias y goles.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Clubes</h1>
    </article>

    @if ($clubes->isEmpty() && $soloNoOficiales->isEmpty())
        <x-vacio title="Todavía no hay clubes cargados">Un club aparece acá cuando una formación cargada dice de qué club era cada jugador.</x-vacio>
    @endif

    @foreach ([['Clubes en partidos oficiales', $clubes, true], ['Sólo en no oficiales', $soloNoOficiales, false]] as [$titulo, $filas, $oficial])
        @continue($filas->isEmpty())
        <x-recuadro :titulo="$titulo" :cifra="$plural($filas->count(), 'club', 'clubes')">
            @unless ($oficial)
                <x-slot:bajada>No cuentan en las cifras.</x-slot:bajada>
            @endunless
            <x-tabla class="sa-historial__tabla">
                <caption class="sa-oculto">{{ $titulo }}: cuántos jugadores dio cada club a la selección.</caption>
                <thead>
                    <tr>
                        <th scope="col" class="sa-historial__col-rival">Club</th>
                        <th scope="col" class="is-centro"><abbr title="Jugadores distintos que jugaron siendo del club">Jugadores</abbr></th>
                        @if ($oficial)
                            <th scope="col" class="is-centro sa-historial__det"><abbr title="Un jugador del club en un partido oficial">Presencias</abbr></th>
                            <th scope="col" class="is-centro sa-historial__det">Goles</th>
                        @endif
                        <th scope="col" class="is-centro sa-historial__det">Período</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($filas as $f)
                        <tr>
                            <th scope="row" class="sa-historial__col-rival">
                                <a class="sa-historial__rival" href="{{ route('clubes.show', $f['club']->slug) }}">
                                    <span class="sa-historial__nombre">{{ $f['club']->name }}</span>
                                </a>
                                <span class="sa-historial__sub">{{ implode(' · ', array_filter($oficial
                                    ? [$plural($f['presencias'], 'presencia', 'presencias'), $f['goles'] ? $plural($f['goles'], 'gol', 'goles') : null, $f['periodo']]
                                    : [$f['periodoNoOficiales']])) }}</span>
                            </th>
                            <td class="is-centro sa-historial__pj">{{ $oficial ? $f['jugadores'] : $f['jugadoresNoOficiales'] }}</td>
                            @if ($oficial)
                                <td class="is-centro sa-historial__det">{{ $f['presencias'] }}</td>
                                <td class="is-centro sa-historial__det">{{ $f['goles'] }}</td>
                            @endif
                            <td class="is-centro sa-historial__det">{{ $oficial ? $f['periodo'] : $f['periodoNoOficiales'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tabla>
        </x-recuadro>
    @endforeach
@endsection
