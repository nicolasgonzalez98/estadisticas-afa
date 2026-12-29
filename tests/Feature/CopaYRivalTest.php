<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Person;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** /copa/{competencia}/{año} y /rival/{slug} (chunks 1.4 y 1.6, los diseños que eligió Nico). */
class CopaYRivalTest extends TestCase
{
    use RefreshDatabase;

    private Team $argentina;

    private Team $rival;

    private CompetitionEdition $edicion;

    protected function setUp(): void
    {
        parent::setUp();
        $this->argentina = Team::create(['slug' => 'argentina-de-prueba', 'name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor']);
        $this->rival = Team::create(['slug' => 'rival-de-prueba', 'name' => 'Rival de prueba', 'kind' => 'seleccion', 'country' => 'ZZ', 'category' => 'mayor']);
        $competencia = Competition::create(['slug' => 'torneo-de-prueba', 'name' => 'Torneo de prueba', 'type' => 'copa_america']);
        $this->edicion = CompetitionEdition::create(['slug' => 'torneo-de-prueba-1916', 'competition_id' => $competencia->id, 'year_start' => 1916, 'label' => 'Torneo de prueba 1916', 'champion_team_id' => $this->rival->id]);
    }

    private function partido(string $slug, string $fecha, int $a, int $r, bool $oficial, ?int $local): Game
    {
        return Game::create([
            'slug' => $slug, 'played_on' => $fecha, 'competition_edition_id' => $this->edicion->id,
            'argentina_team_id' => $this->argentina->id, 'rival_team_id' => $this->rival->id, 'home_team_id' => $local,
            'city' => 'Ciudad de prueba', 'argentina_goals' => $a, 'rival_goals' => $r, 'official' => $oficial, 'official_basis' => 'Criterio de prueba',
        ]);
    }

    public function test_la_edicion_muestra_campeon_tabla_partidos_y_planteles(): void
    {
        $this->partido('p1', '1916-07-06', 6, 1, true, $this->argentina->id);
        $this->edicion->hosts()->create(['country' => 'AR']);
        $this->edicion->standings()->create(['team_id' => $this->rival->id, 'position' => 1, 'played' => 1, 'won' => 0, 'drawn' => 0, 'lost' => 1, 'goals_for' => 1, 'goals_against' => 6, 'points' => 0]);
        $this->edicion->standings()->create(['team_id' => $this->argentina->id, 'position' => 2, 'played' => 1, 'won' => 1, 'drawn' => 0, 'lost' => 0, 'goals_for' => 6, 'goals_against' => 1, 'points' => 2]);
        $jugador = Person::create(['slug' => 'jugador-de-prueba', 'first_name' => 'Jugador', 'last_name' => 'De Prueba']);
        $this->edicion->squadEntries()->create(['team_id' => $this->argentina->id, 'person_id' => $jugador->id, 'raw_name' => 'Jugador De Prueba', 'source_club' => 'Club de prueba']);
        $this->edicion->squadEntries()->create(['team_id' => $this->rival->id, 'raw_name' => 'Rival Del Plantel', 'source_club' => 'Club rival']);

        // Goleadores: 2 de un jugador, 1 en contra del rival y 3 sin autor (de los 6).
        $p1 = Game::where('slug', 'p1')->first();
        foreach ([['gol', $jugador->id], ['gol', $jugador->id], ['gol_en_contra', null]] as [$tipo, $persona]) {
            $p1->events()->create(['team_id' => $this->argentina->id, 'person_id' => $persona, 'raw_name' => $persona ? 'Jugador De Prueba' : 'Rival En Contra', 'type' => $tipo]);
        }
        $this->partido('p2', '1916-07-20', 9, 0, false, null);

        $this->get('/copa/torneo-de-prueba/1916')->assertOk()
            ->assertSee('Torneo de prueba 1916')
            ->assertSee('Campeón')->assertSee('Argentina: 2.º puesto')
            ->assertDontSee('invicta')        // sólo si Argentina fue campeón (✔ Nico)
            ->assertSee('Organizador')->assertDontSee('Sin dato')    // la banda, sin título (✔ Nico)
            ->assertDontSee('sa-ficha-tecnica__titulo', false)
            ->assertSee('Tabla de posiciones')
            ->assertSee('sa-posicion--campeon', false)->assertSee('sa-posicion--propio', false)
            ->assertSee('Los partidos de Argentina')->assertSee('class="sa-fixture is-victoria"', false)
            ->assertDontSee('Ganó')                                    // sin la píldora
            ->assertSee('6-1')->assertSee('partido oficial')           // el 9-0 no oficial no cuenta
            ->assertSee('No cuentan en las cifras.')
            ->assertSee('class="sa-toggle"', false)
            ->assertSee('Jugador De Prueba')->assertDontSee('Rival Del Plantel')
            ->assertSee('Goleadores de Argentina')
            ->assertSee('La lista suma 2 de los 6 goles de Argentina: 1 fue en contra y de 3 falta el autor.');

        $html = $this->get('/copa/torneo-de-prueba/1916?plantel=rival-de-prueba')->assertOk()->assertSee('Rival Del Plantel')->getContent();
        $this->assertMatchesRegularExpression('/is-active"\s+aria-current="true"\s*>Rival de prueba, campeón/u', $html);
        $this->get('/copa/torneo-de-prueba/1917')->assertNotFound();
    }

