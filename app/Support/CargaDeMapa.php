<?php

namespace App\Support;

use App\Enums\Category;
use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\ExternalRef;
use App\Models\Game;
use App\Models\Person;
use App\Models\Source;
use App\Models\SourceSnapshot;
use App\Models\Team;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * ⭐ LA CARGA DE UN MAPA DE PARTIDOS (`database/data/partidos-*.php`) EN LA BASE.
 *
 * Es el paso 5 y 6 del camino de cada carga (docs/plan-de-trabajo.md): primero `problemas()` y
 * `plan()` (la carga en seco, que no escribe nada), y con el OK de Nico `escribir()`, en una sola
 * transacción, dejando en `$registro` los ids de lo que creó para poder deshacerlo.
 *
 * Reglas (las de Archivo Quemero):
 * - **Se niega** si la copia guardada de una fuente no es la que se leyó (sha256 distinto) o no está.
 * - **Nunca enlaza una persona por parecido de nombre**: si ya existe alguien con el mismo nombre, es
 *   un posible homónimo y la carga se frena hasta decidirlo en el mapa.
 * - Volver a correrla no duplica: un partido que ya está (por su slug) se saltea entero.
 * - Lo que el mapa no trae queda en NULL. El país de un club no se deduce de la ciudad del partido.
 * - El rival puede traer `pais` (selecciones y combinados: la bandera) y `como_la_fuente` (el nombre
 *   en inglés de RSSSF cuando el mapa lo traduce): queda como alias del equipo.
 */
class CargaDeMapa
{
    /** Las competencias que sabe cargar, por cómo las escribe RSSSF. */
    private const COMPETENCIAS = [
        'Friendly' => ['slug' => 'amistosos', 'name' => 'Amistosos', 'type' => 'amistoso'],
        // Nombres en castellano como los escribe Albicelestes (que no se cita); el de RSSSF es la clave.
        'Lipton Cup' => ['slug' => 'copa-lipton', 'name' => 'Copa Lipton', 'type' => 'copa_bilateral'],
        'Newton Cup' => ['slug' => 'copa-newton', 'name' => 'Copa Newton', 'type' => 'copa_bilateral'],
        'South America Cup' => ['slug' => 'copa-centenario-revolucion-de-mayo', 'name' => 'Copa Centenario Revolución de Mayo', 'type' => 'torneo'],
        // Nombres de la guía de El Gráfico donde corrige al de Albicelestes (✔ Nico, 2026-12-08 y
        // 2026-12-09: «toda "Copa Honor Argentino" es Gran Premio de Honor Argentino sin importar el año»;
        // lo mismo con el uruguayo). La clave «Gran Premio de Honor Argentino» queda por el mapa de 1905-1910.
        'Argentine Honour Cup' => ['slug' => 'gran-premio-de-honor-argentino', 'name' => 'Gran Premio de Honor Argentino', 'type' => 'copa_bilateral'],
        'Gran Premio de Honor Argentino' => ['slug' => 'gran-premio-de-honor-argentino', 'name' => 'Gran Premio de Honor Argentino', 'type' => 'copa_bilateral'],
        'Uruguayan Honour Cup' => ['slug' => 'gran-premio-de-honor-uruguayo', 'name' => 'Gran Premio de Honor Uruguayo', 'type' => 'copa_bilateral'],
        'Pres. R. S. Peña Cup' => ['slug' => 'copa-presidente-roque-saenz-pena', 'name' => 'Copa Presidente Roque Sáenz Peña', 'type' => 'copa_bilateral'],
        'Press Circle Cup' => ['slug' => 'trofeo-circulo-de-la-prensa', 'name' => 'Trofeo Círculo de la Prensa', 'type' => 'copa_bilateral'],
        // RSSSF «Cherry Cup» (01/06/1919, Río): «Copa Roberto Cherry», como Albicelestes y la guía (✔ Nico, 2026-12-29).
        'Cherry Cup' => ['slug' => 'copa-roberto-cherry', 'name' => 'Copa Roberto Cherry', 'type' => 'copa_bilateral'],
        // 1911-1916 (2026-12-09), con el nombre de Albicelestes: Nico no los cambió al cotejarlos con la guía.
        'Montevideo Cup' => ['slug' => 'copa-montevideo', 'name' => 'Copa Montevideo', 'type' => 'copa_bilateral'],
        'Roca Cup' => ['slug' => 'copa-julio-roca', 'name' => 'Copa Julio Roca', 'type' => 'copa_bilateral'],
        // RSSSF llama «Extra America Cup» a la de 1916 (y a otras que no son la Copa América): la clave
        // es el nombre castellano y el de RSSSF queda en el renglón literal.
        'Copa América' => ['slug' => 'copa-america', 'name' => 'Copa América', 'type' => 'copa_america'],
    ];

