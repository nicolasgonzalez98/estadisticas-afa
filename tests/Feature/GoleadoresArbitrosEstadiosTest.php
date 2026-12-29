<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Person;
use App\Models\Team;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** /goleadores, /arbitros, /arbitro/{slug}, /estadios y /estadio/{slug} (tanda 3 del estilo, 2026-12-29). */
class GoleadoresArbitrosEstadiosTest extends TestCase
{
    use RefreshDatabase;

    private Team $argentina;

    private Team $rival;

    private CompetitionEdition $edicion;

    private Person $goleador;

    private Person $otro;

    private Person $arbitro;

    private Venue $cancha;

    protected function setUp(): void
    {
        parent::setUp();
        $this->argentina = Team::create(['slug' => 'argentina-de-prueba', 'name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor']);
        $this->rival = Team::create(['slug' => 'rival-de-prueba', 'name' => 'Rival de prueba', 'kind' => 'seleccion', 'country' => 'UY', 'category' => 'mayor']);
        $competencia = Competition::create(['slug' => 'copa-de-prueba', 'name' => 'Copa de prueba', 'type' => 'copa_bilateral']);
        $this->edicion = CompetitionEdition::create(['slug' => 'copa-de-prueba-1910', 'competition_id' => $competencia->id, 'year_start' => 1910, 'label' => 'Copa de prueba 1910']);
        $this->goleador = Person::create(['slug' => 'goleador-de-prueba', 'first_name' => 'Goleador', 'last_name' => 'De Prueba']);
        $this->otro = Person::create(['slug' => 'otro-de-prueba', 'first_name' => 'Otro', 'last_name' => 'De Prueba']);
        $this->arbitro = Person::create(['slug' => 'arbitro-de-prueba', 'first_name' => 'Árbitro', 'last_name' => 'De Prueba']);
        $this->arbitro->nationalities()->create(['country' => 'UY']);
        $this->cancha = Venue::create(['slug' => 'cancha-de-prueba', 'name' => 'Cancha de prueba', 'city' => 'Ciudad de prueba', 'country' => 'AR']);
    }

    private function partido(string $slug, string $fecha, int $a, int $r, bool $oficial, array $extra = []): Game
    {
        return Game::create($extra + [
            'slug' => $slug, 'played_on' => $fecha, 'competition_edition_id' => $this->edicion->id,
            'argentina_team_id' => $this->argentina->id, 'rival_team_id' => $this->rival->id,
            'city' => 'Ciudad de prueba', 'argentina_goals' => $a, 'rival_goals' => $r, 'official' => $oficial, 'official_basis' => 'Criterio de prueba',
        ]);
    }

    private function gol(Game $partido, ?Person $persona, string $tipo = 'gol'): void
    {
        $partido->events()->create(['team_id' => $this->argentina->id, 'person_id' => $persona?->id, 'raw_name' => $persona?->fullName() ?? 'En contra', 'type' => $tipo]);
    }

    public function test_goleadores_rankea_con_empates_y_dice_sobre_que_cuenta(): void
    {
        // 4 goles oficiales: 2 del goleador, 1 del otro, 1 sin autor. El no oficial no cuenta.
        $p1 = $this->partido('p1', '1910-05-01', 3, 0, true);
        $p2 = $this->partido('p2', '1910-06-01', 1, 0, true);
        $p3 = $this->partido('p3', '1910-07-01', 5, 0, false);
        $this->gol($p1, $this->goleador);
        $this->gol($p2, $this->goleador);
        $this->gol($p1, $this->otro);
        foreach (range(1, 5) as $i) {
            $this->gol($p3, $this->otro);
        }
        foreach ([$p1, $p2] as $p) {
            $p->lineupEntries()->create(['team_id' => $this->argentina->id, 'person_id' => $this->goleador->id, 'raw_name' => 'Goleador De Prueba', 'role' => 'titular']);
        }

        // Una tabla: puesto, jugador, PJ (simple) y goles (✔ Nico, 2026-12-29).
        $this->get('/goleadores')->assertOk()
            ->assertSeeInOrder(['<td>01</td>', 'Goleador De Prueba', '<td class="is-centro">2</td>', '<strong>2</strong>',
                '<td>02</td>', 'Otro De Prueba', '<strong>1</strong>'], false)
            ->assertDontSee('en 2 partidos')
            ->assertSee('2 goleadores')
            ->assertSee('La lista suma 3 de los 4 goles de Argentina: de 1 falta el autor.');

        // Buscar recorta la lista pero no el puesto, y no compara con el total.
        $this->get('/goleadores?busqueda=otro')->assertOk()
            ->assertSee('Otro De Prueba')->assertDontSee('Goleador De Prueba')
            ->assertSee('<td>02</td>', false)
            ->assertDontSee('La lista suma');
    }

