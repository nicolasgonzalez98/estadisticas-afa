@extends('layouts.site')

{{-- /jugadores: todos los que jugaron para Argentina, con partidos oficiales, goles y período. --}}

@section('title', 'Jugadores — Estadísticas Selección Argentina')
@section('description', 'Los jugadores de la Selección Argentina, con sus partidos oficiales y sus goles.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Jugadores</h1>
    </article>

    <x-seccion title="Todos" :cifra="$filas->count()" cifra-rotulo="jugadores" note="Partidos y goles oficiales. Los no oficiales se cuentan aparte.">
        <nav class="sa-pestanas" aria-label="Ordenar">
            @foreach (App\Http\Controllers\JugadorController::ORDEN as $clave => $rotulo)
                <a href="{{ request()->fullUrlWithQuery(['orden' => $clave === 'pj' ? null : $clave]) }}" @if ($orden === $clave) aria-current="true" @endif>{{ $rotulo }}</a>
            @endforeach
        </nav>
        <x-tabla>
            <thead><tr><th scope="col">Jugador</th><th scope="col">PJ</th><th scope="col">Goles</th><th scope="col" class="sa-solo-ancho">Período</th><th scope="col" class="sa-solo-ancho">No oficiales</th></tr></thead>
            <tbody>
                @foreach ($filas as $f)
                    <tr>
                        <th scope="row"><a href="{{ route('jugadores.show', $f->persona->slug) }}">{{ $f->persona->fullName() }}</a></th>
                        <td>{{ $f->pj }}</td>
                        <td>{{ $f->goles }}</td>
                        <td class="sa-solo-ancho">{{ $f->periodo }}</td>
                        <td class="sa-solo-ancho">{{ $f->noOficiales ?: '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </x-tabla>
    </x-seccion>
@endsection
