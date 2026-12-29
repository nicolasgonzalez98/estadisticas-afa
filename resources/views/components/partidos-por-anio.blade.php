@props(['partidos', 'notas' => [], 'torneo' => true])

{{--
    LOS PARTIDOS DE ALGO, AGRUPADOS POR AÑO Y EN ACORDEÓN. Copiado de `<x-partidos-por-anio>` de
    Archivo Quemero (2026-12-28), para las fichas: jugador ahora; rival, árbitro y cancha después.

    - `<details>/<summary>` nativo, sin JavaScript. Todos los años arrancan CERRADOS (decisión de Nico
      en Archivo Quemero): lo primero que se viene a ver es el recorrido entero.
    - Cada año se ve como un renglón de /partidos: el año grande, la regla, cuántos partidos y cómo le
      fue a Argentina (sin resultado no se cuenta: no saber no es empatar).
    - Adentro, `<x-partido-fila>`: el resultado se lee del marcador y de la barra del costado, sin
      rótulo de texto (✔ Nico, 2026-12-28: sin la píldora Ganó/Empató/Perdió).
    - `notas`: id del partido => un renglón al pie de la fila («Rosario Central · 1 gol»).
    - Los partidos sin fecha van a su propio grupo: repartirlos en un año sería inventarlo.
--}}
@php
    $porAnio = $partidos->groupBy(fn ($p) => $p->played_on?->format('Y') ?? 'Sin fecha');
@endphp

<div {{ $attributes->merge(['class' => 'sa-anios']) }}>
    @foreach ($porAnio as $anio => $delAnio)
        @php
            $n = $delAnio->count();
            $b = App\Support\Balance::de($delAnio);
        @endphp
        <details class="sa-anio">
            <summary class="sa-anio__head">
                <span class="sa-anio__flecha" aria-hidden="true"></span>
                <span class="sa-ledger__periodo">{{ $anio }}</span>
                <span class="sa-ledger__regla" aria-hidden="true"></span>
                <span class="sa-ledger__total">
                    <strong>{{ $n }}</strong> {{ $n === 1 ? 'partido' : 'partidos' }}
                </span>
                <span class="sa-ledger__balance">
                    @if ($b['g'] + $b['e'] + $b['p'] > 0)
                        <span class="sa-balance__g">{{ $b['g'] }} {{ $b['g'] === 1 ? 'victoria' : 'victorias' }}</span>
                        <span class="sa-balance__sep">·</span>
                        <span class="sa-balance__e">{{ $b['e'] }} {{ $b['e'] === 1 ? 'empate' : 'empates' }}</span>
                        <span class="sa-balance__sep">·</span>
                        <span class="sa-balance__p">{{ $b['p'] }} {{ $b['p'] === 1 ? 'derrota' : 'derrotas' }}</span>
                    @else
                        <span class="sa-empty">sin resultados cargados</span>
                    @endif
                </span>
            </summary>

            <ul class="sa-fixtures">
                @foreach ($delAnio as $partido)
                    <x-partido-fila :game="$partido" :torneo="$torneo" :nota="$notas[$partido->id] ?? null" />
                @endforeach
            </ul>
        </details>
    @endforeach
</div>
