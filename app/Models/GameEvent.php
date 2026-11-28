<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/** Un gol o una tarjeta. */
class GameEvent extends Model
{
    protected $guarded = [];

    public const GOLES = ['gol', 'gol_en_contra', 'penal_convertido'];

    public function isGoal(): bool
    {
        return in_array($this->type, self::GOLES, true);
    }

    /** El nombre de la ficha si se sabe quién es; si no, lo que dice la fuente. */
    public function displayName(): string
    {
        return $this->person?->fullName() ?? $this->raw_name;
    }

    /** «90+8'» y no «98'»: son cosas distintas. NULL si la fuente no da el minuto. */
    public function minuteLabel(): ?string
    {
        if ($this->minute === null) {
            return null;
        }

        return $this->minute_extra ? "{$this->minute}+{$this->minute_extra}'" : "{$this->minute}'";
    }

    public function label(): string
    {
        return match ($this->type) {
            'gol' => 'Gol',
            'gol_en_contra' => 'Gol en contra',
            'penal_convertido' => 'Gol de penal',
            'penal_errado' => 'Penal errado',
            'amarilla' => 'Amarilla',
            'segunda_amarilla' => 'Segunda amarilla',
            'roja' => 'Roja',
            default => $this->type,
        };
    }

    public function factSources(): MorphMany
    {
        return $this->morphMany(FactSource::class, 'subject');
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function relatedPerson(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'related_person_id');
    }
}
