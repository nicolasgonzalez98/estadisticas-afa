@extends('layouts.site')

{{--
    /copa/{competencia}/{año}: UNA EDICIÓN (chunk 1.4; ✔ Nico, 2026-12-28: la opción C del artifact,
    sin la tabla de árbitros).

    Tanda 2c del estilo (2026-12-29, con la revisión de Archivo Quemero): la cabecera de las fichas con
    las cifras de Argentina y la edición anterior y la siguiente; una banda sin título con la tarjeta
    del campeón (la eligió Nico en el mockup C) y el organizador, y lo que no sabemos no se dibuja (✔
    Nico, 2026-12-29: «borrá ese título», «si no hay dato de campeón u organizador, no muestres nada»); la
    tabla con `<x-tabla-posiciones>`; los partidos en filas, sin la píldora Ganó/Empató/Perdió; el
    plantel se elige con `.sa-toggle` (no con pestañas, que son saltos dentro de la página) y los
    goleadores van como ranking (`<x-goleadores>`). Los amistosos no tienen campeón ni organizador: sin
    banda.
--}}

@php
    $competencia = $edicion->competition;
    $titulo = $edicion->label;
    $kicker = new Illuminate\Support\HtmlString('<a href="'.e(route('copas.index')).'">Copas</a> · <a href="'.e(route('copas.competencia', $competencia->slug)).'">'.e($competencia->name).'</a>');
    $invicta = $campeonArgentina && $balance['p'] === 0;
    $nota = $campeonArgentina
        ? ($invicta ? 'Argentina, campeona invicta' : 'Argentina, campeona')
        : ($puesto ? 'Argentina: '.$puesto.'.º puesto' : null);
    $organizador = $edicion->hosts->sortBy('sort_order')->map(fn ($h) => App\Support\Paises::nombre($h->country) ?? $h->country)->implode(', ');
    $esAmistoso = $competencia->type === 'amistoso';
    // La banda: el campeón va en su tarjeta; lo que no sabemos no se dibuja.
    $datos = $esAmistoso ? [] : array_filter([
        'Organizador' => $organizador ?: null,
        'Puesto de Argentina' => ! $edicion->champion && $puesto ? $puesto.'.º' : null,
    ]);
    $plural = fn (int $n, string $uno, string $varios) => $n.' '.($n === 1 ? $uno : $varios);
    $campos = ['champion' => 'campeón', 'hosts' => 'organizador', 'standings' => 'tabla', 'squads' => 'planteles'];
@endphp

@section('title', $titulo.' — Estadísticas Selección Argentina')
@section('description', $titulo.': campeón, tabla, partidos y planteles, con la fuente de cada dato.')

