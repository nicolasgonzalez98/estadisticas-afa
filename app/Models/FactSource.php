<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/** Qué fuente dice qué dato (de un registro entero o de un campo), con qué confianza. */
class FactSource extends Model
{
    protected $guarded = [];

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
