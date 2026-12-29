@extends('layouts.site')

{{-- /copa/{competencia}: sus ediciones, con organizador, campeón y cómo le fue a Argentina. --}}

@section('title', $competencia->name.' — Estadísticas Selección Argentina')
@section('description', $competencia->name.': todas las ediciones que jugó la Selección Argentina.')

@section('content')
    <article class="sa-head">
        <p class="sa-kicker"><a href="{{ route('copas.index') }}">Copas</a></p>
        <h1 class="sa-score__club">{{ $competencia->name }}</h1>
    </article>

    <x-seccion title="Ediciones" :cifra="$ediciones->count()" cifra-rotulo="ediciones">
        <x-tabla>
            <thead><tr><th scope="col">Edición</th><th scope="col">Campeón</th><th scope="col">G-E-P</th><th scope="col" class="sa-solo-ancho">Organizador</th><th scope="col" class="sa-solo-ancho">No oficiales</th></tr></thead>
            <tbody>
                @foreach ($ediciones as $f)
                    <tr>
                        <th scope="row"><a href="{{ route('copas.edicion', [$competencia->slug, $f->edicion->year_start]) }}">{{ $f->edicion->label }}</a></th>
                        <td>{{ $f->edicion->champion?->name }}</td>
                        <td>{{ App\Support\Balance::gep($f->balance) }}</td>
                        <td class="sa-solo-ancho">{{ $f->organizador }}</td>
                        <td class="sa-solo-ancho">{{ $f->noOficiales ?: '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </x-tabla>
    </x-seccion>
@endsection
