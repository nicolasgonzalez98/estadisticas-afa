@extends('layouts.site')

{{--
    /copas: las competencias agrupadas por tipo, en desplegables, como /competencias de Archivo
    Quemero (2026-12-28). Cada renglón lleva a la ficha de la competencia, donde está el balance.
    Los grupos arrancan cerrados (✔ Nico, 2026-12-29: «que todo aparezca contraído», en toda la app).
--}}

@section('title', 'Copas — Estadísticas Selección Argentina')
@section('description', 'Las competencias que jugó la Selección Argentina, con sus ediciones.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Copas</h1>
    </article>

    @if ($grupos->isEmpty())
        <x-seccion title="Todavía no hay competencias cargadas">
            <x-vacio title="El archivo no tiene ningún partido">
                Una competencia aparece acá cuando tiene al menos un partido cargado.
            </x-vacio>
        </x-seccion>
    @else
        <x-seccion title="Todas las competencias">
            @foreach ($grupos as $grupo)
                @php $n = $grupo->filas->count(); @endphp
                <details class="sa-desplegable">
                    <summary class="sa-desplegable__head">
                        <span class="sa-desplegable__chevron" aria-hidden="true"></span>
                        <h2 class="sa-desplegable__titulo">{{ $grupo->titulo }}</h2>
                        <span class="sa-desplegable__cifra"><strong>{{ $n }}</strong> {{ $n === 1 ? 'competencia' : 'competencias' }}</span>
                    </summary>
                    <ul class="sa-enlaces">
                        @foreach ($grupo->filas as $f)
                            <li>
                                <a href="{{ route('copas.competencia', $f->competencia->slug) }}">
                                    <span class="sa-enlaces__nombre">{{ $f->competencia->name }}</span>
                                    <span class="sa-enlaces__detalle">
                                        {{ $f->ediciones }} {{ $f->ediciones === 1 ? 'edición' : 'ediciones' }}
                                        · {{ $f->partidos }} {{ $f->partidos === 1 ? 'partido' : 'partidos' }}@if ($f->noOficiales) ({{ $f->noOficiales }} no {{ $f->noOficiales === 1 ? 'oficial' : 'oficiales' }})@endif
                                        @if ($f->periodo) · {{ $f->periodo }} @endif
                                    </span>
                                    <span class="sa-enlaces__chevron" aria-hidden="true"></span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endforeach
        </x-seccion>
    @endif
@endsection
