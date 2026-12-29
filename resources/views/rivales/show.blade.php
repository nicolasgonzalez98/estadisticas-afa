@extends('layouts.site')

{{--
    /rival/{slug}: LA FICHA DE UN RIVAL (chunk 1.6; ✔ Nico, 2026-12-28: la del artifact). Cabecera con
    el historial, «mano a mano» al costado y, a la derecha, por competencia y todos los partidos.
    Cuentan sólo los oficiales; los no oficiales van aparte.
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
    $resumen = fn ($b) => $b['pj'] ? $b['pj'].' · '.$b['g'].'-'.$b['e'].'-'.$b['p'] : null;
@endphp

@section('title', $titulo.' — Estadísticas Selección Argentina')
@section('description', 'El historial de Argentina contra '.$rival->name.': partidos, resultados y goles, con la fuente de cada dato.')

@section('content')
    <x-cabecera-ficha :titulo="$titulo" :kicker="$kicker" :cifras="$balance['pj'] ? [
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
        <x-ficha-tecnica class="sa-columnas__costado" titulo="Mano a mano" :datos="[
            'Mayor victoria' => $enlace($mayorVictoria),
            'Peor derrota' => $enlace($peorDerrota),
            'En Argentina' => $resumen($enArgentina),
            'Afuera' => $resumen($afuera),
            'Primer partido' => $fecha($primero),
            'Último partido' => $fecha($ultimo),
        ]">Cuentan sólo los oficiales. «En Argentina» y «afuera» según quién fue local.</x-ficha-tecnica>

        <div class="sa-columnas__principal">
            @if ($oficiales->isNotEmpty())
                <nav class="sa-pestanas" aria-label="Dónde se jugó">
                    <a href="{{ request()->fullUrlWithQuery(['donde' => null]) }}" @if (! $donde) aria-current="true" @endif>Todos</a>
                    @foreach (App\Http\Controllers\RivalController::DONDE as $clave => $rotulo)
                        <a href="{{ request()->fullUrlWithQuery(['donde' => $clave]) }}" @if ($donde === $clave) aria-current="true" @endif>{{ $rotulo }}</a>
                    @endforeach
                </nav>

                <x-seccion title="Por competencia">
                    @if ($filtrados->isEmpty())
                        <x-vacio>No hay partidos oficiales con este filtro.</x-vacio>
                    @else
                        <x-tabla>
                            <thead><tr><th scope="col">Competencia</th><th scope="col">PJ</th><th scope="col">G</th><th scope="col">E</th><th scope="col">P</th><th scope="col">Goles</th></tr></thead>
                            <tbody>
                                @foreach ($porCompetencia as $fila)
                                    <tr><th scope="row">@if ($fila['slug'])<a href="{{ route('copas.competencia', $fila['slug']) }}">{{ $fila['nombre'] }}</a>@else{{ $fila['nombre'] }}@endif</th><td>{{ $fila['pj'] }}</td><td>{{ $fila['g'] }}</td><td>{{ $fila['e'] }}</td><td>{{ $fila['p'] }}</td><td>{{ $fila['gf'] }}-{{ $fila['gc'] }}</td></tr>
                                @endforeach
                            </tbody>
                            <tfoot><tr><th scope="row">Total</th><td>{{ $balanceFiltrado['pj'] }}</td><td>{{ $balanceFiltrado['g'] }}</td><td>{{ $balanceFiltrado['e'] }}</td><td>{{ $balanceFiltrado['p'] }}</td><td>{{ $balanceFiltrado['gf'] }}-{{ $balanceFiltrado['gc'] }}</td></tr></tfoot>
                        </x-tabla>
                    @endif
                </x-seccion>

                @if ($filtrados->isNotEmpty())
                    <x-seccion :title="'Los '.$filtrados->count().' partidos'">
                        <x-tabla>
                            <thead><tr><th scope="col">Fecha</th><th scope="col">Partido</th><th scope="col">Resultado</th><th scope="col" class="sa-solo-ancho">Competencia</th><th scope="col" class="sa-solo-ancho">Ciudad</th></tr></thead>
                            <tbody>
                                @foreach ($filtrados->reverse() as $g)
                                    <tr>
                                        <td>{{ $g->dateLabel() }}</td>
                                        <th scope="row"><a href="{{ route('partidos.show', $g->slug) }}">Argentina {{ $g->argentina_goals }}-{{ $g->rival_goals }} {{ $rival->name }}</a></th>
                                        <td><x-resultado :letra="$g->outcome()" /></td>
                                        <td class="sa-solo-ancho">@if ($g->edition?->competition)<a href="{{ route('copas.edicion', [$g->edition->competition->slug, $g->edition->year_start]) }}">{{ $g->edition->competition->name }}</a>@endif</td>
                                        <td class="sa-solo-ancho">{{ $g->city }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-tabla>
                    </x-seccion>
                @endif
            @endif

            @if ($noOficiales->isNotEmpty())
                <x-seccion :title="'No oficiales ('.$noOficiales->count().')'" note="No cuentan en el historial.">
                    <x-tabla>
                        <thead><tr><th scope="col">Fecha</th><th scope="col">Partido</th><th scope="col" class="sa-solo-ancho">Ciudad</th></tr></thead>
                        <tbody>
                            @foreach ($noOficiales as $g)
                                <tr>
                                    <td>{{ $g->dateLabel() }}</td>
                                    <th scope="row"><a href="{{ route('partidos.show', $g->slug) }}">Argentina {{ $g->argentina_goals }}-{{ $g->rival_goals }} {{ $rival->name }}</a></th>
                                    <td class="sa-solo-ancho">{{ $g->city }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-tabla>
                </x-seccion>
            @endif
        </div>
    </div>
@endsection
