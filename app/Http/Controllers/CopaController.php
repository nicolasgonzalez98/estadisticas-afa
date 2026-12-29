<?php

namespace App\Http\Controllers;

use App\Models\CompetitionEdition;
use App\Models\GameEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * /copa/{competencia}/{año}: UNA EDICIÓN (chunk 1.4; ✔ Nico, 2026-12-28: la opción C del artifact,
 * sin la tabla de árbitros). Campeón, organizador y la tabla de la fuente al costado; a la derecha los
 * partidos de Argentina, los planteles (Argentina y el campeón) en pestañas y los goleadores de
 * Argentina.
 *
 * - «Invicta» no se dice salvo que Argentina haya salido campeón (✔ Nico).
 * - La tabla es la de la fuente, no una cuenta del sitio. Los partidos entre terceros no están
 *   cargados (sólo aparecen en la tabla): se dice.
 * - Las pestañas son enlaces (`?plantel=`): andan sin JavaScript.
 */
class CopaController extends Controller
{
    public function edicion(Request $request, string $competencia, int $anio): View
    {
        $edicion = CompetitionEdition::where('slug', "{$competencia}-{$anio}")
            ->with(['competition', 'champion', 'hosts', 'standings.team', 'squadEntries.person', 'squadEntries.sourceClub', 'squadEntries.team'])
            ->firstOrFail();

        $partidos = $edicion->games()->with(['argentina', 'rival', 'venue', 'referee', 'edition'])
            ->orderBy('played_on')->orderBy('id')->get();
        $argentinaId = $partidos->first()?->argentina_team_id;

        $planteles = $edicion->squadEntries->groupBy('team_id')
            ->sortByDesc(fn ($grupo, $team) => $team === $argentinaId) // Argentina primero
            ->map(fn ($grupo) => (object) ['equipo' => $grupo->first()->team, 'jugadores' => $grupo->sortBy('raw_name')->values()]);
        $elegido = $planteles->first(fn ($p) => $p->equipo->slug === $request->query('plantel')) ?? $planteles->first();

        $goleadores = GameEvent::whereIn('game_id', $partidos->pluck('id'))->where('team_id', $argentinaId)
            ->whereIn('type', ['gol', 'penal_convertido'])->with('person')->get()
            ->groupBy(fn ($e) => $e->person_id ? 'p'.$e->person_id : 'r'.$e->raw_name)
            ->map(fn ($goles) => (object) ['persona' => $goles->first()->person, 'nombre' => $goles->first()->person?->fullName() ?? $goles->first()->raw_name, 'goles' => $goles->count()])
            ->sortByDesc('goles')->values();

        $citas = $edicion->factSources()->with('source')->get()->filter(fn ($c) => $c->source)->groupBy('source_id');

        return view('copas.edicion', [
            'edicion' => $edicion,
            'partidos' => $partidos,
            'puesto' => $edicion->standings->firstWhere('team_id', $argentinaId)?->position,
            'campeonArgentina' => $argentinaId !== null && $edicion->champion_team_id === $argentinaId,
            'planteles' => $planteles,
            'elegido' => $elegido,
            'goleadores' => $goleadores,
            'fuentes' => $citas,
        ]);
    }
}
