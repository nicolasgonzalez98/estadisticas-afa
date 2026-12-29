<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\GameEvent;
use App\Models\LineupEntry;
use App\Models\Venue;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * LA PORTADA (✔ Nico, 2026-12-29: «Secciones con su cifra»): un directorio de las secciones, cada una
 * con lo que hay adentro, **contado igual que en su página** (159 jugadores acá son los 159 de
 * /jugadores). Reemplaza la tapa de diario y los top 5 del artifact, que no le gustaron. Una sección
 * sin página no aparece (el menú ya la muestra apagada); con la base vacía, el estado vacío.
 */
class PortadaController extends Controller
{
    public function __invoke(): View
    {
        $partidos = Game::get(['id', 'played_on', 'official', 'argentina_team_id', 'rival_team_id', 'referee_person_id', 'venue_id']);

        if ($partidos->isEmpty()) {
            return view('home', ['secciones' => [], 'periodo' => null]);
        }

        $plural = fn (int $n, string $uno, string $varios) => $n.' '.($n === 1 ? $uno : $varios);
        [$oficiales, $noOficiales] = $partidos->partition(fn (Game $g) => $g->official);

        $anios = $partidos->pluck('played_on')->filter()->map->year;
        $periodo = $anios->isEmpty() ? null
            : ($anios->min() === $anios->max() ? 'en '.$anios->min() : 'de '.$anios->min().' a '.$anios->max());

        // Rivales y árbitros: los de los oficiales, y aparte los que sólo estuvieron en no oficiales (como sus páginas).
        $soloEnNoOficiales = function (string $columna) use ($oficiales, $noOficiales): array {
            $deOficiales = $oficiales->pluck($columna)->filter()->unique();

            return [$deOficiales->count(), $noOficiales->pluck($columna)->filter()->unique()->diff($deOficiales)->count()];
        };
        [$rivales, $rivalesNoOficiales] = $soloEnNoOficiales('rival_team_id');
        [$arbitros, $arbitrosNoOficiales] = $soloEnNoOficiales('referee_person_id');

        // Jugadores: los que figuran en una formación de Argentina, oficial o no (como /jugadores).
        $jugadores = LineupEntry::query()->whereNotNull('person_id')
            ->whereExists(fn ($q) => $q->from('games')->whereColumn('games.id', 'lineup_entries.game_id')
                ->whereColumn('games.argentina_team_id', 'lineup_entries.team_id'))
            ->distinct()->count('person_id');

        // Goleadores: los autores de goles de Argentina en oficiales, sin los en contra; los que no tienen
        // ficha cuentan por su nombre (como /goleadores).
        $goleadores = GameEvent::query()->whereIn('type', array_diff(GameEvent::GOLES, ['gol_en_contra']))
            ->whereExists(fn ($q) => $q->from('games')->whereColumn('games.id', 'game_events.game_id')
                ->whereColumn('games.argentina_team_id', 'game_events.team_id')->where('games.official', true))
            ->get(['person_id', 'raw_name'])
            ->map(fn (GameEvent $e) => $e->person_id ? 'p'.$e->person_id : 'r'.$e->raw_name)->unique()->count();

        // Clubes: los de origen de los jugadores de Argentina; aparte, los que sólo dieron en no oficiales (como /clubes).
        $deClubes = LineupEntry::query()->whereNotNull('source_club_team_id')->whereNotNull('person_id')
            ->join('games', 'games.id', '=', 'lineup_entries.game_id')
            ->whereColumn('games.argentina_team_id', 'lineup_entries.team_id')
            ->get(['lineup_entries.source_club_team_id', 'games.official']);
        $clubesOficiales = $deClubes->filter(fn ($r) => (bool) $r->official)->pluck('source_club_team_id')->unique();
        $clubes = $clubesOficiales->count();
        $clubesNoOficiales = $deClubes->pluck('source_club_team_id')->unique()->diff($clubesOficiales)->count();

        $canchas = Venue::whereIn('id', $partidos->pluck('venue_id')->filter()->unique())->get(['id', 'country']);
        $paises = $canchas->pluck('country')->filter()->unique()->count();

        $secciones = [
            ['ruta' => 'partidos.index', 'nombre' => 'Partidos', 'cifra' => $partidos->count(), 'principal' => true,
                'rotulo' => $partidos->count() === 1 ? 'partido' : 'partidos',
                'detalle' => $plural($oficiales->count(), 'oficial', 'oficiales')
                    .($noOficiales->isNotEmpty() ? ' y '.$plural($noOficiales->count(), 'no oficial', 'no oficiales') : '')],
            ['ruta' => 'copas.index', 'nombre' => 'Copas', 'cifra' => $n = Competition::has('editions')->count(),
                'rotulo' => $n === 1 ? 'competencia' : 'competencias',
                'detalle' => $plural(CompetitionEdition::count(), 'edición', 'ediciones')],
            ['ruta' => 'jugadores.index', 'nombre' => 'Jugadores', 'cifra' => $jugadores,
                'rotulo' => $jugadores === 1 ? 'jugador' : 'jugadores', 'detalle' => 'que jugaron para Argentina'],
            ['ruta' => 'clubes.index', 'nombre' => 'Clubes', 'cifra' => $clubes,
                'rotulo' => ($clubes === 1 ? 'club' : 'clubes').' en partidos oficiales',
                'detalle' => $clubesNoOficiales ? 'y '.$clubesNoOficiales.' sólo en no oficiales' : null],
            ['ruta' => 'rivales.index', 'nombre' => 'Rivales', 'cifra' => $rivales,
                'rotulo' => ($rivales === 1 ? 'rival' : 'rivales').' en partidos oficiales',
                'detalle' => $rivalesNoOficiales ? 'y '.$rivalesNoOficiales.' sólo en no oficiales' : null],
            ['ruta' => 'goleadores.index', 'nombre' => 'Goleadores', 'cifra' => $goleadores,
                'rotulo' => ($goleadores === 1 ? 'goleador' : 'goleadores').' en partidos oficiales', 'detalle' => null],
            ['ruta' => 'arbitros.index', 'nombre' => 'Árbitros', 'cifra' => $arbitros,
                'rotulo' => ($arbitros === 1 ? 'árbitro' : 'árbitros').' en partidos oficiales',
                'detalle' => $arbitrosNoOficiales ? 'y '.$arbitrosNoOficiales.' sólo en no oficiales' : null],
            ['ruta' => 'estadios.index', 'nombre' => 'Estadios', 'cifra' => $canchas->count(),
                'rotulo' => $canchas->count() === 1 ? 'cancha' : 'canchas',
                'detalle' => $paises ? 'en '.$plural($paises, 'país', 'países') : null],
        ];

        $secciones = collect($secciones)->filter(fn (array $s) => Route::has($s['ruta']))
            ->map(fn (array $s) => $s + ['href' => route($s['ruta'])])->values();
        // Partidos ocupa dos columnas sólo si así se completan las filas de 4 (con 7 secciones, sí; con 8,
        // entran justas sin estirarla): una tarjeta sola en la última fila queda como un hueco.
        $principal = ($secciones->count() + 1) % 4 === 0;
        $secciones = $secciones->map(fn (array $s) => ['principal' => $principal && ($s['principal'] ?? false)] + $s);

        return view('home', ['secciones' => $secciones->all(), 'periodo' => $periodo]);
    }
}
