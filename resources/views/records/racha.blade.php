@extends('layouts.site')

{{--
    /records/racha/{ranking}/{partido}: TODOS LOS PARTIDOS DE UNA RACHA (como en Archivo Quemero), con
    la cabecera de las fichas: las cifras de la racha y de cuándo a cuándo.
--}}

@php
    $titulo = str_replace(':n', (string) $partidos->count(), $ranking['racha']);
    $kicker = new Illuminate\Support\HtmlString('<a href="'.e(route('records.index', ['ranking' => $slug])).'">'.e($ranking['titulo']).'</a>');
@endphp

@section('title', $titulo.' — Récords y curiosidades — Estadísticas Selección Argentina')
@section('description', $titulo.' de la Selección Argentina, del '.$partidos->first()->dateLabel().' al '.$partidos->last()->dateLabel().'.')

@section('content')
    <x-cabecera-ficha :titulo="$titulo"
                      :kicker="$kicker"
                      :cifras="[
                          [$balance['g'].'-'.$balance['e'].'-'.$balance['p'], 'ganados, empatados, perdidos'],
                          [$balance['gf'].'-'.$balance['gc'], 'goles a favor y en contra'],
                      ]">
        <x-slot:bajada>Del {{ $partidos->first()->dateLabel() }} al {{ $partidos->last()->dateLabel() }}</x-slot:bajada>
    </x-cabecera-ficha>

    <x-recuadro titulo="Los partidos de la racha" :cifra="$partidos->count().' partidos'">
        <ul class="sa-fixtures">
            @foreach ($partidos as $partido)
                <x-partido-fila :game="$partido" />
            @endforeach
        </ul>
    </x-recuadro>
@endsection
