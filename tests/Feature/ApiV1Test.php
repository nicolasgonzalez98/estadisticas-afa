<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\V1\GameController;
use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Person;
use App\Models\Source;
use App\Models\Team;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** GET /api/v1/games y /api/v1/editions, con los campos de archivo-quemero/docs/api-seleccion.md. */
class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    private Team $argentina;

    private Team $rival;

    private Team $club;

    private Person $jugador;

    private Source $fuente;

    private CompetitionEdition $edicion;

    protected function setUp(): void
    {
        parent::setUp();
        $this->argentina = Team::create(['slug' => 'argentina-de-prueba', 'name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor']);
        $this->rival = Team::create(['slug' => 'rival-de-prueba', 'name' => 'Rival de prueba', 'kind' => 'seleccion', 'country' => 'ZZ']);
        $this->club = Team::create(['slug' => 'club-de-prueba', 'name' => 'Club de prueba', 'kind' => 'club']);
        $this->jugador = Person::create(['slug' => 'jugador-de-prueba', 'first_name' => 'José', 'last_name' => 'De Prueba']);
        $this->fuente = Source::create(['type' => 'sitio', 'title' => 'Fuente de prueba', 'author' => 'Autor de prueba', 'url' => 'https://example.com/a']);
        $competencia = Competition::create(['slug' => 'torneo-de-prueba', 'name' => 'Torneo de prueba', 'type' => 'copa_america']);
        $this->edicion = CompetitionEdition::create(['slug' => 'torneo-de-prueba-1916', 'competition_id' => $competencia->id, 'year_start' => 1916, 'label' => 'Torneo de prueba 1916']);
    }

    private function partido(string $slug, ?string $fecha, array $cambios = []): Game
    {
        return Game::create($cambios + [
            'slug' => $slug, 'played_on' => $fecha, 'competition_edition_id' => $this->edicion->id,
            'argentina_team_id' => $this->argentina->id, 'rival_team_id' => $this->rival->id,
            'official' => true, 'official_basis' => 'Criterio de prueba',
        ]);
    }

    /** Un partido con formaciones, goles y fuente. */
    private function partidoCompleto(string $slug, string $fecha, array $cambios = []): Game
    {
        $partido = $this->partido($slug, $fecha, $cambios);
        $argentina = ['team_id' => $this->argentina->id, 'role' => 'titular'];
        // Cargados al revés: la API los da por `source_order`.
        $partido->lineupEntries()->create($argentina + ['raw_name' => 'Sin Club', 'person_id' => $this->jugador->id, 'source_order' => 2]);
        $partido->lineupEntries()->create($argentina + ['raw_name' => 'J. De Prueba', 'person_id' => $this->jugador->id, 'source_order' => 1, 'source_club' => 'Club (como la fuente)', 'source_club_team_id' => $this->club->id]);
        $partido->lineupEntries()->create(['team_id' => $this->rival->id, 'role' => 'titular', 'raw_name' => 'Rival Sin Ficha', 'source_order' => 1]);
        $partido->events()->create(['team_id' => $this->argentina->id, 'raw_name' => 'Rival Sin Ficha', 'type' => 'gol_en_contra', 'minute' => null]);
        $partido->events()->create(['team_id' => $this->argentina->id, 'raw_name' => 'J. De Prueba', 'person_id' => $this->jugador->id, 'type' => 'gol', 'minute' => 10]);
        $partido->factSources()->create(['source_id' => $this->fuente->id]);
        $partido->factSources()->create(['source_id' => $this->fuente->id, 'field' => 'events']);

        return $partido;
    }

    public function test_un_partido_sale_con_todos_sus_campos(): void
    {
        $cancha = Venue::create(['slug' => 'cancha-de-prueba', 'name' => 'Cancha de prueba']);
        $arbitro = Person::create(['slug' => 'arbitro-de-prueba', 'last_name' => 'Árbitro']);
        $arbitro->nationalities()->create(['country' => 'CL']);
        $this->partidoCompleto('p1', '1916-07-10', [
            'argentina_goals' => 2, 'rival_goals' => 0, 'home_team_id' => $this->argentina->id, 'venue_id' => $cancha->id,
            'city' => 'Ciudad', 'country' => 'AR', 'referee_person_id' => $arbitro->id, 'notes' => 'Nota de prueba',
        ]);

        $respuesta = $this->getJson('/api/v1/games')->assertOk()->assertJsonStructure(['data', 'links', 'meta']);

        $this->assertSame([
            'slug' => 'p1',
            'date' => '1916-07-10',
            'date_precision' => 'dia',
            'official' => true,
            'status' => 'jugado',
            'edition' => 'torneo-de-prueba-1916',
            'round' => null,
            'rival' => ['slug' => 'rival-de-prueba', 'name' => 'Rival de prueba', 'country' => 'ZZ', 'kind' => 'seleccion'],
            'home' => 'argentina',
            'neutral' => null,
            'argentina_goals' => 2,
            'rival_goals' => 0,
            'argentina_penalties' => null,
            'rival_penalties' => null,
            'venue' => ['name' => 'Cancha de prueba', 'city' => 'Ciudad', 'country' => 'AR'],
            'referee' => ['name' => 'Árbitro', 'country' => 'CL'],
            'lineups' => [
                'argentina' => [
                    ['person' => 'jugador-de-prueba', 'name' => 'José De Prueba', 'club' => 'club-de-prueba', 'club_name' => 'Club (como la fuente)', 'role' => 'titular', 'order' => 1, 'minute_in' => null, 'minute_out' => null],
                    ['person' => 'jugador-de-prueba', 'name' => 'José De Prueba', 'club' => null, 'club_name' => null, 'role' => 'titular', 'order' => 2, 'minute_in' => null, 'minute_out' => null],
                ],
                'rival' => [
                    ['name' => 'Rival Sin Ficha', 'role' => 'titular', 'order' => 1, 'minute_in' => null, 'minute_out' => null],
                ],
            ],
            'events' => [
                ['team' => 'argentina', 'person' => 'jugador-de-prueba', 'name' => 'José De Prueba', 'type' => 'gol', 'minute' => 10, 'minute_extra' => null],
                // El gol en contra lo hizo un rival y le suma a Argentina.
                ['team' => 'argentina', 'person' => null, 'name' => 'Rival Sin Ficha', 'type' => 'gol_en_contra', 'minute' => null, 'minute_extra' => null],
            ],
            'notes' => 'Nota de prueba',
            // Citada dos veces (el partido y los goles), sale una.
            'sources' => [['title' => 'Fuente de prueba', 'author' => 'Autor de prueba', 'url' => 'https://example.com/a']],
        ], $respuesta->json('data.0'));
        $this->assertStringContainsString('José', $respuesta->getContent(), 'Los acentos van tal cual');
    }

    public function test_lo_que_no_se_sabe_va_en_null_y_el_orden_es_del_mas_viejo_al_mas_nuevo(): void
    {
        $this->partido('sin-fecha', null);
        $this->partido('nuevo', '1917-01-01', ['home_team_id' => $this->rival->id, 'city' => 'Sólo la ciudad']);
        $this->partido('viejo', '1902-01-01', ['date_precision' => 'ano', 'official' => false]);

        $datos = $this->getJson('/api/v1/games')->assertOk()->json('data');

        $this->assertSame(['viejo', 'nuevo', 'sin-fecha'], array_column($datos, 'slug'));
        [$viejo, $nuevo, $sinFecha] = $datos;
        $this->assertSame('ano', $viejo['date_precision']);
        $this->assertFalse($viejo['official']);
        foreach (['home', 'neutral', 'argentina_goals', 'rival_goals', 'venue', 'referee', 'notes'] as $campo) {
            $this->assertArrayHasKey($campo, $viejo);
            $this->assertNull($viejo[$campo], $campo);
        }
        $this->assertSame(['argentina' => [], 'rival' => []], $viejo['lineups']);
        $this->assertSame([], $viejo['sources']);
        $this->assertSame('rival', $nuevo['home']);
        $this->assertSame(['name' => null, 'city' => 'Sólo la ciudad', 'country' => null], $nuevo['venue']);
        $this->assertNull($sinFecha['date']);
    }

    public function test_una_edicion_sale_con_campeon_tabla_y_solo_el_plantel_argentino(): void
    {
        $this->edicion->update(['champion_team_id' => $this->rival->id]);
        $fila = ['played' => 1, 'won' => 1, 'drawn' => 0, 'lost' => 0, 'goals_for' => 2, 'goals_against' => 1, 'points' => 2];
        $this->edicion->standings()->create(['team_id' => $this->argentina->id, 'position' => 2]);
        $this->edicion->standings()->create(['team_id' => $this->rival->id, 'position' => 1] + $fila);
        $plantel = ['team_id' => $this->argentina->id, 'source_id' => $this->fuente->id];
        $this->edicion->squadEntries()->create($plantel + ['person_id' => $this->jugador->id, 'raw_name' => 'J. De Prueba', 'source_club' => 'Club (como la fuente)', 'source_club_team_id' => $this->club->id]);
        $this->edicion->squadEntries()->create($plantel + ['raw_name' => 'Convocado Sin Ficha']);
        $this->edicion->squadEntries()->create(['team_id' => $this->rival->id, 'raw_name' => 'Rival Del Plantel']);
        $this->edicion->factSources()->create(['source_id' => $this->fuente->id, 'field' => 'champion']);
        CompetitionEdition::create(['slug' => 'torneo-de-prueba-1905', 'competition_id' => $this->edicion->competition_id, 'year_start' => 1905, 'label' => 'Torneo de prueba 1905']);

        $respuesta = $this->getJson('/api/v1/editions')->assertOk()->assertJsonStructure(['data', 'links', 'meta']);
        $rival = ['slug' => 'rival-de-prueba', 'name' => 'Rival de prueba', 'country' => 'ZZ'];
        $argentina = ['slug' => 'argentina-de-prueba', 'name' => 'Argentina de prueba', 'country' => 'AR'];
        $competencia = ['slug' => 'torneo-de-prueba', 'name' => 'Torneo de prueba', 'type' => 'copa_america'];

        // Sin datos: nulos y listas vacías, nunca campos que faltan.
        $this->assertSame([
            'slug' => 'torneo-de-prueba-1905', 'label' => 'Torneo de prueba 1905', 'year_start' => 1905, 'year_end' => null,
            'competition' => $competencia, 'champion' => null, 'standings' => [], 'squad' => [], 'sources' => [],
        ], $respuesta->json('data.0'));
        $this->assertSame([
            'slug' => 'torneo-de-prueba-1916', 'label' => 'Torneo de prueba 1916', 'year_start' => 1916, 'year_end' => null,
            'competition' => $competencia,
            'champion' => $rival,
            'standings' => [
                ['team' => $rival, 'group' => null, 'position' => 1] + $fila + ['notes' => null],
                ['team' => $argentina, 'group' => null, 'position' => 2, 'played' => null, 'won' => null, 'drawn' => null, 'lost' => null, 'goals_for' => null, 'goals_against' => null, 'points' => null, 'notes' => null],
            ],
            'squad' => [
                ['person' => 'jugador-de-prueba', 'name' => 'José De Prueba', 'club' => 'club-de-prueba', 'club_name' => 'Club (como la fuente)'],
                ['person' => null, 'name' => 'Convocado Sin Ficha', 'club' => null, 'club_name' => null],
            ],
            'sources' => [['title' => 'Fuente de prueba', 'author' => 'Autor de prueba', 'url' => 'https://example.com/a']],
        ], $respuesta->json('data.1'));
    }

    public function test_pagina_sin_repetir_ni_saltear(): void
    {
        $total = GameController::POR_PAGINA + 1;
        foreach (range(1, $total) as $i) {
            $this->partido("p{$i}", '1916-07-10'); // misma fecha: desempata el orden de carga
        }

        $primera = $this->getJson('/api/v1/games')->assertJsonPath('meta.total', $total)->assertJsonPath('meta.last_page', 2)->json();
        $segunda = $this->getJson($primera['links']['next'])->assertJsonPath('links.next', null)->json();

        $slugs = array_column([...$primera['data'], ...$segunda['data']], 'slug');
        $this->assertSame(array_map(fn ($i) => "p{$i}", range(1, $total)), $slugs);
    }

    public function test_la_cantidad_de_consultas_no_crece_con_los_datos(): void
    {
        $contar = function (string $url): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->getJson($url)->assertOk();

            return count(DB::getQueryLog());
        };
        $plantel = fn (CompetitionEdition $e) => $e->squadEntries()->create(['team_id' => $this->argentina->id, 'person_id' => $this->jugador->id, 'raw_name' => 'J', 'source_club_team_id' => $this->club->id, 'source_id' => $this->fuente->id]);

        $this->partidoCompleto('p0', '1916-07-10');
        $plantel($this->edicion);
        $partidos = $contar('/api/v1/games');
        $ediciones = $contar('/api/v1/editions');

        foreach (range(1, 5) as $i) {
            $this->partidoCompleto("p{$i}", '1916-07-11');
            $plantel(CompetitionEdition::create(['slug' => "e{$i}", 'competition_id' => $this->edicion->competition_id, 'year_start' => 1916, 'label' => 'Otra']));
        }

        $this->assertSame($partidos, $contar('/api/v1/games'));
        $this->assertSame($ediciones, $contar('/api/v1/editions'));
    }

    public function test_es_de_solo_lectura(): void
    {
        foreach (['/api/v1/games', '/api/v1/editions'] as $url) {
            $this->postJson($url)->assertStatus(405);
            $this->putJson($url)->assertStatus(405);
            $this->deleteJson($url)->assertStatus(405);
        }
    }
}
