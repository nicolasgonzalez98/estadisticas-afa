@extends('layouts.site')

{{--
    /partidos: EL ÍNDICE DE AÑOS (chunk 1.3). Un renglón por año con cuántos partidos hay; de ahí
    se entra a la lista de ese año. Copiado del índice de Archivo Quemero.
    Tanda 5 del estilo (2026-12-29): como los otros listados, en un recuadro con su cifra, y la nota
    sobre qué cuenta, corta y al pie.
--}}

@php
    $titulo = 'Partidos'.($categoria !== App\Enums\Category::Mayor ? ' · '.$categoria->label() : '');
@endphp

@section('title', $titulo.' — Estadísticas Selección Argentina')
@section('description', 'Los partidos de la selección argentina, año por año, cada uno con su fuente.')

@section('content')

    <article class="sa-head">
        <p class="sa-kicker">Selección {{ Str::lower($categoria->label()) }}</p>
        <h1 class="sa-score__club">{{ $titulo }}</h1>
    </article>

    <x-selector-categoria :categorias="$categorias" :actual="$categoria"
                          :ruta="fn (array $p) => route('partidos.index', $p)" />

    @if ($anios->isEmpty())
        <x-vacio title="Todavía no hay partidos cargados">
            @if ($categoria === App\Enums\Category::Mayor)
                El archivo se está armando: los partidos se cargan año por año, desde 1901, y cada uno
                con la fuente de la que sale.
            @else
                Todavía no hay partidos de la categoría {{ $categoria->label() }}. Las categorías se
                cargan después de la Mayor.
            @endif
        </x-vacio>
    @else
        <x-recuadro titulo="Año por año"
                    :cifra="number_format($total, 0, ',', '.').' '.($total === 1 ? 'partido' : 'partidos').' en '.$anios->count().' '.($anios->count() === 1 ? 'año' : 'años')">
            <ul class="sa-ledger sa-ledger--recuadro">
                @foreach ($anios as $fila)
                    <li>
                        <a href="{{ route('partidos.anio', ['anio' => $fila['anio']] + ($categoria !== App\Enums\Category::Mayor ? ['categoria' => $categoria->slug()] : [])) }}">
                            <span class="sa-ledger__flecha" aria-hidden="true">→</span>
                            <span class="sa-ledger__periodo">{{ $fila['anio'] }}</span>
                            <span class="sa-ledger__regla" aria-hidden="true"></span>
                            <span class="sa-ledger__total">
                                <strong>{{ $fila['total'] }}</strong>
                                {{ $fila['total'] === 1 ? 'partido' : 'partidos' }}
                                @if ($fila['noOficiales'] > 0)
                                    <span class="sa-event__meta">· {{ $fila['noOficiales'] }} no {{ $fila['noOficiales'] === 1 ? 'oficial' : 'oficiales' }}</span>
                                @endif
                            </span>
                            {{-- ⚠️ Sin un solo resultado oficial, el balance no se dibuja: «0 victorias»
                                 se lee como que nunca ganó. --}}
                            <span class="sa-ledger__balance">
                                @if ($fila['g'] + $fila['e'] + $fila['p'] > 0)
                                    <span class="sa-balance__g">{{ $fila['g'] }} {{ $fila['g'] === 1 ? 'victoria' : 'victorias' }}</span>
                                    <span class="sa-balance__sep">·</span>
                                    <span class="sa-balance__e">{{ $fila['e'] }} {{ $fila['e'] === 1 ? 'empate' : 'empates' }}</span>
                                    <span class="sa-balance__sep">·</span>
                                    <span class="sa-balance__p">{{ $fila['p'] }} {{ $fila['p'] === 1 ? 'derrota' : 'derrotas' }}</span>
                                @else
                                    <span class="sa-empty">sin resultados oficiales</span>
                                @endif
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="sa-recuadro__margen">
                <p class="sa-footnote">
                    Victorias, empates y derrotas cuentan sólo los oficiales: los de la lista de RSSSF
                    (Héctor Darío Pelayes). Los no oficiales van aparte en cada año.
                </p>
            </div>
        </x-recuadro>
    @endif

@endsection
