<?php

namespace App\Support;

use App\Models\Game;
use App\Models\Person;
use App\Models\PersonNationality;
use App\Models\Source;
use App\Models\Team;
use App\Models\TeamAlias;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * ⭐ COMPLETA PARTIDOS QUE YA ESTÁN EN LA BASE con el detalle de otra fuente (formaciones, goles con
 * minuto, cancha, árbitro, público). Lee un mapa con la clave `completar` (database/data/detalle-*.php).
 *
 * Mismas reglas que `CargaDeMapa`:
 * - Se niega si la copia de trabajo no es la que se leyó (sha256), si el partido no está o si el
 *   resultado del mapa no coincide con el de la base.
 * - Nunca enlaza una persona por parecido de nombre: si ya existe alguien con ese nombre y el mapa no
 *   dice que es la misma (`mismas_personas`), la carga se frena.
 * - Volver a correrla no duplica: un partido que ya tiene formación se saltea.
 * - Deja en `$registro` lo que creó y lo que cambió, para que `deshacer()` lo deje como estaba.
 */
class CompletaPartidos
{
    public array $registro = ['tipo' => 'completar'];

    public function __construct(private array $mapa, private string $carpetaDeCopias) {}

    /** @return array<int, string> */
    public function problemas(): array
    {
        $problemas = [];
        $renombrados = $this->slugsDespuesDeRenombrar();

        foreach ($this->mapa['renombrar'] ?? [] as $viejo => $nuevo) {
            $slugNuevo = Str::slug("{$nuevo['nombre']} {$nuevo['apellido']}");
            $estaElViejo = Person::where('slug', $viejo)->exists();
            if (! $estaElViejo && ! Person::where('slug', $slugNuevo)->exists()) {
                $problemas[] = "No está la persona «{$viejo}» que el mapa manda renombrar.";
            } elseif ($estaElViejo && Person::where('slug', $slugNuevo)->exists()) {
                $problemas[] = "No se puede renombrar «{$viejo}» a «{$slugNuevo}»: ya hay otra persona con ese nombre.";
            }
        }

        foreach ($this->mapa['mismas_personas'] ?? [] as $slug) {
            if (! in_array($slug, $renombrados, true)) {
                $problemas[] = "El mapa dice que «{$slug}» ya está en la base, y no está.";
            }
        }

        foreach ($this->mapa['alias_de_clubes'] ?? [] as $como => $slug) {
            if (! Team::where('slug', $slug)->exists()) {
                $problemas[] = "El club «{$como}» apunta a «{$slug}», que no está en la base.";
            }
        }

        foreach ($this->mapa['completar'] as $p) {
            [$copia, $sha] = $p['copia'];
            $ruta = $this->carpetaDeCopias.'/'.$copia;
            if (! is_file($ruta)) {
                $problemas[] = "{$p['clave']}: no está la copia de trabajo {$copia}.";
            } elseif (hash_file('sha256', $ruta) !== $sha) {
                $problemas[] = "{$p['clave']}: la copia {$copia} cambió desde que se leyó (sha256 distinto).";
            }

            $partido = Game::where('slug', $p['clave'])->first();
            if (! $partido) {
                $problemas[] = "{$p['clave']}: el partido no está en la base; este mapa sólo completa partidos que ya están.";

                continue;
            }
            if ($partido->played_on?->format('Y-m-d') !== $p['fecha']) {
                $problemas[] = "{$p['clave']}: la fecha del mapa ({$p['fecha']}) no es la de la base ({$partido->played_on?->format('Y-m-d')}).";
            }
            if ([(int) $partido->argentina_goals, (int) $partido->rival_goals] !== $p['goles']) {
                $problemas[] = "{$p['clave']}: el resultado del mapa ({$p['goles'][0]}-{$p['goles'][1]}) no es el de la base ({$partido->argentina_goals}-{$partido->rival_goals}).";
            }

            $porLado = ['argentina' => 0, 'rival' => 0];
            foreach ($p['goles_detalle'] as $gol) {
                $porLado[$gol['lado']]++;
                $nombres = array_column($p['argentina'], 0);
                if ($gol['lado'] === 'argentina' && $gol['tipo'] === 'gol' && ! in_array($gol['autor'], $nombres, true)) {
                    $problemas[] = "{$p['clave']}: el goleador «{$gol['autor']}» no está en la formación de Argentina.";
                }
            }
            if (array_values($porLado) !== $p['goles']) {
                $problemas[] = "{$p['clave']}: los goles del detalle ({$porLado['argentina']}-{$porLado['rival']}) no suman el resultado.";
            }

            if ($this->yaCompleto($partido)) {
                continue;
            }

            foreach ($p['argentina'] as [$nombre]) {
                $slug = Str::slug($nombre);
                $existe = in_array($slug, $renombrados, true) || Person::where('slug', $slug)->exists();
                if ($existe && ! in_array($slug, $this->mapa['mismas_personas'] ?? [], true)) {
                    $problemas[] = "{$p['clave']}: ya hay una persona «{$slug}» en la base. Puede ser la misma o un homónimo: hay que decidirlo en el mapa.";
                }
            }
        }

        return array_values(array_unique($problemas));
    }

