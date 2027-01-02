<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\EditionResource;
use App\Models\CompetitionEdition;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** GET /api/v1/editions: los torneos y los grupos de amistosos por año, del más viejo al más nuevo. */
class EditionController extends Controller
{
    public const POR_PAGINA = 50;

    public function index(): AnonymousResourceCollection
    {
        $ediciones = CompetitionEdition::query()
            ->with([
                'competition', 'champion', 'standings.team', 'factSources.source',
                'squadEntries.team', 'squadEntries.person', 'squadEntries.sourceClub', 'squadEntries.source',
            ])
            ->orderBy('year_start')->orderBy('id')
            ->paginate(self::POR_PAGINA);

        return EditionResource::collection($ediciones);
    }
}
