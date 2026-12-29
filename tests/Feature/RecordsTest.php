<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Person;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** /records y /records/racha/{ranking}/{partido} (2026-12-29, ✔ Nico: «seguí con récords»). */
class RecordsTest extends TestCase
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

    private function partido(string $slug, string $fecha, int $gf, int $gc, bool $oficial = true): Game
    {
        return Game::create([
            'slug' => $slug, 'played_on' => $fecha, 'competition_edition_id' => $this->edicion->id,
            'argentina_team_id' => $this->argentina->id, 'rival_team_id' => $this->rival->id, 'city' => 'Ciudad de prueba',
            'argentina_goals' => $gf, 'rival_goals' => $gc, 'official' => $oficial, 'official_basis' => 'Criterio de prueba',
        ]);
    }

    private function gol(Game $partido, Person $persona, ?int $minuto, string $tipo = 'gol'): void
    {
        $partido->events()->create(['team_id' => $this->argentina->id, 'person_id' => $persona->id,
            'raw_name' => $persona->fullName(), 'type' => $tipo, 'minute' => $minuto]);
    }

    private function juega(Game $partido, Person $persona, bool $capitan = false): void
    {
        $partido->lineupEntries()->create(['team_id' => $this->argentina->id, 'person_id' => $persona->id,
            'raw_name' => $persona->fullName(), 'role' => 'titular', 'captain' => $capitan]);
    }

    public function test_los_rankings_del_equipo_cuentan_solo_los_oficiales(): void
    {
        // G G E P P G y un no oficial (9-0) en el medio, que no corta ni suma.
        $this->partido('p1', '1910-01-01', 2, 0);
        $this->partido('p2', '1910-02-01', 5, 1);
        $this->partido('nooficial', '1910-02-15', 9, 0, false);
        $this->partido('p3', '1910-03-01', 1, 1);
        $this->partido('p4', '1910-04-01', 0, 3);
        $this->partido('p5', '1910-05-01', 1, 2);
        $this->partido('p6', '1910-06-01', 3, 0);

        // Sin elegir, el primero: mayores goleadas, desde Argentina.
        $html = $this->get('/records')->assertOk()
            ->assertSee('Récords y curiosidades')
            ->assertSeeInOrder(['Copa de prueba 1910 · 01/02/1910', '5-1', '3-0', '2-0'])
            ->assertDontSee('9-0')->getContent();
        $this->assertMatchesRegularExpression('/aria-current="page"\s*>Mayores goleadas/', $html);

        $this->get('/records?ranking=derrotas')->assertOk()->assertSeeInOrder(['0-3', '1-2']);
        $this->get('/records?ranking=mas-goles')->assertOk()->assertSee('Argentina de prueba 5 – Rival de prueba 1');

        // Invicto: G G E (3), del 01/01 al 01/03, con su página.
        $this->get('/records?ranking=invicto')->assertOk()
            ->assertSee('01/01/1910 – 01/03/1910')->assertSee('2 G · 1 E')
            ->assertSee(route('records.racha', ['invicto', 'p1']), false);
        $this->get(route('records.racha', ['invicto', 'p1']))->assertOk()
            ->assertSee('Invicto de 3 partidos')->assertSee('Invictos más largos')->assertSee('Del 01/01/1910 al 01/03/1910')
            ->assertSee(route('partidos.show', 'p3'), false)->assertDontSee(route('partidos.show', 'nooficial'), false);
        $this->get('/records?ranking=derrotas-seguidas')->assertOk()->assertSee('01/04/1910 – 01/05/1910');

        // Una racha que no existe, o un ranking que no es racha: 404.
        $this->get(route('records.racha', ['invicto', 'p2']))->assertNotFound();
        $this->get('/records/racha/goleadas/p1')->assertNotFound();
        // Un ranking que no existe abre el primero.
        $this->assertMatchesRegularExpression('/aria-current="page"\s*>Mayores goleadas/', $this->get('/records?ranking=no-existe')->assertOk()->getContent());
    }

    public function test_los_rankings_de_jugadores_y_lo_que_les_falta(): void
    {
        $uno = Person::create(['slug' => 'uno-de-prueba', 'first_name' => 'Uno', 'last_name' => 'De Prueba']);
        $dos = Person::create(['slug' => 'dos-de-prueba', 'first_name' => 'Dos', 'last_name' => 'De Prueba']);
        $p1 = $this->partido('p1', '1902-07-20', 4, 0);
        $p2 = $this->partido('p2', '1913-09-01', 1, 0);
        $sinFormacion = $this->partido('p3', '1914-01-01', 1, 0);
        $this->juega($p1, $uno, capitan: true);
        $this->juega($p2, $uno, capitan: true);
        $this->juega($p2, $dos);
        // Uno: tres goles en el debut (uno de penal) y uno en contra del rival, que no es de nadie.
        $this->gol($p1, $uno, 30);
        $this->gol($p1, $uno, 50);
        $this->gol($p1, $uno, 80, 'penal_convertido');
        $p1->events()->create(['team_id' => $this->argentina->id, 'raw_name' => 'Rival', 'type' => 'gol_en_contra', 'minute' => 1]);
        $this->gol($p2, $dos, 4);

        $this->get('/records?ranking=trayectorias')->assertOk()
            ->assertSeeInOrder(['Uno De Prueba', '1902–1913', '11 años', 'y </span>1 mes'], false)
            ->assertDontSee('Dos De Prueba')
            ->assertSee('Sólo los partidos con formación cargada: 2 de 3.');

        $this->get('/records?ranking=goles-en-un-partido')->assertOk()
            ->assertSee('Uno De Prueba')->assertSee('20/07/1902, 4-0 con Rival de prueba')
            ->assertSee('Quedan afuera 1 gol sin autor.');

        $this->get('/records?ranking=gol-en-el-debut')->assertOk()
            ->assertSeeInOrder(['Uno De Prueba', '>3<', 'Dos De Prueba', '>1<'], false);

        // El gol en contra (minuto 1) no es de un argentino: el más rápido es el de Dos.
        $this->get('/records?ranking=goles-rapidos')->assertOk()
            ->assertSeeInOrder(["4'", "30'", "50'", "80'"])
            ->assertSee('Quedan afuera 1 gol sin autor o sin minuto.');

        $this->get('/records?ranking=capitanes')->assertOk()
            ->assertSeeInOrder(['Uno De Prueba', '1902–1913', '>2<'], false)
            ->assertSee('Sólo los partidos con capitán cargado: 2 de 3.');

        $this->get('/records?ranking=goleadas')->assertOk()->assertDontSee('Quedan afuera');
    }

    public function test_sin_partidos_cada_ranking_lo_dice(): void
    {
        $this->get('/records')->assertOk()->assertSee('Todavía no hay datos para este ranking');
        $this->get('/records?ranking=trayectorias')->assertOk()->assertSee('Todavía no hay datos para este ranking');
    }
}
