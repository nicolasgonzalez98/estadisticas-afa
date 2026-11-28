<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Una competencia (Copa América, Mundial, amistosos…). */
class Competition extends Model
{
    protected $guarded = [];

    public function editions(): HasMany
    {
        return $this->hasMany(CompetitionEdition::class);
    }
}
