<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/** El identificador de un registro en otro sistema (el número de partido de RSSSF, el slug en Archivo Quemero). */
class ExternalRef extends Model
{
    protected $guarded = [];

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
