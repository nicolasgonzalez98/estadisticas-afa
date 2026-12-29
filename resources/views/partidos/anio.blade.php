@extends('layouts.site')

{{--
    /partidos/{año}: LOS PARTIDOS DE UN AÑO (chunk 1.3). Oficiales y no oficiales por separado
    (como los amistosos en Archivo Quemero), con flechas al año anterior y al siguiente que tengan
    partidos. Los filtros por competencia, rival y resultado del mapa del sitio se suman cuando haya
    años con muchos partidos.
    Tanda 5 del estilo (2026-12-29): la cabecera de las fichas, como la edición de una copa: las cifras
    de los oficiales del año y el año anterior y el siguiente.
--}}

@php
    $esMayor = $categoria === App\Enums\Category::Mayor;
    $titulo = 'Partidos de '.$anio.($esMayor ? '' : ' · '.$categoria->label());
    $conCategoria = fn (array $p) => $p + ($esMayor ? [] : ['categoria' => $categoria->slug()]);
    $total = $oficiales->count() + $noOficiales->count();
    $kicker = new Illuminate\Support\HtmlString('<a href="'.e(route('partidos.index', $conCategoria([]))).'">Partidos</a>');
@endphp

@section('title', $titulo.' — Estadísticas Selección Argentina')
@section('description', 'Los partidos de la selección argentina en '.$anio.', con la ficha y la fuente de cada uno.')

@section('content')

    <x-cabecera-ficha :titulo="$titulo"
                      :kicker="$kicker"
                      :cifras="$balance['pj'] ? [
                          [$balance['pj'], $balance['pj'] === 1 ? 'partido oficial' : 'partidos oficiales'],
                          [$balance['g'].'-'.$balance['e'].'-'.$balance['p'], 'ganados, empatados, perdidos'],
                          [$balance['gf'].'-'.$balance['gc'], 'goles a favor y en contra'],
                      ] : []">
        @if ($anterior || $siguiente)
            <x-slot:bajada>
                @if ($anterior)<a href="{{ route('partidos.anio', $conCategoria(['anio' => $anterior])) }}" rel="prev" aria-label="Año anterior: {{ $anterior }}">← {{ $anterior }}</a>@endif
                @if ($anterior && $siguiente) · @endif
                @if ($siguiente)<a href="{{ route('partidos.anio', $conCategoria(['anio' => $siguiente])) }}" rel="next" aria-label="Año siguiente: {{ $siguiente }}">{{ $siguiente }} →</a>@endif
            </x-slot:bajada>
        @endif
    </x-cabecera-ficha>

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
                <x-slot:bajada>No cuentan en las cifras.</x-slot:bajada>
                <ul class="sa-fixtures">
                    @foreach ($noOficiales as $partido)
                        <x-partido-fila :game="$partido" />
                    @endforeach
                </ul>
            </x-recuadro>
        @endif
    @endif

@endsection
