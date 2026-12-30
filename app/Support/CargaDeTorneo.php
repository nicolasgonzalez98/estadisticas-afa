<?php

namespace App\Support;

use App\Models\CompetitionEdition;
use App\Models\EditionHost;
use App\Models\FactSource;
use App\Models\Person;
use App\Models\Source;
use App\Models\SourceSnapshot;
use App\Models\SquadEntry;
use App\Models\Standing;
use App\Models\Team;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * ⭐ LO DE TORNEO DE UNA EDICIÓN QUE YA ESTÁ: organizador, campeón, tabla y planteles. Lee un mapa con
 * la clave `torneo` (database/data/torneo-*.php). Los partidos van por los otros mapas; éste no crea
 * partidos.
 *
 * ✔ Nico, 2026-12-09: en cada torneo de más de un partido se guarda el plantel de Argentina y el del
 * campeón. Los de Argentina se enlazan a su ficha sólo si el mapa nombra la persona (nunca por
 * parecido); los del rival van por nombre, sin ficha (dudas §8), y su club queda como texto.
 *
 * Se niega si la copia de la fuente cambió, si la edición o un equipo no están, si un jugador de
 * Argentina apunta a una ficha que no existe o si una fila de la tabla no cierra (PJ = G + E + P y
 * los puntos). Volver a correrlo no duplica; `deshacer()` deja la edición como estaba.
 */
class CargaDeTorneo
{
    public array $registro = ['tipo' => 'torneo'];

    public function __construct(private array $mapa, private string $carpetaDeCopias) {}

    /** @return array<int, string> */
    public function problemas(): array
    {
        $problemas = [];
        $t = $this->mapa['torneo'];

        foreach ($this->mapa['fuentes'] as $clave => $fuente) {
            $ruta = $this->carpetaDeCopias.'/'.$fuente['snapshot'];
            if (! is_file($ruta)) {
                $problemas[] = "No está la copia de «{$clave}» ({$fuente['snapshot']}).";
            } elseif (hash_file('sha256', $ruta) !== $fuente['sha256']) {
                $problemas[] = "La copia de «{$clave}» cambió desde que se leyó (sha256 distinto).";
            }
        }
        if (! isset($this->mapa['fuentes'][$t['fuente']])) {
            $problemas[] = "El torneo cita la fuente «{$t['fuente']}», que no está en `fuentes`.";
        }

        if (! CompetitionEdition::where('slug', $t['edicion'])->exists()) {
            $problemas[] = "No está la edición «{$t['edicion']}»: primero se cargan sus partidos.";
        }
        foreach (array_merge([$t['campeon']], array_column($t['tabla'], 'equipo'), array_keys($t['planteles'])) as $slug) {
            if (! Team::where('slug', $slug)->exists()) {
                $problemas[] = "No está el equipo «{$slug}».";
            }
        }

        $porVictoria = $t['puntos_por_victoria'];
        foreach ($t['tabla'] as $fila) {
            if ($fila['pj'] !== $fila['g'] + $fila['e'] + $fila['p']) {
                $problemas[] = "Tabla, {$fila['equipo']}: PJ {$fila['pj']} no es G + E + P.";
            }
            if ($fila['pts'] !== $porVictoria * $fila['g'] + $fila['e']) {
                $problemas[] = "Tabla, {$fila['equipo']}: los puntos no dan con {$porVictoria} por partido ganado.";
            }
        }

        // Un convocado que nunca jugó no tiene ficha: va por nombre, con `null` en el lugar de la ficha.
        foreach ($t['planteles']['argentina'] ?? [] as [$nombre, $club, $persona]) {
            if ($persona !== null && ! Person::where('slug', $persona)->exists()) {
                $problemas[] = "Plantel de Argentina: «{$nombre}» apunta a «{$persona}», que no está en la base.";
            }
            if ($club !== null && ! isset($t['clubes'][$club])) {
                $problemas[] = "Plantel de Argentina: falta decir a qué club va «{$club}».";
            }
        }
        foreach ($t['clubes'] ?? [] as $como => $slug) {
            if (! Team::where('slug', $slug)->exists()) {
                $problemas[] = "El club «{$como}» apunta a «{$slug}», que no está en la base.";
            }
        }

        return array_values(array_unique($problemas));
    }

    /** Una edición con tabla o planteles ya cargados no se vuelve a tocar. */
    public function yaEsta(): bool
    {
        $edicion = CompetitionEdition::where('slug', $this->mapa['torneo']['edicion'])->first();

        return $edicion !== null && ($edicion->standings()->exists() || $edicion->squadEntries()->exists());
    }

