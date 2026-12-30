@props(['game', 'kicker' => null, 'anterior' => null, 'siguiente' => null])

{{--
    LA CABECERA DE UNA FICHA DE PARTIDO (✔ Nico, 2026-12-29: «Marcador en la franja azul»; reemplaza el
    cuadro blanco copiado de Archivo Quemero). Como las otras fichas, la franja azul de lado a lado
    (`.sa-cabecera`), pero con el marcador: las dos banderas, el resultado grande, los goleadores debajo
    de cada equipo (sin cajas: un lado sin goles queda en blanco) y la fecha y el lugar. Debajo, la banda
    de datos con sólo lo que se sabe y la nota del partido al pie. Lo usan `/partido/{slug}` y `/estilo`.

    - **Argentina a la izquierda**, siempre (dudas §13). Quién fue local es un dato aparte, y sólo se
      muestra si una fuente lo dice.
    - **El lugar**: las fuentes viejas dan la ciudad («Montevideo») y no la cancha; la ciudad va en la
      línea de la fecha y la cancha, si se sabe, en la banda.
    - **«No oficial»** va en la línea de la fecha; el criterio (`official_basis`) queda en la base y no se
      muestra (✔ Nico, 2026-11-29: «esta aclaración no hace falta»).
    - Lo que no se sabe no se dibuja (como en la edición de una copa).
    - `kicker`: el renglón de arriba (el año y la competencia, con sus enlaces).
    - `anterior` y `siguiente`: el partido de antes y el de después, del mismo tipo (✔ Nico, 2026-12-29:
      «arriba, en la franja», y «sólo los del mismo tipo»). Van a los costados del renglón de arriba,
      con la fecha y el rival; en el celular, debajo de él, uno a cada lado.
--}}
@php
    $argentina = $game->argentina;
    $rival = $game->rival;
    $pais = $game->country ? App\Support\Paises::nombre($game->country) : null;

    $local = match (true) {
        $game->neutral_venue === true => 'Cancha neutral',
        $game->home_team_id !== null => $game->home?->name,
        default => null,
    };

    $letras = $game->hasScore() ? null : $game->lettersWithoutScore();
    $notasDelMarcador = array_values(array_filter([
        $letras ? 'sin marcador conocido' : null,
        $game->argentina_halftime_goals !== null && $game->rival_halftime_goals !== null
            ? $game->argentina_halftime_goals.'-'.$game->rival_halftime_goals.' en el primer tiempo' : null,
        $game->hasPenalties() ? $game->argentina_penalties.'-'.$game->rival_penalties.' en penales' : null,
    ]));

    $linea = array_values(array_filter([
        $game->dateLabel(),
        implode(', ', array_filter([$game->venue?->city ?? $game->city, $pais])) ?: null,
        $game->official ? null : 'No oficial',
        $game->status !== 'jugado' ? Illuminate\Support\Str::ucfirst(str_replace('_', ' ', $game->status)) : null,
    ]));

    $enlace = fn (?string $slug, string $ruta, string $texto) => $slug
        ? new Illuminate\Support\HtmlString('<a href="'.e(route($ruta, $slug)).'">'.e($texto).'</a>')
        : $texto;
    $paisesDelArbitro = $game->referee?->nationalities->map(fn ($n) => App\Support\Paises::nombre($n->country) ?? $n->country)->join(', ');

    // Sin público cargado, no va. Un 0 cargado sí: no es lo mismo que no saberlo.
    $datos = array_filter([
        'Cancha' => $game->venue ? $enlace($game->venue->slug, 'estadios.show', $game->venue->name) : null,
        'Árbitro' => $game->referee
            ? new Illuminate\Support\HtmlString(e($enlace($game->referee->slug, 'arbitros.show', $game->referee->fullName())).($paisesDelArbitro ? ' ('.e($paisesDelArbitro).')' : ''))
            : null,
        'Local' => $local,
        'Hora' => $game->kickoff_at ? substr($game->kickoff_at, 0, 5).' hs' : null,
        'Público' => $game->attendance !== null
            ? number_format($game->attendance, 0, ',', '.').($game->attendance_estimated ? ' (estimado)' : '')
            : null,
    ], fn ($v) => $v !== null && $v !== '');
@endphp

