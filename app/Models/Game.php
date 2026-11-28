<?php

namespace App\Models;

use App\Enums\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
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

    /** Los partidos de las selecciones argentinas de una categoría. */
    public function scopeOfCategory(Builder $query, Category $category): void
    {
        $query->whereHas('argentina', fn (Builder $q) => $q->where('category', $category->value));
    }

    /**
     * La fecha, sin inventar lo que la fuente no da: la precisión se conserva ACORTANDO el formato.
     * De un partido del que se sabe el año sale «1902», nunca «01/01/1902» (como Archivo Quemero).
     */
    public function dateLabel(): string
    {
        if ($this->played_on === null) {
            return 'Fecha sin dato';
        }

        return match ($this->date_precision) {
            'ano' => $this->played_on->format('Y'),
            'mes' => $this->played_on->format('m/Y'),
            default => $this->played_on->format('d/m/Y'),
        };
    }

    public function hasScore(): bool
    {
        return $this->argentina_goals !== null && $this->rival_goals !== null;
    }

    /**
     * Cómo le fue a Argentina: 'g', 'e', 'p', o NULL si no se sabe. Sin marcador, vale lo que la
     * fuente diga que pasó (`unscored_outcome`). No saber no es empatar.
     */
    public function outcome(): ?string
    {
        if ($this->hasScore()) {
            return match ($this->argentina_goals <=> $this->rival_goals) {
                1 => 'g',
                0 => 'e',
                -1 => 'p',
            };
        }

        return match ($this->unscored_outcome) {
            'victoria' => 'g',
            'empate' => 'e',
            'derrota' => 'p',
            default => null,
        };
    }

    /** «G-P» en el lugar del marcador cuando se sabe quién ganó y no por cuánto. */
    public function lettersWithoutScore(): ?array
    {
        return match ($this->hasScore() ? null : $this->unscored_outcome) {
            'victoria' => ['G', 'P'],
            'empate' => ['E', 'E'],
            'derrota' => ['P', 'G'],
            default => null,
        };
    }

    public function hasPenalties(): bool
    {
        return $this->argentina_penalties !== null && $this->rival_penalties !== null;
    }

    /**
     * Los goles de un lado, UNA línea por autor con todos sus goles (en un 0-8 la lista no es el
     * mismo nombre ocho veces). El gol en contra se guarda con el equipo al que le suma.
     *
     * @return Collection<int, array{nombre: string, persona: ?Person, goles: Collection<int, GameEvent>}>
     */
    public function goalsBySide(int $teamId): Collection
    {
        return $this->events
            ->filter(fn (GameEvent $e) => $e->isGoal() && (int) $e->team_id === $teamId)
            ->sortBy(fn (GameEvent $e) => [$e->minute === null ? 999 : $e->minute, $e->minute_extra ?? 0, $e->id])
            ->groupBy(fn (GameEvent $e) => $e->person_id ? 'p'.$e->person_id : 'r'.$e->raw_name)
            ->map(fn (Collection $goles) => [
                'nombre' => $goles->first()->displayName(),
                'persona' => $goles->first()->person,
                'goles' => $goles->values(),
            ])
            ->values();
    }

    /** La formación de un lado, agrupada por rol, en el orden en que la da la fuente. */
    public function lineupBySide(int $teamId): Collection
    {
        return $this->lineupEntries
            ->filter(fn (LineupEntry $l) => (int) $l->team_id === $teamId)
            ->sortBy(fn (LineupEntry $l) => [$l->source_order ?? 999, $l->id])
            ->groupBy('role');
    }

    /** El técnico (o los técnicos, cuando dirigían de a varios) de un lado. */
    public function coachesBySide(int $teamId): Collection
    {
        $principal = (int) $teamId === (int) $this->argentina_team_id ? $this->argentinaCoach : $this->rivalCoach;

        return collect([$principal])
            ->merge($this->coCoaches->filter(fn ($c) => (int) $c->team_id === $teamId)->pluck('person'))
            ->filter()
            ->values();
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
