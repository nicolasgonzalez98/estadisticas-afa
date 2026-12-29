<?php

namespace App\Support;

use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\GameEvent;
use App\Models\LineupEntry;
use App\Models\Person;
use App\Models\Source;
use App\Models\Team;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Collection;

/**
 * LOS PARTIDOS DE EJEMPLO DE `/estilo`.
 *
 * Se arman en memoria (nunca se guardan) para mostrar la fila de partido, la ficha y las
 * formaciones en todos sus estados con la base vacía. Llevan nombres sintéticos a propósito
 * («Club de ejemplo», «Jugador de ejemplo»): nadie los puede confundir con datos cargados, y un
 * dato inventado adentro del archivo sería la peor violación de la regla dura.
 */
class EjemplosDeEstilo
{
    /** El partido con todo: marcador, goles, formaciones con club, cambios, tarjetas, DT, árbitro. */
    public static function completo(): Game
    {
        [$argentina, $rival] = self::equipos();

        $partido = self::partido(1, [
            'slug' => 'ejemplo-completo',
            'played_on' => '1900-07-09',
            'date_precision' => 'dia',
            'argentina_goals' => 3,
            'rival_goals' => 1,
            'argentina_halftime_goals' => 1,
            'rival_halftime_goals' => 0,
            'home_team_id' => $argentina->id,
            'city' => 'Ciudad de ejemplo',
            'kickoff_at' => '15:30:00',
            'attendance' => 12000,
            'attendance_estimated' => true,
            'official' => true,
            'official_basis' => 'Criterio de ejemplo: está en la lista de oficiales de la fuente.',
            'round_label' => 'Ronda de ejemplo',
        ], $argentina, $rival);

        $partido->setRelation('home', $argentina);
        $partido->setRelation('venue', new Venue(['name' => 'Estadio de ejemplo', 'city' => 'Ciudad de ejemplo']));
        $partido->setRelation('referee', new Person(['last_name' => 'Árbitro de ejemplo']));
        $partido->setRelation('argentinaCoach', new Person(['last_name' => 'DT de ejemplo']));

        $partido->setRelation('lineupEntries', new Collection([
            self::renglon($argentina, 'Jugador de ejemplo A', 'Club de ejemplo', 1, ['captain' => true, 'shirt_number' => 1]),
            self::renglon($argentina, 'Jugador de ejemplo B', 'Otro club de ejemplo', 2, ['minute_out' => 70]),
            self::renglon($argentina, 'Jugador de ejemplo C', 'Club de ejemplo', 3),
            self::renglon($argentina, 'Suplente de ejemplo', 'Club de ejemplo', 4, ['role' => 'suplente_ingreso', 'minute_in' => 70]),
            self::renglon($rival, 'Rival de ejemplo A', null, 1),
            self::renglon($rival, 'Rival de ejemplo B', null, 2),
        ]));

        $partido->setRelation('events', new Collection([
            self::evento($argentina, 'Jugador de ejemplo C', 'gol', 12),
            self::evento($argentina, 'Jugador de ejemplo C', 'penal_convertido', 80),
            // El gol en contra se guarda con el equipo al que le suma.
            self::evento($argentina, 'Rival de ejemplo A', 'gol_en_contra', 60),
            self::evento($rival, 'Rival de ejemplo B', 'gol', null),
            self::evento($argentina, 'Jugador de ejemplo B', 'amarilla', 40),
        ]));

        return $partido;
    }

    /** El partido del que sólo se sabe el año: sin marcador, sin formación, no oficial. */
    public static function minimo(): Game
    {
        [$argentina, $rival] = self::equipos();

        return self::partido(2, [
            'slug' => 'ejemplo-minimo',
            'played_on' => '1900-01-01',
            'date_precision' => 'ano',
            'city' => 'Ciudad de ejemplo',
            'official' => false,
            'official_basis' => 'Criterio de ejemplo: está en la lista de no oficiales de la fuente.',
            'notes' => 'Nota de ejemplo: lo que la fuente aclara del partido.',
        ], $argentina, $rival);
    }

    /** Se sabe quién ganó y no el marcador, en cancha neutral y con definición por penales. */
    public static function sinMarcador(): Game
    {
        [$argentina, $rival] = self::equipos();

        return self::partido(3, [
            'slug' => 'ejemplo-sin-marcador',
            'played_on' => '1900-03-01',
            'date_precision' => 'mes',
            'unscored_outcome' => 'victoria',
            'neutral_venue' => true,
            'argentina_penalties' => 4,
            'rival_penalties' => 3,
            'official' => true,
            'official_basis' => 'Criterio de ejemplo.',
        ], $argentina, $rival);
    }

    /** Dos renglones del índice de años: uno con balance y otro sin resultados oficiales. */
    public static function indice(): array
    {
        return [
            ['anio' => 1900, 'total' => 3, 'oficiales' => 2, 'noOficiales' => 1, 'g' => 1, 'e' => 0, 'p' => 1],
            ['anio' => 1901, 'total' => 1, 'oficiales' => 0, 'noOficiales' => 1, 'g' => 0, 'e' => 0, 'p' => 0],
        ];
    }

