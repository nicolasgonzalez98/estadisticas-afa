@props(['game'])

{{--
    EL CUADRO DE UNA FICHA DE PARTIDO (copiado de Archivo Quemero): el marcador con las dos
    banderas, los goleadores de cada lado y los datos del partido. Lo usan `/partido/{slug}` y
    `/estilo`.

    Lo que cambia acá:
    - **Argentina a la izquierda**, siempre (dudas §13). Quién fue local es un dato aparte, y sólo
      se muestra si una fuente lo dice.
    - **El lugar sin cancha**: las fuentes viejas dan la ciudad («Montevideo») y no el estadio.
    - **Oficial o no oficial, con su criterio**, en todos los partidos (dudas §2).
    - Lo que no se sabe va junto en una línea («Sin dato: árbitro y estadio»), no un casillero
      «sin dato» por campo.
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

    $faltan = array_keys(array_filter([
        'árbitro' => $game->referee === null,
        'estadio' => $game->venue === null,
        'quién fue local' => $local === null,
        'hora' => ! $game->kickoff_at,
    ]));
    $sinDato = match (count($faltan)) {
        0 => null,
        1 => $faltan[0],
        default => implode(', ', array_slice($faltan, 0, -1)).' y '.end($faltan),
    };
@endphp

<article class="sa-ficha">
    <div class="sa-ficha__marcador">
        <div class="sa-ficha__equipo">
            <x-escudo :team="$argentina" />
            <p class="sa-ficha__nombre">{{ $argentina->name }}</p>
        </div>

        <div class="sa-ficha__resultado">
            @if ($game->hasScore())
                <p class="sa-ficha__goles">{{ $game->argentina_goals }}<span class="sa-ficha__sep">–</span>{{ $game->rival_goals }}</p>
            @elseif ($letras = $game->lettersWithoutScore())
                <p class="sa-ficha__goles">{{ $letras[0] }}<span class="sa-ficha__sep">–</span>{{ $letras[1] }}</p>
                <p class="sa-ficha__desempate">sin marcador conocido</p>
            @else
                <p class="sa-ficha__sin-resultado">resultado sin dato</p>
            @endif

            @if ($game->argentina_halftime_goals !== null && $game->rival_halftime_goals !== null)
                <p class="sa-ficha__desempate">{{ $game->argentina_halftime_goals }}-{{ $game->rival_halftime_goals }} en el primer tiempo</p>
            @endif
            @if ($game->hasPenalties())
                <p class="sa-ficha__desempate">{{ $game->argentina_penalties }}-{{ $game->rival_penalties }} en penales</p>
            @endif
        </div>

        <div class="sa-ficha__equipo">
            <x-escudo :team="$rival" />
            <p class="sa-ficha__nombre">
                @if ($rival->slug)
                    <a href="{{ route('rivales.show', $rival->slug) }}">{{ $rival->name }}</a>
                @else
                    {{ $rival->name }}
                @endif
            </p>
        </div>
    </div>

    @if ($game->events->contains->isGoal())
        {{-- UNA LÍNEA POR AUTOR, con todos sus minutos. Sin minuto, cuántos goles entre paréntesis. --}}
        <div class="sa-ficha__goleadores">
            @foreach ([$argentina, $rival] as $equipo)
                <ul class="sa-ficha__goleadores-lado">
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

    <dl class="sa-ficha__datos">
        <div>
            <dt>Competencia</dt>
            <dd>
                @if ($game->edition?->competition && $game->edition->year_start)
                    <a href="{{ route('copas.edicion', [$game->edition->competition->slug, $game->edition->year_start]) }}">{{ $game->edition->label }}</a>
                @else
                    {{ $game->edition?->label }}
                @endif
                @if ($game->round_label)
                    <span class="sa-event__meta">· {{ $game->round_label }}</span>
                @endif
            </dd>
        </div>
        @if ($game->venue)
            <div>
                <dt>Estadio</dt>
                <dd>
                    @if ($game->venue->slug)<a href="{{ route('estadios.show', $game->venue->slug) }}">{{ $game->venue->name }}</a>@else{{ $game->venue->name }}@endif
                    @if ($game->venue->city ?? $game->city)
                        <span class="sa-event__meta">· {{ $game->venue->city ?? $game->city }}</span>
                    @endif
                </dd>
            </div>
        @elseif ($game->city || $pais)
            {{-- Sin cancha identificada, pero la fuente dice dónde se jugó. --}}
            <div>
                <dt>Lugar</dt>
                <dd>
                    @if ($game->country)<x-bandera :codigo="$game->country" /> @endif{{ implode(', ', array_filter([$game->city, $pais])) }}
                </dd>
            </div>
        @endif
        @if ($local)
            <div>
                <dt>Local</dt>
                <dd>{{ $local }}</dd>
            </div>
        @endif
        @if ($game->referee)
            <div>
                <dt>Árbitro</dt>
                <dd>
                    @if ($game->referee->slug)<a href="{{ route('arbitros.show', $game->referee->slug) }}">{{ $game->referee->fullName() }}</a>@else{{ $game->referee->fullName() }}@endif
                    @if ($paises = $game->referee->nationalities->map(fn ($n) => App\Support\Paises::nombre($n->country) ?? $n->country)->join(', '))
                        ({{ $paises }})
                    @endif
                </dd>
            </div>
        @endif
        @if ($game->kickoff_at)
            <div>
                <dt>Hora</dt>
                <dd>{{ substr($game->kickoff_at, 0, 5) }} hs</dd>
            </div>
        @endif
        @if ($game->attendance !== null)
            {{-- Sin público cargado, la fila no se muestra. Un 0 cargado sí: no es lo mismo que no saberlo. --}}
            <div>
                <dt>Público</dt>
                <dd><x-dato :value="number_format($game->attendance, 0, ',', '.')" :suffix="$game->attendance_estimated ? ' (estimado)' : null" /></dd>
            </div>
        @endif
        @if ($sinDato)
            <div class="is-sin-dato">
                <dt>Sin dato</dt>
                <dd>{{ Illuminate\Support\Str::ucfirst($sinDato) }}</dd>
            </div>
        @endif
        @if ($game->status !== 'jugado')
            <div class="is-alerta">
                <dt>Estado</dt>
                <dd>{{ Illuminate\Support\Str::ucfirst(str_replace('_', ' ', $game->status)) }}</dd>
            </div>
        @endif
        {{-- ⭐ Oficial o no, en todos los partidos (dudas §2). El criterio (`official_basis`) queda en la
             base pero no se muestra (✔ Nico, 2026-11-29: «esta aclaración no hace falta»). --}}
        <div @class(['is-alerta' => ! $game->official])>
            <dt>Tipo</dt>
            <dd>{{ $game->official ? 'Oficial' : 'No oficial' }}</dd>
        </div>
        @if ($game->notes)
            <div class="is-alerta is-ancho">
                <dt>Nota</dt>
                <dd>{{ $game->notes }}</dd>
            </div>
        @endif
    </dl>
</article>
