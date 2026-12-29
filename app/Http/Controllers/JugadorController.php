<?php

namespace App\Http\Controllers;

use App\Models\GameEvent;
use App\Models\LineupEntry;
use App\Models\Person;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * /jugador/{slug}: LA FICHA DE UN JUGADOR (chunk 1.5; diseño elegido por Nico el 2026-12-28, la
 * opción C del artifact): cabecera con las cifras, ficha técnica al costado y, a la derecha, el
 * resumen por competencia y por rival y todos sus partidos oficiales.
 *
 * Cuentan sólo los oficiales de la mayor; los no oficiales se dicen aparte. Lo que la base no tiene
 * (nacimiento, foto) se muestra como «Sin dato», nunca se rellena. Una persona que nunca jugó para
 * Argentina (un árbitro) no tiene ficha de jugador: 404.
 */
class JugadorController extends Controller
{
    public function show(string $slug): View
    {
        $persona = Person::where('slug', $slug)->with('aliases')->firstOrFail();

        $renglones = LineupEntry::where('person_id', $persona->id)
            ->with(['game.edition.competition', 'game.rival', 'sourceClub'])
            ->get()
            ->filter(fn (LineupEntry $e) => $e->game && $e->team_id === $e->game->argentina_team_id)
            ->sortBy(fn (LineupEntry $e) => $e->game->played_on)
            ->values();
        abort_if($renglones->isEmpty(), 404);

        $goles = GameEvent::where('person_id', $persona->id)->whereIn('type', GameEvent::GOLES)
            ->where('type', '!=', 'gol_en_contra')->get()->countBy('game_id');
        $oficiales = $renglones->filter(fn (LineupEntry $e) => $e->game->official)->values();

        $partidos = $oficiales->map(fn (LineupEntry $e) => (object) [
            'partido' => $e->game,
            'resultado' => $e->game->outcome(),
            'goles' => $goles[$e->game_id] ?? 0,
            'club' => $e->sourceClub?->name ?? $e->source_club,
            'competencia' => $e->game->edition?->competition?->name,
            'rival' => $e->game->rival?->name,
        ]);

        return view('jugadores.show', [
            'persona' => $persona,
            'partidos' => $partidos,
            'noOficiales' => $renglones->count() - $oficiales->count(),
            'clubes' => $partidos->pluck('club')->filter()->unique()->values(),
            'balance' => $this->balance($partidos),
            'porCompetencia' => $this->agrupar($partidos, 'competencia'),
            'porRival' => $this->agrupar($partidos, 'rival'),
        ]);
    }

    /** @return array{pj: int, g: int, e: int, p: int, goles: int} */
    private function balance(Collection $partidos): array
    {
        return [
            'pj' => $partidos->count(),
            'g' => $partidos->where('resultado', 'g')->count(),
            'e' => $partidos->where('resultado', 'e')->count(),
            'p' => $partidos->where('resultado', 'p')->count(),
            'goles' => $partidos->sum('goles'),
        ];
    }

    private function agrupar(Collection $partidos, string $campo): Collection
    {
        return $partidos->groupBy($campo)
            ->map(fn (Collection $grupo, string $nombre) => ['nombre' => $nombre] + $this->balance($grupo))
            ->sortByDesc('pj')->values();
    }
}
