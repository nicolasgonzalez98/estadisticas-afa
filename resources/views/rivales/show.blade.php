@extends('layouts.site')

{{--
    /rival/{slug}: LA FICHA DE UN RIVAL (chunk 1.6; ✔ Nico, 2026-12-28: la del artifact). Cabecera con
    el historial, «mano a mano» al costado y, a la derecha, el desglose por competencia y todos los
    partidos. Cuentan sólo los oficiales; los no oficiales van aparte.

    Tanda 2b del estilo (2026-12-28, con la revisión de Archivo Quemero): la cabecera más liviana, el
    desglose en un recuadro (`<x-desglose>`), los partidos por año sin la píldora y los filtros como
    formulario que filtra en vivo, adentro del recuadro de los partidos. En «mano a mano» no se dibuja
    lo que no corresponde (contra quien nunca le ganó a Argentina no hay «peor derrota»).
--}}

@php
    $kicker = new Illuminate\Support\HtmlString('<a href="'.e(route('rivales.index')).'">Rivales</a>');
    $titulo = 'Argentina vs. '.$rival->name;
    $primero = $oficiales->first();
    $ultimo = $oficiales->last();
    $anios = $primero ? $primero->played_on->format('Y').($ultimo->played_on->format('Y') !== $primero->played_on->format('Y') ? '–'.$ultimo->played_on->format('Y') : '') : null;
    $dif = $balance['g'] - $balance['p'];
    $enlace = fn ($g) => $g ? new Illuminate\Support\HtmlString('<a href="'.e(route('partidos.show', $g->slug)).'">'.e($g->argentina_goals.'-'.$g->rival_goals.', '.$g->dateLabel().' en '.$g->city).'</a>') : null;
    $fecha = fn ($g) => $g ? new Illuminate\Support\HtmlString('<a href="'.e(route('partidos.show', $g->slug)).'">'.e($g->dateLabel()).'</a>') : null;
    $resumen = fn ($b) => $b['pj'] ? $b['pj'].' '.($b['pj'] === 1 ? 'partido' : 'partidos').' · '.$b['g'].'-'.$b['e'].'-'.$b['p'] : null;
    $mano = array_filter([
        'Mayor victoria' => $enlace($mayorVictoria),
        'Peor derrota' => $enlace($peorDerrota),
        'En Argentina' => $resumen($enArgentina),
        'Afuera' => $resumen($afuera),
        'Primer partido' => $fecha($primero),
        'Último partido' => $fecha($ultimo),
    ]);

    // Los filtros ofrecen sólo lo que tiene partidos.
    $opcionesDonde = array_filter([
        'argentina' => $enArgentina['pj'] ? 'En Argentina ('.$enArgentina['pj'].')' : null,
        'afuera' => $afuera['pj'] ? 'Afuera ('.$afuera['pj'].')' : null,
    ]);
    $porCompetenciaPj = $porCompetencia->pluck('pj', 'slug');
    $hayFiltros = $filtros['donde'] || $filtros['competencia'];
    $n = $filtrados->count();
@endphp

@section('title', $titulo.' — Estadísticas Selección Argentina')
@section('description', 'El historial de Argentina contra '.$rival->name.': partidos, resultados y goles, con la fuente de cada dato.')

@section('content')
    <x-cabecera-ficha :titulo="$titulo" :kicker="$kicker" :escudo="$rival" :cifras="$balance['pj'] ? [
        [$balance['pj'], $balance['pj'] === 1 ? 'partido oficial' : 'partidos oficiales'],
        [$balance['g'].'-'.$balance['e'].'-'.$balance['p'], 'ganados, empatados, perdidos'],
        [$balance['gf'].'-'.$balance['gc'], 'goles a favor y en contra'],
        [($dif > 0 ? '+' : '').$dif, 'diferencia de partidos'],
    ] : []">
        @if ($anios)
            <x-slot:bajada>Oficiales cargados: de {{ str_replace('–', ' a ', $anios) }}.</x-slot:bajada>
        @endif
    </x-cabecera-ficha>

    <div class="sa-columnas">
        @if ($mano !== [])
            <x-ficha-tecnica class="sa-columnas__costado" titulo="Mano a mano" :datos="$mano">Cuentan sólo los oficiales. «En Argentina» y «afuera» según quién fue local.</x-ficha-tecnica>
        @endif

        <div class="sa-columnas__principal">
            @if ($porCompetencia->count() > 1)
                <x-desglose :tablas="[[
                    'columna' => 'Competencia',
                    'filas' => $porCompetencia->map(fn ($f) => $f + ['url' => $f['slug'] ? route('copas.competencia', $f['slug']) : null])->all(),
                ]]" :extras="[['GF', 'Goles a favor', 'gf', true], ['GC', 'Goles en contra', 'gc', true]]" />
            @endif

            @if ($oficiales->isNotEmpty())
                <x-recuadro id="partidos" :titulo="$hayFiltros ? 'Los partidos que cumplen' : 'Historial de partidos'"
                            :cifra="$n.' '.($n === 1 ? 'partido' : 'partidos')">
                    @if ($opcionesDonde !== [] || $competencias->count() > 1)
                        <form class="sa-form sa-form--filtros sa-form--barra" method="get" action="{{ route('rivales.show', $rival->slug) }}">
                            @if ($opcionesDonde !== [])
                                <div class="sa-campo">
                                    <label class="sa-label" for="sa-rival-donde">Dónde</label>
                                    <select class="sa-select" name="donde" id="sa-rival-donde">
                                        <option value="">En todas partes</option>
                                        @foreach ($opcionesDonde as $clave => $rotulo)
                                            <option value="{{ $clave }}" @selected($filtros['donde'] === $clave)>{{ $rotulo }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            @if ($competencias->count() > 1)
                                <div class="sa-campo">
                                    <label class="sa-label" for="sa-rival-competencia">Competencia</label>
                                    <select class="sa-select" name="competencia" id="sa-rival-competencia">
                                        <option value="">Todas las competencias</option>
                                        @foreach ($competencias as $c)
                                            <option value="{{ $c->slug }}" @selected($filtros['competencia'] === $c->slug)>{{ $c->name }} ({{ $porCompetenciaPj[$c->slug] ?? 0 }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <button class="sa-boton" type="submit">Filtrar</button>
                            @if ($hayFiltros)
                                <a class="sa-boton is-suave" href="{{ route('rivales.show', $rival->slug) }}">Limpiar</a>
                            @endif
                        </form>
                    @endif

                    @if ($filtrados->isEmpty())
                        <div class="sa-recuadro__margen">
                            <x-vacio title="Ningún partido cumple con eso">
                                Probá <a href="{{ route('rivales.show', $rival->slug) }}">sacando los filtros</a>.
                            </x-vacio>
                        </div>
                    @else
                        <x-partidos-por-anio :partidos="$filtrados" />
                    @endif
                </x-recuadro>
            @endif

            @if ($noOficiales->isNotEmpty())
                <x-recuadro titulo="No oficiales" :cifra="$noOficiales->count().' '.($noOficiales->count() === 1 ? 'partido' : 'partidos')">
                    <x-slot:bajada>No cuentan en el historial.</x-slot:bajada>
                    <x-partidos-por-anio :partidos="$noOficiales" />
                </x-recuadro>
            @endif
        </div>
    </div>
@endsection
