@extends('layouts.site')

{{--
    /copa/{competencia}/{año}: UNA EDICIÓN (chunk 1.4; ✔ Nico, 2026-12-28: la opción C del artifact,
    sin la tabla de árbitros). El campeón, los datos y la tabla al costado; a la derecha los partidos
    de Argentina, los planteles en pestañas y los goleadores de Argentina.
--}}

@php
    $titulo = $edicion->label;
    $argentina = $partidos->first()?->argentina;
    $res = $partidos->map->outcome();
    $invicta = $campeonArgentina && ! $res->contains('p');
    $nota = $campeonArgentina
        ? ($invicta ? 'Argentina, campeona invicta' : 'Argentina, campeona')
        : ($puesto ? 'Argentina: '.$puesto.'.º puesto' : null);
    $organizador = $edicion->hosts->sortBy('sort_order')->map(fn ($h) => App\Support\Paises::nombre($h->country) ?? $h->country)->implode(', ');
    $campos = ['champion' => 'campeón', 'hosts' => 'organizador', 'standings' => 'tabla', 'squads' => 'planteles'];
@endphp

@section('title', $titulo.' — Estadísticas Selección Argentina')
@section('description', $titulo.': campeón, tabla, partidos y planteles, con la fuente de cada dato.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker"><a href="{{ route('copas.index') }}">Copas</a> · <a href="{{ route('copas.competencia', $edicion->competition->slug) }}">{{ $edicion->competition->name }}</a></p>
        <h1 class="sa-score__club">{{ $titulo }}</h1>
    </article>

    <div class="sa-columnas">
        <div class="sa-columnas__costado sa-pila">
            @if ($edicion->champion)
                <div class="sa-campeon">
                    <span class="sa-campeon__rotulo">Campeón</span>
                    <strong class="sa-campeon__nombre">{{ $edicion->champion->name }}</strong>
                    @if ($nota)
                        <span class="sa-campeon__nota">{{ $nota }}</span>
                    @endif
                </div>
            @endif

            <x-ficha-tecnica titulo="La edición" :datos="[
                'Organizador' => $organizador,
                'Partidos de Argentina' => $partidos->count() ?: null,
                'Balance de Argentina' => $partidos->isEmpty() ? null : $res->filter(fn ($r) => $r === 'g')->count().'-'.$res->filter(fn ($r) => $r === 'e')->count().'-'.$res->filter(fn ($r) => $r === 'p')->count(),
                'Goles de Argentina' => $partidos->isEmpty() ? null : $partidos->sum('argentina_goals').' a favor, '.$partidos->sum('rival_goals').' en contra',
            ]" />

            @if ($edicion->standings->isNotEmpty())
                <x-tabla caption="La tabla de la fuente">
                    <thead><tr><th scope="col">Pos.</th><th scope="col">Selección</th><th scope="col">PJ</th><th scope="col">DG</th><th scope="col">Pts.</th></tr></thead>
                    <tbody>
                        @foreach ($edicion->standings->sortBy('position') as $fila)
                            @php $dg = $fila->goals_for - $fila->goals_against; @endphp
                            <tr @class(['sa-fila-propia' => $fila->team_id === $argentina?->id])>
                                <td>{{ $fila->position }}</td>
                                <th scope="row">@if ($fila->team_id !== $argentina?->id)<a href="{{ route('rivales.show', $fila->team->slug) }}">{{ $fila->team->name }}</a>@else{{ $fila->team->name }}@endif</th>
                                <td>{{ $fila->played }}</td>
                                <td>{{ $dg > 0 ? '+'.$dg : ($dg < 0 ? '−'.abs($dg) : '0') }}</td>
                                <td>{{ $fila->points }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-tabla>
            @endif
        </div>

        <div class="sa-columnas__principal">
            <x-seccion title="Los partidos de Argentina" note="Los partidos entre las otras selecciones no están cargados: sólo cuentan en la tabla.">
                @if ($partidos->isEmpty())
                    <x-vacio>Todavía no hay partidos de Argentina cargados en esta edición.</x-vacio>
                @else
                    <x-tabla>
                        <thead><tr><th scope="col">Fecha</th><th scope="col">Partido</th><th scope="col">Resultado</th><th scope="col" class="sa-solo-ancho">Cancha</th></tr></thead>
                        <tbody>
                            @foreach ($partidos as $p)
                                <tr>
                                    <td>{{ $p->dateLabel() }}</td>
                                    <th scope="row"><a href="{{ route('partidos.show', $p->slug) }}">Argentina {{ $p->argentina_goals }}-{{ $p->rival_goals }} {{ $p->rival->name }}</a></th>
                                    <td><x-resultado :letra="$p->outcome()" /></td>
                                    <td class="sa-solo-ancho">{{ $p->venue?->name ?? $p->city }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-tabla>
                @endif
            </x-seccion>

            @if ($planteles->isNotEmpty())
                <x-seccion title="Planteles">
                    <nav class="sa-pestanas" aria-label="Elegir plantel">
                        @foreach ($planteles as $plantel)
                            <a href="{{ request()->fullUrlWithQuery(['plantel' => $plantel->equipo->slug]) }}" @if ($plantel === $elegido) aria-current="true" @endif>
                                {{ $plantel->equipo->name }}{{ $plantel->equipo->id === $edicion->champion_team_id ? ', campeón' : '' }} · {{ $plantel->jugadores->count() }}
                            </a>
                        @endforeach
                    </nav>
                    <x-tabla>
                        <thead><tr><th scope="col">Jugador</th><th scope="col">Club</th></tr></thead>
                        <tbody>
                            @foreach ($elegido->jugadores as $j)
                                <tr>
                                    <th scope="row">
                                        @if ($j->person)
                                            <a href="{{ route('jugadores.show', $j->person->slug) }}">{{ $j->raw_name }}</a>
                                        @else
                                            {{ $j->raw_name }}
                                        @endif
                                    </th>
                                    <td>{{ $j->sourceClub?->name ?? $j->source_club }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-tabla>
                </x-seccion>
            @endif

            @if ($goleadores->isNotEmpty())
                <x-seccion title="Goleadores de Argentina">
                    <x-tabla>
                        <thead><tr><th scope="col">Jugador</th><th scope="col">Goles</th></tr></thead>
                        <tbody>
                            @foreach ($goleadores as $g)
                                <tr>
                                    <th scope="row">
                                        @if ($g->persona)
                                            <a href="{{ route('jugadores.show', $g->persona->slug) }}">{{ $g->nombre }}</a>
                                        @else
                                            {{ $g->nombre }}
                                        @endif
                                    </th>
                                    <td>{{ $g->goles }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-tabla>
                </x-seccion>
            @endif

            @if ($fuentes->isNotEmpty())
                <x-seccion title="Fuentes">
                    <ul class="sa-sources">
                        @foreach ($fuentes as $grupo)
                            <x-fuente :source="$grupo->first()->source">
                                <span class="sa-source__note">· {{ $grupo->pluck('field')->unique()->map(fn ($f) => $campos[$f] ?? $f)->join(', ', ' y ') }}</span>
                            </x-fuente>
                        @endforeach
                    </ul>
                </x-seccion>
            @endif
        </div>
    </div>
@endsection
