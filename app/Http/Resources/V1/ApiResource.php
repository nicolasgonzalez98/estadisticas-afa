<?php

namespace App\Http\Resources\V1;

use App\Models\Source;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

/** Lo que comparten los recursos de la v1. */
abstract class ApiResource extends JsonResource
{
    /** Los acentos y las barras se leen tal cual («José», no «Jos\u00e9»). */
    public function jsonOptions(): int
    {
        return JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
    }

    /**
     * Las fuentes, cada una una sola vez aunque respalde varios campos. `author` es sólo el autor que
     * firma: si no se conoce va null, y no el crédito del sitio («Colaboradores de Wikipedia»).
     *
     * @param  Collection<int, ?Source>  $fuentes
     * @return array<int, array{title: string, author: ?string, url: ?string}>
     */
    protected function sources(Collection $fuentes): array
    {
        return $fuentes->filter()->unique('id')->map(fn (Source $s) => [
            'title' => $s->title,
            'author' => $s->author,
            'url' => $s->url,
        ])->values()->all();
    }
}
