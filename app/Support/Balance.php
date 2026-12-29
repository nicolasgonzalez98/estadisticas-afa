<?php

namespace App\Support;

use App\Models\Game;
use Illuminate\Support\Collection;

/**
 * EL BALANCE DE ARGENTINA en un grupo de partidos: jugados, ganados, empatados, perdidos y goles.
 * «Ganó» sale de Game::outcome(): sin resultado conocido no cuenta como empate (no saber no es
 * empatar). Lo usan los listados y las fichas.
 */
class Balance
{
    /** @return array{pj: int, g: int, e: int, p: int, gf: int, gc: int} */
    public static function de(Collection $partidos): array
    {
        $res = $partidos->map(fn (Game $g) => $g->outcome());

        return [
            'pj' => $partidos->count(),
            'g' => $res->filter(fn ($r) => $r === 'g')->count(),
            'e' => $res->filter(fn ($r) => $r === 'e')->count(),
            'p' => $res->filter(fn ($r) => $r === 'p')->count(),
            'gf' => (int) $partidos->sum('argentina_goals'),
            'gc' => (int) $partidos->sum('rival_goals'),
        ];
    }

    /** «2-1-0» o null si no hay partidos. */
    public static function gep(array $b): ?string
    {
        return $b['pj'] ? $b['g'].'-'.$b['e'].'-'.$b['p'] : null;
    }
}
