<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/** Un renglón de una formación: lo que dice la fuente (raw_name, source_club) y, si se sabe, quién es. */
class LineupEntry extends Model
{
    protected $guarded = [];

    /** El nombre de la ficha si se sabe quién es; si no, lo que dice la fuente. */
    public function displayName(): string
    {
        return $this->person?->fullName() ?? $this->raw_name;
    }

    /** «70'» o «90+2'», o NULL si no entró / no salió. */
    public static function minuteLabel(?int $minute, ?int $extra): ?string
    {
        if ($minute === null) {
            return null;
        }

        return $extra ? "{$minute}+{$extra}'" : "{$minute}'";
    }

    public function factSources(): MorphMany
    {
        return $this->morphMany(FactSource::class, 'subject');
    }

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
