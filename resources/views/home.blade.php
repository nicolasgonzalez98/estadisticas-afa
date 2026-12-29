@extends('layouts.site')

@section('title', 'Estadísticas Selección Argentina')

@section('content')

    {{-- LA PORTADA (✔ Nico, 2026-12-29: «Secciones con su cifra»): el título, hasta dónde llega lo
         cargado y un directorio de las secciones con lo que hay en cada una (`<x-secciones>`, contado
         en PortadaController). Sin tapa de diario, sin top 5 y sin lema. --}}
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Estadísticas Selección Argentina</h1>
        @if ($periodo)
            <div class="sa-prose">
                <p>Por ahora, los partidos {{ $periodo }}, cada uno con su fuente.</p>
            </div>
        @endif
    </article>

    @if ($secciones)
        <h2 class="sa-oculto">Secciones</h2>
        <x-secciones :secciones="$secciones" />
    @else
        <x-vacio title="Todavía no hay partidos cargados">
            El sitio se está armando: primero las páginas, después los partidos, que se cargan año por
            año desde 1901, cada uno con la fuente de la que sale.
        </x-vacio>
    @endif

@endsection
