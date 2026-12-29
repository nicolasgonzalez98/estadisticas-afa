<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Person;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** /clubes y /club/{slug} (2026-12-29, ✔ Nico: «seguí con clubes»). */
class ClubesTest extends TestCase
{
    use RefreshDatabase;

    private Team $argentina;

    private Team $rival;

    private CompetitionEdition $edicion;

    protected function setUp(): void
    {
        parent::setUp();
        $this->argentina = Team::create(['slug' => 'argentina-de-prueba', 'name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor']);
        $this->rival = Team::create(['slug' => 'rival-de-prueba', 'name' => 'Rival de prueba', 'kind' => 'seleccion', 'country' => 'UY', 'category' => 'mayor']);
        $competencia = Competition::create(['slug' => 'copa-de-prueba', 'name' => 'Copa de prueba', 'type' => 'copa_bilateral']);
        $this->edicion = CompetitionEdition::create(['slug' => 'copa-de-prueba-1910', 'competition_id' => $competencia->id, 'year_start' => 1910, 'label' => 'Copa de prueba 1910']);
    }

    private function partido(string $slug, string $fecha, bool $oficial): Game
    {
        return Game::create([
            'slug' => $slug, 'played_on' => $fecha, 'competition_edition_id' => $this->edicion->id,
            'argentina_team_id' => $this->argentina->id, 'rival_team_id' => $this->rival->id, 'city' => 'Ciudad de prueba',
            'argentina_goals' => 2, 'rival_goals' => 1, 'official' => $oficial, 'official_basis' => 'Criterio de prueba',
        ]);
    }

    private function juega(Game $partido, Person $persona, Team $club): void
    {
        $partido->lineupEntries()->create(['team_id' => $this->argentina->id, 'person_id' => $persona->id, 'raw_name' => $persona->fullName(),
            'source_club' => $club->name, 'source_club_team_id' => $club->id, 'role' => 'titular']);
    }

    public function test_los_clubes_se_ordenan_por_jugadores_y_cada_ficha_dice_quienes(): void
    {
        $grande = Team::create(['slug' => 'club-grande', 'name' => 'Club Grande', 'kind' => 'club']);
        $chico = Team::create(['slug' => 'club-chico', 'name' => 'Club Chico', 'kind' => 'club']);
        $amistoso = Team::create(['slug' => 'club-amistoso', 'name' => 'Club Amistoso', 'kind' => 'club']);
        $uno = Person::create(['slug' => 'uno-de-prueba', 'first_name' => 'Uno', 'last_name' => 'De Prueba']);
        $dos = Person::create(['slug' => 'dos-de-prueba', 'first_name' => 'Dos', 'last_name' => 'De Prueba']);
        $tres = Person::create(['slug' => 'tres-de-prueba', 'first_name' => 'Tres', 'last_name' => 'De Prueba']);

        // Grande: Uno en dos oficiales (con un gol) y Dos en uno; Tres, sólo en el no oficial.
        // Chico: Dos en un oficial más tarde (pasó de club: cuenta en los dos). Amistoso: sólo no oficiales.
        $p1 = $this->partido('p1', '1910-05-01', true);
        $p2 = $this->partido('p2', '1911-05-01', true);
        $p3 = $this->partido('p3', '1912-05-01', true);
        $p4 = $this->partido('p4', '1912-06-01', false);
        $this->juega($p1, $uno, $grande);
        $this->juega($p2, $uno, $grande);
        $this->juega($p1, $dos, $grande);
        $this->juega($p3, $dos, $chico);
        $this->juega($p4, $tres, $grande);
        $this->juega($p4, $uno, $amistoso);
        $p1->events()->create(['team_id' => $this->argentina->id, 'person_id' => $uno->id, 'raw_name' => 'Uno De Prueba', 'type' => 'gol']);
        $p1->events()->create(['team_id' => $this->argentina->id, 'person_id' => $uno->id, 'raw_name' => 'Uno De Prueba', 'type' => 'gol_en_contra']);

        $this->get('/clubes')->assertOk()
            ->assertSee('Clubes en partidos oficiales')->assertSee('2 clubes')
            ->assertSeeInOrder(['Club Grande', '3 presencias · 1 gol · 1910–1911', '>2<', 'Club Chico', '1 presencia · 1912', '>1<'], false)
            ->assertSee('Sólo en no oficiales')->assertSee('No cuentan en las cifras.')->assertSee('Club Amistoso');

        $this->get('/club/club-grande')->assertOk()
            ->assertSee('class="sa-cabecera"', false)
            ->assertSeeInOrder(['jugadores en partidos oficiales', '>2<', 'presencias', '>3<', 'gol', '>1<'], false)
            ->assertSee('Primer partido')->assertSee('01/05/1910, 2-1 con Rival de prueba')
            ->assertSee('El club de cada jugador es el que da la fuente en cada partido.')
            ->assertSeeInOrder(['Uno De Prueba', '>2<', '>1<', '1910–1911', 'Dos De Prueba', '>1<', '>0<', '1910'], false)
            ->assertSee('Sólo en no oficiales')->assertSee('Tres De Prueba')
            ->assertDontSee('Sin dato');

        // Sólo no oficiales: la ficha, sin cifras.
        $this->get('/club/club-amistoso')->assertOk()->assertDontSee('jugadores en partidos oficiales')->assertSee('Uno De Prueba');
    }

    public function test_un_club_sin_jugadores_o_un_equipo_que_no_es_club_es_un_404(): void
    {
        Team::create(['slug' => 'club-sin-jugadores', 'name' => 'Club sin jugadores', 'kind' => 'club']);
        $this->get('/club/club-sin-jugadores')->assertNotFound();
        $this->get('/club/rival-de-prueba')->assertNotFound();
        $this->get('/club/no-existe')->assertNotFound();
    }

    public function test_sin_formaciones_con_club_lo_dice(): void
    {
        $this->get('/clubes')->assertOk()->assertSee('Todavía no hay clubes cargados');
    }
}
