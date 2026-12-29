<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/** Una edición de una competencia («Copa América 1916», «Amistosos 1902»). */
class CompetitionEdition extends Model
{
    protected $guarded = [];

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    public function champion(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'champion_team_id');
    }

    /** El país organizador: sale de la fuente, no se deduce de los estadios. */
    public function hosts(): HasMany
    {
        return $this->hasMany(EditionHost::class)->orderBy('sort_order');
    }

    public function stages(): HasMany
    {
        return $this->hasMany(Stage::class)->orderBy('sort_order');
    }

    public function standings(): HasMany
    {
        return $this->hasMany(Standing::class);
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }

    public function squadEntries(): HasMany
    {
        return $this->hasMany(SquadEntry::class);
    }

    /** Las fuentes de la edición (campeón, organizador, tabla, planteles). */
    public function factSources(): MorphMany
    {
        return $this->morphMany(FactSource::class, 'subject');
    }
}
