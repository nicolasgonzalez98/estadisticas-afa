@props(['goleadores', 'cobertura'])

{{--
    LOS GOLEADORES de un grupo de partidos, como ranking (copiado de Archivo Quemero): el puesto en dos
    cifras, el nombre que lleva a su ficha y los goles. Va adentro de un `<x-recuadro>`.

    - `goleadores`: lista de ['nombre', 'slug' (null si no tiene ficha), 'goles'], ya ordenada.
    - `cobertura`: ['goles' => los del marcador, 'conAutor' => los que suma la lista, 'enContra' => los
      en contra a favor]. Si la lista no llega al total, se dice abajo por qué: en Archivo Quemero hay un
      test que falla si la lista aparece sin decir sobre qué está contada. Que falten autores es una
      advertencia (`is-alerta`); que haya goles en contra, sólo una nota.
    - Sin foto: acá no hay fotos cargadas y una columna de siluetas sería ruido (✔ Nico, 2026-12-28:
      «sin foto, no se dibuja nada»).
--}}
@php
    $faltan = max(0, $cobertura['goles'] - $cobertura['conAutor'] - $cobertura['enContra']);
    $partes = array_filter([
        $cobertura['enContra'] ? $cobertura['enContra'].' '.($cobertura['enContra'] === 1 ? 'fue' : 'fueron').' en contra' : null,
        $faltan ? 'de '.$faltan.' falta el autor' : null,
    ]);
@endphp

<ol class="sa-goleadores-tabla">
    @foreach ($goleadores as $i => $g)
        <li>
            <span class="sa-goltabla__puesto">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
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
@if ($partes !== [])
    <div class="sa-recuadro__margen">
        <p @class(['sa-footnote', 'is-alerta' => $faltan > 0])>
            La lista suma {{ $cobertura['conAutor'] }} de los {{ $cobertura['goles'] }} goles de Argentina: {{ implode(' y ', $partes) }}.
        </p>
    </div>
@endif
