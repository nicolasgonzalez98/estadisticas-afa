@extends('layouts.site')

{{-- /copas: cada competencia con sus ediciones, los partidos oficiales y los títulos de Argentina. --}}

@section('title', 'Copas — Estadísticas Selección Argentina')
@section('description', 'Las competencias que jugó la Selección Argentina, con sus ediciones.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker">Selección mayor</p>
        <h1 class="sa-score__club">Copas</h1>
    </article>

    <x-seccion title="Competencias" :cifra="$filas->count()" cifra-rotulo="competencias" note="Partidos oficiales de Argentina en cada una. Los títulos cuentan sólo las ediciones con campeón cargado.">
        <x-tabla>
            <thead><tr><th scope="col">Competencia</th><th scope="col">Ediciones</th><th scope="col">PJ</th><th scope="col" class="sa-solo-ancho">G-E-P</th><th scope="col">Títulos</th><th scope="col" class="sa-solo-ancho">Período</th></tr></thead>
            <tbody>
                @foreach ($filas as $f)
                    <tr>
                        <th scope="row"><a href="{{ route('copas.competencia', $f->competencia->slug) }}">{{ $f->competencia->name }}</a></th>
                        <td>{{ $f->ediciones }}</td>
                        <td>{{ $f->balance['pj'] }}</td>
                        <td class="sa-solo-ancho">{{ App\Support\Balance::gep($f->balance) }}</td>
                        <td>{{ $f->titulos ?: '' }}</td>
                        <td class="sa-solo-ancho">{{ $f->periodo }}</td>
                    </tr>
                @endforeach
            </tbody>
        </x-tabla>
    </x-seccion>
@endsection
