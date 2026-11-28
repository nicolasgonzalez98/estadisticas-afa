<?php

namespace Tests\Feature;

use App\Enums\Category;
use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Person;
use App\Models\Source;
use App\Models\Team;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Tests\TestCase;

/**
 * ⭐ EL MODELO AGUANTA UN PARTIDO DE PUNTA A PUNTA (chunk 1.1).
 *
 * Corre sólo en `seleccion_test` (lo controla tests/TestCase.php). Todo lo que crea lleva nombres
 * «de prueba» a propósito: ninguna fila se puede confundir con un dato real (regla dura: no se
 * inventa un dato ni para ver cómo queda).
 */
class ModeloTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_partido_minimo_se_guarda_con_sus_equipos_su_formacion_su_gol_y_su_fuente(): void
    {
        $fuente = Source::create([
            'type' => 'sitio',
            'title' => 'Fuente de prueba',
            'author' => 'Autor de prueba',
            'license_text' => 'Licencia de prueba',
            'license_checked_on' => '2026-11-28',
        ]);
        $argentina = $this->argentina();
        $rival = Team::create(['slug' => 'rival-de-prueba', 'name' => 'Rival de prueba', 'kind' => 'seleccion', 'country' => 'ZZ', 'category' => 'mayor']);
        $club = Team::create(['slug' => 'club-de-prueba', 'name' => 'Club de prueba', 'kind' => 'club', 'country' => 'AR']);
        $jugador = Person::create(['slug' => 'jugador-de-prueba', 'last_name' => 'De Prueba']);

        $partido = Game::create([
            'slug' => 'partido-de-prueba',
            'competition_edition_id' => $this->edicion()->id,
            'played_on' => '1900-01-01',
            'date_precision' => 'ano',
            'argentina_team_id' => $argentina->id,
            'rival_team_id' => $rival->id,
            'city' => 'Ciudad de prueba',
            'country' => 'ZZ',
            'argentina_goals' => 1,
            'rival_goals' => 0,
            'official' => false,
            'official_basis' => 'Criterio de prueba',
        ]);

        // Un jugador argentino con su club tal cual lo da la fuente, y uno rival sin ficha (dudas §8).
        $partido->lineupEntries()->create([
            'team_id' => $argentina->id, 'person_id' => $jugador->id, 'raw_name' => 'J.De Prueba',
            'source_club' => 'Club de prueba', 'source_club_team_id' => $club->id,
            'role' => 'titular', 'source_order' => 1,
        ]);
        $partido->lineupEntries()->create([
            'team_id' => $rival->id, 'raw_name' => 'Rival Sin Ficha', 'role' => 'titular', 'source_order' => 1,
        ]);
        $partido->events()->create([
            'team_id' => $argentina->id, 'person_id' => $jugador->id, 'raw_name' => 'J.De Prueba', 'type' => 'gol',
        ]);
        $partido->factSources()->create(['source_id' => $fuente->id, 'confidence' => 'confirmado']);
        $partido->externalRefs()->create(['provider' => 'prueba', 'external_id' => '1']);

        $partido = Game::with(['argentina', 'rival', 'home', 'lineupEntries.person', 'lineupEntries.sourceClub', 'events', 'factSources.source', 'externalRefs'])
            ->findOrFail($partido->id);

        $this->assertTrue($partido->argentina->isArgentina());
        $this->assertSame('Rival de prueba', $partido->rival->name);
        $this->assertNull($partido->home, 'Sin fuente que lo diga, no hay local (dudas §13)');
        $this->assertNull($partido->neutral_venue, 'Sin fuente que lo diga, no se sabe si fue neutral');
        $this->assertCount(2, $partido->lineupEntries);
        $this->assertSame('Club de prueba', $partido->lineupEntries->firstWhere('team_id', $argentina->id)->sourceClub->name);
        $this->assertNull($partido->lineupEntries->firstWhere('team_id', $rival->id)->person_id);
        $this->assertSame('gol', $partido->events->sole()->type);
        $this->assertSame('Autor de prueba', $partido->factSources->sole()->source->author);

        // Las tablas polimórficas guardan el nombre corto, no la clase (AppServiceProvider).
        $this->assertSame('game', DB::table('fact_sources')->value('subject_type'));
        $this->assertSame('game', DB::table('external_refs')->value('subject_type'));
    }

    public function test_el_local_tiene_que_ser_argentina_o_el_rival(): void
    {
        $tercero = Team::create(['slug' => 'tercero-de-prueba', 'name' => 'Tercero de prueba', 'kind' => 'club']);

        $this->expectException(InvalidArgumentException::class);
        $this->partido(['home_team_id' => $tercero->id]);
    }

    public function test_el_local_puede_ser_el_rival_si_la_fuente_lo_dice(): void
    {
        $partido = $this->partido([]);
        $partido->update(['home_team_id' => $partido->rival_team_id]);

        $this->assertSame($partido->rival_team_id, $partido->fresh()->home->id);
    }

    public function test_no_se_guarda_un_partido_sin_decir_por_que_es_o_no_es_oficial(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->partido(['official_basis' => ' ']);
    }

    public function test_no_se_guarda_un_resultado_sin_marcador_si_hay_marcador(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->partido(['argentina_goals' => 1, 'rival_goals' => 0, 'unscored_outcome' => 'victoria']);
    }

    public function test_un_pais_que_ya_no_existe_entra_con_su_codigo_retirado(): void
    {
        $equipo = Team::create(['slug' => 'pais-retirado-de-prueba', 'name' => 'País retirado de prueba', 'kind' => 'seleccion', 'country' => 'SUHH', 'category' => 'mayor']);

        $this->assertSame('SUHH', $equipo->fresh()->country);
    }

    public function test_la_categoria_se_lee_como_enum_y_tiene_su_nombre_en_castellano(): void
    {
        $sub20 = Team::create(['slug' => 'sub20-de-prueba', 'name' => 'Sub-20 de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'sub_20']);

        $this->assertSame(Category::Sub20, $sub20->fresh()->category);
        $this->assertSame('Sub-20', $sub20->fresh()->category->label());
    }

    public function test_los_comandos_destructivos_se_niegan_fuera_de_la_base_de_pruebas(): void
    {
        $conexion = 'database.connections.'.config('database.default').'.database';
        $original = config($conexion);

        try {
            // Una base que no existe: si el freno fallara, el comando no tiene qué borrar.
            config([$conexion => 'base_que_no_existe']);
            (new AppServiceProvider($this->app))->boot();

            $this->artisan('migrate:fresh')->expectsOutputToContain('prohibited')->assertFailed();
            $this->artisan('db:wipe')->expectsOutputToContain('prohibited')->assertFailed();
        } finally {
            config([$conexion => $original]);
            DB::prohibitDestructiveCommands(false);
        }

        $this->assertSame(AppServiceProvider::BASE_DE_PRUEBAS, config($conexion));
    }

    private function argentina(): Team
    {
        return Team::firstOrCreate(
            ['slug' => 'argentina-de-prueba'],
            ['name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor'],
        );
    }

    private function edicion(): CompetitionEdition
    {
        $competencia = Competition::firstOrCreate(['slug' => 'competencia-de-prueba'], ['name' => 'Competencia de prueba', 'type' => 'amistoso']);

        return CompetitionEdition::firstOrCreate(
            ['slug' => 'edicion-de-prueba'],
            ['competition_id' => $competencia->id, 'year_start' => 1900, 'label' => 'Edición de prueba'],
        );
    }

    private function partido(array $cambios): Game
    {
        $rival = Team::firstOrCreate(['slug' => 'rival-de-prueba'], ['name' => 'Rival de prueba', 'kind' => 'seleccion', 'country' => 'ZZ', 'category' => 'mayor']);

        return Game::create($cambios + [
            'slug' => 'partido-de-prueba',
            'competition_edition_id' => $this->edicion()->id,
            'argentina_team_id' => $this->argentina()->id,
            'rival_team_id' => $rival->id,
            'official' => false,
            'official_basis' => 'Criterio de prueba',
        ]);
    }
}
