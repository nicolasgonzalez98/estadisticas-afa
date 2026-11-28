<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Otro nombre con que una fuente escribe a una persona (apodo, parcial, variante, error de fuente). */
class PersonAlias extends Model
{
    protected $guarded = [];

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }
}
