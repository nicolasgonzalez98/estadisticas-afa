<?php

namespace App\Http\Resources\V1;

use App\Models\Game;
use App\Models\GameEvent;
use App\Models\LineupEntry;
use Illuminate\Http\Request;

/**
 * Un partido. Lo que no se sabe va en null: no se omite el campo ni se deduce.
 *
 * @mixin Game
 */
class GameResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        $formacion = $this->lineupEntries->sortBy(fn (LineupEntry $l) => [$l->source_order ?? 999, $l->id]);

        return [
            'slug' => $this->slug,
            'date' => $this->played_on?->format('Y-m-d'),
            'date_precision' => $this->date_precision,
            'official' => $this->official,
            'status' => $this->status,
            'edition' => $this->edition->slug,
            'round' => $this->round_label,
            'rival' => [
                'slug' => $this->rival->slug,
                'name' => $this->rival->name,
                'country' => $this->rival->country,
                'kind' => $this->rival->kind,
            ],
            'home' => $this->side($this->home_team_id),
            'neutral' => $this->neutral_venue,
            'argentina_goals' => $this->argentina_goals,
            'rival_goals' => $this->rival_goals,
            'argentina_penalties' => $this->argentina_penalties,
            'rival_penalties' => $this->rival_penalties,
            'venue' => $this->lugar(),
            'referee' => $this->arbitro(),
            'lineups' => [
                'argentina' => $formacion->where('team_id', $this->argentina_team_id)
                    ->map(fn (LineupEntry $l) => [
                        'person' => $l->person?->slug,
                        'name' => $l->displayName(),
                        'club' => $l->sourceClub?->slug,
                        'club_name' => $l->source_club,
                    ] + $this->renglon($l))->values()->all(),
                'rival' => $formacion->where('team_id', $this->rival_team_id)
                    ->map(fn (LineupEntry $l) => ['name' => $l->displayName()] + $this->renglon($l))->values()->all(),
            ],
            'events' => $this->events
                ->sortBy(fn (GameEvent $e) => [$e->minute ?? 999, $e->minute_extra ?? 0, $e->id])
                ->map(fn (GameEvent $e) => [
                    // El gol en contra ya se guarda con el equipo al que le suma.
                    'team' => $this->side($e->team_id),
                    'person' => $e->person?->slug,
                    'name' => $e->displayName(),
                    'type' => $e->type,
                    'minute' => $e->minute,
                    'minute_extra' => $e->minute_extra,
                ])->values()->all(),
            'notes' => $this->notes,
            'sources' => $this->sources(
                $this->factSources
                    ->concat($this->lineupEntries->flatMap->factSources)
                    ->concat($this->events->flatMap->factSources)
                    ->pluck('source'),
            ),
        ];
    }

    private function side(?int $teamId): ?string
    {
        return match ($teamId) {
            null => null,
            $this->argentina_team_id => 'argentina',
            $this->rival_team_id => 'rival',
            default => null,
        };
    }

    private function renglon(LineupEntry $l): array
    {
        return [
            'role' => $l->role,
            'order' => $l->source_order,
            'minute_in' => $l->minute_in,
            'minute_out' => $l->minute_out,
        ];
    }

    /** Las fuentes viejas dan la ciudad y no la cancha: entonces `name` va null y `city` con el dato. */
    private function lugar(): ?array
    {
        $lugar = [
            'name' => $this->venue?->name,
            'city' => $this->city ?? $this->venue?->city,
            'country' => $this->country ?? $this->venue?->country,
        ];

        return array_filter($lugar) === [] ? null : $lugar;
    }

    private function arbitro(): ?array
    {
        if ($this->referee === null) {
            return null;
        }
        $paises = $this->referee->nationalities;

        return [
            'name' => $this->referee->fullName(),
            // Con más de una nacionalidad no se elige una.
            'country' => $paises->count() === 1 ? $paises->first()->country : null,
        ];
    }
}
