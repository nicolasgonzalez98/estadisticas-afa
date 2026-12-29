<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\LineupEntry;
use App\Models\Person;
use App\Support\Balance;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * /arbitros y /arbitro/{slug}: quién dirigió a Argentina (tanda 3 del estilo, 2026-12-29).
 *
 * - Cuentan sólo los oficiales; quien dirigió sólo no oficiales va aparte, como en /rivales.
 * - La nacionalidad, sólo si las fuentes coinciden (es lo que se cargó: ver «Cargas» en CLAUDE.md).
 * - En la ficha, lo que no sabemos no se dibuja (✔ Nico, 2026-12-29, para la edición de una copa).
 */
class ArbitroController extends Controller
{
    public function index(): View
    {
        $filas = Game::whereNotNull('referee_person_id')->with('referee.nationalities')->get()
            ->groupBy('referee_person_id')
            ->map(fn (Collection $partidos) => (object) [
                'persona' => $partidos->first()->referee,
                'balance' => Balance::de($partidos->where('official', true)),
                'noOficiales' => $partidos->where('official', false)->count(),
                'periodo' => self::periodo($partidos),
            ]);
        $apellido = fn ($f) => Str::ascii($f->persona->last_name.' '.$f->persona->first_name);

        return view('arbitros.index', [
            'arbitros' => $filas->filter(fn ($f) => $f->balance['pj'] > 0)
                ->sortBy([fn ($a, $b) => $b->balance['pj'] <=> $a->balance['pj'], fn ($a, $b) => $apellido($a) <=> $apellido($b)])->values(),
            'soloNoOficiales' => $filas->filter(fn ($f) => $f->balance['pj'] === 0)->sortBy($apellido)->values(),
        ]);
    }

    public function show(string $slug): View
    {
        $persona = Person::where('slug', $slug)->with(['nationalities', 'aliases'])->firstOrFail();
        $partidos = Game::where('referee_person_id', $persona->id)->with(['argentina', 'rival', 'home', 'edition'])
            ->orderBy('played_on')->orderBy('id')->get();
        abort_if($partidos->isEmpty(), 404);
        $oficiales = $partidos->where('official', true)->values();

        // Si también jugó para Argentina (Mariano Reyna), su ficha de jugador.
        $jugo = LineupEntry::where('person_id', $persona->id)->with('game')->get()
            ->contains(fn (LineupEntry $l) => $l->game && (int) $l->team_id === (int) $l->game->argentina_team_id);

        return view('arbitros.show', [
            'persona' => $persona,
            'oficiales' => $oficiales,
            'noOficiales' => $partidos->where('official', false)->values(),
            'balance' => Balance::de($oficiales),
            'jugo' => $jugo,
        ]);
    }

    /** «1908–1913», o el año solo. */
    public static function periodo(Collection $partidos): ?string
    {
        $anios = $partidos->map(fn (Game $g) => $g->played_on?->format('Y'))->filter();

        return $anios->isEmpty() ? null : ($anios->min() === $anios->max() ? $anios->min() : $anios->min().'–'.$anios->max());
    }
}