    public function escribir(): void
    {
        if ($problemas = $this->problemas()) {
            throw new RuntimeException("No se carga el torneo:\n- ".implode("\n- ", $problemas));
        }
        if ($this->yaEsta()) {
            return;
        }

        DB::transaction(function (): void {
            $t = $this->mapa['torneo'];
            $fuente = $this->fuente($this->mapa['fuentes'][$t['fuente']]);
            $nota = $this->mapa['fuentes'][$t['fuente']]['nota'] ?? null;
            $edicion = CompetitionEdition::where('slug', $t['edicion'])->firstOrFail();
            $equipo = fn (string $slug) => Team::where('slug', $slug)->firstOrFail();

            $this->registro['campeon_anterior'] = [$edicion->id => $edicion->champion_team_id];
            $edicion->update(['champion_team_id' => $equipo($t['campeon'])->id]);

            foreach ($t['organizadores'] as $i => $pais) {
                $this->anotar('edition_hosts', EditionHost::firstOrCreate(
                    ['competition_edition_id' => $edicion->id, 'country' => $pais],
                    ['sort_order' => $i + 1, 'source_id' => $fuente->id],
                ));
            }

            foreach ($t['tabla'] as $fila) {
                $this->anotar('standings', Standing::create([
                    'competition_edition_id' => $edicion->id, 'team_id' => $equipo($fila['equipo'])->id,
                    'position' => $fila['pos'], 'played' => $fila['pj'], 'won' => $fila['g'], 'drawn' => $fila['e'],
                    'lost' => $fila['p'], 'goals_for' => $fila['gf'], 'goals_against' => $fila['gc'], 'points' => $fila['pts'],
                ]));
            }

            foreach ($t['planteles'] as $slugEquipo => $jugadores) {
                $team = $equipo($slugEquipo);
                foreach ($jugadores as $jugador) {
                    [$nombre, $club] = $jugador;
                    $persona = $jugador[2] ?? null; // sólo los de Argentina que jugaron tienen ficha
                    $this->anotar('squad_entries', SquadEntry::create([
                        'competition_edition_id' => $edicion->id, 'team_id' => $team->id,
                        'person_id' => $persona ? Person::where('slug', $persona)->value('id') : null,
                        'raw_name' => $nombre, 'source_club' => $club,
                        'source_club_team_id' => $slugEquipo === 'argentina' && $club ? Team::where('slug', $t['clubes'][$club])->value('id') : null,
                        'source_id' => $fuente->id,
                    ]));
                }
            }

            foreach (['champion', 'hosts', 'standings', 'squads'] as $campo) {
                $this->anotar('fact_sources', FactSource::create([
                    'subject_type' => 'edition', 'subject_id' => $edicion->id,
                    'source_id' => $fuente->id, 'field' => $campo, 'confidence' => 'confirmado', 'note' => $nota,
                ]));
            }
        });
    }

    /** @return array{borrados: array<string, int>, quedan: array<string, int>} */
    public static function deshacer(array $registro): array
    {
        $borrados = [];
        $quedan = [];

        DB::transaction(function () use ($registro, &$borrados, &$quedan): void {
            foreach (['fact_sources', 'squad_entries', 'standings', 'edition_hosts'] as $tabla) {
                if ($ids = $registro[$tabla] ?? []) {
                    $borrados[$tabla] = DB::table($tabla)->whereIn('id', $ids)->delete();
                }
            }
            foreach ($registro['campeon_anterior'] ?? [] as $edicion => $campeon) {
                DB::table('competition_editions')->where('id', $edicion)->update(['champion_team_id' => $campeon]);
            }
            foreach ($registro['sources'] ?? [] as $id) {
                $enUso = DB::table('fact_sources')->where('source_id', $id)->exists()
                    || DB::table('squad_entries')->where('source_id', $id)->exists()
                    || DB::table('edition_hosts')->where('source_id', $id)->exists();
                if ($enUso) {
                    $quedan['sources'] = ($quedan['sources'] ?? 0) + 1;

                    continue;
                }
                DB::table('source_snapshots')->where('source_id', $id)->delete();
                $borrados['sources'] = ($borrados['sources'] ?? 0) + DB::table('sources')->where('id', $id)->delete();
            }
        });

        return ['borrados' => $borrados, 'quedan' => $quedan];
    }

    /** Una página web: se reconoce por la URL y guarda la copia que se leyó. */
    private function fuente(array $f): Source
    {
        $fuente = Source::firstOrCreate(['url' => $f['url']], [
            'type' => 'sitio', 'title' => $f['title'], 'tier' => $f['tier'] ?? null, 'author' => $f['author'] ?? null,
            'attribution' => $f['attribution'] ?? null, 'license_text' => $f['license_text'] ?? null,
            'license_checked_on' => $f['license_checked_on'] ?? null, 'notes' => $f['notes'] ?? null,
        ]);
        $this->anotar('sources', $fuente);
        $this->anotar('source_snapshots', SourceSnapshot::firstOrCreate(
            ['source_id' => $fuente->id, 'content_sha256' => $f['sha256']],
            [
                'url' => $f['url'], 'url_hash' => hash('sha256', $f['url']), 'storage_path' => 'snapshots/'.$f['snapshot'],
                'content_type' => 'text/html', 'charset' => $f['charset'] ?? null,
                'bytes' => filesize($this->carpetaDeCopias.'/'.$f['snapshot']), 'fetched_at' => $f['copiada_el'] ?? now(),
                'notes' => $f['copia_nota'] ?? null,
            ],
        ));

        return $fuente;
    }

    private function anotar(string $tabla, Model $modelo): void
    {
        if ($modelo->wasRecentlyCreated && ! in_array($modelo->id, $this->registro[$tabla] ?? [], true)) {
            $this->registro[$tabla][] = $modelo->id;
        }
    }
}
