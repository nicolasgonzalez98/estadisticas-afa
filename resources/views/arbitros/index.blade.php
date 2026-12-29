@extends('layouts.site')

{{--
    /arbitros: quién dirigió a Argentina (tanda 3 del estilo, 2026-12-29). El registro con las clases
    de /rivales: la fila entera lleva a la ficha, PJ en negrita y G-E-P de Argentina (en el celular,
    debajo del nombre). Cuentan sólo los oficiales; quien dirigió sólo no oficiales va aparte.
--}}

@php
    $paises = fn ($persona) => $persona->nationalities->map(fn ($n) => App\Support\Paises::nombre($n->country) ?? $n->country)->join(', ');
    // ✔ Nico (2026-12-29): el país con su bandera.
    $banderas = fn ($persona) => $persona->nationalities->pluck('country');
@endphp

@section('title', 'Árbitros — Estadísticas Selección Argentina')
@section('description', 'Los árbitros que dirigieron a la Selección Argentina, con sus partidos y resultados.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Árbitros</h1>
    </article>

    @if ($arbitros->isEmpty() && $soloNoOficiales->isEmpty())
        <x-vacio title="Todavía no hay árbitros cargados">Un árbitro aparece acá cuando un partido lo tiene cargado, con su fuente.</x-vacio>
    @endif

    @foreach ([['Árbitros de partidos oficiales', $arbitros, true], ['Sólo en no oficiales', $soloNoOficiales, false]] as [$titulo, $filas, $oficial])
        @continue($filas->isEmpty())
        <x-recuadro :titulo="$titulo" :cifra="$filas->count().' '.($filas->count() === 1 ? 'árbitro' : 'árbitros')">
            @unless ($oficial)
                <x-slot:bajada>No cuentan en las cifras.</x-slot:bajada>
            @endunless
            <x-tabla class="sa-historial__tabla">
                <caption class="sa-oculto">{{ $titulo }}, con los resultados de Argentina en los partidos que dirigieron.</caption>
                <thead>
                    <tr>
                        <th scope="col" class="sa-historial__col-rival">Árbitro</th>
                        <th scope="col" class="sa-historial__det">País</th>
                        @if ($oficial)
                            <th scope="col" class="is-centro"><abbr title="Partidos oficiales dirigidos">PJ</abbr></th>
                            <th scope="col" class="is-centro sa-historial__det"><abbr title="Ganados por Argentina">G</abbr></th>
                            <th scope="col" class="is-centro sa-historial__det"><abbr title="Empatados">E</abbr></th>
                            <th scope="col" class="is-centro sa-historial__det"><abbr title="Perdidos por Argentina">P</abbr></th>
                        @else
                            <th scope="col" class="is-centro"><abbr title="Partidos no oficiales dirigidos">PJ</abbr></th>
                        @endif
                        <th scope="col" class="is-centro sa-historial__det">Período</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($filas as $f)
                        @php $pais = $paises($f->persona); @endphp
                        <tr>
                            <th scope="row" class="sa-historial__col-rival">
                                <a class="sa-historial__rival" href="{{ route('arbitros.show', $f->persona->slug) }}">
                                    <span class="sa-historial__nombre">{{ $f->persona->fullName() }}</span>
                                </a>
                                <span class="sa-historial__sub">@foreach ($banderas($f->persona) as $codigo)<x-bandera :codigo="$codigo" />&nbsp;@endforeach{{ implode(' · ', array_filter([$pais, $oficial ? $f->balance['g'].'-'.$f->balance['e'].'-'.$f->balance['p'] : null, $f->periodo])) }}</span>
                            </th>
                            <td class="sa-historial__det">@foreach ($banderas($f->persona) as $codigo)<x-bandera :codigo="$codigo" /> @endforeach{{ $pais }}</td>
                            <td class="is-centro sa-historial__pj">{{ $oficial ? $f->balance['pj'] : $f->noOficiales }}</td>
                            @if ($oficial)
                                <td class="is-centro sa-historial__det">{{ $f->balance['g'] }}</td>
                                <td class="is-centro sa-historial__det">{{ $f->balance['e'] }}</td>
                                <td class="is-centro sa-historial__det">{{ $f->balance['p'] }}</td>
                            @endif
                            <td class="is-centro sa-historial__det">{{ $f->periodo }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tabla>
        </x-recuadro>
    @endforeach
@endsection
