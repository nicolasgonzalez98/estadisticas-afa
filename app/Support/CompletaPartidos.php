<?php

namespace App\Support;

use App\Models\Game;
use App\Models\Person;
use App\Models\PersonNationality;
use App\Models\Source;
use App\Models\SourceSnapshot;
use App\Models\Team;
use App\Models\TeamAlias;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * ⭐ COMPLETA PARTIDOS QUE YA ESTÁN EN LA BASE con el detalle de otras fuentes (formaciones, goles con
 * minuto, cancha, árbitro, público, local, hora, capitanes). Lee un mapa con la clave `completar`
 * (database/data/detalle-*.php).
 *
 * Mismas reglas que `CargaDeMapa`:
 * - Se niega si una copia no es la que se leyó (sha256), si el partido no está o si el resultado del
 *   mapa no coincide con el de la base.
 * - Nunca enlaza una persona por parecido de nombre: si ya existe alguien con ese nombre y el mapa no
 *   dice que es la misma (`mismas_personas`), la carga se frena.
 * - Volver a correrla no duplica: un partido que ya tiene formación o goles se saltea.
 * - Un jugador con club `null` es uno al que la fuente le pone «[?]»: va sin club. Un gol con
 *   `'sin_ficha' => true` es de un partido sin formación: queda por nombre, sin enlazar a nadie.
 * - Deja en `$registro` lo que creó y lo que cambió, para que `deshacer()` lo deje como estaba.
 *
 * Las claves del mapa están explicadas en database/data/detalle-1902-1903.php.
 */
class CompletaPartidos
{
    public array $registro = ['tipo' => 'completar'];

    /** Goles que hizo un jugador del propio equipo (el gol en contra lo hace un rival). */
    private const GOLES_PROPIOS = ['gol', 'penal_convertido'];

    public function __construct(private array $mapa, private string $carpetaDeCopias) {}

