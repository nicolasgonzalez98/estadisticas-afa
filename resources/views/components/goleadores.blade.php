@props(['goleadores', 'cobertura' => null])

{{--
    LOS GOLEADORES de un grupo de partidos, como ranking (copiado de Archivo Quemero): el puesto en dos
    cifras, el nombre que lleva a su ficha y los goles. Va adentro de un `<x-recuadro>`. Lo usa la
    edición de una copa; /goleadores es una tabla con la columna PJ (✔ Nico, 2026-12-29).

    - `goleadores`: lista de ['nombre', 'slug' (null si no tiene ficha), 'goles'], ya ordenada. Los
      empatados comparten puesto (01, 01, 03).
    - `cobertura`: ver `<x-cobertura-goles>`.
    - Sin foto: acá no hay fotos cargadas y una columna de siluetas sería ruido (✔ Nico, 2026-12-28:
      «sin foto, no se dibuja nada»).
--}}
@php
    $goleadores = array_values($goleadores);
    $previo = null;
    $puesto = 0;
    foreach ($goleadores as $i => $g) {
        if ($g['goles'] !== $previo) {
            $puesto = $i + 1;
            $previo = $g['goles'];
        }
        $goleadores[$i]['puesto'] = $puesto;
    }
@endphp

<ol class="sa-goleadores-tabla">
    @foreach ($goleadores as $g)
        <li>
            <span class="sa-goltabla__puesto">{{ str_pad($g['puesto'], 2, '0', STR_PAD_LEFT) }}</span>
            <span class="sa-goltabla__nombre">
                @if ($g['slug'])
                    <a class="sa-enlace-sobrio" href="{{ route('jugadores.show', $g['slug']) }}">{{ $g['nombre'] }}</a>
                @else
                    {{ $g['nombre'] }}
                @endif
            </span>
            <span class="sa-goltabla__goles"><strong>{{ $g['goles'] }}</strong> {{ $g['goles'] === 1 ? 'gol' : 'goles' }}</span>
        </li>
    @endforeach
</ol>
<x-cobertura-goles :cobertura="$cobertura" />
