@props(['filas', 'filtros' => [], 'titulo' => 'Historial contra cada rival'])

{{--
    EL REGISTRO DE RIVALES: un renglón por rival, en un recuadro. Copiado de `<x-historial-tabla>` de
    Archivo Quemero (2026-12-28), con G-E-P en vez de V-E-D como en el resto de este sitio.

    - `filas`: objetos con `equipo` (Team) y `balance` (App\Support\Balance::de).
    - `filtros`: `orden` y `competencia` de la página, para que ordenar no pierda el filtro.
    - El rival va con su bandera y la fila entera lleva a su ficha.
    - Los encabezados ORDENAN (Rival A-Z, PJ, G y Dif. G-P), en lugar de un desplegable «Ordenar
      por». E, P, GF y GC no ordenan.
    - Sin scroll horizontal (✔ Nico, 2026-12-28): en pantalla angosta quedan Rival, PJ y Dif. G-P,
      y el G-E-P y los goles bajan debajo del nombre (`.sa-historial__sub`).
    - El slot va debajo del título: dice sobre qué está contada la tabla, si hace falta.
    - slot `barra`: el formulario de filtros (`.sa-form--barra`), entre el título y la tabla; adentro
      del recuadro va de borde a borde.
--}}
@php
    $orden = $filtros['orden'] ?? 'partidos';
    $competencia = $filtros['competencia'] ?? null;
    $total = $filas->count();

    $urlOrden = fn (string $clave) => route('rivales.index', array_filter([
        'competencia' => $competencia,
        'orden' => $clave === 'partidos' ? null : $clave,
    ]));

    // [rótulo, título largo, clave de orden o null, ¿sólo en pantalla ancha?]
    $columnas = [
        ['PJ', 'Partidos jugados', 'partidos', false],
        ['G', 'Ganados', 'ganados', true],
        ['E', 'Empatados', null, true],
        ['P', 'Perdidos', null, true],
        ['GF', 'Goles a favor', null, true],
        ['GC', 'Goles en contra', null, true],
    ];
@endphp

<x-recuadro :titulo="$titulo" :cifra="$total.' '.($total === 1 ? 'rival' : 'rivales')">
    @if (trim($slot) !== '')
        <x-slot:bajada>{{ $slot }}</x-slot:bajada>
    @endif

    {{ $barra ?? '' }}

    @if ($filas->isEmpty())
        <div class="sa-recuadro__margen">
            <x-vacio title="No hay rivales con estos filtros">
                Probá <a href="{{ route('rivales.index') }}">sacando los filtros</a>.
            </x-vacio>
        </div>
    @else
        <x-tabla class="sa-historial__tabla">
            <caption class="sa-oculto">
                Partidos ganados, empatados y perdidos por Argentina contra cada rival.
                «Dif. G-P» es la diferencia entre partidos ganados y perdidos, no entre goles.
            </caption>
            <thead>
                <tr>
                    <th scope="col" class="sa-historial__col-rival" @if ($orden === 'nombre') aria-sort="ascending" @endif>
                        <a class="sa-historial__orden @if ($orden === 'nombre') is-activo @endif" href="{{ $urlOrden('nombre') }}">
                            Rival <span aria-hidden="true">{{ $orden === 'nombre' ? '↑' : '↕' }}</span>
                        </a>
                    </th>
                    @foreach ($columnas as [$rotulo, $largo, $clave, $ancha])
                        <th scope="col" class="is-centro @if ($ancha) sa-historial__det @endif"
                            @if ($clave && $orden === $clave) aria-sort="descending" @endif>
                            @if ($clave)
                                <a class="sa-historial__orden @if ($orden === $clave) is-activo @endif" href="{{ $urlOrden($clave) }}">
                                    <abbr title="{{ $largo }}">{{ $rotulo }}</abbr>
                                    <span aria-hidden="true">{{ $orden === $clave ? '↓' : '↕' }}</span>
                                </a>
                            @else
                                <abbr title="{{ $largo }}">{{ $rotulo }}</abbr>
                            @endif
                        </th>
                    @endforeach
                    {{-- «Dif. G-P» y no «Dif.» a secas: pegada a GF y GC se leería como la resta de goles. --}}
                    <th scope="col" class="is-centro" @if ($orden === 'diferencia') aria-sort="descending" @endif>
                        <a class="sa-historial__orden @if ($orden === 'diferencia') is-activo @endif" href="{{ $urlOrden('diferencia') }}">
                            <abbr title="Partidos ganados menos perdidos">Dif. G-P</abbr>
                            <span aria-hidden="true">{{ $orden === 'diferencia' ? '↓' : '↕' }}</span>
                        </a>
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($filas as $f)
                    @php $b = $f->balance; $dif = $b['g'] - $b['p']; @endphp
                    <tr>
                        <th scope="row" class="sa-historial__col-rival">
                            <a class="sa-historial__rival" href="{{ route('rivales.show', $f->equipo->slug) }}">
                                <x-escudo :team="$f->equipo" />
                                <span class="sa-historial__nombre">{{ $f->equipo->name }}</span>
                            </a>
                            <span class="sa-historial__sub">{{ $b['g'] }}-{{ $b['e'] }}-{{ $b['p'] }} · goles {{ $b['gf'] }}-{{ $b['gc'] }}</span>
                        </th>
                        <td class="is-centro sa-historial__pj">{{ $b['pj'] }}</td>
                        <td class="is-centro sa-historial__det">{{ $b['g'] }}</td>
                        <td class="is-centro sa-historial__det">{{ $b['e'] }}</td>
                        <td class="is-centro sa-historial__det">{{ $b['p'] }}</td>
                        <td class="is-centro sa-historial__det">{{ $b['gf'] }}</td>
                        <td class="is-centro sa-historial__det">{{ $b['gc'] }}</td>
                        {{-- El signo va escrito, no sólo teñido: se lee igual sin distinguir colores. --}}
                        <td class="is-centro sa-dif {{ $dif > 0 ? 'is-favor' : ($dif < 0 ? 'is-contra' : 'is-igual') }}">
                            {{ $dif > 0 ? '+' : '' }}{{ $dif }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-tabla>
    @endif
</x-recuadro>
