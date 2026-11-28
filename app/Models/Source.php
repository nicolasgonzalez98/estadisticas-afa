<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Una fuente, con su licencia copiada textual y cómo hay que nombrar al autor. El sitio y la API
 * la muestran junto a cada dato que sale de ella.
 */
class Source extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'published_on' => 'date',
            'edition_date' => 'date',
            'consulted_on' => 'date',
            'license_checked_on' => 'date',
        ];
    }

    /**
     * El crédito al autor NO es decoración: la licencia de RSSSF lo pide «to the author» de cada
     * página (Pelayes, Ciullini, Tabeira). Si la fuente tiene autor, va al lado del vínculo.
     */
    public function credit(): ?string
    {
        return $this->attribution ?: $this->author;
    }

    /** Una fuente que sale de otra NO la corrobora. */
    public function derivesFrom(): BelongsTo
    {
        return $this->belongsTo(Source::class, 'derives_from_source_id');
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(SourceSnapshot::class);
    }

    public function factSources(): HasMany
    {
        return $this->hasMany(FactSource::class);
    }
}