    /** Lo que creó `escribir()`, por tabla: lo que lee `deshacer()`. */
    public array $registro = [];

    /** Cuántos partidos ya estaban y se saltearon. */
    public int $salteados = 0;

    public function __construct(private array $mapa, private string $carpetaDeCopias) {}

    /**
     * Lo que impide cargar. Si devuelve algo, no se escribe nada.
     *
     * @return array<int, string>
     */
    public function problemas(): array
    {
        $problemas = [];

        foreach ($this->mapa['fuentes'] as $clave => $fuente) {
            if (self::esImpresa($fuente)) {
                continue; // la guía o un libro: no hay copia que comprobar, la coteja Nico
            }
            $ruta = $this->carpetaDeCopias.'/'.$fuente['snapshot'];
            if (! is_file($ruta)) {
                $problemas[] = "No está la copia de «{$clave}» ({$fuente['snapshot']}): sin ella no se puede comprobar qué se leyó.";
            } elseif (hash_file('sha256', $ruta) !== $fuente['sha256']) {
                $problemas[] = "La copia de «{$clave}» cambió desde que se leyó (sha256 distinto): hay que releerla antes de cargar.";
            }
        }

        foreach ($this->mapa['partidos'] as $p) {
            if (($p['crudo'] ?? null) === null && ! self::esImpresa($this->mapa['fuentes'][$p['fuente']] ?? [])) {
                $problemas[] = "{$p['clave']}: falta el renglón literal de la fuente (sólo puede faltar si la fuente es impresa).";
            }
            if (! isset(self::COMPETENCIAS[$p['competencia']])) {
                $problemas[] = "{$p['clave']}: no sé cargar la competencia «{$p['competencia']}» todavía.";
            }

            if ($this->yaEsta($p)) {
                continue;
            }

            foreach ($p['argentina'] ?? [] as $jugador) {
                [$nombre, $apellido] = $this->nombreYApellido($jugador[2]);
                if (trim("{$nombre} {$apellido}") !== $jugador[0]) {
                    $problemas[] = "{$p['clave']}: «{$jugador[2]}» no coincide con el nombre del mapa «{$jugador[0]}».";
                }
                $slug = Str::slug("{$nombre} {$apellido}");
                if (Person::where('slug', $slug)->exists()) {
                    $problemas[] = "{$p['clave']}: ya hay una persona «{$slug}» en la base. Puede ser la misma o un homónimo: hay que decidirlo en el mapa antes de cargar.";
                }
            }

            $rival = Team::where('slug', Str::slug($p['rival']['nombre']))->first();
            if ($rival && $rival->kind !== $p['rival']['tipo']) {
                $problemas[] = "{$p['clave']}: ya hay un equipo «{$rival->slug}» de tipo {$rival->kind}, y el mapa dice {$p['rival']['tipo']}.";
            }
            if ($rival && isset($p['rival']['pais']) && $rival->country !== null && $rival->country !== $p['rival']['pais']) {
                $problemas[] = "{$p['clave']}: el equipo «{$rival->slug}» ya está con el país {$rival->country}, y el mapa dice {$p['rival']['pais']}.";
            }

            if (isset($p['ref_externa'])) {
                $ocupada = ExternalRef::where('provider', $p['ref_externa']['proveedor'])
                    ->where('subject_type', 'game')->where('external_id', $p['ref_externa']['id'])->exists();
                if ($ocupada) {
                    $problemas[] = "{$p['clave']}: el n.º {$p['ref_externa']['id']} de {$p['ref_externa']['proveedor']} ya es de otro partido.";
                }
            }
        }

        return $problemas;
    }

