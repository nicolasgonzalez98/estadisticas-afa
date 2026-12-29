<?php

namespace App\Support;

use App\Models\Competition;
use App\Models\Game;
use App\Models\LineupEntry;
use App\Models\Person;
use App\Models\PersonAlias;
use App\Models\Team;
use App\Models\TeamAlias;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * EL BUSCADOR (1.8 del plan, 2026-12-29; ✔ Nico: «Campo en la barra»). Busca jugadores, rivales,
 * copas, clubes, árbitros y estadios, sólo los que tienen página (nunca enlaza a un 404).
 *
 * Cada palabra tiene que estar en el nombre o en un alias («jorge brown» encuentra a Jorge Gibson
 * Brown). La comparación sin acentos ni mayúsculas la hace la base: la colación
 * `utf8mb4_unicode_ci` encuentra «González» buscando «gonzalez», y así no hay que traer todas las
 * filas a PHP cuando el archivo crezca.
 *
 * Primero lo que empieza con lo buscado («uru»: Uruguay antes que Buruca), también entre los grupos
 * (el grupo con un nombre así sube); después, lo que más partidos tiene. El detalle es el período (o
 * la ciudad, o las ediciones), no una cifra que mezcle oficiales con no oficiales.
 */
class Buscador
{
    public const MINIMO = 2;

    public const MAXIMO = 60;

    public const GRUPOS = [
        'jugadores' => 'Jugadores', 'rivales' => 'Rivales', 'copas' => 'Copas',
        'clubes' => 'Clubes', 'arbitros' => 'Árbitros', 'estadios' => 'Estadios',
    ];

    /** La búsqueda tal como se usa: recortada, o null si es demasiado corta. */
    public static function limpiar(?string $q): ?string
    {
        $q = Str::limit(trim(preg_replace('/\s+/u', ' ', (string) $q)), self::MAXIMO, '');

        return mb_strlen($q) >= self::MINIMO ? $q : null;
    }

    /**
     * @return Collection<int, object> los grupos con resultados, en el orden de GRUPOS: cada uno con
     *                                 `clave`, `titulo`, `total` e `items` (nombre, detalle, url, bandera)
     */
    public static function buscar(?string $q, ?int $porGrupo = null): Collection
    {
        $q = self::limpiar($q);
        if ($q === null) {
            return collect();
        }
        $palabras = explode(' ', $q);
        $personas = self::personas($palabras);
        $equipos = self::equipos($palabras);

        $orden = array_flip(array_keys(self::GRUPOS));

        return collect([
            'jugadores' => self::jugadores($personas),
            'rivales' => self::rivales($equipos),
            'copas' => self::copas($palabras),
            'clubes' => self::clubes($equipos),
            'arbitros' => self::arbitros($personas),
            'estadios' => self::estadios($palabras),
        ])
            ->map(function (Collection $items, string $clave) use ($palabras, $porGrupo) {
                $items = self::ordenar($items, $palabras);

                return (object) [
                    'clave' => $clave,
                    'titulo' => self::GRUPOS[$clave],
                    'total' => $items->count(),
                    'empieza' => (bool) $items->first()?->empieza,
                    'items' => $porGrupo ? $items->take($porGrupo)->values() : $items,
                ];
            })
            ->filter(fn ($g) => $g->total > 0)
            ->sort(fn ($a, $b) => [! $a->empieza, $orden[$a->clave]] <=> [! $b->empieza, $orden[$b->clave]])
            ->values();
    }

    /** Cada palabra, en alguna parte de la expresión (con `%` y `_` escapados). */
    private static function coincide(Builder $query, string $expresion, array $palabras): void
    {
        foreach ($palabras as $p) {
            $query->whereRaw($expresion.' LIKE ?', ['%'.addcslashes($p, '%_\\').'%']);
        }
    }

