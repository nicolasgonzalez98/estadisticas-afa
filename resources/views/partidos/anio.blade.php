@extends('layouts.site')

{{--
    /partidos/{año}: LOS PARTIDOS DE UN AÑO (chunk 1.3). Oficiales y no oficiales por separado
    (como los amistosos en Archivo Quemero), con flechas al año anterior y al siguiente que tengan
    partidos. Los filtros por competencia, rival y resultado del mapa del sitio se suman cuando haya
    años con muchos partidos.
--}}

@php
    $esMayor = $categoria === App\Enums\Category::Mayor;
    $titulo = 'Partidos de '.$anio.($esMayor ? '' : ' · '.$categoria->label());
    $conCategoria = fn (array $p) => $p + ($esMayor ? [] : ['categoria' => $categoria->slug()]);
    $total = $oficiales->count() + $noOficiales->count();
@endphp

@section('title', $titulo.' — Estadísticas Selección Argentina')
@section('description', 'Los partidos de la selección argentina en '.$anio.', con la ficha y la fuente de cada uno.')

@section('content')

    <article class="sa-head">
        <p class="sa-kicker"><a href="{{ route('partidos.index', $conCategoria([])) }}">Partidos</a></p>
        <h1 class="sa-score__club">{{ $titulo }}</h1>

        @if ($anterior || $siguiente)
            <nav class="sa-periodo__nav" aria-label="Navegación entre años">
                @if ($anterior)
                    <a href="{{ route('partidos.anio', $conCategoria(['anio' => $anterior])) }}" rel="prev"><span aria-hidden="true">←</span> {{ $anterior }}</a>
                @endif
                @if ($siguiente)
                    <a href="{{ route('partidos.anio', $conCategoria(['anio' => $siguiente])) }}" rel="next">{{ $siguiente }} <span aria-hidden="true">→</span></a>
                @endif
            </nav>
        @endif
    </article>

    <x-selector-categoria :categorias="$categorias" :actual="$categoria"
                          :ruta="fn (array $p) => route('partidos.anio', ['anio' => $anio] + $p)" />

    @if ($total === 0)
        <x-vacio title="No hay partidos cargados de {{ $anio }}">
            Puede que Argentina no haya jugado ese año, o que todavía no se haya cargado: el archivo se
            completa año por año. <a href="{{ route('partidos.index', $conCategoria([])) }}">Ver los años con partidos</a>.
        </x-vacio>
    @else
        @if ($oficiales->isNotEmpty())
            <x-recuadro titulo="Partidos oficiales"
                        :cifra="$oficiales->count().' '.($oficiales->count() === 1 ? 'partido' : 'partidos')">
                <ul class="sa-fixtures">
                    @foreach ($oficiales as $partido)
                        <x-partido-fila :game="$partido" />
                    @endforeach
                </ul>
            </x-recuadro>
        @endif

        @if ($noOficiales->isNotEmpty())
            <x-recuadro titulo="Partidos no oficiales"
                        :cifra="$noOficiales->count().' '.($noOficiales->count() === 1 ? 'partido' : 'partidos')">
                <x-slot:bajada>Contra clubes y combinados: no cuentan en el balance de la selección.</x-slot:bajada>
                <ul class="sa-fixtures">
                    @foreach ($noOficiales as $partido)
                        <x-partido-fila :game="$partido" />
                    @endforeach
                </ul>
            </x-recuadro>
        @endif
    @endif

@endsection