    /**
     * Qué haría con cada partido, sin escribir nada.
     *
     * @return array{partidos: array<int, array>, nuevos: array<string, array<int, string>>}
     */
    public function plan(): array
    {
        $partidos = [];
        $nuevos = ['equipos' => [], 'personas' => [], 'canchas' => [], 'ediciones' => [], 'fuentes' => []];

        foreach ($this->mapa['fuentes'] as $fuente) {
            $existe = self::esImpresa($fuente)
                ? Source::where('title', $fuente['title'])->where('type', $fuente['tipo'])->exists()
                : Source::where('url', $fuente['url'])->exists();
            if (! $existe) {
                $nuevos['fuentes'][] = $fuente['title'];
            }
        }

        foreach ($this->mapa['partidos'] as $p) {
            $yaEsta = $this->yaEsta($p);
            $partidos[] = $p + ['ya_esta' => $yaEsta];

            if ($yaEsta) {
                continue;
            }

            $equipos = [['Argentina', 'seleccion'], [$p['rival']['nombre'], $p['rival']['tipo']]];
            foreach ($p['argentina'] ?? [] as $jugador) {
                $equipos[] = [$jugador[1], 'club'];
                [$nombre, $apellido] = $this->nombreYApellido($jugador[2]);
                $nuevos['personas'][] = trim("{$nombre} {$apellido}");
            }
            foreach ($equipos as [$nombre, $tipo]) {
                if (! Team::where('slug', Str::slug($nombre))->exists()) {
                    $nuevos['equipos'][] = "{$nombre} ({$tipo})";
                }
            }
            if ($p['cancha'] && ! Venue::where('slug', Str::slug($p['cancha']))->exists()) {
                $nuevos['canchas'][] = $p['cancha'];
            }
            $edicion = $this->edicionDe($p);
            if (! CompetitionEdition::where('slug', $edicion['slug'])->exists()) {
                $nuevos['ediciones'][] = $edicion['label'];
            }
        }

        return ['partidos' => $partidos, 'nuevos' => array_map(fn ($l) => array_values(array_unique($l)), $nuevos)];
    }

    /** Escribe el mapa en una transacción. Se niega si hay problemas. */
    public function escribir(): void
    {
        if ($problemas = $this->problemas()) {
            throw new RuntimeException("No se carga: \n- ".implode("\n- ", $problemas));
        }

        DB::transaction(function (): void {
            $fuentes = [];
            foreach ($this->mapa['fuentes'] as $clave => $fuente) {
                $fuentes[$clave] = $this->fuente($fuente);
            }

            foreach ($this->mapa['partidos'] as $p) {
                if ($this->yaEsta($p)) {
                    $this->salteados++;

                    continue;
                }
                $this->partido($p, $fuentes);
            }
        });
    }

    /**
     * Quién usa cada cosa que una carga puede crear. Se revisa a mano porque varias claves foráneas
     * son `nullOnDelete`: borrar una persona que juega en otro partido la dejaría en NULL sin avisar.
     */
    private const USOS = [
        'people' => [
            'lineup_entries' => ['person_id'], 'game_events' => ['person_id', 'related_person_id'],
            'games' => ['referee_person_id', 'argentina_coach_person_id', 'rival_coach_person_id'],
            'squad_entries' => ['person_id'], 'coach_spells' => ['person_id'],
            'game_co_coaches' => ['person_id'], 'shootout_kicks' => ['person_id'],
        ],
        'teams' => [
            'games' => ['argentina_team_id', 'rival_team_id', 'home_team_id'],
            'lineup_entries' => ['team_id', 'source_club_team_id'], 'game_events' => ['team_id'],
            'squad_entries' => ['team_id', 'source_club_team_id'], 'standings' => ['team_id'],
            'coach_spells' => ['team_id'], 'shootout_kicks' => ['team_id'], 'game_co_coaches' => ['team_id'],
            'venues' => ['owner_team_id'], 'teams' => ['parent_team_id'],
            'competition_editions' => ['champion_team_id'],
        ],
        'venues' => ['games' => ['venue_id']],
        'competition_editions' => [
            'games' => ['competition_edition_id'], 'standings' => ['competition_edition_id'],
            'stages' => ['competition_edition_id'], 'squad_entries' => ['competition_edition_id'],
            'edition_hosts' => ['competition_edition_id'],
        ],
        'competitions' => ['competition_editions' => ['competition_id']],
        'sources' => [
            'fact_sources' => ['source_id'], 'edition_hosts' => ['source_id'],
            'squad_entries' => ['source_id'], 'sources' => ['derives_from_source_id'],
        ],
    ];

