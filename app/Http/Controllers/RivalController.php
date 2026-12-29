<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Team;
use App\Support\Balance;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * /rival/{slug}: LA FICHA DE UN RIVAL (chunk 1.6; ✔ Nico, 2026-12-28: la del artifact). Cabecera con
 * el historial, «mano a mano» al costado y, a la derecha, el desglose por competencia y todos los
 * partidos por año. Cuentan sólo los oficiales; los no oficiales van aparte.
 *
 * Los filtros (`?donde=argentina|afuera`, `?competencia=`) son un formulario GET que filtra en vivo
 * (filtros-vivos.js) y recortan sólo la lista de partidos: las cifras y el desglose son del historial
 * entero. «Dónde» se apoya en el local de cada partido (por la ciudad, ✔ Nico); un partido sin local
 * no entra en ninguno.
 */
class RivalController extends Controller
{
    public const DONDE = ['argentina' => 'En Argentina', 'afuera' => 'Afuera'];

    /** Los órdenes de /rivales, que se eligen desde los encabezados de la tabla. */
    public const ORDENES = ['partidos', 'nombre', 'ganados', 'diferencia'];

    /**
     * /rivales: cada rival con su balance en los oficiales; los que sólo jugaron no oficiales van
     * aparte (clubes y combinados, sobre todo), con su balance en esos partidos.
     *
     * `?competencia=` recorta el historial a esa competencia (ofrece sólo las que tienen partidos
     * oficiales); `?orden=` sale de los encabezados. Con una competencia elegida no se muestran los
     * no oficiales: son todos amistosos y no responden al filtro.
     */
    public function index(Request $request): View
    {
        $partidos = Game::with(['rival', 'edition.competition'])->get();
        $oficiales = $partidos->where('official', true);

        $competencias = $oficiales->filter(fn (Game $g) => $g->edition?->competition)
            ->groupBy(fn (Game $g) => $g->edition->competition->slug)
            ->map(fn (Collection $gs) => (object) ['competencia' => $gs->first()->edition->competition, 'partidos' => $gs->count()])
            ->sortBy(fn ($c) => Str::ascii($c->competencia->name))->values();

        $competencia = $competencias->firstWhere('competencia.slug', $request->query('competencia'))?->competencia->slug;
        $orden = in_array($request->query('orden'), self::ORDENES, true) ? $request->query('orden') : 'partidos';

        $porRival = fn (Collection $gs) => $gs->groupBy('rival_team_id')
            ->map(fn (Collection $deUno) => (object) ['equipo' => $deUno->first()->rival, 'balance' => Balance::de($deUno)]);

        $conOficiales = $porRival($competencia
            ? $oficiales->filter(fn (Game $g) => $g->edition?->competition?->slug === $competencia)
            : $oficiales);
        $soloNoOficiales = $competencia ? collect() : $porRival(
            $partidos->where('official', false)->whereNotIn('rival_team_id', $oficiales->pluck('rival_team_id')->unique())
        );

        return view('rivales.index', [
            'conOficiales' => $this->ordenar($conOficiales, $orden),
            'soloNoOficiales' => $this->ordenar($soloNoOficiales, $orden),
            'competencias' => $competencias,
            'filtros' => ['competencia' => $competencia, 'orden' => $orden],
        ]);
    }

    /** Ordena las filas de /rivales; a igualdad, más partidos primero y después por nombre. */
    private function ordenar(Collection $filas, string $orden): Collection
    {
        $nombre = fn ($a, $b) => strcmp(Str::ascii($a->equipo->name), Str::ascii($b->equipo->name));
        $pj = fn ($a, $b) => $b->balance['pj'] <=> $a->balance['pj'];

        return $filas->sortBy(match ($orden) {
            'nombre' => [$nombre],
            'ganados' => [fn ($a, $b) => $b->balance['g'] <=> $a->balance['g'], $pj, $nombre],
            'diferencia' => [fn ($a, $b) => ($b->balance['g'] - $b->balance['p']) <=> ($a->balance['g'] - $a->balance['p']), $pj, $nombre],
            default => [$pj, $nombre],
        })->values();
    }

    public function show(Request $request, string $slug): View
    {
        $rival = Team::where('slug', $slug)->firstOrFail();
        $todos = Game::where('rival_team_id', $rival->id)->with(['edition.competition', 'venue', 'argentina', 'rival', 'home'])
            ->orderBy('played_on')->orderBy('id')->get();
        abort_if($todos->isEmpty(), 404);

        $oficiales = $todos->where('official', true)->values();

        // Las competencias del filtro: sólo las que tienen partidos oficiales con este rival.
        $competencias = $oficiales->map(fn (Game $g) => $g->edition?->competition)->filter()
            ->unique('id')->sortBy(fn ($c) => Str::ascii($c->name))->values();
        $donde = array_key_exists($request->query('donde'), self::DONDE) ? $request->query('donde') : null;
        $competencia = $competencias->firstWhere('slug', $request->query('competencia'))?->slug;
        $filtrados = $oficiales
            ->filter(fn (Game $g) => ! $donde || $this->donde($g) === $donde)
            ->filter(fn (Game $g) => ! $competencia || $g->edition?->competition?->slug === $competencia)
            ->values();

        $diferencia = fn (Game $g) => $g->argentina_goals - $g->rival_goals;
        $conMarcador = $oficiales->filter->hasScore();

        return view('rivales.show', [
            'rival' => $rival,
            'oficiales' => $oficiales,
            'filtrados' => $filtrados,
            'noOficiales' => $todos->where('official', false)->values(),
            'competencias' => $competencias,
            'filtros' => ['donde' => $donde, 'competencia' => $competencia],
            'balance' => $this->balance($oficiales),
            'enArgentina' => $this->balance($oficiales->filter(fn (Game $g) => $this->donde($g) === 'argentina')),
            'afuera' => $this->balance($oficiales->filter(fn (Game $g) => $this->donde($g) === 'afuera')),
            'mayorVictoria' => $conMarcador->filter(fn (Game $g) => $diferencia($g) > 0)->sortByDesc($diferencia)->first(),
            'peorDerrota' => $conMarcador->filter(fn (Game $g) => $diferencia($g) < 0)->sortBy($diferencia)->first(),
            'porCompetencia' => $oficiales->groupBy(fn (Game $g) => $g->edition?->competition?->name ?? 'Sin competencia')
                ->map(fn (Collection $grupo, string $nombre) => ['nombre' => $nombre, 'slug' => $grupo->first()->edition?->competition?->slug] + $this->balance($grupo))
                ->sortByDesc('pj')->values(),
        ]);
    }

    private function donde(Game $g): ?string
    {
        return match ($g->home_team_id) {
            null => null,
            $g->argentina_team_id => 'argentina',
            default => 'afuera',
        };
    }

    /** @return array{pj: int, g: int, e: int, p: int, gf: int, gc: int} */
    private function balance(Collection $partidos): array
    {
        $res = $partidos->map->outcome();

        return [
            'pj' => $partidos->count(),
            'g' => $res->filter(fn ($r) => $r === 'g')->count(),
            'e' => $res->filter(fn ($r) => $r === 'e')->count(),
            'p' => $res->filter(fn ($r) => $r === 'p')->count(),
            'gf' => (int) $partidos->sum('argentina_goals'),
            'gc' => (int) $partidos->sum('rival_goals'),
        ];
    }
}
