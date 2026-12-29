<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameEvent;
use App\Models\LineupEntry;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * /goleadores: el ranking de goleadores de Argentina en los partidos oficiales (tanda 3 del estilo,
 * 2026-12-29), como /goleadores de Archivo Quemero: filtro de competencia, buscador y el ranking en
 * un recuadro (`<x-goleadores>`, el mismo de la edición de una copa), de a 50.
 *
 * - El puesto es el del ranking (empatados, el mismo puesto) y no cambia al buscar: buscar «Brown»
 *   muestra a Brown en el puesto que tiene.
 * - Los goles en contra del rival suman al total de Argentina pero no tienen goleador argentino; los
 *   goles sin autor tampoco. Abajo se dice sobre qué está contada la lista, si no llega al total.
 */
class GoleadorController extends Controller
{
    public const POR_PAGINA = 50;

    public function index(Request $request): View
    {
        $oficiales = Game::where('official', true)->with('edition.competition')->get();

        $competencias = $oficiales->filter(fn (Game $g) => $g->argentina_goals > 0)
            ->map(fn (Game $g) => $g->edition?->competition)->filter()
            ->unique('id')->sortBy(fn ($c) => Str::ascii($c->name))->values();
        $competencia = $competencias->firstWhere('slug', $request->query('competencia'))?->slug;
        $busqueda = Str::limit(trim((string) $request->query('busqueda')), 60, '') ?: null;
        if ($competencia) {
            $oficiales = $oficiales->filter(fn (Game $g) => $g->edition?->competition?->slug === $competencia)->values();
        }

        $argentinaDe = $oficiales->pluck('argentina_team_id', 'id');
        $goles = GameEvent::whereIn('game_id', $oficiales->pluck('id'))->whereIn('type', GameEvent::GOLES)
            ->with('person.aliases')->get()
            ->filter(fn (GameEvent $e) => (int) $e->team_id === (int) $argentinaDe[$e->game_id]);
        $deJugadores = $goles->where('type', '!=', 'gol_en_contra');

        $partidos = LineupEntry::whereIn('game_id', $oficiales->pluck('id'))->whereNotNull('person_id')->get()
            ->filter(fn (LineupEntry $l) => (int) $l->team_id === (int) $argentinaDe[$l->game_id])
            ->countBy('person_id');

        $filas = $deJugadores
            ->groupBy(fn (GameEvent $e) => $e->person_id ? 'p'.$e->person_id : 'r'.$e->raw_name)
            ->map(function (Collection $g) use ($partidos) {
                $persona = $g->first()->person;

                return [
                    'nombre' => $g->first()->displayName(),
                    'slug' => $persona?->slug,
                    'goles' => $g->count(),
                    'partidos' => $persona ? ($partidos[$persona->id] ?? null) : null,
                    'orden' => Str::ascii($persona ? $persona->last_name.' '.$persona->first_name : $g->first()->raw_name),
                    'nombres' => $persona
                        ? collect([$persona->fullName(), $persona->first_name.' '.$persona->last_name])->merge($persona->aliases->pluck('name'))
                        : collect([$g->first()->raw_name]),
                ];
            })
            ->sortBy([['goles', 'desc'], ['orden', 'asc']])->values();

        // El puesto del ranking: los empatados comparten puesto (1, 1, 3).
        $previo = null;
        $puesto = 0;
        $filas = $filas->map(function (array $f, int $i) use (&$previo, &$puesto) {
            if ($f['goles'] !== $previo) {
                $puesto = $i + 1;
                $previo = $f['goles'];
            }

            return $f + ['puesto' => $puesto];
        });

        if ($busqueda) {
            $normal = fn (?string $s) => Str::lower(Str::ascii((string) $s));
            $filas = $filas->filter(fn (array $f) => $f['nombres']->contains(fn ($n) => str_contains($normal($n), $normal($busqueda))))->values();
        }

        $pagina = LengthAwarePaginator::resolveCurrentPage();
        $goleadores = new LengthAwarePaginator($filas->forPage($pagina, self::POR_PAGINA)->values(), $filas->count(),
            self::POR_PAGINA, $pagina, ['path' => $request->url(), 'query' => $request->query()]);

        return view('goleadores.index', [
            'goleadores' => $goleadores,
            'competencias' => $competencias,
            'filtros' => ['competencia' => $competencia, 'busqueda' => $busqueda],
            // Sobre qué está contada la lista (sin la búsqueda, que recorta la lista y no el total).
            'cobertura' => $busqueda ? null : [
                'goles' => (int) $oficiales->sum('argentina_goals'),
                'conAutor' => $deJugadores->count(),
                'enContra' => $goles->count() - $deJugadores->count(),
            ],
        ]);
    }
}
