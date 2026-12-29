<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Person;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** /jugadores, /rivales, /copas y /copa/{competencia}, y los enlaces entre las páginas (2026-12-28). */
class ListadosTest extends TestCase
{
    use RefreshDatabase;

    public function test_los_listados_enlazan_a_cada_ficha(): void
    {
        $argentina = Team::create(['slug' => 'argentina-de-prueba', 'name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor']);
        $rival = Team::create(['slug' => 'rival-de-prueba', 'name' => 'Rival de prueba', 'kind' => 'seleccion', 'country' => 'ZZ', 'category' => 'mayor']);
        $club = Team::create(['slug' => 'club-de-prueba', 'name' => 'Club de prueba', 'kind' => 'club']);
        $competencia = Competition::create(['slug' => 'copa-de-prueba', 'name' => 'Copa de prueba', 'type' => 'copa_bilateral']);
        $edicion = CompetitionEdition::create(['slug' => 'copa-de-prueba-1910', 'competition_id' => $competencia->id, 'year_start' => 1910, 'label' => 'Copa de prueba 1910', 'champion_team_id' => $argentina->id]);
        $jugador = Person::create(['slug' => 'jugador-de-prueba', 'first_name' => 'Jugador', 'last_name' => 'De Prueba']);
        $base = ['competition_edition_id' => $edicion->id, 'argentina_team_id' => $argentina->id, 'city' => 'Ciudad de prueba', 'official_basis' => 'Criterio de prueba'];
        $oficial = Game::create($base + ['slug' => 'p1', 'played_on' => '1910-05-01', 'rival_team_id' => $rival->id, 'argentina_goals' => 2, 'rival_goals' => 0, 'official' => true]);
        Game::create($base + ['slug' => 'p2', 'played_on' => '1910-06-01', 'rival_team_id' => $club->id, 'argentina_goals' => 1, 'rival_goals' => 1, 'official' => false]);
        $oficial->lineupEntries()->create(['team_id' => $argentina->id, 'person_id' => $jugador->id, 'raw_name' => 'J. De Prueba', 'role' => 'titular', 'source_order' => 1]);
        $oficial->events()->create(['team_id' => $argentina->id, 'person_id' => $jugador->id, 'raw_name' => 'J. De Prueba', 'type' => 'gol']);

        $this->get('/jugadores')->assertOk()->assertSee(route('jugadores.show', 'jugador-de-prueba'), false);
        $this->get('/jugadores?orden=goles')->assertOk()->assertSee('Jugador De Prueba');

        $this->get('/rivales')->assertOk()
            ->assertSee(route('rivales.show', 'rival-de-prueba'), false)
            ->assertSee('Sólo en partidos no oficiales')->assertSee('Club de prueba');

        $this->get('/copas')->assertOk()->assertSee(route('copas.competencia', 'copa-de-prueba'), false);
        $this->get('/copa/copa-de-prueba')->assertOk()
            ->assertSee(route('copas.edicion', ['copa-de-prueba', 1910]), false)
            ->assertSee('Argentina de prueba');   // campeón
        $this->get('/copa/no-existe')->assertNotFound();

        // Los enlaces que se suman a las páginas que ya estaban.
        $this->get('/partido/p1')->assertOk()
            ->assertSee(route('rivales.show', 'rival-de-prueba'), false)
            ->assertSee(route('copas.edicion', ['copa-de-prueba', 1910]), false)
            ->assertSee(route('jugadores.show', 'jugador-de-prueba'), false);
        $this->get('/jugador/jugador-de-prueba')->assertOk()
            ->assertSee(route('rivales.show', 'rival-de-prueba'), false)
            ->assertSee(route('copas.competencia', 'copa-de-prueba'), false)
            ->assertSee(route('jugadores.index'), false);
    }
}