    /**
     * Borra lo que creó una carga, con el registro que dejó. Los partidos (con sus formaciones, goles
     * y citas) siempre; lo demás sólo si nada más lo usa.
     *
     * @return array{borrados: array<string, int>, quedan: array<string, int>}
     */
    public static function deshacer(array $registro): array
    {
        $borrados = [];
        $quedan = [];

        DB::transaction(function () use ($registro, &$borrados, &$quedan): void {
            $partidos = $registro['games'] ?? [];
            if ($partidos !== []) {
                $renglones = DB::table('lineup_entries')->whereIn('game_id', $partidos)->pluck('id');
                $eventos = DB::table('game_events')->whereIn('game_id', $partidos)->pluck('id');
                foreach (['game' => $partidos, 'lineup_entry' => $renglones, 'game_event' => $eventos] as $tipo => $ids) {
                    DB::table('fact_sources')->where('subject_type', $tipo)->whereIn('subject_id', $ids)->delete();
                    DB::table('external_refs')->where('subject_type', $tipo)->whereIn('subject_id', $ids)->delete();
                }
                $borrados['games'] = DB::table('games')->whereIn('id', $partidos)->delete();
            }

            foreach (['people', 'competition_editions', 'competitions', 'venues', 'teams', 'sources'] as $tabla) {
                foreach ($registro[$tabla] ?? [] as $id) {
                    $enUso = collect(self::USOS[$tabla])->contains(
                        fn (array $columnas, string $otra) => DB::table($otra)
                            ->where(fn ($q) => collect($columnas)->each(fn ($c) => $q->orWhere($c, $id)))
                            ->when($otra === $tabla, fn ($q) => $q->where('id', '!=', $id))
                            ->exists()
                    );

                    if ($enUso) {
                        $quedan[$tabla] = ($quedan[$tabla] ?? 0) + 1;

                        continue;
                    }

                    if ($tabla === 'sources') {
                        DB::table('source_snapshots')->where('source_id', $id)->delete();
                    }
                    $borrados[$tabla] = ($borrados[$tabla] ?? 0) + DB::table($tabla)->where('id', $id)->delete();
                }
            }
        });

        return ['borrados' => $borrados, 'quedan' => $quedan];
    }

    /** ¿El partido ya está en la base? (por su slug, que es su clave en el mapa) */
    private function yaEsta(array $p): bool
    {
        return Game::where('slug', $p['clave'])->exists();
    }

