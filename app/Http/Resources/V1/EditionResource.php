<?php

namespace App\Http\Resources\V1;

use App\Models\CompetitionEdition;
use App\Models\SquadEntry;
use App\Models\Standing;
use App\Models\Team;
use Illuminate\Http\Request;

/**
 * Una edición. `squad` es sólo el plantel argentino: la base también guarda el del campeón.
 *
 * @mixin CompetitionEdition
 */
class EditionResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'label' => $this->label,
            'year_start' => $this->year_start,
            'year_end' => $this->year_end,
            'competition' => [
                'slug' => $this->competition->slug,
                'name' => $this->competition->name,
                'type' => $this->competition->type,
            ],
            'champion' => $this->champion ? $this->equipo($this->champion) : null,
            'standings' => $this->standings
                ->sortBy(fn (Standing $s) => [$s->group_label ?? '', $s->position ?? 999, $s->id])
                ->map(fn (Standing $s) => [
                    'team' => $this->equipo($s->team),
                    'group' => $s->group_label,
                    'position' => $s->position,
                    'played' => $s->played,
                    'won' => $s->won,
                    'drawn' => $s->drawn,
                    'lost' => $s->lost,
                    'goals_for' => $s->goals_for,
                    'goals_against' => $s->goals_against,
                    'points' => $s->points,
                    'notes' => $s->notes,
                ])->values()->all(),
            'squad' => $this->squadEntries
                ->filter(fn (SquadEntry $s) => $s->team->isArgentina())
                ->sortBy('id')
                ->map(fn (SquadEntry $s) => [
                    // Un convocado que no jugó puede no tener ficha: va por nombre.
                    'person' => $s->person?->slug,
                    'name' => $s->person?->fullName() ?? $s->raw_name,
                    'club' => $s->sourceClub?->slug,
                    'club_name' => $s->source_club,
                ])->values()->all(),
            'sources' => $this->sources(
                $this->factSources->pluck('source')->concat($this->squadEntries->pluck('source')),
            ),
        ];
    }

    private function equipo(Team $equipo): array
    {
        return ['slug' => $equipo->slug, 'name' => $equipo->name, 'country' => $equipo->country];
    }
}