    /** @return array<int, string> */
    public function problemas(): array
    {
        $problemas = [];
        $renombrados = $this->slugsDespuesDeRenombrar();
        $equipos = $this->slugsDeEquiposDespues();

        foreach ($this->mapa['fuentes'] as $clave => $fuente) {
            if (isset($fuente['snapshot'])) {
                $ruta = $this->carpetaDeCopias.'/'.$fuente['snapshot'];
                if (! is_file($ruta)) {
                    $problemas[] = "No está la copia de la fuente «{$clave}» ({$fuente['snapshot']}).";
                } elseif (hash_file('sha256', $ruta) !== $fuente['sha256']) {
                    $problemas[] = "La copia de la fuente «{$clave}» cambió desde que se leyó (sha256 distinto).";
                }
            }
        }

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
        foreach (array_keys($this->mapa['nombres'] ?? []) as $nombre) {
            if (isset($this->mapa['personas'][$nombre])) {
                $problemas[] = "«{$nombre}» está en `nombres` y en `personas`: o es alguien nuevo o es alguien que ya está.";
            }
        }
        foreach ($this->mapa['personas'] ?? [] as $nombre => $slug) {
            if (! in_array($slug, $this->mapa['mismas_personas'] ?? [], true)) {
                $problemas[] = "«{$nombre}» apunta a «{$slug}», que no figura en `mismas_personas`.";
            }
        }

        foreach ($this->mapa['renombrar_clubes'] ?? [] as $viejo => $nuevo) {
            $slugNuevo = Str::slug($nuevo['nombre']);
            if (! Team::where('slug', $viejo)->exists() && ! Team::where('slug', $slugNuevo)->exists()) {
                $problemas[] = "No está el club «{$viejo}» que el mapa manda renombrar.";
            } elseif (Team::where('slug', $viejo)->exists() && Team::where('slug', $slugNuevo)->exists()) {
                $problemas[] = "No se puede renombrar el club «{$viejo}» a «{$slugNuevo}»: ya hay otro con ese nombre.";
            }
        }
        foreach ($this->mapa['renombrar_canchas'] ?? [] as $viejo => $nombre) {
            if (! Venue::where('slug', $viejo)->exists() && ! Venue::where('slug', Str::slug($nombre))->exists()) {
                $problemas[] = "No está la cancha «{$viejo}» que el mapa manda renombrar.";
            }
        }
        foreach ($this->mapa['clubes'] ?? [] as $como => $slug) {
            if (! in_array($slug, $equipos, true)) {
                $problemas[] = "El club «{$como}» apunta a «{$slug}», que no está en la base ni en el mapa.";
            }
        }

        foreach ($this->mapa['datos_de_personas'] ?? [] as $slug => $datos) {
            if (! isset($this->mapa['fuentes'][$datos['fuente'] ?? ''])) {
                $problemas[] = "Los datos de «{$slug}» citan una fuente que no está en `fuentes`.";
            }
            if ($extra = array_diff(array_keys($datos), ['fuente', ...array_keys(self::DATOS_DE_PERSONAS)])) {
                $problemas[] = "Los datos de «{$slug}» traen claves que no se conocen: ".implode(', ', $extra).'.';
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

            foreach ($p['citas'] as $clave => $campos) {
                if (! isset($this->mapa['fuentes'][$clave])) {
                    $problemas[] = "{$p['clave']}: cita la fuente «{$clave}», que no está en `fuentes`.";
                }
            }

            $nombres = array_column($p['argentina'], 0);
            if (($p['capitan'] ?? null) && ! in_array($p['capitan'], $nombres, true)) {
                $problemas[] = "{$p['clave']}: el capitán «{$p['capitan']}» no está en la formación de Argentina.";
            }
            if (($p['capitan_rival'] ?? null) && ! in_array($p['capitan_rival'], $p['rival_formacion'], true)) {
                $problemas[] = "{$p['clave']}: el capitán rival «{$p['capitan_rival']}» no está en su formación.";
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
                if ($gol['lado'] === 'argentina' && in_array($gol['tipo'], self::GOLES_PROPIOS, true) && ! ($gol['sin_ficha'] ?? false) && ! in_array($gol['autor'], $nombres, true)) {
                    $problemas[] = "{$p['clave']}: el goleador «{$gol['autor']}» no está en la formación de Argentina.";
                }
            }
            // `goles_sin_autor`: la fuente da el resultado pero no todos los goles de un lado.
            $sinAutor = $p['goles_sin_autor'] ?? ['argentina' => 0, 'rival' => 0];
            $sumados = [$porLado['argentina'] + ($sinAutor['argentina'] ?? 0), $porLado['rival'] + ($sinAutor['rival'] ?? 0)];
            if ($sumados !== $p['goles']) {
                $problemas[] = "{$p['clave']}: los goles del detalle ({$porLado['argentina']}-{$porLado['rival']}) no suman el resultado.";
            }

            if ($this->yaCompleto($partido, $p)) {
                continue;
            }

            // Un árbitro con el nombre de alguien que jugó para Argentina no se enlaza solo: o el mapa
            // dice que es la misma persona, o le fija otra ficha con `slug`.
            if ($p['arbitro'] ?? null) {
                $slug = $this->slugDe($p['arbitro']);
                $jugador = Person::where('slug', $slug)->whereHas('lineupEntries')->exists();
                if ($jugador && ! in_array($slug, $this->mapa['mismas_personas'] ?? [], true)) {
                    $problemas[] = "{$p['clave']}: el árbitro «{$slug}» se llama como un jugador que ya está. Puede ser la misma persona o un homónimo: hay que decidirlo en el mapa.";
                }
            }

            foreach ($p['argentina'] as [$nombre]) {
                $slug = $this->slugDeJugador($nombre);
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
        $equipos = $this->slugsDeEquiposDespues();

        foreach ($this->mapa['fuentes'] as $fuente) {
            $existe = isset($fuente['url'])
                ? Source::where('url', $fuente['url'])->exists()
                : Source::where('title', $fuente['title'])->where('type', $fuente['tipo'])->exists();
            if (! $existe) {
                $nuevos['fuentes'][] = $fuente['title'];
            }
        }
        foreach ($this->mapa['renombrar'] ?? [] as $viejo => $nuevo) {
            if ($persona = Person::where('slug', $viejo)->first()) {
                $nuevos['renombres'][] = "{$persona->fullName()} → {$nuevo['nombre']} {$nuevo['apellido']}";
            }
        }
        foreach ($this->mapa['renombrar_clubes'] ?? [] as $viejo => $nuevo) {
            if ($equipo = Team::where('slug', $viejo)->first()) {
                $nuevos['renombres'][] = "{$equipo->name} → {$nuevo['nombre']} (club)";
            }
        }
        foreach ($this->mapa['renombrar_canchas'] ?? [] as $viejo => $nombre) {
            if ($cancha = Venue::where('slug', $viejo)->first()) {
                $nuevos['renombres'][] = "{$cancha->name} → {$nombre} (cancha)";
            }
        }
        foreach ($this->mapa['clubes_nuevos'] ?? [] as $nombre => $datos) {
            if (! Team::where('slug', Str::slug($nombre))->exists()) {
                $nuevos['equipos'][] = "{$nombre} (club)";
            }
        }
        foreach ($this->mapa['clubes'] ?? [] as $como => $slug) {
            if (! TeamAlias::where('name', $como)->exists() && Str::slug($como) !== $slug) {
                $nuevos['alias'][] = "«{$como}» = ".$this->nombreDeEquipoDespues($slug);
            }
        }

        foreach ($this->mapa['completar'] as $p) {
            $partido = Game::where('slug', $p['clave'])->first();
            $yaEsta = $partido && $this->yaCompleto($partido, $p);
            foreach ($p['argentina'] as [$nombre]) {
                if (($c = $this->mapa['nombres'][$nombre] ?? null) && ! $yaEsta) {
                    $nuevos['renombres'][] = "{$nombre} → ".trim("{$c['nombre']} ".(isset($c['apodo']) ? "«{$c['apodo']}» " : '').$c['apellido']);
                }
            }
            $partidos[] = $p + ['ya_esta' => $yaEsta];
            if ($yaEsta) {
                continue;
            }

            foreach ($p['argentina'] as [$nombre, $club]) {
                $slug = $this->slugDeJugador($nombre);
                if (! in_array($slug, $renombrados, true) && ! Person::where('slug', $slug)->exists()) {
                    $nuevos['personas'][] = $nombre;
                }
                if ($club !== null && ! isset($this->mapa['clubes'][$club]) && ! in_array(Str::slug($club), $equipos, true) && ! TeamAlias::where('name', $club)->exists()) {
                    $nuevos['equipos'][] = "{$club} (club)";
                }
            }
            if ($p['arbitro'] && ! Person::where('slug', $this->slugDe($p['arbitro']))->exists()) {
                $nuevos['personas'][] = "{$p['arbitro']['nombre']} {$p['arbitro']['apellido']} (árbitro)";
            }
            $slugCancha = $p['cancha'] ? ($this->mapa['canchas'][$p['cancha']] ?? Str::slug($p['cancha'])) : null;
            $renombradas = array_map(fn ($n) => Str::slug($n), $this->mapa['renombrar_canchas'] ?? []);
            if ($slugCancha && ! in_array($slugCancha, $renombradas, true) && ! Venue::where('slug', $slugCancha)->exists()) {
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
            $this->renombrarClubes();
            $this->renombrarCanchas();
            $this->clubesNuevos();
            $this->aliasDeClubes();

            foreach ($this->mapa['completar'] as $p) {
                $partido = Game::where('slug', $p['clave'])->firstOrFail();
                if (! $this->yaCompleto($partido, $p)) {
                    $this->completar($partido, $p, $fuentes);
                }
            }

            $this->notasDePersonas();
            $this->datosDePersonas($fuentes);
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
            foreach ($registro['notas'] ?? [] as $id => $antes) {
                DB::table('people')->where('id', $id)->update(['notes' => $antes]);
            }
            foreach ($registro['datos'] ?? [] as $id => $antes) {
                DB::table('people')->where('id', $id)->update($antes);
            }
            foreach ($registro['renombres_de_clubes'] ?? [] as $id => $antes) {
                DB::table('teams')->where('id', $id)->update($antes);
            }
            foreach ($registro['renombres_de_canchas'] ?? [] as $id => $antes) {
                DB::table('venues')->where('id', $id)->update($antes);
            }

            $resto = CargaDeMapa::deshacer(array_intersect_key($registro, array_flip(['people', 'venues', 'teams', 'source_snapshots', 'sources'])));
        });

        return ['borrados' => $borrados + $resto['borrados'], 'quedan' => $resto['quedan']];
    }

    /**
     * Un partido con formación o goles cargados ya está completo: no se vuelve a tocar. Uno del que el
     * mapa sólo trae una nota (la fuente no da nada más), también, si la nota ya está.
     */
    private function yaCompleto(Game $partido, array $p): bool
    {
        return $partido->lineupEntries()->exists() || $partido->events()->exists()
            || (($p['nota'] ?? null) && str_contains((string) $partido->notes, $p['nota']));
    }

    /** La ficha de un jugador: la que el mapa indica para ese nombre, o la que sale del nombre. */
    private function slugDeJugador(string $nombre): string
    {
        if (isset($this->mapa['nombres'][$nombre])) {
            return $this->slugDe($this->mapa['nombres'][$nombre]);
        }

        return $this->mapa['personas'][$nombre] ?? Str::slug($nombre);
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

    /** Los slugs de equipos que habrá después de renombrar y crear los clubes del mapa. */
    private function slugsDeEquiposDespues(): array
    {
        $slugs = Team::pluck('slug')->all();
        foreach ($this->mapa['renombrar_clubes'] ?? [] as $viejo => $nuevo) {
            $slugs = array_diff($slugs, [$viejo]);
            $slugs[] = Str::slug($nuevo['nombre']);
        }
        foreach (array_keys($this->mapa['clubes_nuevos'] ?? []) as $nombre) {
            $slugs[] = Str::slug($nombre);
        }

        return array_values(array_unique($slugs));
    }

    private function nombreDeEquipoDespues(string $slug): string
    {
        foreach ($this->mapa['renombrar_clubes'] ?? [] as $nuevo) {
            if (Str::slug($nuevo['nombre']) === $slug) {
                return $nuevo['nombre'];
            }
        }
        foreach (array_keys($this->mapa['clubes_nuevos'] ?? []) as $nombre) {
            if (Str::slug($nombre) === $slug) {
                return $nombre;
            }
        }

        return Team::where('slug', $slug)->value('name') ?? $slug;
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

    /** Clubes que ya están y pasan a otro nombre; el de antes queda como alias. */
    private function renombrarClubes(): void
    {
        foreach ($this->mapa['renombrar_clubes'] ?? [] as $viejo => $nuevo) {
            $equipo = Team::where('slug', $viejo)->first();
            if (! $equipo) {
                continue; // ya se renombró en una corrida anterior
            }
            $this->registro['renombres_de_clubes'][$equipo->id] = [
                'slug' => $equipo->slug, 'name' => $equipo->name, 'full_name' => $equipo->full_name,
            ];
            $this->anotar('team_aliases', TeamAlias::firstOrCreate(['team_id' => $equipo->id, 'name' => $equipo->name]));
            $equipo->update([
                'slug' => Str::slug($nuevo['nombre']), 'name' => $nuevo['nombre'],
                'full_name' => $nuevo['nombre_completo'] ?? $equipo->full_name,
            ]);
        }
    }

    /** Canchas que ya están y pasan al nombre que da la copia (✔ Nico). */
    private function renombrarCanchas(): void
    {
        foreach ($this->mapa['renombrar_canchas'] ?? [] as $viejo => $nombre) {
            $cancha = Venue::where('slug', $viejo)->first();
            if (! $cancha) {
                continue; // ya se renombró en una corrida anterior
            }
            $this->registro['renombres_de_canchas'][$cancha->id] = ['slug' => $cancha->slug, 'name' => $cancha->name];
            $cancha->update(['slug' => Str::slug($nombre), 'name' => $nombre]);
        }
    }

    private function clubesNuevos(): void
    {
        foreach ($this->mapa['clubes_nuevos'] ?? [] as $nombre => $datos) {
            $equipo = Team::firstOrCreate(['slug' => Str::slug($nombre)], [
                'name' => $nombre, 'full_name' => $datos['nombre_completo'] ?? null,
                'kind' => Team::CLUB, 'notes' => $datos['nota'] ?? null,
            ]);
            $this->anotar('teams', $equipo);
        }
    }

    /** Cómo escribe la copia un club que en la base tiene otro nombre: queda como alias. */
    private function aliasDeClubes(): void
    {
        foreach ($this->mapa['clubes'] ?? [] as $como => $slug) {
            $equipo = Team::where('slug', $slug)->firstOrFail();
            if ($equipo->name !== $como) {
                $this->anotar('team_aliases', TeamAlias::firstOrCreate(['team_id' => $equipo->id, 'name' => $como]));
            }
        }
    }

    private function notasDePersonas(): void
    {
        foreach ($this->mapa['notas_de_personas'] ?? [] as $slug => $nota) {
            $persona = Person::where('slug', $slug)->firstOrFail();
            if ($persona->notes === $nota) {
                continue;
            }
            if (! in_array($persona->id, $this->registro['people'] ?? [], true)) {
                $this->registro['notas'][$persona->id] = $persona->notes;
            }
            $persona->update(['notes' => $nota]);
        }
    }

    /** Clave del mapa => columna de `people`. */
    private const DATOS_DE_PERSONAS = [
        'nacimiento' => 'born_on', 'lugar_de_nacimiento' => 'birth_place',
        'fallecimiento' => 'died_on', 'lugar_de_fallecimiento' => 'death_place',
    ];

    /** Nacimiento y fallecimiento de una ficha, cada campo citado a su fuente (se deshace). */
    private function datosDePersonas(array $fuentes): void
    {
        foreach ($this->mapa['datos_de_personas'] ?? [] as $slug => $datos) {
            $persona = Person::where('slug', $slug)->firstOrFail();
            $cambios = [];
            foreach (self::DATOS_DE_PERSONAS as $clave => $columna) {
                if (isset($datos[$clave])) {
                    $cambios[$columna] = $datos[$clave];
                }
            }
            if (! in_array($persona->id, $this->registro['people'] ?? [], true)) {
                $this->registro['datos'][$persona->id] = array_map(
                    fn ($v) => $v instanceof \DateTimeInterface ? $v->format('Y-m-d') : $v,
                    $persona->only(array_keys($cambios)),
                );
            }
            $persona->update($cambios);
            foreach (array_keys($cambios) as $columna) {
                $this->anotar('fact_sources', $persona->factSources()->create([
                    'source_id' => $fuentes[$datos['fuente']]->id, 'field' => $columna, 'confidence' => 'confirmado',
                    'note' => $this->mapa['fuentes'][$datos['fuente']]['nota'] ?? null,
                ]));
            }
        }
    }

    private function completar(Game $partido, array $p, array $fuentes): void
    {
        $this->registro['campos'][$partido->id] = [
            'venue_id' => $partido->venue_id, 'referee_person_id' => $partido->referee_person_id,
            'attendance' => $partido->attendance, 'home_team_id' => $partido->home_team_id, 'kickoff_at' => $partido->kickoff_at,
            'notes' => $partido->notes, 'city' => $partido->city,
        ];

        $cambios = [];
        // `ciudad`: la de la fuente del detalle, cuando Nico la elige sobre la de la carga del resultado.
        if ($p['ciudad'] ?? null) {
            $cambios['city'] = $p['ciudad'];
        }
        if ($p['cancha']) {
            $venue = Venue::firstOrCreate(['slug' => $this->mapa['canchas'][$p['cancha']] ?? Str::slug($p['cancha'])], ['name' => $p['cancha'], 'city' => $cambios['city'] ?? $partido->city, 'country' => $partido->country]);
            $this->anotar('venues', $venue);
            $cambios['venue_id'] = $venue->id;
        }
        if ($p['arbitro']) {
            $arbitro = $this->persona($this->slugDe($p['arbitro']), $p['arbitro']['nombre'], $p['arbitro']['apellido']);
            // `como_la_fuente`: otro nombre con el que una fuente escribe al árbitro; queda como alias.
            $como = $p['arbitro']['como_la_fuente'] ?? null;
            if ($como && $como !== $arbitro->fullName() && ! $arbitro->aliases()->where('name', $como)->exists()) {
                $this->anotar('person_aliases', $arbitro->aliases()->create([
                    'name' => $como, 'kind' => 'variante', 'notes' => $p['arbitro']['nota_de_alias'] ?? ($this->mapa['nota_de_alias'] ?? 'Como lo escribe la fuente.'),
                ]));
            }
            if ($p['arbitro']['pais'] ?? null) {
                $this->anotar('person_nationalities', PersonNationality::firstOrCreate(['person_id' => $arbitro->id, 'country' => $p['arbitro']['pais']]));
            }
            $cambios['referee_person_id'] = $arbitro->id;
        }
        if ($p['publico']) {
            $cambios['attendance'] = $p['publico'];
        }
        if ($p['local'] ?? null) {
            $cambios['home_team_id'] = $p['local'] === 'argentina' ? $partido->argentina_team_id : $partido->rival_team_id;
        }
        if ($p['hora'] ?? null) {
            $cambios['kickoff_at'] = $p['hora'];
        }
        // La nota pública se suma a la que ya tenga el partido (la de la carga del resultado).
        if ($p['nota'] ?? null) {
            $cambios['notes'] = trim(($partido->notes ? $partido->notes."\n\n" : '').$p['nota']);
        }
        $partido->update($cambios);

        // Qué respalda cada fuente en este partido.
        foreach ($p['citas'] as $clave => $campos) {
            foreach ($campos as $campo) {
                $this->anotar('fact_sources', $partido->factSources()->create([
                    'source_id' => $fuentes[$clave]->id, 'field' => $campo, 'confidence' => 'confirmado',
                    'note' => $this->mapa['fuentes'][$clave]['nota'] ?? null,
                ]));
            }
        }

        $personas = [];
        foreach ($p['argentina'] as $i => [$nombre, $club]) {
            $slug = $this->slugDeJugador($nombre);
            if ($corregido = $this->mapa['nombres'][$nombre] ?? null) {
                $persona = $this->persona($slug, $corregido['nombre'], $corregido['apellido'], $corregido['apodo'] ?? null, $nombre);
            } else {
                $partes = explode(' ', $nombre);
                $apellido = array_pop($partes);
                $persona = $this->persona($slug, implode(' ', $partes), $apellido);
            }
            $personas[$nombre] = $persona;

            $equipo = match (true) {
                $club === null => null, // la fuente pone «[?]»
                isset($this->mapa['clubes'][$club]) => Team::where('slug', $this->mapa['clubes'][$club])->firstOrFail(),
                default => $this->equipo($club),
            };

            $this->anotar('lineup_entries', $partido->lineupEntries()->create([
                'team_id' => $partido->argentina_team_id, 'person_id' => $persona->id, 'raw_name' => $nombre,
                'source_club' => $club, 'source_club_team_id' => $equipo?->id, 'role' => 'titular', 'source_order' => $i + 1,
                'captain' => $nombre === ($p['capitan'] ?? null),
            ]));
        }

        foreach ($p['rival_formacion'] as $i => $nombre) {
            $this->anotar('lineup_entries', $partido->lineupEntries()->create([
                'team_id' => $partido->rival_team_id, 'raw_name' => $nombre, 'role' => 'titular', 'source_order' => $i + 1,
                'captain' => $nombre === ($p['capitan_rival'] ?? null),
            ]));
        }

        foreach ($p['goles_detalle'] as $gol) {
            $this->anotar('game_events', $partido->events()->create([
                'team_id' => $gol['lado'] === 'argentina' ? $partido->argentina_team_id : $partido->rival_team_id,
                // Sólo el gol propio de un argentino se enlaza a su ficha; el resto queda por nombre.
                'person_id' => in_array($gol['tipo'], self::GOLES_PROPIOS, true) && $gol['lado'] === 'argentina' && ! ($gol['sin_ficha'] ?? false) ? $personas[$gol['autor']]->id : null,
                'raw_name' => $gol['autor'],
                'type' => $gol['tipo'],
                'minute' => $gol['minuto'],
            ]));
        }
    }

    /** `$comoLaCopia`: si el mapa corrige el nombre (`nombres`), el de la copia queda como alias. */
    private function persona(string $slug, string $nombre, string $apellido, ?string $apodo = null, ?string $comoLaCopia = null): Person
    {
        $persona = Person::firstOrCreate(['slug' => $slug], ['first_name' => $nombre ?: null, 'last_name' => $apellido, 'nickname' => $apodo]);
        $this->anotar('people', $persona);
        // El nombre como lo escribe la fuente queda como alias, también en una ficha que ya estaba.
        if ($comoLaCopia && $comoLaCopia !== $persona->fullName() && ! $persona->aliases()->where('name', $comoLaCopia)->exists()) {
            $this->anotar('person_aliases', $persona->aliases()->create([
                'name' => $comoLaCopia, 'kind' => 'variante', 'notes' => $this->mapa['nota_de_alias'] ?? 'Como lo escribe la copia de trabajo.',
            ]));
        }

        return $persona;
    }

    /** La ficha que sale del nombre, o la que el mapa fija con `slug` (un árbitro homónimo de un jugador). */
    private function slugDe(array $p): string
    {
        return $p['slug'] ?? Str::slug("{$p['nombre']} {$p['apellido']}");
    }

    private function equipo(string $nombre): Team
    {
        // Un nombre que ya es alias de un club (decisión anterior de Nico) va a ese club.
        if ($alias = TeamAlias::where('name', $nombre)->first()) {
            return $alias->team;
        }
        $equipo = Team::firstOrCreate(['slug' => Str::slug($nombre)], ['name' => $nombre, 'kind' => Team::CLUB]);
        $this->anotar('teams', $equipo);

        return $equipo;
    }

    /**
     * Una fuente impresa (sin URL ni copia: se reconoce por título y tipo) o una página web, que se
     * reconoce por su URL y guarda la copia que se leyó.
     */
    private function fuente(array $f): Source
    {
        $datos = [
            'type' => $f['tipo'],
            'title' => $f['title'],
            'tier' => $f['tier'] ?? null,
            'publication' => $f['publication'] ?? null,
            'author' => $f['author'] ?? null,
            'attribution' => $f['attribution'] ?? null,
            'license_text' => $f['license_text'] ?? null,
            'license_checked_on' => $f['license_checked_on'] ?? null,
            'notes' => $f['notes'] ?? null,
        ];
        $fuente = isset($f['url'])
            ? Source::firstOrCreate(['url' => $f['url']], $datos)
            : Source::firstOrCreate(['title' => $f['title'], 'type' => $f['tipo']], $datos);
        $this->anotar('sources', $fuente);

        if (isset($f['snapshot'])) {
            $this->anotar('source_snapshots', SourceSnapshot::firstOrCreate(
                ['source_id' => $fuente->id, 'content_sha256' => $f['sha256']],
                [
                    'url' => $f['url'],
                    'url_hash' => hash('sha256', $f['url']),
                    'storage_path' => 'snapshots/'.$f['snapshot'],
                    'content_type' => 'text/html',
                    'charset' => 'UTF-8',
                    'bytes' => filesize($this->carpetaDeCopias.'/'.$f['snapshot']),
                    'fetched_at' => $f['copiada_el'] ?? now(),
                    'notes' => $f['copia_nota'] ?? null,
                ],
            ));
        }

        return $fuente;
    }

    private function anotar(string $tabla, Model $modelo): void
    {
        if ($modelo->wasRecentlyCreated && ! in_array($modelo->id, $this->registro[$tabla] ?? [], true)) {
            $this->registro[$tabla][] = $modelo->id;
        }
    }
}
