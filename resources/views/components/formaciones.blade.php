@props(['game'])

{{--
    LAS FORMACIONES DE UN PARTIDO, una columna por equipo (Argentina a la izquierda). Lo usan
    `/partido/{slug}` y `/estilo`.

    - El DT va entre el once y el banco, como en cualquier ficha impresa, aunque no haya once.
    - El club de cada jugador es el que escribe la fuente al lado del nombre, en ese partido, con el
      nombre que tiene el club en el archivo («Belgrano» → Belgrano Athletic, ✔ Nico 2026-11-29). Lo
      que escribe la fuente queda en el `title`.
    - Los jugadores rivales no tienen ficha (dudas §8): van con el nombre que da la fuente. Los de
      Argentina enlazan a su ficha (✔ Nico, 2026-12-28).
    - Al lado de cada uno, sus goles y tarjetas de ESTE partido (por persona, o por el nombre que da
      la fuente). Un gol que la fuente escribe distinto que la formación («T.Bluff» y «E.Bluff») no
      se pega a nadie: no se adivina.
--}}
@php
    $argentina = $game->argentina;
    $rival = $game->rival;
    $roles = [
        'titular' => 'Formación inicial',
        'suplente_ingreso' => 'Ingresaron',
        'suplente_sin_ingreso' => 'En el banco, no ingresaron',
    ];
    $claveDe = fn ($x) => $x->person_id ? 'p'.$x->person_id : 'r'.(int) $x->team_id.'|'.$x->raw_name;
    $hechosDe = $game->events->groupBy($claveDe);
@endphp

<div class="sa-duelo">
    @foreach ([$argentina, $rival] as $equipo)
        @php
            $grupos = $game->lineupBySide($equipo->id);
            $dts = $game->coachesBySide($equipo->id);
        @endphp
        <div class="sa-duelo__col">
            <h3 class="sa-duelo__equipo"><x-escudo :team="$equipo" /> {{ $equipo->name }}</h3>

            @foreach ($roles as $rol => $rotulo)
                @if ($rol === 'suplente_ingreso')
                    {{-- El DT va siempre, aunque no haya once cargado: es un dato del partido. --}}
                    <p class="sa-dt">
                        <span class="sa-dt__label">DT</span>
                        @if ($dts->isEmpty())
                            <x-dato :value="null" />
                        @else
                            <span>{{ $dts->map->fullName()->join(', ', ' y ') }}</span>
                        @endif
                    </p>
                @endif

                @if (($grupos[$rol] ?? collect())->isNotEmpty())
                    <p class="sa-rotulo">{{ $rotulo }}</p>
                    <ul class="sa-players {{ $rol === 'titular' ? 'is-titular' : '' }}">
                        @foreach ($grupos[$rol] as $renglon)
                            <li>
                                <span class="sa-shirt"><x-dato :value="$renglon->shirt_number" empty="–" /></span>
                                <span class="sa-player__name">
                                    @if ($renglon->person && $renglon->team_id === $game->argentina_team_id)
                                        <a href="{{ route('jugadores.show', $renglon->person->slug) }}">{{ $renglon->displayName() }}</a>
                                    @else
                                        {{ $renglon->displayName() }}
                                    @endif
                                    @if ($renglon->captain)
                                        <abbr class="sa-cap" title="Capitán">C</abbr>
                                    @endif
                                    @foreach ($hechosDe[$claveDe($renglon)] ?? [] as $hecho)
                                        <span class="sa-player__hecho" title="{{ $hecho->label() }}{{ $hecho->minuteLabel() ? ' '.$hecho->minuteLabel() : '' }}">
                                            <x-icono-evento :tipo="$hecho->type" />
                                            <span class="sa-oculto">{{ $hecho->label() }}</span>
                                        </span>
                                    @endforeach
                                    {{-- El club que da la fuente en ese partido, con su nombre en el archivo. --}}
                                    @if ($renglon->source_club)
                                        @php $club = $renglon->sourceClub?->name ?? $renglon->source_club; @endphp
                                        <span class="sa-player__note" @if ($club !== $renglon->source_club) title="La fuente escribe «{{ $renglon->source_club }}»" @endif>· {{ $club }}</span>
                                    @endif
                                </span>
                                @if ($renglon->minute_in !== null)
                                    <span class="sa-player__mov is-entra"><x-icono nombre="arrow-up" /><span class="sa-oculto">Entró</span> {{ App\Models\LineupEntry::minuteLabel($renglon->minute_in, $renglon->minute_in_extra) }}</span>
                                @endif
                                @if ($renglon->minute_out !== null)
                                    <span class="sa-player__mov is-sale"><x-icono nombre="arrow-down" /><span class="sa-oculto">Salió</span> {{ App\Models\LineupEntry::minuteLabel($renglon->minute_out, $renglon->minute_out_extra) }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            @endforeach

            @if ($grupos->isEmpty())
                <div class="sa-duelo__vacio">
                    <x-vacio title="Formación sin cargar">
                        Ninguna de las fuentes consultadas publica la formación de
                        {{ $equipo->name }} en este partido.
                    </x-vacio>
                </div>
            @endif
        </div>
    @endforeach
</div>
