@props(['posiciones', 'propio' => null, 'campeon' => null, 'titulo' => 'Tabla de posiciones'])

{{--
    LA TABLA DE POSICIONES que publica la fuente (`standings`), no una calculada. Copiada de Archivo
    Quemero (variante D): el campeón con ★, la fila de Argentina (`propio`) con el fondo de lo elegido
    y en negrita, una bandera por selección y la fila entera lleva a la ficha del rival.

    - En pantalla angosta quedan #, Selección, PJ y Pts; G, E, P, GF y GC se esconden
      (`.sa-historial__det`), como en los otros registros.
    - Lo que Archivo Quemero tiene y acá todavía no (sin datos): zonas, descensos y clasificados.
      Las filas de `standings` ya guardan la zona (`group_label`); el día que una edición la tenga, se
      suma el selector de zona con `.sa-toggle`, como allá.
--}}
@php
    $filas = $posiciones->sortBy('position')->values();
    $hayCampeon = $campeon !== null && $filas->contains(fn ($f) => (int) $f->team_id === (int) $campeon);
    $columnas = [['G', 'Ganados', 'won'], ['E', 'Empatados', 'drawn'], ['P', 'Perdidos', 'lost'], ['GF', 'Goles a favor', 'goals_for'], ['GC', 'Goles en contra', 'goals_against']];
@endphp

<x-recuadro {{ $attributes }} :titulo="$titulo" :cifra="$filas->count().' '.($filas->count() === 1 ? 'selección' : 'selecciones')">
    <x-tabla class="sa-historial__tabla">
        <caption class="sa-oculto">{{ $titulo }}, tal como la publica la fuente.</caption>
        <thead>
            <tr>
                <th scope="col" class="is-centro"><abbr title="Puesto">#</abbr></th>
                <th scope="col" class="sa-historial__col-rival">Selección</th>
                <th scope="col" class="is-centro"><abbr title="Partidos jugados">PJ</abbr></th>
                @foreach ($columnas as [$rotulo, $largo])
                    <th scope="col" class="is-centro sa-historial__det"><abbr title="{{ $largo }}">{{ $rotulo }}</abbr></th>
                @endforeach
                <th scope="col" class="is-centro"><abbr title="Puntos">Pts</abbr></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($filas as $fila)
                @php
                    $esPropio = $propio !== null && (int) $fila->team_id === (int) $propio;
                    $esCampeon = $hayCampeon && (int) $fila->team_id === (int) $campeon;
                @endphp
                <tr @class(['sa-posicion--propio' => $esPropio, 'sa-posicion--campeon' => $esCampeon])>
                    <td class="is-centro">{{ $fila->position }}</td>
                    <th scope="row" class="sa-historial__col-rival">
                        @if ($esPropio)
                            <span class="sa-historial__rival">
                                <x-escudo :team="$fila->team" />
                                <span class="sa-historial__nombre"><strong>{{ $fila->team->name }}</strong></span>
                            </span>
                        @else
                            <a class="sa-historial__rival" href="{{ route('rivales.show', $fila->team->slug) }}">
                                <x-escudo :team="$fila->team" />
                                <span class="sa-historial__nombre">{{ $fila->team->name }}</span>
                                @if ($esCampeon)<span class="sa-oculto">(campeón)</span>@endif
                            </a>
                        @endif
                    </th>
                    <td class="is-centro sa-historial__pj">{{ $fila->played }}</td>
                    @foreach ($columnas as [$rotulo, $largo, $campo])
                        <td class="is-centro sa-historial__det">{{ $fila->{$campo} }}</td>
                    @endforeach
                    <td class="is-centro"><strong>{{ $fila->points }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </x-tabla>
    @if ($hayCampeon)
        <div class="sa-recuadro__margen">
            <ul class="sa-posiciones__leyenda" aria-label="Referencias de la tabla">
                <li><span class="sa-posiciones__muestra sa-posicion--campeon" aria-hidden="true"></span> Campeón</li>
            </ul>
        </div>
    @endif
</x-recuadro>
