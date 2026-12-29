@extends('layouts.site')

{{-- /rivales: cada rival con su balance en los oficiales; los que sólo jugaron no oficiales, aparte. --}}

@section('title', 'Rivales — Estadísticas Selección Argentina')
@section('description', 'Los rivales de la Selección Argentina, con el historial de cada uno.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Rivales</h1>
    </article>

    <x-seccion title="En partidos oficiales" :cifra="$conOficiales->count()" cifra-rotulo="rivales">
        <x-tabla>
            <thead><tr><th scope="col">Rival</th><th scope="col">PJ</th><th scope="col">G</th><th scope="col">E</th><th scope="col">P</th><th scope="col" class="sa-solo-ancho">Goles</th></tr></thead>
            <tbody>
                @foreach ($conOficiales as $f)
                    <tr>
                        <th scope="row"><x-escudo :team="$f->equipo" /> <a href="{{ route('rivales.show', $f->equipo->slug) }}">{{ $f->equipo->name }}</a></th>
                        <td>{{ $f->balance['pj'] }}</td><td>{{ $f->balance['g'] }}</td><td>{{ $f->balance['e'] }}</td><td>{{ $f->balance['p'] }}</td>
                        <td class="sa-solo-ancho">{{ $f->balance['gf'] }}-{{ $f->balance['gc'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </x-tabla>
    </x-seccion>

    @if ($soloNoOficiales->isNotEmpty())
        <x-seccion title="Sólo en partidos no oficiales" :cifra="$soloNoOficiales->count()" cifra-rotulo="rivales" note="Clubes y combinados: no cuentan en el historial de la Selección.">
            <x-tabla>
                <thead><tr><th scope="col">Rival</th><th scope="col">Partidos</th><th scope="col" class="sa-solo-ancho">Período</th></tr></thead>
                <tbody>
                    @foreach ($soloNoOficiales as $f)
                        <tr>
                            <th scope="row"><x-escudo :team="$f->equipo" /> <a href="{{ route('rivales.show', $f->equipo->slug) }}">{{ $f->equipo->name }}</a></th>
                            <td>{{ $f->noOficiales }}</td>
                            <td class="sa-solo-ancho">{{ $f->periodo }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tabla>
        </x-seccion>
    @endif
@endsection