    public function test_sin_campeon_ni_organizador_no_hay_banda(): void
    {
        $this->edicion->update(['champion_team_id' => null]);
        $this->partido('p1', '1916-07-06', 1, 1, true, null);

        // ✔ Nico (2026-12-29): «si no hay dato de campeón u organizador, no muestres nada».
        $this->get('/copa/torneo-de-prueba/1916')->assertOk()
            ->assertDontSee('sa-ficha-tecnica', false)->assertDontSee('Sin dato')
            ->assertSee('Los partidos de Argentina');
    }

    public function test_campeon_invicto_lo_dice(): void
    {
        $this->edicion->update(['champion_team_id' => $this->argentina->id]);
        $this->partido('p1', '1916-07-06', 1, 1, true, null);

        $this->get('/copa/torneo-de-prueba/1916')->assertOk()->assertSee('Argentina, campeona invicta');
    }

    public function test_la_ficha_de_rival_cuenta_solo_oficiales_y_filtra_por_donde(): void
    {
        $this->partido('p1', '1910-01-01', 6, 0, true, $this->argentina->id);
        $this->partido('p2', '1911-01-01', 2, 6, true, $this->rival->id);
        $this->partido('p3', '1912-01-01', 1, 1, true, $this->rival->id);
        $this->partido('p4', '1913-01-01', 9, 0, false, $this->argentina->id);

        $this->get('/rival/rival-de-prueba')->assertOk()
            ->assertSee('Argentina vs. Rival de prueba')
            ->assertSee('1-1-1')->assertSee('9-7')
            ->assertSee('6-0, 01/01/1910')   // mayor victoria (el 9-0 no oficial no cuenta)
            ->assertSee('2-6, 01/01/1911')
            ->assertSee('Historial de partidos')
            ->assertSee('class="sa-anio"', false)              // por año, sin la píldora
            ->assertDontSee('Ganó')
            ->assertSee('No oficiales')->assertSee('No cuentan en el historial.');

        // Los filtros son un formulario (filtra en vivo) y recortan sólo la lista: las cifras quedan.
        $this->get('/rival/rival-de-prueba?donde=afuera')->assertOk()
            ->assertSee('class="sa-form sa-form--filtros sa-form--barra"', false)
            ->assertSee('Los partidos que cumplen')->assertSee('2 partidos')
            ->assertSee('1-1-1')
            ->assertSee('Limpiar');
        $this->get('/rival/no-existe')->assertNotFound();
    }
}
