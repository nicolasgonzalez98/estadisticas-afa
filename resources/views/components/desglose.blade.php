@props(['tablas', 'extras' => [], 'titulo' => 'Desglose'])

{{--
    EL DESGLOSE DE UNA FICHA: el balance por competencia, por rival o por dónde se jugó, en UN
    recuadro con una tabla por corte y las columnas alineadas entre tablas. Copiado del desglose de
    la ficha del rival de Archivo Quemero (2026-12-28: a Nico no le gustaron las dos tablas sueltas
    de la ficha del jugador).

    - `tablas`: lista de ['columna' => 'Competencia', 'filas' => [...]]. Cada fila es un balance
      (`pj`, `g`, `e`, `p` y lo que pidan los extras) con `nombre` y, si tiene página, `url`: entonces
      toda la fila lleva ahí y el nombre va en tinta, como en /rivales.
    - `extras`: columnas después de PJ-G-E-P, cada una [rótulo, título largo, clave, ¿sólo en pantalla
      ancha?]. El jugador suma sus goles; el rival, los goles a favor y en contra.
    - Las cifras en tinta y PJ en negrita: el azul marca, no cuenta. Sin fila de total: las cifras ya
      están en la cabecera.
--}}
@php
    $columnas = [
        ['PJ', 'Partidos jugados', 'pj', false],
        ['G', 'Ganados', 'g', false],
        ['E', 'Empatados', 'e', false],
        ['P', 'Perdidos', 'p', false],
        ...$extras,
    ];
@endphp

<x-recuadro {{ $attributes }} :titulo="$titulo">
    @foreach ($tablas as $tabla)
        <x-tabla class="sa-historial__tabla sa-desglose">
            <thead>
                <tr>
                    <th scope="col">{{ $tabla['columna'] }}</th>
                    @foreach ($columnas as [$rotulo, $largo, $clave, $ancha])
                        <th scope="col" class="is-centro @if ($ancha) sa-historial__det @endif"><abbr title="{{ $largo }}">{{ $rotulo }}</abbr></th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($tabla['filas'] as $fila)
                    <tr>
                        <th scope="row">
                            @if ($fila['url'] ?? null)
                                <a class="sa-historial__rival" href="{{ $fila['url'] }}"><span class="sa-historial__nombre">{{ $fila['nombre'] }}</span></a>
                            @else
                                {{ $fila['nombre'] }}
                            @endif
                        </th>
                        @foreach ($columnas as [$rotulo, $largo, $clave, $ancha])
                            <td class="is-centro @if ($clave === 'pj') sa-historial__pj @endif @if ($ancha) sa-historial__det @endif">{{ $fila[$clave] }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </x-tabla>
    @endforeach
</x-recuadro>
