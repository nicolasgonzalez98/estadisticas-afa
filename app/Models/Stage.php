<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Una fase de una edición. */
class Stage extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'knockout' => 'boolean',
        ];
    }

    public function edition(): BelongsTo
    {
        return $this->belongsTo(CompetitionEdition::class, 'competition_edition_id');
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }
}
