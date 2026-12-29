<?php

namespace App\Http\Controllers;

use App\Enums\Category;
use App\Models\Game;
use App\Support\Balance;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * LOS PARTIDOS (chunk 1.3, docs/mapa-del-sitio.md).
 *
 * - `/partidos`: el ÍNDICE, un renglón por año con cuántos partidos hay (como Archivo Quemero: con
 *   miles de partidos, una sola lista no se puede leer).
 * - `/partidos/{año}`: los partidos de ese año, oficiales y no oficiales por separado.
 * - `/partido/{slug}`: la ficha.
 *
 * La categoría es un filtro (`?categoria=sub-20`), no una sección: sin parámetro es la Mayor, y el
 * selector sólo muestra las categorías que tienen partidos (si hay una sola, no se muestra).
 *
 * Por ahora las cuentas se hacen en vivo: con la base casi vacía alcanza. Cuando haya miles de
 * partidos se pasan a los agregados precalculados (etapa 2.2), como pide Hostinger.
 */
class PartidoController extends Controller
{
    /** El primer partido de una selección argentina que registran las fuentes es de 1901. */
    public const PRIMER_ANIO = 1901;

    public function index(Request $request): View
    {
        $categoria = $this->categoria($request);

        $partidos = Game::query()->ofCategory($categoria)
            ->whereNotNull('played_on')
            ->get(['id', 'played_on', 'official', 'argentina_goals', 'rival_goals', 'unscored_outcome']);

        $anios = $partidos
            ->groupBy(fn (Game $g) => (int) $g->played_on->format('Y'))
            ->sortKeysDesc() // del más nuevo al más viejo (✔ Nico, 2026-11-29)
            ->map(fn (Collection $delAnio, int $anio) => $this->resumen($anio, $delAnio))
            ->values();

        return view('partidos.index', [
            'categoria' => $categoria,
            'categorias' => $this->categoriasConPartidos(),
            'anios' => $anios,
            'total' => $partidos->count(),
        ]);
    }

    public function anio(Request $request, int $anio): View
    {
        abort_if($anio < self::PRIMER_ANIO || $anio > (int) now()->format('Y'), 404);

        $categoria = $this->categoria($request);

        $partidos = Game::query()->ofCategory($categoria)
            ->whereYear('played_on', $anio)
            ->with(['argentina', 'rival', 'home', 'edition'])
            ->orderBy('played_on')->orderBy('id')
            ->get();

        // Las flechas saltean los años vacíos: enlazar a un año sin partidos es un callejón.
        $conPartidos = fn (Builder $q) => $q->ofCategory($categoria)->whereNotNull('played_on');
        $anterior = Game::query()->tap($conPartidos)->whereYear('played_on', '<', $anio)->max('played_on');
        $siguiente = Game::query()->tap($conPartidos)->whereYear('played_on', '>', $anio)->min('played_on');

        return view('partidos.anio', [
            'anio' => $anio,
            'categoria' => $categoria,
            'categorias' => $this->categoriasConPartidos($anio),
            'oficiales' => $partidos->where('official', true)->values(),
            'noOficiales' => $partidos->where('official', false)->values(),
            'balance' => Balance::de($partidos->where('official', true)),
            'anterior' => $anterior ? (int) substr($anterior, 0, 4) : null,
            'siguiente' => $siguiente ? (int) substr($siguiente, 0, 4) : null,
        ]);
    }

    public function show(string $slug): View
    {
        $partido = Game::query()->where('slug', $slug)
            ->with([
                'edition.competition', 'stage', 'argentina', 'rival', 'home', 'venue',
                'referee.nationalities', 'argentinaCoach', 'rivalCoach', 'coCoaches.person',
                'lineupEntries.person', 'lineupEntries.sourceClub', 'events.person', 'shootoutKicks',
                'factSources.source', 'lineupEntries.factSources.source', 'events.factSources.source',
            ])
            ->firstOrFail();

        return view('partidos.show', ['partido' => $partido]);
    }

    /** La categoría del `?categoria=`; una que no existe es un 404, no la Mayor en silencio. */
    private function categoria(Request $request): Category
    {
        $categoria = Category::fromSlug($request->query('categoria'));
        abort_if($categoria === null, 404);

        return $categoria;
    }

    /**
     * Las categorías con partidos (de un año, si se pide), en el orden del enum.
     *
     * @return array<int, Category>
     */
    private function categoriasConPartidos(?int $anio = null): array
    {
        $valores = Game::query()
            ->join('teams', 'teams.id', '=', 'games.argentina_team_id')
            ->when($anio, fn (Builder $q) => $q->whereYear('games.played_on', $anio))
            ->distinct()->pluck('teams.category')
            ->all();

        return array_values(array_filter(Category::cases(), fn (Category $c) => in_array($c->value, $valores, true)));
    }

    /**
     * Un renglón del índice. ⚠️ El balance cuenta SÓLO los oficiales: un 0-8 contra Southampton
     * (un club) no es un resultado de la Selección en el mismo sentido que uno contra Uruguay.
     */
    private function resumen(int $anio, Collection $partidos): array
    {
        $oficiales = $partidos->where('official', true);
        $resultados = $oficiales->map->outcome()->filter();

        return [
            'anio' => $anio,
            'total' => $partidos->count(),
            'oficiales' => $oficiales->count(),
            'noOficiales' => $partidos->count() - $oficiales->count(),
            'g' => $resultados->filter(fn ($r) => $r === 'g')->count(),
            'e' => $resultados->filter(fn ($r) => $r === 'e')->count(),
            'p' => $resultados->filter(fn ($r) => $r === 'p')->count(),
        ];
    }
}
