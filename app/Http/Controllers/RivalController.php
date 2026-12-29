<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Team;
use App\Support\Balance;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * /rival/{slug}: LA FICHA DE UN RIVAL (chunk 1.6; ✔ Nico, 2026-12-28: la del artifact). Cabecera con
 * el historial, «mano a mano» al costado y, a la derecha, el resumen por competencia y todos los
 * partidos. Cuentan sólo los oficiales; los no oficiales van aparte.
 *
 * El filtro «dónde» (`?donde=argentina|afuera`) es un enlace: anda sin JavaScript. Se apoya en el
 * local que tiene cada partido (por la ciudad, ✔ Nico); un partido sin local no entra en ninguno.
 */
class RivalController extends Controller
{
    public const DONDE = ['argentina' => 'En Argentina', 'afuera' => 'Afuera'];

    /**
     * /rivales: cada rival con su balance en los oficiales; los que sólo jugaron no oficiales van
     * aparte (clubes y combinados, sobre todo).
     */
    public function index(): View
    {
        $filas = Game::with('rival')->get()->groupBy('rival_team_id')->map(fn (Collection $gs) => (object) [
            'equipo' => $gs->first()->rival,
            'balance' => Balance::de($gs->where('official', true)),
            'noOficiales' => $gs->where('official', false)->count(),
            'periodo' => $this->periodo($gs),
        ]);

        return view('rivales.index', [
            'conOficiales' => $filas->filter(fn ($f) => $f->balance['pj'] > 0)->sortByDesc(fn ($f) => $f->balance['pj'])->values(),
            'soloNoOficiales' => $filas->filter(fn ($f) => $f->balance['pj'] === 0)->sortBy('periodo')->values(),
        ]);
    }

    private function periodo(Collection $partidos): ?string
    {
        $anios = $partidos->map(fn (Game $g) => $g->played_on?->format('Y'))->filter();
        if ($anios->isEmpty()) {
            return null;
        }

        return $anios->min() === $anios->max() ? $anios->min() : $anios->min().'–'.$anios->max();
    }

    public function show(Request $request, string $slug): View
    {
        $rival = Team::where('slug', $slug)->firstOrFail();
        $todos = Game::where('rival_team_id', $rival->id)->with(['edition.competition', 'venue'])
            ->orderBy('played_on')->orderBy('id')->get();
        abort_if($todos->isEmpty(), 404);

        $oficiales = $todos->where('official', true)->values();
        $donde = array_key_exists($request->query('donde'), self::DONDE) ? $request->query('donde') : null;
        $filtrados = $donde ? $oficiales->filter(fn (Game $g) => $this->donde($g) === $donde)->values() : $oficiales;

        $diferencia = fn (Game $g) => $g->argentina_goals - $g->rival_goals;
        $conMarcador = $oficiales->filter->hasScore();

        return view('rivales.show', [
            'rival' => $rival,
            'oficiales' => $oficiales,
            'filtrados' => $filtrados,
            'noOficiales' => $todos->where('official', false)->values(),
            'donde' => $donde,
            'balance' => $this->balance($oficiales),
            'balanceFiltrado' => $this->balance($filtrados),
            'enArgentina' => $this->balance($oficiales->filter(fn (Game $g) => $this->donde($g) === 'argentina')),
            'afuera' => $this->balance($oficiales->filter(fn (Game $g) => $this->donde($g) === 'afuera')),
            'mayorVictoria' => $conMarcador->filter(fn (Game $g) => $diferencia($g) > 0)->sortByDesc($diferencia)->first(),
            'peorDerrota' => $conMarcador->filter(fn (Game $g) => $diferencia($g) < 0)->sortBy($diferencia)->first(),
            'porCompetencia' => $filtrados->groupBy(fn (Game $g) => $g->edition?->competition?->name ?? 'Sin competencia')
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
