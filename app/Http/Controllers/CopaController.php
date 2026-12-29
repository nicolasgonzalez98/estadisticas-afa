<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\GameEvent;
use App\Support\Balance;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * /copas, /copa/{competencia} y /copa/{competencia}/{año}.
 *
 * La edición (chunk 1.4; ✔ Nico, 2026-12-28: la opción C del artifact, sin la tabla de árbitros;
 * tanda 2c del estilo, 2026-12-29): cabecera con las cifras de Argentina, una banda con el campeón y
 * los datos de la edición, la tabla de la fuente, los partidos de Argentina, los planteles (Argentina
 * y el campeón) y los goleadores de Argentina.
 *
 * - Las cifras y los goleadores cuentan sólo los oficiales; los no oficiales van aparte.
 * - «Invicta» no se dice salvo que Argentina haya salido campeón (✔ Nico).
 * - La tabla es la de la fuente, no una cuenta del sitio. Los partidos entre terceros no están
 *   cargados (sólo aparecen en la tabla): se dice.
 * - El plantel se elige con enlaces (`?plantel=`): anda sin JavaScript.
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

    /**
     * /copa/{competencia}: cómo le fue a Argentina en cada edición (tanda 2c: cabecera con las cifras y
     * las ediciones en un `<x-desglose>`). Cuentan sólo los oficiales.
     */
    public function competencia(string $competencia): View
    {
        $c = Competition::where('slug', $competencia)->with(['editions.champion', 'editions.games'])->firstOrFail();
        $ediciones = $c->editions->sortByDesc('year_start')->values();
        $oficiales = $ediciones->flatMap(fn (CompetitionEdition $e) => $e->games->where('official', true));

        return view('copas.competencia', [
            'competencia' => $c,
            'ediciones' => $ediciones->map(fn (CompetitionEdition $e) => Balance::de($e->games->where('official', true)) + [
                'nombre' => $e->year_start ? (string) $e->year_start : $e->label,
                'url' => $e->year_start ? route('copas.edicion', [$c->slug, $e->year_start]) : null,
                'campeon' => $e->champion?->name ?? '',
            ])->all(),
            'balance' => Balance::de($oficiales),
            'noOficiales' => $ediciones->sum(fn (CompetitionEdition $e) => $e->games->where('official', false)->count()),
            'periodo' => $this->periodo($ediciones),
        ]);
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

        $partidos = $edicion->games()->with(['argentina', 'rival', 'home', 'edition'])
            ->orderBy('played_on')->orderBy('id')->get();
        $oficiales = $partidos->where('official', true)->values();
        $argentinaId = $partidos->first()?->argentina_team_id;

        $planteles = $edicion->squadEntries->groupBy('team_id')
            ->sortByDesc(fn ($grupo, $team) => $team === $argentinaId) // Argentina primero
            ->map(fn ($grupo) => (object) ['equipo' => $grupo->first()->team, 'jugadores' => $grupo->sortBy('raw_name')->values()]);
        $elegido = $planteles->first(fn ($p) => $p->equipo->slug === $request->query('plantel')) ?? $planteles->first();

        // Los goles de Argentina en los oficiales: los de sus jugadores hacen la lista; los en contra
        // del rival suman al total pero no tienen goleador argentino.
        $goles = GameEvent::whereIn('game_id', $oficiales->pluck('id'))->where('team_id', $argentinaId)
            ->whereIn('type', GameEvent::GOLES)->with('person')->get();
        $deJugadores = $goles->where('type', '!=', 'gol_en_contra');
        $goleadores = $deJugadores
            ->groupBy(fn ($e) => $e->person_id ? 'p'.$e->person_id : 'r'.$e->raw_name)
            ->map(fn ($g) => ['nombre' => $g->first()->displayName(), 'slug' => $g->first()->person?->slug, 'goles' => $g->count()])
            ->sortBy([['goles', 'desc'], ['nombre', 'asc']])->values()->all();

        // La edición anterior y la siguiente de la misma competencia.
        $hermanas = CompetitionEdition::where('competition_id', $edicion->competition_id)
            ->whereNotNull('year_start')->orderBy('year_start')->get(['id', 'year_start', 'label']);
        $lugar = $hermanas->search(fn ($e) => $e->id === $edicion->id);

        $citas = $edicion->factSources()->with('source')->get()->filter(fn ($c) => $c->source)->groupBy('source_id');

        return view('copas.edicion', [
            'edicion' => $edicion,
            'oficiales' => $oficiales,
            'noOficiales' => $partidos->where('official', false)->values(),
            'balance' => Balance::de($oficiales),
            'argentinaId' => $argentinaId,
            'puesto' => $edicion->standings->firstWhere('team_id', $argentinaId)?->position,
            'campeonArgentina' => $argentinaId !== null && $edicion->champion_team_id === $argentinaId,
            'planteles' => $planteles,
            'elegido' => $elegido,
            'goleadores' => $goleadores,
            'cobertura' => [
                'goles' => (int) $oficiales->sum('argentina_goals'),
                'conAutor' => $deJugadores->count(),
                'enContra' => $goles->count() - $deJugadores->count(),
            ],
            'anterior' => $lugar !== false && $lugar > 0 ? $hermanas[$lugar - 1] : null,
            'siguiente' => $lugar !== false ? $hermanas->get($lugar + 1) : null,
            'fuentes' => $citas,
        ]);
    }
}