<section class="sa-cabecera sa-cabecera--partido">
    <div class="sa-cabecera__adentro">
        <div class="sa-cabecera__texto">
            @if ($anterior || $siguiente)
                <nav class="sa-cabecera__vecinos" aria-label="Partido anterior y siguiente">
                    <span class="sa-cabecera__vecino">
                        @if ($anterior)
                            <a href="{{ route('partidos.show', $anterior->slug) }}" rel="prev"
                               aria-label="Partido anterior: {{ $anterior->rival->name }}, {{ $anterior->dateLabel() }}">← {{ $anterior->dateLabel() }} · {{ $anterior->rival->name }}</a>
                        @endif
                    </span>
                    @if ($kicker)
                        <p class="sa-cabecera__kicker">{{ $kicker }}</p>
                    @endif
                    <span class="sa-cabecera__vecino sa-cabecera__vecino--siguiente">
                        @if ($siguiente)
                            <a href="{{ route('partidos.show', $siguiente->slug) }}" rel="next"
                               aria-label="Partido siguiente: {{ $siguiente->rival->name }}, {{ $siguiente->dateLabel() }}">{{ $siguiente->rival->name }} · {{ $siguiente->dateLabel() }} →</a>
                        @endif
                    </span>
                </nav>
            @elseif ($kicker)
                <p class="sa-cabecera__kicker">{{ $kicker }}</p>
            @endif

            <h1 class="sa-marcador">
                <span class="sa-marcador__equipo">
                    <span class="sa-marcador__nombre">{{ $argentina->name }}</span>
                    <x-escudo :team="$argentina" />
                </span>
                <span class="sa-marcador__resultado">
                    @if ($game->hasScore())
                        {{ $game->argentina_goals }}<span class="sa-marcador__sep">–</span>{{ $game->rival_goals }}
                    @elseif ($letras)
                        {{ $letras[0] }}<span class="sa-marcador__sep">–</span>{{ $letras[1] }}
                    @else
                        <span class="sa-marcador__sin-resultado">resultado sin dato</span>
                    @endif
                </span>
                <span class="sa-marcador__equipo is-rival">
                    <x-escudo :team="$rival" />
                    <span class="sa-marcador__nombre">
                        @if ($rival->slug)<a href="{{ route('rivales.show', $rival->slug) }}">{{ $rival->name }}</a>@else{{ $rival->name }}@endif
                    </span>
                </span>
            </h1>

            @if ($notasDelMarcador)
                <p class="sa-marcador__nota">{{ implode(' · ', $notasDelMarcador) }}</p>
            @endif

            @if ($game->events->contains->isGoal())
                {{-- UNA LÍNEA POR AUTOR, con todos sus minutos. Sin minuto, cuántos goles entre paréntesis. --}}
                <div class="sa-marcador__goleadores">
                    @foreach ([$argentina, $rival] as $i => $equipo)
                        <ul @class(['sa-marcador__lado', 'is-rival' => $i === 1]) aria-label="Goles de {{ $equipo->name }}">
                            @foreach ($game->goalsBySide($equipo->id) as $autor)
                                @php $conMinuto = $autor['goles']->filter(fn ($g) => $g->minute !== null)->values(); @endphp
                                <li>
                                    <x-icono-evento tipo="gol" />
                                    <span>
                                        <span class="sa-goleadores__nombre">{{ $autor['nombre'] }}</span>
                                        @if ($autor['goles']->count() > 1 && $conMinuto->count() < $autor['goles']->count())
                                            <span class="sa-event__meta">({{ $autor['goles']->count() }})</span>
                                        @endif
                                        <span class="sa-goleadores__minutos">
                                            @foreach ($autor['goles'] as $gol)
                                                @if ($gol->minute !== null)
                                                    <span class="sa-minute">{{ $gol->minuteLabel() }}</span>
                                                @endif
                                                @if ($gol->type === 'penal_convertido')
                                                    <abbr class="sa-marca" title="De penal">pen</abbr>
                                                @elseif ($gol->type === 'gol_en_contra')
                                                    <abbr class="sa-marca" title="En contra">e/c</abbr>
                                                @endif
                                            @endforeach
                                        </span>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            @endif

            <p class="sa-cabecera__bajada sa-marcador__linea">{{ implode(' · ', $linea) }}</p>
        </div>
    </div>
</section>

@if ($datos !== [] || $game->notes)
    <x-ficha-tecnica titulo="" aria-label="Datos del partido" :datos="$datos">
        @if ($game->notes)
            Nota: {{ $game->notes }}
        @endif
    </x-ficha-tecnica>
@endif
