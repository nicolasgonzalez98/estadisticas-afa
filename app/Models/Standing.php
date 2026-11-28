<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Una fila de la tabla de posiciones de la fuente (se importa y se cita, no se calcula). */
class Standing extends Model
{
    protected $guarded = [];

    public function edition(): BelongsTo
    {
        return $this->belongsTo(CompetitionEdition::class, 'competition_edition_id');
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