    private function partido(array $p, array $fuentes): void
    {
        $argentina = $this->equipo('Argentina', Team::SELECCION, ['country' => 'AR', 'category' => Category::Mayor->value]);
        $rival = $this->equipo($p['rival']['nombre'], $p['rival']['tipo'], array_filter(['country' => $p['rival']['pais'] ?? null]));
        if (($fuente = $p['rival']['como_la_fuente'] ?? null) && ! $rival->aliases()->where('name', $fuente)->exists()) {
            $rival->aliases()->create(['name' => $fuente, 'notes' => 'Como lo escribe RSSSF.']);
        }

        $venue = null;
        if ($p['cancha']) {
            $venue = Venue::firstOrCreate(
                ['slug' => Str::slug($p['cancha'])],
                ['name' => $p['cancha'], 'city' => $p['ciudad'], 'country' => $p['pais']],
            );
            $this->anotar('venues', $venue);
        }

        $partido = Game::create([
            'slug' => $p['clave'],
            'competition_edition_id' => $this->edicion($p)->id,
            'played_on' => $p['fecha'],
            'date_precision' => $p['precision'],
            'argentina_team_id' => $argentina->id,
            'rival_team_id' => $rival->id,
            'venue_id' => $venue?->id,
            'city' => $p['ciudad'],
            'country' => $p['pais'],
            'argentina_goals' => $p['goles'][0],
            'rival_goals' => $p['goles'][1],
            'official' => $p['oficial'],
            'official_basis' => $p['base_oficial'],
            'notes' => $p['nota'] ?? null,
        ]);
        $this->anotar('games', $partido);

        // La fuente del renglón respalda el partido entero; la del detalle, formaciones, goles y cancha.
        $partido->factSources()->create([
            'source_id' => $fuentes[$p['fuente']]->id, 'stated_value' => $p['crudo'], 'confidence' => 'confirmado',
            'note' => $this->mapa['fuentes'][$p['fuente']]['nota'] ?? null,
        ]);
        if (isset($p['fuente_detalle'])) {
            $campos = array_filter([
                'lineups' => isset($p['argentina']) || isset($p['rival_formacion']),
                'events' => isset($p['goles_detalle']),
                'venue' => (bool) $p['cancha'],
            ]);
            foreach (array_keys($campos) as $campo) {
                $partido->factSources()->create([
                    'source_id' => $fuentes[$p['fuente_detalle']]->id, 'field' => $campo, 'confidence' => 'confirmado',
                ]);
            }
        }

        if (isset($p['ref_externa'])) {
            $partido->externalRefs()->create(['provider' => $p['ref_externa']['proveedor'], 'external_id' => $p['ref_externa']['id']]);
        }

        foreach ($p['argentina'] ?? [] as $i => [, $club, $renglon]) {
            [$nombre, $apellido] = $this->nombreYApellido($renglon);
            $persona = Person::firstOrCreate(
                ['slug' => Str::slug("{$nombre} {$apellido}")],
                ['first_name' => $nombre ?: null, 'last_name' => $apellido],
            );
            $this->anotar('people', $persona);

            $partido->lineupEntries()->create([
                'team_id' => $argentina->id,
                'person_id' => $persona->id,
                'raw_name' => trim(preg_replace('/\s*\[.*\]\s*$/', '', $renglon)),
                'source_club' => $club,
                // El club se enlaza por el nombre tal cual lo escribe la fuente.
                'source_club_team_id' => $club ? $this->equipo($club, Team::CLUB)->id : null,
                'role' => 'titular',
                'source_order' => $i + 1,
            ]);
        }

        // La formación del rival, en filas y sin ficha (dudas §8), en el orden de la fuente.
        if (isset($p['rival_formacion'])) {
            $nombres = array_filter(array_map('trim', preg_split('/[;,]/', rtrim($p['rival_formacion'], '. '))));
            foreach (array_values($nombres) as $i => $nombre) {
                $partido->lineupEntries()->create([
                    'team_id' => $rival->id, 'raw_name' => $nombre, 'role' => 'titular', 'source_order' => $i + 1,
                ]);
            }
        }

        // Un gol por fila: «T.Bluff (4)» son cuatro goles, sin minuto si la fuente no lo da.
        foreach ($p['goles_detalle'] ?? [] as $gol) {
            for ($n = 0; $n < $gol['cantidad']; $n++) {
                $partido->events()->create([
                    'team_id' => $gol['lado'] === 'argentina' ? $argentina->id : $rival->id,
                    'raw_name' => $gol['autor'],
                    'type' => 'gol',
                    'minute' => $gol['minuto'],
                ]);
            }
        }
    }

    private function equipo(string $nombre, string $tipo, array $extra = []): Team
    {
        $equipo = Team::firstOrCreate(['slug' => Str::slug($nombre)], ['name' => $nombre, 'kind' => $tipo] + $extra);
        $this->anotar('teams', $equipo);

        return $equipo;
    }

    /** @return array{slug: string, label: string, anio: int, competencia: array} */
    private function edicionDe(array $p): array
    {
        $competencia = self::COMPETENCIAS[$p['competencia']];
        $anio = (int) substr($p['fecha'], 0, 4);

        return ['slug' => "{$competencia['slug']}-{$anio}", 'label' => "{$competencia['name']} {$anio}", 'anio' => $anio, 'competencia' => $competencia];
    }

