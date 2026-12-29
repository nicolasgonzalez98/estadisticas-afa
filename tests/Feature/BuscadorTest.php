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

/** El buscador de la barra y /buscar (1.8 del plan, 2026-12-29; ✔ Nico: «Campo en la barra»). */
class BuscadorTest extends TestCase
{
    use RefreshDatabase;

    private Team $argentina;

    private Team $uruguay;

    private Game $partido;

    protected function setUp(): void
    {
        parent::setUp();
        $this->argentina = Team::create(['slug' => 'argentina-de-prueba', 'name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor']);
        $this->uruguay = Team::create(['slug' => 'uruguay-de-prueba', 'name' => 'Uruguay de prueba', 'kind' => 'seleccion', 'country' => 'UY', 'category' => 'mayor']);
        $competencia = Competition::create(['slug' => 'copa-de-prueba', 'name' => 'Copa de prueba', 'type' => 'copa_bilateral']);
        $edicion = CompetitionEdition::create(['slug' => 'copa-de-prueba-1910', 'competition_id' => $competencia->id, 'year_start' => 1910, 'label' => 'Copa de prueba 1910']);
        $cancha = Venue::create(['slug' => 'parque-de-prueba', 'name' => 'Parque de prueba', 'city' => 'Montevideo', 'country' => 'UY']);
        $arbitro = Person::create(['slug' => 'arbitro-de-prueba', 'first_name' => 'Mariano', 'last_name' => 'Silbato']);

        $this->partido = Game::create([
            'slug' => 'p1', 'played_on' => '1910-01-01', 'competition_edition_id' => $edicion->id,
            'argentina_team_id' => $this->argentina->id, 'rival_team_id' => $this->uruguay->id, 'city' => 'Montevideo',
            'venue_id' => $cancha->id, 'referee_person_id' => $arbitro->id,
            'argentina_goals' => 1, 'rival_goals' => 0, 'official' => true, 'official_basis' => 'Criterio de prueba',
        ]);
    }

    private function jugador(string $nombre, string $apellido, ?Team $club = null): Person
    {
        $persona = Person::create(['slug' => \Illuminate\Support\Str::slug($nombre.' '.$apellido), 'first_name' => $nombre, 'last_name' => $apellido]);
        $this->partido->lineupEntries()->create(['team_id' => $this->argentina->id, 'person_id' => $persona->id,
            'raw_name' => $persona->fullName(), 'role' => 'titular', 'source_club_team_id' => $club?->id]);

        return $persona;
    }

    public function test_busca_cada_tipo_sin_acentos_por_palabras_y_por_alias(): void
    {
        $club = Team::create(['slug' => 'club-de-prueba', 'name' => 'Club de prueba', 'kind' => 'club']);
        $this->jugador('Jorge Gibson', 'Brown', $club);
        $this->jugador('Tomás', 'González');
        $this->jugador('Juan Enrique', 'Hayes')->aliases()->create(['name' => 'Harry Hayes', 'kind' => 'apodo']);
        // Sin formación ni partido dirigido no tiene página: no aparece.
        Person::create(['slug' => 'sin-pagina', 'first_name' => 'Pedro', 'last_name' => 'Brown']);

        $this->get('/buscar?q=jorge%20brown')->assertOk()
            ->assertSee('Jorge Gibson Brown')->assertSee(route('jugadores.show', 'jorge-gibson-brown'), false)
            ->assertDontSee('Pedro Brown')->assertSee('1 resultado');
        $this->get('/buscar?q=brown')->assertOk()->assertDontSee('Pedro Brown');
        $this->get('/buscar?q=gonzalez')->assertOk()->assertSee('Tomás González');
        $this->get('/buscar?q=harry')->assertOk()->assertSee('Juan Enrique Hayes');

        $this->get('/buscar?q=silbato')->assertOk()->assertSee('Árbitros')->assertSee(route('arbitros.show', 'arbitro-de-prueba'), false);
        $this->get('/buscar?q=club%20de%20prueba')->assertOk()->assertSee('Clubes')->assertSee(route('clubes.show', 'club-de-prueba'), false);
        $this->get('/buscar?q=copa%20de')->assertOk()->assertSee('Copas')->assertSee('1 edición');
        // La cancha también por su ciudad.
        $this->get('/buscar?q=montevideo')->assertOk()->assertSee('Estadios')->assertSee('Parque de prueba');
    }

    public function test_primero_lo_que_empieza_con_lo_buscado(): void
    {
        $this->jugador('José', 'Buruca');

        // «uru»: el rival empieza así, el jugador sólo lo contiene. El grupo del rival sube.
        $this->get('/buscar?q=uru')->assertOk()
            ->assertSeeInOrder(['Rivales', 'Uruguay de prueba', 'Jugadores', 'José Buruca'])
            ->assertSee('uy.svg', false);
    }

    public function test_los_estados_vacios_y_lo_que_no_se_indexa(): void
    {
        $this->get('/buscar')->assertOk()->assertSee('Escribí qué buscás')
            ->assertSee('<meta name="robots" content="noindex, follow">', false);
        $this->get('/buscar?q=a')->assertOk()->assertSee('Escribí qué buscás');
        $this->get('/buscar?q=zzzz')->assertOk()->assertSee('Nada coincide con «zzzz»');
        // Los comodines de LIKE se buscan como texto, no traen todo.
        $this->get('/buscar?q=%25%25')->assertOk()->assertSee('Nada coincide con «%%»');
        $this->get('/buscar?q%5B%5D=x')->assertOk()->assertSee('Escribí qué buscás');
    }

    public function test_las_sugerencias_son_pocas_por_grupo_y_llevan_a_todos(): void
    {
        foreach (['Ana', 'Beto', 'Ciro', 'Dani', 'Eli'] as $nombre) {
            $this->jugador($nombre, 'Brown');
        }

        $html = $this->get('/buscar/sugerencias?q=brown')->assertOk()
            ->assertSee('role="listbox"', false)->assertSee('id="sa-buscador-lista"', false)
            ->assertSee('Ver los 5 resultados')->assertSee(route('buscar', ['q' => 'brown']), false)
            ->getContent();
        $this->assertSame(4 + 1, substr_count($html, 'role="option"'));

        $this->get('/buscar/sugerencias?q=zzzz')->assertOk()->assertSee('Nada coincide con «zzzz».');
        $this->assertSame('', trim($this->get('/buscar/sugerencias?q=b')->getContent()));
    }

    public function test_el_campo_esta_en_la_barra_de_todas_las_paginas(): void
    {
        foreach (['/', '/partidos', '/fuentes'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('<form class="sa-buscador" role="search" method="get" action="'.route('buscar').'"', false)
                ->assertSee('role="combobox"', false);
        }
    }
}
