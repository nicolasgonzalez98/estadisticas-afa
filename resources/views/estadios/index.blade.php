@extends('layouts.site')

{{--
    /estadios: dónde jugó Argentina, por país (tanda 3 del estilo, 2026-12-29). Un desplegable por
    país, como /copas, con la bandera y las canchas adentro; cada renglón lleva a la ficha de la
    cancha. ✔ Nico (2026-12-29): los países arrancan cerrados y arriba hay un buscador por nombre o
    ciudad (filtra sin recargar); al buscar, se abren los países con resultados. Al pie, cuántos
    partidos no tienen la cancha identificada.
--}}

@php
    $cifra = $canchas.' '.($canchas === 1 ? 'cancha' : 'canchas').($busqueda ? ($canchas === 1 ? ' encontrada' : ' encontradas') : '');
@endphp

@section('title', 'Estadios — Estadísticas Selección Argentina')
@section('description', 'Las canchas donde jugó la Selección Argentina, por país, con sus partidos.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Estadios</h1>
    </article>

    <x-recuadro titulo="Canchas por país" :cifra="$cifra">
        <form class="sa-form sa-form--filtros sa-form--barra" method="get" action="{{ route('estadios.index') }}">
            <div class="sa-campo">
                <label class="sa-label" for="sa-estadios-busqueda">Buscar cancha</label>
                <input class="sa-select sa-input" type="search" name="busqueda" id="sa-estadios-busqueda"
                       value="{{ $busqueda }}" placeholder="Nombre o ciudad…">
            </div>
            <button class="sa-boton" type="submit">Buscar</button>
            @if ($busqueda)
                <a class="sa-boton is-suave" href="{{ route('estadios.index') }}">Limpiar</a>
            @endif
        </form>

        @if ($paises->isEmpty())
            <div class="sa-recuadro__margen">
                @if ($busqueda)
                    <x-vacio title="Ninguna cancha coincide">Probá con otro nombre o <a href="{{ route('estadios.index') }}">sacá la búsqueda</a>.</x-vacio>
                @else
                    <x-vacio title="Todavía no hay canchas cargadas">Una cancha aparece acá cuando un partido la tiene cargada, con su fuente.</x-vacio>
                @endif
            </div>
        @else
            @foreach ($paises as $pais)
                @php $n = $pais->canchas->count(); @endphp
                <details class="sa-desplegable" @if ($busqueda) open @endif>
                    <summary class="sa-desplegable__head">
                        <span class="sa-desplegable__chevron" aria-hidden="true"></span>
                        <h2 class="sa-desplegable__titulo"><x-bandera :codigo="$pais->codigo" /> {{ $pais->nombre }}</h2>
                        <span class="sa-desplegable__cifra"><strong>{{ $n }}</strong> {{ $n === 1 ? 'cancha' : 'canchas' }} · <strong>{{ $pais->partidos }}</strong> {{ $pais->partidos === 1 ? 'partido' : 'partidos' }}</span>
                    </summary>
                    <ul class="sa-enlaces">
                        @foreach ($pais->canchas as $f)
                            <li>
                                <a href="{{ route('estadios.show', $f->cancha->slug) }}">
                                    <span class="sa-enlaces__nombre">{{ $f->cancha->name }}</span>
                                    <span class="sa-enlaces__detalle">
                                        {{ $f->cancha->city }} · {{ $f->partidos }} {{ $f->partidos === 1 ? 'partido' : 'partidos' }}@if ($f->noOficiales) ({{ $f->noOficiales }} no {{ $f->noOficiales === 1 ? 'oficial' : 'oficiales' }})@endif
                                    </span>
                                    <span class="sa-enlaces__chevron" aria-hidden="true"></span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endforeach
        @endif
    </x-recuadro>
    @if ($sinCancha && ! $busqueda)
        <p class="sa-footnote">De {{ $sinCancha }} {{ $sinCancha === 1 ? 'partido' : 'partidos' }} todavía no tenemos la cancha.</p>
    @endif
@endsection
