<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Support\Balance;
use Illuminate\Support\Collection;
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
    /**
     * Los grupos de /copas en el orden en que se muestran, cada uno con los `competitions.type` que
     * junta. Un tipo que no esté acá cae en «Otras competencias»; un grupo vacío no se dibuja.
     */
    public const GRUPOS = [
        'Torneos' => ['copa_america', 'torneo'],
        'Copas bilaterales' => ['copa_bilateral'],
        'Amistosos' => ['amistoso'],
    ];

    /**
     * /copas: las competencias agrupadas por tipo, cada una con sus ediciones, sus partidos y el
     * período (como /competencias de Archivo Quemero, 2026-12-28: el balance vive en la ficha).
     */
    public function index(): View
    {
        $filas = Competition::with(['editions.games'])->get()
            ->filter(fn (Competition $c) => $c->editions->isNotEmpty())
            ->map(function (Competition $c) {
                $partidos = $c->editions->flatMap->games;

                return (object) [
                    'competencia' => $c,
                    'ediciones' => $c->editions->count(),
                    'partidos' => $partidos->count(),
                    'noOficiales' => $partidos->where('official', false)->count(),
                    'desde' => $c->editions->min('year_start'),
                    'periodo' => $this->periodo($c->editions),
                ];
            })
            ->sortBy([['desde', 'asc'], fn ($a, $b) => strcmp($a->competencia->name, $b->competencia->name)]);

        $grupoDe = fn ($f) => collect(self::GRUPOS)->search(fn ($tipos) => in_array($f->competencia->type, $tipos, true)) ?: 'Otras competencias';
        $grupos = $filas->groupBy($grupoDe);

        return view('copas.index', [
            'grupos' => collect([...array_keys(self::GRUPOS), 'Otras competencias'])
                ->filter(fn ($titulo) => $grupos->has($titulo))
                ->map(fn ($titulo) => (object) ['titulo' => $titulo, 'filas' => $grupos[$titulo]->values()])
                ->values(),
        ]);
    }

    /** /copa/{competencia}: sus ediciones, con organizador, campeón y cómo le fue a Argentina. */
    public function competencia(string $competencia): View
    {
        $c = Competition::where('slug', $competencia)->with(['editions.champion', 'editions.hosts', 'editions.games'])->firstOrFail();
        $ediciones = $c->editions->sortByDesc('year_start')->map(fn (CompetitionEdition $e) => (object) [
            'edicion' => $e,
            'balance' => Balance::de($e->games->where('official', true)),
            'noOficiales' => $e->games->where('official', false)->count(),
            'organizador' => $e->hosts->sortBy('sort_order')->map(fn ($h) => \App\Support\Paises::nombre($h->country) ?? $h->country)->implode(', '),
        ])->values();

        return view('copas.competencia', ['competencia' => $c, 'ediciones' => $ediciones]);
    }

    private function periodo(Collection $ediciones): ?string
    {
        $anios = $ediciones->pluck('year_start')->filter();
        if ($anios->isEmpty()) {
            return null;
        }

        return $anios->min() === $anios->max() ? (string) $anios->min() : $anios->min().'–'.$anios->max();
    }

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
