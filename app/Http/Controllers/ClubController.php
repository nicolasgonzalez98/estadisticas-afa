<?php

namespace App\Http\Controllers;

use App\Models\GameEvent;
use App\Models\LineupEntry;
use App\Models\Team;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * /clubes y /club/{slug} (2026-12-29, ✔ Nico: «seguí con clubes»): los clubes de origen, los que la
 * fuente escribe al lado de cada jugador de Argentina en la formación de ese partido
 * (`lineup_entries.source_club_team_id`; docs/mapa-del-sitio.md). Un jugador que pasó por dos clubes
 * cuenta en los dos, cada partido en el que la fuente lo daba ahí.
 *
 * Como /rivales y /arbitros: las cifras cuentan los oficiales, y lo de los no oficiales va aparte.
 * - jugadores: los distintos que jugaron un oficial siendo del club;
 * - presencias: los renglones de formación (un jugador en un partido);
 * - goles: los de esos jugadores en esos partidos (sin los en contra).
 */
class ClubController extends Controller
{
    public function index(): View
    {
        $goles = $this->goles();
        $filas = $this->renglones()->groupBy('source_club_team_id')
            ->map(fn (Collection $rs) => $this->resumen($rs, $goles) + ['club' => $rs->first()->sourceClub]);

        $nombre = fn ($f) => Str::ascii($f['club']->name);

        return view('clubes.index', [
            'clubes' => $filas->filter(fn ($f) => $f['jugadores'] > 0)
                ->sort(fn ($a, $b) => [$b['jugadores'], $b['presencias'], $nombre($a)] <=> [$a['jugadores'], $a['presencias'], $nombre($b)])
                ->values(),
            'soloNoOficiales' => $filas->filter(fn ($f) => $f['jugadores'] === 0)
                ->sort(fn ($a, $b) => [$b['jugadoresNoOficiales'], $nombre($a)] <=> [$a['jugadoresNoOficiales'], $nombre($b)])
                ->values(),
        ]);
    }

    public function show(string $slug): View
    {
        $club = Team::where('slug', $slug)->where('kind', 'club')->with('aliases')->firstOrFail();
        $renglones = $this->renglones($club->id);
        abort_if($renglones->isEmpty(), 404);

        $goles = $this->goles();
        [$oficiales, $noOficiales] = $renglones->partition(fn (LineupEntry $e) => $e->game->official);
        $apellido = fn ($f) => Str::ascii($f['persona']->last_name.' '.$f['persona']->first_name);

        $porJugador = fn (Collection $rs) => $rs->groupBy('person_id')->map(fn (Collection $deUno) => [
            'persona' => $deUno->first()->person,
            'pj' => $deUno->count(),
            'goles' => $deUno->sum(fn (LineupEntry $e) => $goles[$e->person_id.'|'.$e->game_id] ?? 0),
            'periodo' => ArbitroController::periodo($deUno->pluck('game')),
        ]);

        $jugadores = $porJugador($oficiales)
            ->sort(fn ($a, $b) => [$b['pj'], $b['goles'], $apellido($a)] <=> [$a['pj'], $a['goles'], $apellido($b)])->values();
        // Los que con este club jugaron sólo no oficiales (si también jugaron oficiales, ya están arriba).
        $soloNoOficiales = $porJugador($noOficiales->whereNotIn('person_id', $oficiales->pluck('person_id')->all()))
            ->sort(fn ($a, $b) => [$b['pj'], $apellido($a)] <=> [$a['pj'], $apellido($b)])->values();

        $partidos = $renglones->pluck('game')->unique('id')->sortBy('played_on')->values();

        return view('clubes.show', [
            'club' => $club,
            'resumen' => $this->resumen($renglones, $goles),
            'jugadores' => $jugadores,
            'soloNoOficiales' => $soloNoOficiales,
            'primero' => $partidos->first(),
            'ultimo' => $partidos->count() > 1 ? $partidos->last() : null,
        ]);
    }

    /** Los renglones de formación de Argentina con club enlazado (de un club, si se pide). */
    private function renglones(?int $club = null): Collection
    {
        return LineupEntry::query()->whereNotNull('source_club_team_id')->whereNotNull('person_id')
            ->when($club, fn ($q) => $q->where('source_club_team_id', $club))
            ->whereExists(fn ($q) => $q->from('games')->whereColumn('games.id', 'lineup_entries.game_id')
                ->whereColumn('games.argentina_team_id', 'lineup_entries.team_id'))
            ->with(['game.rival', 'person', 'sourceClub'])
            ->get();
    }

    /** Los goles de jugadores de Argentina, por «persona|partido» (sin los en contra). */
    private function goles(): Collection
    {
        return GameEvent::query()->whereNotNull('person_id')->whereIn('type', array_diff(GameEvent::GOLES, ['gol_en_contra']))
            ->whereExists(fn ($q) => $q->from('games')->whereColumn('games.id', 'game_events.game_id')
                ->whereColumn('games.argentina_team_id', 'game_events.team_id'))
            ->get(['person_id', 'game_id'])
            ->countBy(fn (GameEvent $e) => $e->person_id.'|'.$e->game_id);
    }

    private function resumen(Collection $renglones, Collection $goles): array
    {
        [$oficiales, $noOficiales] = $renglones->partition(fn (LineupEntry $e) => $e->game->official);

        return [
            'jugadores' => $oficiales->pluck('person_id')->unique()->count(),
            'presencias' => $oficiales->count(),
            'goles' => $oficiales->sum(fn (LineupEntry $e) => $goles[$e->person_id.'|'.$e->game_id] ?? 0),
            'periodo' => ArbitroController::periodo($oficiales->pluck('game')),
            'jugadoresNoOficiales' => $noOficiales->pluck('person_id')->unique()->count(),
            'periodoNoOficiales' => ArbitroController::periodo($noOficiales->pluck('game')),
        ];
    }
}
