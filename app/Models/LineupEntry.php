<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Un renglón de una formación: lo que dice la fuente (raw_name, source_club) y, si se sabe, quién es. */
class LineupEntry extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'captain' => 'boolean',
        ];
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

    public function sourceClub(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'source_club_team_id');
    }
}
