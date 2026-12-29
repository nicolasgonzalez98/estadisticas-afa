@extends('layouts.site')

{{--
    /records: RÉCORDS Y CURIOSIDADES (2026-12-29, ✔ Nico: «seguí con récords»), copiado de Archivo
    Quemero: desde 900 px el índice de rankings al costado (Equipo / Jugadores, el elegido teñido y fijo
    al bajar); en el celular, un selector de ranking arriba de la tabla que cambia en vivo
    (`.sa-form--filtros`). Cuentan los oficiales. Ver `App\Support\RegistroDeRecords`.
--}}

@php
    $grupos = collect(App\Support\RegistroDeRecords::RANKINGS)->groupBy('grupo', preserveKeys: true);
    $total = $filas->total();
@endphp

@section('title', $ranking['titulo'].' — Récords y curiosidades — Estadísticas Selección Argentina')
@section('description', $ranking['bajada'].' Récords de la Selección Argentina en los partidos oficiales, con la fuente de cada dato.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Récords y curiosidades</h1>
    </article>

    <div class="sa-records__marco">
        <nav class="sa-records__indice" aria-label="Rankings">
            @foreach ($grupos as $grupo => $rankings)
                <p class="sa-records__grupo">{{ $grupo }}</p>
                <ul>
                    @foreach ($rankings as $clave => $r)
                        <li>
                            <a href="{{ route('records.index', ['ranking' => $clave]) }}"
                               @class(['is-activo' => $clave === $slug]) @if ($clave === $slug) aria-current="page" @endif>{{ $r['titulo'] }}</a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </nav>

        <div class="sa-records__contenido">
            <div class="sa-recuadro sa-records__selector sa-records__solo-movil">
                <form class="sa-form sa-form--filtros" method="get" action="{{ route('records.index') }}">
                    <div class="sa-campo">
                        <label class="sa-label" for="sa-records-ranking">Ranking</label>
                        <select class="sa-select" name="ranking" id="sa-records-ranking">
                            @foreach ($grupos as $grupo => $rankings)
                                <optgroup label="{{ $grupo }}">
                                    @foreach ($rankings as $clave => $r)
                                        <option value="{{ $clave }}" @selected($clave === $slug)>{{ $r['titulo'] }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <button class="sa-boton" type="submit">Ver</button>
                </form>
            </div>

            @include('records._tabla')
        </div>
    </div>
@endsection
