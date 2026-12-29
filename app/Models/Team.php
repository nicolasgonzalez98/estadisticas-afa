<?php

namespace App\Models;

use App\Enums\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Una selección (por categoría), un club o un combinado. Ver la migración de identidad.
 */
class Team extends Model
{
    public const SELECCION = 'seleccion';

    public const CLUB = 'club';

    public const COMBINADO = 'combinado';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'category' => Category::class,
            'founded_year' => 'integer',
        ];
    }

    /** ¿Es una de las selecciones argentinas (de cualquier categoría)? */
    public function isArgentina(): bool
    {
        return $this->kind === self::SELECCION && $this->country === 'AR';
    }

    /**
     * La bandera que se dibuja al lado del nombre, o null. Una selección o un combinado lleva la de su
     * país si la tenemos; un club no lleva nada (dudas §6). La usan `<x-escudo>` y `<x-cabecera-ficha>`.
     */
    public function bandera(): ?string
    {
        return in_array($this->kind, [self::SELECCION, self::COMBINADO], true)
            ? \App\Support\Banderas::de($this->country)
            : null;
    }

    public function aliases(): HasMany
    {
        return $this->hasMany(TeamAlias::class);
    }

    /** La selección mayor de ese país. */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'parent_team_id');
    }

    /** Las otras categorías de esa selección («todas las categorías de Brasil»). */
    public function categoryTeams(): HasMany
    {
        return $this->hasMany(Team::class, 'parent_team_id');
    }
}