    public static function fuente(): Source
    {
        return new Source(['title' => 'Fuente de ejemplo', 'author' => 'Autor de ejemplo', 'url' => '#']);
    }

    /**
     * Tres renglones de `<x-historial-tabla>`: con diferencia a favor, en contra y pareja.
     *
     * @return \Illuminate\Support\Collection<int, object>
     */
    public static function historial(): \Illuminate\Support\Collection
    {
        $fila = fn (string $nombre, string $slug, array $b) => (object) [
            'equipo' => new Team(['name' => $nombre, 'slug' => $slug, 'kind' => Team::SELECCION]),
            'balance' => $b,
        ];

        return collect([
            $fila('Selección de ejemplo', 'seleccion-de-ejemplo', ['pj' => 12, 'g' => 7, 'e' => 3, 'p' => 2, 'gf' => 25, 'gc' => 11]),
            $fila('Otra selección', 'otra-seleccion', ['pj' => 5, 'g' => 1, 'e' => 1, 'p' => 3, 'gf' => 4, 'gc' => 9]),
            $fila('Combinado con un nombre largo para ver cómo se corta', 'combinado-de-ejemplo', ['pj' => 2, 'g' => 1, 'e' => 0, 'p' => 1, 'gf' => 3, 'gc' => 3]),
        ]);
    }

    /**
     * Una tabla de posiciones de tres para `<x-tabla-posiciones>`: el campeón (id 11) arriba y
     * Argentina (id 1) segunda.
     *
     * @return \Illuminate\Support\Collection<int, \App\Models\Standing>
     */
    public static function posiciones(): \Illuminate\Support\Collection
    {
        $fila = function (int $id, string $nombre, string $pais, array $datos) {
            $equipo = new Team(['name' => $nombre, 'slug' => \Illuminate\Support\Str::slug($nombre), 'kind' => Team::SELECCION, 'country' => $pais]);
            $equipo->id = $id;
            $standing = new \App\Models\Standing($datos + ['team_id' => $id]);
            $standing->setRelation('team', $equipo);

            return $standing;
        };

        return collect([
            $fila(11, 'Selección de ejemplo', 'UY', ['position' => 1, 'played' => 3, 'won' => 2, 'drawn' => 1, 'lost' => 0, 'goals_for' => 6, 'goals_against' => 1, 'points' => 5]),
            $fila(1, 'Argentina', 'AR', ['position' => 2, 'played' => 3, 'won' => 1, 'drawn' => 2, 'lost' => 0, 'goals_for' => 7, 'goals_against' => 2, 'points' => 4]),
            $fila(12, 'Otra selección', 'CL', ['position' => 3, 'played' => 3, 'won' => 0, 'drawn' => 0, 'lost' => 3, 'goals_for' => 1, 'goals_against' => 11, 'points' => 0]),
        ]);
    }

    /** @return array{0: Team, 1: Team} Argentina (con bandera) y un club rival (sin bandera). */
    private static function equipos(): array
    {
        $argentina = new Team(['name' => 'Argentina', 'kind' => Team::SELECCION, 'country' => 'AR', 'category' => 'mayor']);
        $argentina->id = 1;
        $rival = new Team(['name' => 'Club de ejemplo', 'kind' => Team::CLUB]);
        $rival->id = 2;

        return [$argentina, $rival];
    }

    private static function partido(int $id, array $datos, Team $argentina, Team $rival): Game
    {
        $partido = new Game($datos + ['argentina_team_id' => $argentina->id, 'rival_team_id' => $rival->id, 'status' => 'jugado']);
        $partido->id = $id;
        $partido->setRelation('argentina', $argentina);
        $partido->setRelation('rival', $rival);
        $partido->setRelation('edition', new CompetitionEdition(['label' => 'Competencia de ejemplo']));

        foreach (['home', 'venue', 'referee', 'argentinaCoach', 'rivalCoach'] as $relacion) {
            $partido->setRelation($relacion, null);
        }
        foreach (['lineupEntries', 'events', 'coCoaches', 'factSources'] as $relacion) {
            $partido->setRelation($relacion, new Collection);
        }

        return $partido;
    }

    private static function renglon(Team $equipo, string $nombre, ?string $club, int $orden, array $extra = []): LineupEntry
    {
        $renglon = new LineupEntry($extra + [
            'team_id' => $equipo->id, 'raw_name' => $nombre, 'source_club' => $club,
            'role' => 'titular', 'source_order' => $orden,
        ]);
        $renglon->setRelation('person', null);

        return $renglon;
    }

    private static function evento(Team $equipo, string $nombre, string $tipo, ?int $minuto): GameEvent
    {
        $evento = new GameEvent(['team_id' => $equipo->id, 'raw_name' => $nombre, 'type' => $tipo, 'minute' => $minuto]);
        $evento->setRelation('person', null);

        return $evento;
    }
}
