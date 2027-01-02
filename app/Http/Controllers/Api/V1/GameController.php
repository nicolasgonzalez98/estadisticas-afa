<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\GameResource;
use App\Models\Game;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** GET /api/v1/games: todos los partidos, oficiales y no oficiales, del más viejo al más nuevo. */
class GameController extends Controller
{
    public const POR_PAGINA = 50;

    public function index(): AnonymousResourceCollection
    {
        $partidos = Game::query()
            ->with([
                'edition', 'rival', 'venue', 'referee.nationalities',
                'lineupEntries.person', 'lineupEntries.sourceClub', 'events.person',
                // Las mismas citas que junta la ficha del partido: las suyas y las de sus renglones.
                'factSources.source', 'lineupEntries.factSources.source', 'events.factSources.source',
            ])
            ->orderByRaw('played_on is null') // sin fecha, al final (MariaDB los pondría primero)
            ->orderBy('played_on')->orderBy('id')
            ->paginate(self::POR_PAGINA);

        return GameResource::collection($partidos);
    }
}