    /** @return Collection<int, int> las personas cuyo nombre o algún alias tiene todas las palabras */
    private static function personas(array $palabras): Collection
    {
        return Person::query()
            ->where(fn (Builder $q) => self::coincide($q, "CONCAT_WS(' ', first_name, last_name, display_name, nickname)", $palabras))
            ->pluck('id')
            ->merge(PersonAlias::query()->where(fn (Builder $q) => self::coincide($q, 'name', $palabras))->pluck('person_id'))
            ->unique()->values();
    }

    /** @return Collection<int, int> los equipos cuyo nombre o algún alias tiene todas las palabras */
    private static function equipos(array $palabras): Collection
    {
        return Team::query()->where(fn (Builder $q) => self::coincide($q, 'name', $palabras))->pluck('id')
            ->merge(TeamAlias::query()->where(fn (Builder $q) => self::coincide($q, 'name', $palabras))->pluck('team_id'))
            ->unique()->values();
    }

    private static function jugadores(Collection $personas): Collection
    {
        if ($personas->isEmpty()) {
            return collect();
        }
        // Los que tienen renglón en una formación de Argentina (los mismos que /jugadores).
        $cifras = LineupEntry::query()
            ->join('games', 'games.id', '=', 'lineup_entries.game_id')
            ->whereColumn('games.argentina_team_id', 'lineup_entries.team_id')
            ->whereIn('lineup_entries.person_id', $personas)
            ->groupBy('lineup_entries.person_id')
            ->selectRaw('lineup_entries.person_id AS id, COUNT(DISTINCT games.id) AS partidos, MIN(YEAR(games.played_on)) AS desde, MAX(YEAR(games.played_on)) AS hasta')
            ->get()->keyBy('id');

        return (Person::query()->whereIn('id', $cifras->keys())->get()->map(fn (Person $p) => (object) [
            'nombre' => $p->fullName(),
            'orden' => $p->last_name.' '.$p->first_name,
            'partidos' => (int) $cifras[$p->id]->partidos,
            'detalle' => self::periodo($cifras[$p->id]->desde, $cifras[$p->id]->hasta),
            'url' => route('jugadores.show', $p->slug),
            'bandera' => null,
        ]));
    }

    private static function arbitros(Collection $personas): Collection
    {
        if ($personas->isEmpty()) {
            return collect();
        }
        $cifras = Game::query()->whereIn('referee_person_id', $personas)
            ->groupBy('referee_person_id')
            ->selectRaw('referee_person_id AS id, COUNT(*) AS partidos, MIN(YEAR(played_on)) AS desde, MAX(YEAR(played_on)) AS hasta')
            ->get()->keyBy('id');

        return (Person::query()->whereIn('id', $cifras->keys())->get()->map(fn (Person $p) => (object) [
            'nombre' => $p->fullName(),
            'orden' => $p->last_name.' '.$p->first_name,
            'partidos' => (int) $cifras[$p->id]->partidos,
            'detalle' => self::periodo($cifras[$p->id]->desde, $cifras[$p->id]->hasta),
            'url' => route('arbitros.show', $p->slug),
            'bandera' => null,
        ]));
    }

    private static function rivales(Collection $equipos): Collection
    {
        if ($equipos->isEmpty()) {
            return collect();
        }
        $cifras = Game::query()->whereIn('rival_team_id', $equipos)
            ->groupBy('rival_team_id')
            ->selectRaw('rival_team_id AS id, COUNT(*) AS partidos, MIN(YEAR(played_on)) AS desde, MAX(YEAR(played_on)) AS hasta')
            ->get()->keyBy('id');

        return (Team::query()->whereIn('id', $cifras->keys())->get()->map(fn (Team $t) => (object) [
            'nombre' => $t->name,
            'orden' => $t->name,
            'partidos' => (int) $cifras[$t->id]->partidos,
            'detalle' => self::periodo($cifras[$t->id]->desde, $cifras[$t->id]->hasta),
            'url' => route('rivales.show', $t->slug),
            'bandera' => $t->bandera() ? $t->country : null, // el código: `<x-bandera>` busca el archivo
        ]));
    }

