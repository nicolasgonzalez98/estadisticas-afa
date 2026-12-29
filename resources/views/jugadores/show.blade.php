@extends('layouts.site')

{{--
    /jugador/{slug}: LA FICHA DE UN JUGADOR (chunk 1.5; ✔ Nico, 2026-12-28: la opción C del artifact
    «páginas que faltan»). Cabecera con las cifras, ficha técnica al costado y, a la derecha, el
    resumen por competencia y por rival y todos sus partidos oficiales.

    - «Representó a»: los clubes que escribe la fuente en sus partidos (✔ Nico).
    - Cuentan sólo los oficiales; los no oficiales se dicen aparte.
    - Lo que no tenemos (foto, nacimiento) dice «Sin foto» / «Sin dato».
--}}

@php
    $kicker = new Illuminate\Support\HtmlString('<a href="'.e(route('jugadores.index')).'">Jugadores</a> · Selección mayor');
    $nombre = $persona->nickname
        ? trim(($persona->first_name ? $persona->first_name.' ' : '').'«'.$persona->nickname.'» '.$persona->last_name)
        : $persona->fullName();
    $primero = $partidos->first()?->partido;
    $ultimo = $partidos->last()?->partido;
    $anios = $primero ? $primero->played_on->format('Y').($ultimo->played_on->format('Y') !== $primero->played_on->format('Y') ? '–'.$ultimo->played_on->format('Y') : '') : null;
    $enlace = fn ($p) => new Illuminate\Support\HtmlString('<a href="'.e(route('partidos.show', $p->slug)).'">'.e($p->played_on->format('d/m/Y').', '.$p->argentina_goals.'-'.$p->rival_goals.' con '.$p->rival->name).'</a>');
    $nacimiento = collect([$persona->born_on?->format('d/m/Y') ?? $persona->born_year, $persona->birth_place])->filter()->implode(' · ');
    $fallecimiento = collect([$persona->died_on?->format('d/m/Y'), $persona->death_place])->filter()->implode(' · ');
@endphp

@section('title', $nombre.' — Estadísticas Selección Argentina')
@section('description', $nombre.': sus partidos con la Selección Argentina, goles y clubes, con la fuente de cada dato.')

@section('content')
    <x-cabecera-ficha :titulo="$nombre" :kicker="$kicker" :foto="true" :cifras="[
        [$balance['pj'], $balance['pj'] === 1 ? 'partido oficial' : 'partidos oficiales'],
        [$balance['goles'], $balance['goles'] === 1 ? 'gol' : 'goles'],
        [$balance['g'].'-'.$balance['e'].'-'.$balance['p'], 'ganados, empatados, perdidos'],
        ...($anios ? [[$anios, 'con la Selección']] : []),
    ]">
        @if ($clubes->isNotEmpty())
            <x-slot:bajada>Representó a: {{ $clubes->implode(', ') }}</x-slot:bajada>
        @endif
    </x-cabecera-ficha>

    <div class="sa-columnas">
        <x-ficha-tecnica class="sa-columnas__costado" :datos="[
            'Nombre completo' => $persona->fullName(),
            'Apodo' => $persona->nickname,
            'Nacimiento' => $nacimiento,
            'Fallecimiento' => $fallecimiento,
            'Debut' => $primero ? $enlace($primero) : null,
            'Último partido' => $ultimo ? $enlace($ultimo) : null,
            'También figura como' => $persona->aliases->pluck('name')->implode(', '),
        ]">Partidos oficiales de la selección mayor. Cada dato, con su fuente en la ficha del partido.</x-ficha-tecnica>

        <div class="sa-columnas__principal">
            @if ($partidos->isEmpty())
                <x-vacio>Jugó sólo partidos no oficiales ({{ $noOficiales }}).</x-vacio>
            @else
                <x-seccion title="Por competencia">
                    <x-tabla>
                        <thead><tr><th scope="col">Competencia</th><th scope="col">PJ</th><th scope="col">G</th><th scope="col">E</th><th scope="col">P</th><th scope="col">Goles</th></tr></thead>
                        <tbody>
                            @foreach ($porCompetencia as $fila)
                                <tr><th scope="row">@if ($fila['slug'])<a href="{{ route('copas.competencia', $fila['slug']) }}">{{ $fila['nombre'] }}</a>@else{{ $fila['nombre'] }}@endif</th><td>{{ $fila['pj'] }}</td><td>{{ $fila['g'] }}</td><td>{{ $fila['e'] }}</td><td>{{ $fila['p'] }}</td><td>{{ $fila['goles'] }}</td></tr>
                            @endforeach
                        </tbody>
                        <tfoot><tr><th scope="row">Total</th><td>{{ $balance['pj'] }}</td><td>{{ $balance['g'] }}</td><td>{{ $balance['e'] }}</td><td>{{ $balance['p'] }}</td><td>{{ $balance['goles'] }}</td></tr></tfoot>
                    </x-tabla>
                </x-seccion>

                <x-seccion title="Por rival">
                    <x-tabla>
                        <thead><tr><th scope="col">Rival</th><th scope="col">PJ</th><th scope="col">G</th><th scope="col">E</th><th scope="col">P</th><th scope="col">Goles</th></tr></thead>
                        <tbody>
                            @foreach ($porRival as $fila)
                                <tr><th scope="row">@if ($fila['slug'])<a href="{{ route('rivales.show', $fila['slug']) }}">{{ $fila['nombre'] }}</a>@else{{ $fila['nombre'] }}@endif</th><td>{{ $fila['pj'] }}</td><td>{{ $fila['g'] }}</td><td>{{ $fila['e'] }}</td><td>{{ $fila['p'] }}</td><td>{{ $fila['goles'] }}</td></tr>
                            @endforeach
                        </tbody>
                    </x-tabla>
                </x-seccion>

                <x-seccion :title="'Sus '.$balance['pj'].' partidos'" :note="$noOficiales ? 'Además jugó '.$noOficiales.' no oficiales, que no cuentan en las cifras.' : null">
                    <x-tabla>
                        <thead><tr><th scope="col">Fecha</th><th scope="col">Partido</th><th scope="col">Resultado</th><th scope="col" class="sa-solo-ancho">Competencia</th><th scope="col" class="sa-solo-ancho">Club</th><th scope="col">Goles</th></tr></thead>
                        <tbody>
                            @foreach ($partidos as $fila)
                                <tr>
                                    <td>{{ $fila->partido->dateLabel() }}</td>
                                    <th scope="row"><a href="{{ route('partidos.show', $fila->partido->slug) }}">Argentina {{ $fila->partido->argentina_goals }}-{{ $fila->partido->rival_goals }} {{ $fila->rival }}</a></th>
                                    <td><x-resultado :letra="$fila->resultado" /></td>
                                    <td class="sa-solo-ancho">@if ($fila->competenciaSlug && $fila->anio)<a href="{{ route('copas.edicion', [$fila->competenciaSlug, $fila->anio]) }}">{{ $fila->competencia }}</a>@else{{ $fila->competencia }}@endif</td>
                                    <td class="sa-solo-ancho">{{ $fila->club }}</td>
                                    <td>{{ $fila->goles ?: '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-tabla>
                </x-seccion>
            @endif
        </div>
    </div>
@endsection
