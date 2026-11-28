<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Un convocado de una edición. Estar convocado no es jugar. */
class SquadEntry extends Model
{
    protected $guarded = [];

    public function edition(): BelongsTo
    {
        return $this->belongsTo(CompetitionEdition::class, 'competition_edition_id');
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

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }
}
