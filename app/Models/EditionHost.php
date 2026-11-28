<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Un país organizador de una edición, según una fuente. */
class EditionHost extends Model
{
    protected $guarded = [];

    public function edition(): BelongsTo
    {
        return $this->belongsTo(CompetitionEdition::class, 'competition_edition_id');
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }
}