    public function test_arbitros_y_su_ficha(): void
    {
        $p1 = $this->partido('p1', '1910-05-01', 2, 0, true, ['referee_person_id' => $this->arbitro->id, 'venue_id' => $this->cancha->id]);
        $this->partido('p2', '1910-06-01', 1, 1, false, ['referee_person_id' => $this->arbitro->id]);
        $soloNoOficial = Person::create(['slug' => 'solo-no-oficial', 'first_name' => 'Solo', 'last_name' => 'No Oficial']);
        $this->partido('p3', '1910-07-01', 0, 1, false, ['referee_person_id' => $soloNoOficial->id]);

        $this->get('/arbitros')->assertOk()
            ->assertSee('Árbitros de partidos oficiales')->assertSee('Árbitro De Prueba')->assertSee('Uruguay')
            ->assertSee('banderas/uy.svg', false)                       // el país con su bandera (✔ Nico)
            ->assertSee('Sólo en no oficiales')->assertSee('Solo No Oficial');

        $this->get('/arbitro/arbitro-de-prueba')->assertOk()
            ->assertSee('Árbitro De Prueba')
            ->assertSee('partido oficial dirigido')->assertSee('1-0-0')
            ->assertSee('Nacionalidad')->assertDontSee('Sin dato')
            ->assertSee('Partidos dirigidos')->assertDontSee('Sus partidos con Argentina')->assertSee('No oficiales');

        // La ficha del partido enlaza al árbitro y a la cancha.
        $this->get('/partido/'.$p1->slug)->assertOk()
            ->assertSee('href="'.route('arbitros.show', 'arbitro-de-prueba').'"', false)
            ->assertSee('href="'.route('estadios.show', 'cancha-de-prueba').'"', false);

        $this->get('/arbitro/goleador-de-prueba')->assertNotFound();   // nunca dirigió
    }

    public function test_estadios_y_su_ficha(): void
    {
        $this->partido('p1', '1910-05-01', 2, 0, true, ['venue_id' => $this->cancha->id]);
        $this->partido('p2', '1910-06-01', 0, 1, true);   // sin cancha

        $html = $this->get('/estadios')->assertOk()
            ->assertSee('Argentina')->assertSee('Cancha de prueba')->assertSee('Ciudad de prueba · 1 partido')
            ->assertSee('De 1 partido todavía no tenemos la cancha.')
            ->assertSee('Buscar cancha')->getContent();
        // Los países arrancan cerrados; al buscar, se abren los que tienen resultados (✔ Nico, 2026-12-29).
        $this->assertDoesNotMatchRegularExpression('/<details class="sa-desplegable"\s+open/', $html);
        $html = $this->get('/estadios?busqueda=ciudad')->assertOk()->assertSee('1 cancha encontrada')->getContent();
        $this->assertMatchesRegularExpression('/<details class="sa-desplegable"\s+open/', $html);
        $this->get('/estadios?busqueda=zzz')->assertOk()->assertSee('Ninguna cancha coincide');

        $this->get('/estadio/cancha-de-prueba')->assertOk()
            ->assertSee('Cancha de prueba')->assertSee('Ciudad de prueba, Argentina')
            ->assertSee('partido oficial')->assertSee('Primer partido')->assertDontSee('Último partido')
            ->assertDontSee('Sin dato');

        $this->get('/estadio/no-existe')->assertNotFound();
    }
}
