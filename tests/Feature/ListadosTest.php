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
        // ✔ Nico, 2026-12-29: los desplegables arrancan cerrados en toda la app.
        $this->get('/copas')->assertSee('<details class="sa-desplegable">', false)->assertDontSee('sa-desplegable" open', false);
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

    /**
     * Los filtros de los listados (2026-12-28, como Archivo Quemero): formularios GET que filtran en
     * vivo, orden desde los encabezados y /jugadores de a 50.
     */
    public function test_los_listados_filtran_ordenan_y_paginan(): void
    {
        $argentina = Team::create(['slug' => 'argentina-de-prueba', 'name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor']);
        $rivalA = Team::create(['slug' => 'rival-a', 'name' => 'Rival A', 'kind' => 'seleccion', 'country' => 'UY', 'category' => 'mayor']);
        $rivalB = Team::create(['slug' => 'rival-b', 'name' => 'Rival B', 'kind' => 'seleccion', 'category' => 'mayor']);
        $club = Team::create(['slug' => 'club-de-prueba', 'name' => 'Club de prueba', 'kind' => 'club']);
        $copa = Competition::create(['slug' => 'copa-de-prueba', 'name' => 'Copa de prueba', 'type' => 'copa_bilateral']);
        $amistosos = Competition::create(['slug' => 'amistosos-de-prueba', 'name' => 'Amistosos de prueba', 'type' => 'amistoso']);
        $enCopa = CompetitionEdition::create(['slug' => 'copa-de-prueba-1910', 'competition_id' => $copa->id, 'year_start' => 1910, 'label' => 'Copa de prueba 1910']);
        $enAmistosos = CompetitionEdition::create(['slug' => 'amistosos-de-prueba-1911', 'competition_id' => $amistosos->id, 'year_start' => 1911, 'label' => 'Amistosos de prueba 1911']);
        $base = ['argentina_team_id' => $argentina->id, 'city' => 'Ciudad de prueba', 'official_basis' => 'Criterio de prueba', 'official' => true];
        // Rival A: uno en la copa (ganado). Rival B: dos amistosos (perdidos). El club, sólo no oficial.
        $p1 = Game::create($base + ['slug' => 'p1', 'played_on' => '1910-05-01', 'competition_edition_id' => $enCopa->id, 'rival_team_id' => $rivalA->id, 'argentina_goals' => 2, 'rival_goals' => 0]);
        Game::create($base + ['slug' => 'p2', 'played_on' => '1911-05-01', 'competition_edition_id' => $enAmistosos->id, 'rival_team_id' => $rivalB->id, 'argentina_goals' => 0, 'rival_goals' => 1]);
        Game::create($base + ['slug' => 'p3', 'played_on' => '1911-06-01', 'competition_edition_id' => $enAmistosos->id, 'rival_team_id' => $rivalB->id, 'argentina_goals' => 0, 'rival_goals' => 2]);
        Game::create(['official' => false] + $base + ['slug' => 'p4', 'played_on' => '1911-07-01', 'competition_edition_id' => $enAmistosos->id, 'rival_team_id' => $club->id, 'argentina_goals' => 1, 'rival_goals' => 1]);

        // /rivales: por defecto, más partidos primero; desde el encabezado, por nombre.
        $this->get('/rivales')->assertOk()
            ->assertSee('src="'.asset('js/filtros-vivos.js'), false)
            ->assertSee('class="sa-form sa-form--filtros sa-form--barra"', false)
            ->assertSeeInOrder(['Rival B', 'Rival A'])
            ->assertSee('Sólo en partidos no oficiales');
        $this->get('/rivales?orden=nombre')->assertOk()
            ->assertSee('aria-sort="ascending"', false)
            ->assertSeeInOrder(['Rival A', 'Rival B']);
        $this->get('/rivales?orden=diferencia')->assertOk()->assertSeeInOrder(['Rival A', 'Rival B']);
        // Con una competencia, sólo sus rivales y sin los no oficiales; una que no existe no filtra.
        $this->get('/rivales?competencia=copa-de-prueba')->assertOk()
            ->assertSee('Rival A')->assertDontSee('Rival B')->assertDontSee('Sólo en partidos no oficiales')
            ->assertSee('Limpiar');
        $this->get('/rivales?competencia=no-existe')->assertOk()->assertSee('Rival B')->assertDontSee('Limpiar');
        // En la ficha, «mano a mano» no dibuja lo que no corresponde: Rival A nunca le ganó a Argentina.
        $this->get('/rival/rival-a')->assertOk()->assertSee('Mayor victoria')->assertDontSee('Peor derrota')->assertDontSee('Sin dato')
            // La bandera al final del título, pegada a la última palabra (✔ Nico, 2026-12-29).
            ->assertSee('<span class="sa-cabecera__marca">A <img', false);
        // Un rival sin bandera (sin país) tiene el título sin marca.
        $this->get('/rival/rival-b')->assertOk()->assertDontSee('sa-cabecera__marca');

        // /jugadores: 51 jugadores en el partido de la copa, más uno con alias y acento en un amistoso.
        foreach (range(1, 51) as $n) {
            $persona = Person::create(['slug' => "jugador-$n", 'first_name' => 'Jugador', 'last_name' => sprintf('Número %02d', $n)]);
            $p1->lineupEntries()->create(['team_id' => $argentina->id, 'person_id' => $persona->id, 'raw_name' => "J. $n", 'role' => 'titular', 'source_order' => $n]);
        }
        $conAlias = Person::create(['slug' => 'jose-perez', 'first_name' => 'José', 'last_name' => 'Pérez']);
        $conAlias->aliases()->create(['name' => 'Pepe Pérez', 'kind' => 'apodo']);
        Game::where('slug', 'p2')->first()->lineupEntries()->create(['team_id' => $argentina->id, 'person_id' => $conAlias->id, 'raw_name' => 'J. Pérez', 'role' => 'titular', 'source_order' => 1]);

        $this->get('/jugadores')->assertOk()
            ->assertSee('52 jugadores')
            ->assertSee(route('jugadores.index', ['page' => 2]), false);
        $this->get('/jugadores?orden=apellido&page=2')->assertOk()
            ->assertSee('Jugador Número 51')->assertDontSee('Jugador Número 01');
        // Sin acentos ni mayúsculas, y también por el alias.
        $this->get('/jugadores?busqueda=jose perez')->assertOk()->assertSee('1 jugador encontrado')->assertSee('José Pérez');
        $this->get('/jugadores?busqueda=PEPE')->assertOk()->assertSee('José Pérez');
        $this->get('/jugadores?busqueda=nadie')->assertOk()->assertSee('No hay jugadores con estos filtros');
        $this->get('/jugadores?competencia=amistosos-de-prueba')->assertOk()
            ->assertSee('1 jugador encontrado')->assertDontSee('Jugador Número 01');

        // /copas: agrupadas por tipo, la Copa América primero si la hubiera; acá, bilaterales y amistosos.
        $this->get('/copas')->assertOk()
            ->assertSeeInOrder(['Copas bilaterales', 'Copa de prueba', 'Amistosos', 'Amistosos de prueba'])
            ->assertSee('3 partidos (1 no oficial)');
    }
}