    private static function clubes(Collection $equipos): Collection
    {
        if ($equipos->isEmpty()) {
            return collect();
        }
        // El club que da la fuente en las formaciones de Argentina (los mismos que /clubes).
        $cifras = LineupEntry::query()
            ->join('games', 'games.id', '=', 'lineup_entries.game_id')
            ->whereColumn('games.argentina_team_id', 'lineup_entries.team_id')
            ->whereNotNull('lineup_entries.person_id')
            ->whereIn('lineup_entries.source_club_team_id', $equipos)
            ->groupBy('lineup_entries.source_club_team_id')
            ->selectRaw('lineup_entries.source_club_team_id AS id, COUNT(*) AS partidos, MIN(YEAR(games.played_on)) AS desde, MAX(YEAR(games.played_on)) AS hasta')
            ->get()->keyBy('id');

        return (Team::query()->where('kind', Team::CLUB)->whereIn('id', $cifras->keys())->get()->map(fn (Team $t) => (object) [
            'nombre' => $t->name,
            'orden' => $t->name,
            'partidos' => (int) $cifras[$t->id]->partidos,
            'detalle' => self::periodo($cifras[$t->id]->desde, $cifras[$t->id]->hasta),
            'url' => route('clubes.show', $t->slug),
            'bandera' => null,
        ]));
    }

    private static function copas(array $palabras): Collection
    {
        $copas = Competition::query()->where(fn (Builder $q) => self::coincide($q, 'name', $palabras))
            ->has('editions')->withCount('editions')->get();

        return ($copas->map(fn (Competition $c) => (object) [
            'nombre' => $c->name,
            'orden' => $c->name,
            'partidos' => $c->editions_count,
            'detalle' => $c->editions_count.' '.($c->editions_count === 1 ? 'edición' : 'ediciones'),
            'url' => route('copas.competencia', $c->slug),
            'bandera' => null,
        ]));
    }

    private static function estadios(array $palabras): Collection
    {
        $canchas = Venue::query()->where(fn (Builder $q) => self::coincide($q, "CONCAT_WS(' ', name, city)", $palabras))->pluck('id');
        if ($canchas->isEmpty()) {
            return collect();
        }
        $cifras = Game::query()->whereIn('venue_id', $canchas)->groupBy('venue_id')
            ->selectRaw('venue_id AS id, COUNT(*) AS partidos')->get()->keyBy('id');

        return (Venue::query()->whereIn('id', $cifras->keys())->get()->map(fn (Venue $v) => (object) [
            'nombre' => $v->name,
            'orden' => $v->name,
            'partidos' => (int) $cifras[$v->id]->partidos,
            'detalle' => $v->city,
            'url' => route('estadios.show', $v->slug),
            'bandera' => null,
        ]));
    }

    /**
     * Primero lo que tiene una palabra que empieza con cada palabra buscada; después, lo que más
     * partidos (o ediciones) tiene; los empatados, por apellido o nombre.
     */
    private static function ordenar(Collection $items, array $palabras): Collection
    {
        $normal = fn (string $s) => Str::lower(Str::ascii($s));
        $buscadas = array_map($normal, $palabras);

        return $items->each(function ($i) use ($normal, $buscadas) {
            $suyas = preg_split('/[\s\-\'.]+/u', $normal($i->nombre));
            $i->empieza = collect($buscadas)->every(fn ($b) => collect($suyas)->contains(fn ($w) => str_starts_with($w, $b)));
        })->sort(fn ($a, $b) => [! $a->empieza, $b->partidos, Str::ascii($a->orden)] <=> [! $b->empieza, $a->partidos, Str::ascii($b->orden)])->values();
    }

    private static function periodo($desde, $hasta): ?string
    {
        if (! $desde) {
            return null;
        }

        return (int) $desde === (int) $hasta ? (string) $desde : $desde.'–'.$hasta;
    }
}