    /** @return array{partidos: array<int, array>, nuevos: array<string, array<int, string>>} */
    public function plan(): array
    {
        $partidos = [];
        $nuevos = ['personas' => [], 'equipos' => [], 'canchas' => [], 'fuentes' => [], 'renombres' => [], 'alias' => []];
        $renombrados = $this->slugsDespuesDeRenombrar();

        foreach ($this->mapa['fuentes'] as $fuente) {
            if (! Source::where('title', $fuente['title'])->where('type', $fuente['tipo'])->exists()) {
                $nuevos['fuentes'][] = $fuente['title'];
            }
        }
        foreach ($this->mapa['renombrar'] ?? [] as $viejo => $nuevo) {
            if ($persona = Person::where('slug', $viejo)->first()) {
                $nuevos['renombres'][] = "{$persona->fullName()} → {$nuevo['nombre']} {$nuevo['apellido']}";
            }
        }
        foreach ($this->mapa['alias_de_clubes'] ?? [] as $como => $slug) {
            if (! TeamAlias::where('name', $como)->exists()) {
                $nuevos['alias'][] = "«{$como}» = ".(Team::where('slug', $slug)->value('name') ?? $slug);
            }
        }

        foreach ($this->mapa['completar'] as $p) {
            $partido = Game::where('slug', $p['clave'])->first();
            $yaEsta = $partido && $this->yaCompleto($partido);
            $partidos[] = $p + ['ya_esta' => $yaEsta];
            if ($yaEsta) {
                continue;
            }

            foreach ($p['argentina'] as [$nombre, $club]) {
                if (! in_array(Str::slug($nombre), $renombrados, true) && ! Person::where('slug', Str::slug($nombre))->exists()) {
                    $nuevos['personas'][] = $nombre;
                }
                if (! isset($this->mapa['alias_de_clubes'][$club]) && ! Team::where('slug', Str::slug($club))->exists()) {
                    $nuevos['equipos'][] = "{$club} (club)";
                }
            }
            if ($p['arbitro'] && ! Person::where('slug', $this->slugDe($p['arbitro']))->exists()) {
                $nuevos['personas'][] = "{$p['arbitro']['nombre']} {$p['arbitro']['apellido']} (árbitro)";
            }
            if ($p['cancha'] && ! Venue::where('slug', Str::slug($p['cancha']))->exists()) {
                $nuevos['canchas'][] = $p['cancha'];
            }
        }

        return ['partidos' => $partidos, 'nuevos' => array_map(fn ($l) => array_values(array_unique($l)), $nuevos)];
    }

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
            $this->renombrar();
            $this->aliasDeClubes();

