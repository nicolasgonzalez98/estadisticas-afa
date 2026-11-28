<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Una cancha. */
class Venue extends Model
{
    protected $guarded = [];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'owner_team_id');
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }
}
