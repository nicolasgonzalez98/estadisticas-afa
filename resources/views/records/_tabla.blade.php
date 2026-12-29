{{--
    La tabla de un ranking de /records (copiada de Archivo Quemero). Todas las filas tienen la misma
    forma: puesto, nombre (con una línea gris debajo), la columna extra si el ranking la tiene y la cifra.
    - Sin columna extra, la fila entera es el enlace (como /rivales); con ella, hay dos destinos (el
      jugador y el partido) y cada uno es su enlace.
    - La columna extra va en una línea y el nombre toma el resto (`.sa-records__tabla`); en el celular
      se esconde y va debajo del nombre.
    - Una cifra que es una duración («13 años y 2 meses») va en dos renglones: la parte de antes del
      «y» en una línea y el resto debajo, en chico.
--}}
<x-recuadro :titulo="$ranking['titulo']"
            :cifra="number_format($total, 0, ',', '.').' '.($total === 1 ? 'registro' : 'registros')">
    <x-slot:bajada>{{ $ranking['bajada'] }}</x-slot:bajada>

    @if ($filas->isEmpty())
        <div class="sa-recuadro__margen">
            <x-vacio title="Todavía no hay datos para este ranking">Los partidos cargados no tienen lo que hace falta para armarlo.</x-vacio>
        </div>
    @else
        <x-tabla class="sa-historial__tabla sa-historial__tabla--lista sa-records__tabla">
            <caption class="sa-oculto">{{ $ranking['titulo'] }}: {{ $ranking['bajada'] }}</caption>
            <thead>
                <tr>
                    <th scope="col"><abbr title="Puesto">#</abbr></th>
                    <th scope="col" class="sa-historial__col-rival">{{ $ranking['columna'] }}</th>
                    @if ($ranking['extra'])
                        <th scope="col" class="sa-historial__det">{{ $ranking['extra'] }}</th>
                    @endif
                    <th scope="col" class="is-centro">{{ $ranking['cifra'] }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($filas as $f)
                    @php
                        [$cifra, $resto] = array_pad(explode(' y ', (string) $f['cifra'], 2), 2, null);
                    @endphp
                    <tr>
                        <td>{{ str_pad((string) $f['puesto'], 2, '0', STR_PAD_LEFT) }}</td>
                        <th scope="row" class="sa-historial__col-rival">
                            @if ($ranking['extra'])
                                <a class="sa-enlace-sobrio" href="{{ $f['url'] }}">{{ $f['nombre'] }}</a>
                            @else
                                <a class="sa-historial__rival" href="{{ $f['url'] }}"><span class="sa-historial__nombre">{{ $f['nombre'] }}</span></a>
                            @endif
                            @if ($f['sub'])
                                <span class="sa-records__sub">{{ $f['sub'] }}</span>
                            @endif
                            @if ($f['extra'])
                                <span class="sa-historial__sub">
                                    @if ($f['extraUrl'])
                                        <a class="sa-enlace-sobrio" href="{{ $f['extraUrl'] }}">{{ $f['extra'] }}</a>
                                    @else
                                        {{ $f['extra'] }}
                                    @endif
                                </span>
                            @endif
                        </th>
                        @if ($ranking['extra'])
                            <td class="sa-historial__det">
                                @if ($f['extraUrl'])
                                    <a class="sa-enlace-sobrio" href="{{ $f['extraUrl'] }}">{{ $f['extra'] }}</a>
                                @else
                                    {{ $f['extra'] }}
                                @endif
                            </td>
                        @endif
                        <td class="is-centro sa-historial__pj">
                            <span class="sa-records__cifra">{{ $cifra }}</span>
                            @if ($resto)
                                <span class="sa-records__sub"><span class="sa-oculto">y </span>{{ $resto }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-tabla>

        @if ($filas->hasPages())
            <div class="sa-recuadro__margen">
                <x-paginacion :paginator="$filas" label="registros" :folios="true" />
            </div>
        @endif
    @endif
</x-recuadro>

@if ($nota)
    <p class="sa-footnote">{{ $nota }}</p>
@endif
