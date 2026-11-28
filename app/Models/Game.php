<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use InvalidArgumentException;

/**
 * Un partido de una selección argentina. Se llama Game y no Match porque `match` es palabra
 * reservada de PHP 8 (y de SQL). En la UI es «partido».
 *
 * ⭐ Guarda Argentina y rival, no local y visitante (✔ Nico, 2026-11-28, dudas §13). Lo que la base
 * no puede controlar sola lo controla `booted()`: que no se guarde un partido que diga algo
 * imposible.
 */
class Game extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'played_on' => 'date',
            'neutral_venue' => 'boolean',
            'attendance_estimated' => 'boolean',
            'official' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Game $game): void {
            // Los ids pueden llegar como texto (de un mapa) o como entero (de la base): se comparan como enteros.
            $argentina = (int) $game->argentina_team_id;
            $rival = (int) $game->rival_team_id;

            if ($argentina === $rival) {
                throw new InvalidArgumentException("Partido {$game->slug}: Argentina y el rival son el mismo equipo.");
            }

            // El local, si una fuente lo dice, es uno de los dos. Nunca un tercero.
            if ($game->home_team_id !== null
                && ! in_array((int) $game->home_team_id, [$argentina, $rival], true)) {
                throw new InvalidArgumentException("Partido {$game->slug}: el local tiene que ser Argentina o el rival.");
            }

            // «Ganó Argentina, sin marcador» sólo vale si el marcador no se sabe.
            if ($game->unscored_outcome !== null
                && ($game->argentina_goals !== null || $game->rival_goals !== null)) {
                throw new InvalidArgumentException("Partido {$game->slug}: tiene marcador y resultado sin marcador a la vez.");
            }

            if (trim((string) $game->official_basis) === '') {
                throw new InvalidArgumentException("Partido {$game->slug}: falta decir por qué es (o no es) oficial.");
            }
        });
    }

    public function edition(): BelongsTo
    {
        return $this->belongsTo(CompetitionEdition::class, 'competition_edition_id');
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    public function argentina(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'argentina_team_id');
    }

    public function rival(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'rival_team_id');
    }

    /** Nulo salvo que una fuente diga quién fue local. */
    public function home(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function referee(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'referee_person_id');
    }

    public function argentinaCoach(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'argentina_coach_person_id');
    }

    public function rivalCoach(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'rival_coach_person_id');
    }

    public function lineupEntries(): HasMany
    {
        return $this->hasMany(LineupEntry::class)->orderBy('source_order');
    }

    public function events(): HasMany
    {
        return $this->hasMany(GameEvent::class);
    }

    public function shootoutKicks(): HasMany
    {
        return $this->hasMany(ShootoutKick::class)->orderBy('order');
    }

    public function coCoaches(): HasMany
    {
        return $this->hasMany(GameCoCoach::class);
    }

    public function factSources(): MorphMany
    {
        return $this->morphMany(FactSource::class, 'subject');
    }

    public function externalRefs(): MorphMany
    {
        return $this->morphMany(ExternalRef::class, 'subject');
    }
}
