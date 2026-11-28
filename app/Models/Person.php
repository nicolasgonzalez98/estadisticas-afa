<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Una persona: jugador, técnico o árbitro (la misma tabla, porque hay jugadores que después
 * dirigieron). Nunca se enlaza una persona por parecido de nombre.
 */
class Person extends Model
{
    protected $table = 'people';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'born_on' => 'date',
            'died_on' => 'date',
            'born_year' => 'integer',
        ];
    }

    /** Nombre y apellido; sólo el apellido si la fuente no da más. */
    public function fullName(): string
    {
        return $this->display_name ?: trim(($this->first_name ?? '').' '.$this->last_name);
    }

    public function aliases(): HasMany
    {
        return $this->hasMany(PersonAlias::class);
    }

    public function nationalities(): HasMany
    {
        return $this->hasMany(PersonNationality::class);
    }

    public function positions(): HasMany
    {
        return $this->hasMany(PersonPosition::class);
    }

    public function lineupEntries(): HasMany
    {
        return $this->hasMany(LineupEntry::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(GameEvent::class);
    }

    public function coachSpells(): HasMany
    {
        return $this->hasMany(CoachSpell::class);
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