            foreach ($this->mapa['completar'] as $p) {
                $partido = Game::where('slug', $p['clave'])->firstOrFail();
                if (! $this->yaCompleto($partido)) {
                    $this->completar($partido, $p, $fuentes);
                }
            }
        });
    }

    /**
     * Deja la base como estaba antes de la carga: borra lo que agregó, vuelve los campos del partido a
     * lo que tenían y deshace los renombres. Personas, equipos, canchas y fuentes nuevas, sólo si nada
     * más los usa (eso lo resuelve `CargaDeMapa::deshacer`).
     *
     * @return array{borrados: array<string, int>, quedan: array<string, int>}
     */
    public static function deshacer(array $registro): array
    {
        $borrados = [];
        $resto = [];

        DB::transaction(function () use ($registro, &$borrados, &$resto): void {
            foreach (['fact_sources', 'game_events', 'lineup_entries', 'person_aliases', 'person_nationalities', 'team_aliases'] as $tabla) {
                $ids = $registro[$tabla] ?? [];
                if ($ids !== []) {
                    if (in_array($tabla, ['game_events', 'lineup_entries'], true)) {
                        $tipo = $tabla === 'game_events' ? 'game_event' : 'lineup_entry';
                        DB::table('fact_sources')->where('subject_type', $tipo)->whereIn('subject_id', $ids)->delete();
                    }
                    $borrados[$tabla] = DB::table($tabla)->whereIn('id', $ids)->delete();
                }
            }

            foreach ($registro['campos'] ?? [] as $id => $antes) {
                DB::table('games')->where('id', $id)->update($antes);
            }
            foreach ($registro['renombres'] ?? [] as $id => $antes) {
                DB::table('people')->where('id', $id)->update($antes);
            }

            $resto = CargaDeMapa::deshacer(array_intersect_key($registro, array_flip(['people', 'venues', 'teams', 'sources'])));
        });

        return ['borrados' => $borrados + $resto['borrados'], 'quedan' => $resto['quedan']];
    }

    /** Un partido con formación cargada ya está completo: no se vuelve a tocar. */
    private function yaCompleto(Game $partido): bool
    {
        return $partido->lineupEntries()->exists();
    }

    /** Los slugs que habrá en la base después de aplicar los renombres del mapa. */
    private function slugsDespuesDeRenombrar(): array
    {
        $slugs = Person::pluck('slug')->all();
        foreach ($this->mapa['renombrar'] ?? [] as $viejo => $nuevo) {
            $slugs = array_diff($slugs, [$viejo]);
            $slugs[] = Str::slug("{$nuevo['nombre']} {$nuevo['apellido']}");
        }

        return array_values(array_unique($slugs));
    }

    private function renombrar(): void
    {
        foreach ($this->mapa['renombrar'] ?? [] as $viejo => $nuevo) {
            $persona = Person::where('slug', $viejo)->first();
            if (! $persona) {
                continue; // ya se renombró en una corrida anterior
            }
            $this->registro['renombres'][$persona->id] = [
                'slug' => $persona->slug, 'first_name' => $persona->first_name, 'last_name' => $persona->last_name,
            ];
            $alias = $persona->aliases()->create([
                'name' => $persona->fullName(), 'kind' => 'variante',
                'notes' => 'Como figuraba antes de pasar al nombre de Albicelestes (✔ Nico, 2026-11-29).',
            ]);
            $this->anotar('person_aliases', $alias);
            $persona->update([
                'slug' => Str::slug("{$nuevo['nombre']} {$nuevo['apellido']}"),
                'first_name' => $nuevo['nombre'], 'last_name' => $nuevo['apellido'],
            ]);
        }
    }

    private function aliasDeClubes(): void
    {
        foreach ($this->mapa['alias_de_clubes'] ?? [] as $como => $slug) {
            $equipo = Team::where('slug', $slug)->firstOrFail();
            $alias = TeamAlias::firstOrCreate(['team_id' => $equipo->id, 'name' => $como]);
            $this->anotar('team_aliases', $alias);
        }
    }

    private function completar(Game $partido, array $p, array $fuentes): void
    {
        $general = $fuentes['el-grafico-1997'];
        $nota = $this->mapa['nota_de_cotejo'] ?? null;

        $this->registro['campos'][$partido->id] = [
            'venue_id' => $partido->venue_id, 'referee_person_id' => $partido->referee_person_id, 'attendance' => $partido->attendance,
        ];

        $cambios = [];
        if ($p['cancha']) {
            $venue = Venue::firstOrCreate(['slug' => Str::slug($p['cancha'])], ['name' => $p['cancha'], 'city' => $partido->city, 'country' => $partido->country]);
            $this->anotar('venues', $venue);
            $cambios['venue_id'] = $venue->id;
        }
        if ($p['arbitro']) {
            $arbitro = $this->persona($p['arbitro']['nombre'], $p['arbitro']['apellido']);
            if ($p['arbitro']['pais'] ?? null) {
                $this->anotar('person_nationalities', PersonNationality::firstOrCreate(['person_id' => $arbitro->id, 'country' => $p['arbitro']['pais']]));
            }
            $cambios['referee_person_id'] = $arbitro->id;
        }
        if ($p['publico']) {
            $cambios['attendance'] = $p['publico'];
        }
        $partido->update($cambios);

        // Qué respalda cada fuente en este partido.
        $campos = array_keys(array_filter([
            'date' => true, 'venue' => (bool) $p['cancha'], 'lineup_argentina' => true, 'events' => true,
            'referee' => (bool) $p['arbitro'], 'attendance' => (bool) $p['publico'],
        ]));
        foreach ($campos as $campo) {
            $this->cita($partido, $general, $campo, $nota);
        }
        $this->cita($partido, $fuentes['sa-lineups'], 'lineup_rival', $nota);

        $personas = [];
        foreach ($p['argentina'] as $i => [$nombre, $club]) {
            $partes = explode(' ', $nombre);
            $apellido = array_pop($partes);
            $persona = $this->persona(implode(' ', $partes), $apellido);
            $personas[$nombre] = $persona;

            $equipo = isset($this->mapa['alias_de_clubes'][$club])
                ? Team::where('slug', $this->mapa['alias_de_clubes'][$club])->firstOrFail()
                : $this->equipo($club);

            $this->anotar('lineup_entries', $partido->lineupEntries()->create([
                'team_id' => $partido->argentina_team_id, 'person_id' => $persona->id, 'raw_name' => $nombre,
                'source_club' => $club, 'source_club_team_id' => $equipo->id, 'role' => 'titular', 'source_order' => $i + 1,
            ]));
        }

        foreach ($p['rival_formacion'] as $i => $nombre) {
            $this->anotar('lineup_entries', $partido->lineupEntries()->create([
                'team_id' => $partido->rival_team_id, 'raw_name' => $nombre, 'role' => 'titular', 'source_order' => $i + 1,
            ]));
        }

        foreach ($p['goles_detalle'] as $gol) {
            $this->anotar('game_events', $partido->events()->create([
                'team_id' => $gol['lado'] === 'argentina' ? $partido->argentina_team_id : $partido->rival_team_id,
                // Sólo el gol propio de un argentino se enlaza a su ficha; el resto queda por nombre.
                'person_id' => $gol['tipo'] === 'gol' && $gol['lado'] === 'argentina' ? $personas[$gol['autor']]->id : null,
                'raw_name' => $gol['autor'],
                'type' => $gol['tipo'],
                'minute' => $gol['minuto'],
            ]));
        }
    }

    private function cita(Game $partido, Source $fuente, string $campo, ?string $nota): void
    {
        $this->anotar('fact_sources', $partido->factSources()->create([
            'source_id' => $fuente->id, 'field' => $campo, 'confidence' => 'confirmado', 'note' => $nota,
        ]));
    }

    private function persona(string $nombre, string $apellido): Person
    {
        $persona = Person::firstOrCreate(
            ['slug' => Str::slug("{$nombre} {$apellido}")],
            ['first_name' => $nombre ?: null, 'last_name' => $apellido],
        );
        $this->anotar('people', $persona);

        return $persona;
    }

    private function slugDe(array $p): string
    {
        return Str::slug("{$p['nombre']} {$p['apellido']}");
    }

    private function equipo(string $nombre): Team
    {
        $equipo = Team::firstOrCreate(['slug' => Str::slug($nombre)], ['name' => $nombre, 'kind' => Team::CLUB]);
        $this->anotar('teams', $equipo);

        return $equipo;
    }

    /** Una fuente impresa: sin URL ni copia guardada, se reconoce por título y tipo. */
    private function fuente(array $f): Source
    {
        $fuente = Source::firstOrCreate(['title' => $f['title'], 'type' => $f['tipo']], [
            'tier' => $f['tier'] ?? null,
            'publication' => $f['publication'] ?? null,
            'author' => $f['author'] ?? null,
            'attribution' => $f['attribution'] ?? null,
            'license_text' => $f['license_text'] ?? null,
            'notes' => $f['notes'] ?? null,
        ]);
        $this->anotar('sources', $fuente);

        return $fuente;
    }

    private function anotar(string $tabla, Model $modelo): void
    {
        if ($modelo->wasRecentlyCreated && ! in_array($modelo->id, $this->registro[$tabla] ?? [], true)) {
            $this->registro[$tabla][] = $modelo->id;
        }
    }
}