    private function edicion(array $p): CompetitionEdition
    {
        $datos = $this->edicionDe($p);
        $competencia = Competition::firstOrCreate(
            ['slug' => $datos['competencia']['slug']],
            ['name' => $datos['competencia']['name'], 'type' => $datos['competencia']['type']],
        );
        $this->anotar('competitions', $competencia);

        $edicion = CompetitionEdition::firstOrCreate(
            ['slug' => $datos['slug']],
            ['competition_id' => $competencia->id, 'year_start' => $datos['anio'], 'label' => $datos['label']],
        );
        $this->anotar('competition_editions', $edicion);

        return $edicion;
    }

    /** La fuente y su copia guardada, con la licencia textual que se leyó en su pie. */
    /** Una fuente impresa (la guía de El Gráfico, un libro): sin URL ni copia; la coteja Nico en su PDF. */
    public static function esImpresa(array $fuente): bool
    {
        return in_array($fuente['tipo'] ?? null, ['revista', 'libro'], true);
    }

    private function fuente(array $fuente): Source
    {
        if (self::esImpresa($fuente)) {
            // Igual que en CompletaPartidos: se reconoce por título y tipo.
            $source = Source::firstOrCreate(['title' => $fuente['title'], 'type' => $fuente['tipo']], [
                'publication' => $fuente['publication'] ?? null,
                'author' => $fuente['author'] ?? null,
                'attribution' => $fuente['attribution'] ?? null,
                'tier' => $fuente['tier'] ?? null,
                'notes' => $fuente['notes'] ?? null,
            ]);
            $this->anotar('sources', $source);

            return $source;
        }

        $source = Source::firstOrCreate(['url' => $fuente['url']], [
            'type' => 'sitio',
            'title' => $fuente['title'],
            'author' => $fuente['author'],
            'attribution' => $fuente['author'],
            'published_on' => $fuente['updated'] ?? null,
            'license_text' => $fuente['license_text'] ?? null,
            'license_checked_on' => $fuente['license_checked_on'] ?? null,
            'notes' => $fuente['notes'] ?? null,
        ]);
        $this->anotar('sources', $source);

        $ruta = $this->carpetaDeCopias.'/'.$fuente['snapshot'];
        $copia = SourceSnapshot::firstOrCreate(
            ['source_id' => $source->id, 'content_sha256' => $fuente['sha256']],
            [
                'url' => $fuente['url'],
                'url_hash' => hash('sha256', $fuente['url']),
                'storage_path' => 'snapshots/'.$fuente['snapshot'],
                'content_type' => 'text/html',
                'charset' => $fuente['charset'] ?? null,
                'bytes' => filesize($ruta),
                'fetched_at' => $fuente['copiada_el'] ?? now(),
                'notes' => $fuente['copia_nota'] ?? null,
            ],
        );
        $this->anotar('source_snapshots', $copia);

        return $source;
    }

    /**
     * Nombre y apellido desde el renglón de la fuente, que escribe el apellido en MAYÚSCULAS:
     * «Jorge Gibson BROWN [Alumni]» → ['Jorge Gibson', 'Brown']. No se adivina: es lo que marca la fuente.
     *
     * @return array{0: string, 1: string}
     */
    private function nombreYApellido(string $renglon): array
    {
        $sinClub = trim(preg_replace('/\s*\[.*\]\s*$/', '', $renglon));
        $nombre = [];
        $apellido = [];

        foreach (preg_split('/\s+/', $sinClub) as $palabra) {
            if (mb_strtoupper($palabra) === $palabra && preg_match('/\p{L}{2,}/u', $palabra)) {
                $apellido[] = mb_convert_case(mb_strtolower($palabra), MB_CASE_TITLE);
            } else {
                $nombre[] = $palabra;
            }
        }

        return [implode(' ', $nombre), implode(' ', $apellido)];
    }

    /** Anota lo que se creó en esta carga (no lo que ya estaba). */
    private function anotar(string $tabla, Model $modelo): void
    {
        if ($modelo->wasRecentlyCreated && ! in_array($modelo->id, $this->registro[$tabla] ?? [], true)) {
            $this->registro[$tabla][] = $modelo->id;
        }
    }
}
