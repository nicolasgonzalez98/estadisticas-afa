@extends('layouts.site')

{{--
    /fuentes (2026-12-29): de dónde sale cada dato. Es como se cumple la licencia de RSSSF
    (docs/mapa-del-sitio.md): cada fuente con su autor a la vista, su licencia y cuándo se leyó,
    agrupadas por sitio en desplegables abiertos (como /copas). Ver `App\Support\RegistroDeFuentes`.
    Al pie, cuántos partidos no tienen fuente, sólo si hay alguno.
--}}

@section('title', 'Fuentes — Estadísticas Selección Argentina')
@section('description', 'De dónde sale cada dato del archivo: cada fuente con su autor y su licencia.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Créditos</p>
        <h1 class="sa-score__club">Fuentes</h1>
    </article>

    @if ($grupos->isEmpty())
        <x-seccion title="Todavía no hay fuentes cargadas">
            <x-vacio title="El archivo no tiene ninguna fuente">
                Cada fuente aparece acá, con su autor y su licencia, cuando se carga el primer dato que respalda.
            </x-vacio>
        </x-seccion>
    @else
        <x-recuadro titulo="Todas las fuentes" :cifra="$total.' '.($total === 1 ? 'fuente' : 'fuentes')">
            @foreach ($grupos as $grupo)
                @include('fuentes._grupo', ['grupo' => $grupo])
            @endforeach
        </x-recuadro>
        @if ($sinFuente)
            <p class="sa-footnote">De {{ $sinFuente }} {{ $sinFuente === 1 ? 'partido' : 'partidos' }} todavía no tenemos la fuente cargada.</p>
        @endif
    @endif
@endsection
