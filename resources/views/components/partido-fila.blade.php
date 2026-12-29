@props(['game', 'torneo' => true, 'nota' => null])

{{--
    UNA FILA DE PARTIDO (copiada de Archivo Quemero): la fecha y el torneo a la izquierda, los dos
    equipos con el marcador en el medio, y un solo enlace a la ficha para toda la fila.

    ⭐ Lo que cambia acá: **Argentina siempre a la izquierda** y el marcador en orden Argentina–rival
    (✔ Nico, 2026-11-28, dudas §13). Las fuentes no dicen quién fue local, así que no hay «orden de
    cancha» que respetar; si una fuente lo dice, va en el renglón de detalle («Uruguay, de local»).

    - La barra del costado es cómo le fue a Argentina. Sin resultado no se pinta: no saber no es
      empatar. Sin marcador se escribe «s/d», nunca un 0-0.
    - `:torneo="false"` deja sólo la ronda, para las páginas donde todos son del mismo torneo.
    - `nota`: un renglón más al pie, para cuando la lista se mira desde alguien (en la ficha del
      jugador, «Rosario Central · 1 gol»). Como en Archivo Quemero.
--}}
@php
    // Las clases de la barra son las de Archivo Quemero: is-victoria, is-empate, is-derrota.
    $resultado = match ($game->outcome()) {
        'g' => 'victoria',
        'e' => 'empate',
        'p' => 'derrota',
        default => null,
    };
    $torneoTexto = $torneo
        ? $game->edition?->label.($game->round_label ? ' · '.$game->round_label : '')
        : $game->round_label;

    $local = match (true) {
        $game->neutral_venue === true => 'Cancha neutral',
        $game->home_team_id !== null => ($game->home?->name ?? '').', de local',
        default => null,
    };
    $detalle = implode(' · ', array_filter([$game->city, $local]));
@endphp

<li {{ $attributes->merge(['class' => 'sa-fixture'.($resultado ? ' is-'.$resultado : '')]) }}>
    <a class="sa-fixture__todo" href="{{ route('partidos.show', $game->slug) }}">
        <span class="sa-fixture__meta">
            <span class="sa-fixture__fecha {{ $game->date_precision === 'ano' ? 'is-anio' : '' }}">{{ $game->dateLabel() }}</span>
            @if ($torneoTexto)
                <span class="sa-fixture__torneo">{{ $torneoTexto }}</span>
            @endif
            @if ($detalle !== '')
                <span class="sa-fixture__detalle">{{ $detalle }}</span>
            @endif
            @if ($nota)
                <span class="sa-fixture__detalle">{{ $nota }}</span>
            @endif
        </span>

        <span class="sa-fixture__equipos">
            <span class="sa-fixture__equipo is-local">
                <span class="sa-fixture__nombre is-propio">{{ $game->argentina->name }}</span>
                <x-escudo :team="$game->argentina" />
            </span>

            <span class="sa-fixture__marcador">
                @if ($game->hasScore())
                    <span class="sa-fixture__cifras">{{ $game->argentina_goals }}<span class="sa-fixture__guion">-</span>{{ $game->rival_goals }}</span>
                @elseif ($letras = $game->lettersWithoutScore())
                    <span class="sa-fixture__cifras">{{ $letras[0] }}<span class="sa-fixture__guion">-</span>{{ $letras[1] }}</span>
                    <span class="sa-fixture__penales">sin marcador</span>
                @else
                    <x-dato empty="s/d" class="sa-fixture__cifras" />
                @endif

                @if ($game->hasPenalties())
                    <span class="sa-fixture__penales">{{ $game->argentina_penalties }}-{{ $game->rival_penalties }} en penales</span>
                @endif
            </span>

            <span class="sa-fixture__equipo is-visita">
                <x-escudo :team="$game->rival" />
                <span class="sa-fixture__nombre">{{ $game->rival->name }}</span>
            </span>
        </span>
    </a>
</li>
