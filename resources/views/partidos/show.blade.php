@extends('layouts.site')

{{--
    /partido/{slug}: LA FICHA DE UN PARTIDO (chunk 1.3), con la estructura de la de Archivo Quemero:
    el marcador con los goleadores, los datos, las formaciones y el bloque de fuentes con el autor.
    Tanda 5 del estilo (✔ Nico, 2026-12-29: «Marcador en la franja azul»): el marcador va en la franja
    de las fichas, con el año y la competencia arriba; los datos, en la banda; las formaciones, en un
    recuadro.

    - Argentina va siempre a la izquierda (dudas §13).
    - El club de cada jugador es el que escribe la fuente al lado del nombre, en ese partido.
    - Los jugadores rivales no tienen ficha (dudas §8): van con el nombre que da la fuente.
    - Lo que falta se dice («Formación sin cargar»), nunca se rellena.
--}}

@php
    $argentina = $partido->argentina;
    $rival = $partido->rival;
    $categoria = $argentina->category;
    $titulo = $argentina->name.' vs. '.$rival->name;
    $anio = $partido->played_on?->format('Y');
    $edicion = $partido->edition;
    $kicker = new Illuminate\Support\HtmlString(implode(' · ', array_filter([
        $anio ? '<a href="'.e(route('partidos.anio', ['anio' => $anio] + ($categoria && $categoria !== App\Enums\Category::Mayor ? ['categoria' => $categoria->slug()] : []))).'">Partidos de '.e($anio).'</a>' : null,
        $categoria && $categoria !== App\Enums\Category::Mayor ? e($categoria->label()) : null,
        $edicion ? ($edicion->competition && $edicion->year_start
            ? '<a href="'.e(route('copas.edicion', [$edicion->competition->slug, $edicion->year_start])).'">'.e($edicion->label).'</a>'
            : e($edicion->label)) : null,
        $partido->round_label ? e($partido->round_label) : null,
    ])));

    // Las fuentes del partido entero y de cada renglón, una vez cada una, con lo que respaldan.
    $citas = collect()
        ->merge($partido->factSources)
        ->merge($partido->lineupEntries->flatMap->factSources)
        ->merge($partido->events->flatMap->factSources)
        ->filter(fn ($c) => $c->source !== null);
    $fuentes = $citas->groupBy('source_id');
    $campos = [
        'result' => 'resultado', 'lineups' => 'formaciones', 'events' => 'goles',
        'referee' => 'árbitro', 'venue' => 'lugar', 'coach' => 'técnico', 'official' => 'oficialidad',
        'date' => 'fecha', 'lineup_argentina' => 'formación de Argentina', 'lineup_rival' => 'formación del rival',
        'attendance' => 'público', 'home_team' => 'local', 'kickoff' => 'hora', 'notes' => 'nota',
    ];
@endphp

@section('title', ($partido->hasScore()
    ? $argentina->name.' '.$partido->argentina_goals.'-'.$partido->rival_goals.' '.$rival->name
    : $titulo).' · '.$partido->dateLabel().' — Estadísticas Selección Argentina')
@section('description', $titulo.', '.$partido->edition?->label.', '.$partido->dateLabel().'. Resultado, formaciones y goles, con la fuente de cada dato.')

@section('content')

    <x-ficha-partido :game="$partido" :kicker="$kicker" :anterior="$anterior" :siguiente="$siguiente" />

    <x-recuadro titulo="Formaciones">
        <x-formaciones :game="$partido" />
    </x-recuadro>

    {{-- ---------- Fuentes ----------
         Cada fuente una vez, con su autor visible (lo pide la licencia de RSSSF) y lo que respalda. --}}
    <x-seccion title="Fuentes">
        @if ($fuentes->isEmpty())
            <x-vacio title="Sin fuente cargada">
                Este partido todavía no tiene su fuente asociada. En este archivo un dato sin fuente no
                se da por bueno: se va a revisar.
            </x-vacio>
        @else
            <ul class="sa-sources">
                @foreach ($fuentes as $grupo)
                    @php
                        $respalda = $grupo->contains(fn ($c) => $c->field === null)
                            ? null
                            : $grupo->pluck('field')->unique()->map(fn ($f) => $campos[$f] ?? $f)->join(', ', ' y ');
                    @endphp
                    <x-fuente :source="$grupo->first()->source">
                        @if ($respalda)
                            <span class="sa-source__note">· {{ $respalda }}</span>
                        @endif
                    </x-fuente>
                @endforeach
            </ul>
        @endif
    </x-seccion>

@endsection