@section('content')
    <x-cabecera-ficha :titulo="$titulo" :kicker="$kicker" :cifras="$balance['pj'] ? [
        [$balance['pj'], $balance['pj'] === 1 ? 'partido oficial' : 'partidos oficiales'],
        [$balance['g'].'-'.$balance['e'].'-'.$balance['p'], 'ganados, empatados, perdidos'],
        [$balance['gf'].'-'.$balance['gc'], 'goles a favor y en contra'],
    ] : []">
        @if ($anterior || $siguiente)
            <x-slot:bajada>
                @if ($anterior)<a href="{{ route('copas.edicion', [$competencia->slug, $anterior->year_start]) }}" aria-label="Edición anterior: {{ $anterior->label }}">← {{ $anterior->year_start }}</a>@endif
                @if ($anterior && $siguiente) · @endif
                @if ($siguiente)<a href="{{ route('copas.edicion', [$competencia->slug, $siguiente->year_start]) }}" aria-label="Edición siguiente: {{ $siguiente->label }}">{{ $siguiente->year_start }} →</a>@endif
            </x-slot:bajada>
        @endif
    </x-cabecera-ficha>

    @if ($edicion->champion || $datos !== [])
        <x-ficha-tecnica titulo="" aria-label="Datos de la edición" :datos="$datos">
            @if ($edicion->champion)
                <x-slot:destacado>
                    <div class="sa-campeon">
                        <span class="sa-campeon__rotulo">Campeón</span>
                        <strong class="sa-campeon__nombre">{{ $edicion->champion->name }}</strong>
                        @if ($nota)
                            <span class="sa-campeon__nota">{{ $nota }}</span>
                        @endif
                    </div>
                </x-slot:destacado>
            @endif
        </x-ficha-tecnica>
    @endif

    @if ($edicion->standings->isNotEmpty())
        <x-tabla-posiciones id="tabla" :posiciones="$edicion->standings" :propio="$argentinaId" :campeon="$edicion->champion_team_id" />
    @endif

    <x-recuadro id="partidos" titulo="Los partidos de Argentina" :cifra="$plural($oficiales->count(), 'partido', 'partidos')">
        @if ($edicion->standings->isNotEmpty())
            <x-slot:bajada>Los partidos entre las otras selecciones no están cargados: sólo cuentan en la tabla.</x-slot:bajada>
        @endif
        @if ($oficiales->isEmpty())
            <div class="sa-recuadro__margen">
                <x-vacio>{{ $noOficiales->isEmpty() ? 'Todavía no hay partidos de Argentina cargados en esta edición.' : 'En esta edición Argentina jugó sólo partidos no oficiales.' }}</x-vacio>
            </div>
        @else
            <ul class="sa-fixtures">
                @foreach ($oficiales as $partido)
                    <x-partido-fila :game="$partido" :torneo="false" />
                @endforeach
            </ul>
        @endif
    </x-recuadro>

    @if ($noOficiales->isNotEmpty())
        <x-recuadro titulo="No oficiales" :cifra="$plural($noOficiales->count(), 'partido', 'partidos')">
            <x-slot:bajada>No cuentan en las cifras.</x-slot:bajada>
            <ul class="sa-fixtures">
                @foreach ($noOficiales as $partido)
                    <x-partido-fila :game="$partido" :torneo="false" />
                @endforeach
            </ul>
        </x-recuadro>
    @endif

    @if ($planteles->isNotEmpty())
        <x-recuadro id="planteles" titulo="Planteles" :cifra="$plural($elegido->jugadores->count(), 'jugador', 'jugadores')">
            @if ($planteles->count() > 1)
                <x-slot:bajada>
                    <div class="sa-toggle" role="group" aria-label="Elegir plantel">
                        @foreach ($planteles as $plantel)
                            <a href="{{ ($plantel === $planteles->first() ? request()->fullUrlWithoutQuery(['plantel']) : request()->fullUrlWithQuery(['plantel' => $plantel->equipo->slug])).'#planteles' }}"
                               @class(['sa-toggle__opcion', 'is-active' => $plantel === $elegido])
                               @if ($plantel === $elegido) aria-current="true" @endif>{{ $plantel->equipo->name }}{{ $plantel->equipo->id === $edicion->champion_team_id ? ', campeón' : '' }}</a>
                        @endforeach
                    </div>
                </x-slot:bajada>
            @endif
            <x-tabla class="sa-historial__tabla">
                <caption class="sa-oculto">Plantel de {{ $elegido->equipo->name }} en {{ $titulo }}</caption>
                <thead><tr><th scope="col" class="sa-historial__col-rival">Jugador</th><th scope="col">Club</th></tr></thead>
                <tbody>
                    @foreach ($elegido->jugadores as $j)
                        <tr>
                            <th scope="row" class="sa-historial__col-rival">
                                @if ($j->person)
                                    <a class="sa-historial__rival" href="{{ route('jugadores.show', $j->person->slug) }}"><span class="sa-historial__nombre">{{ $j->raw_name }}</span></a>
                                @else
                                    {{ $j->raw_name }}
                                @endif
                            </th>
                            <td>{{ $j->sourceClub?->name ?? $j->source_club }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tabla>
        </x-recuadro>
    @endif

    @if ($goleadores !== [])
        <x-recuadro id="goleadores" titulo="Goleadores de Argentina" :cifra="$plural(count($goleadores), 'jugador', 'jugadores')">
            <x-goleadores :goleadores="$goleadores" :cobertura="$cobertura" />
        </x-recuadro>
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
@endsection
