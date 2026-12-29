<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Person;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** /jugador/{slug}: la ficha de un jugador (chunk 1.5, la opción C que eligió Nico). */
class JugadorTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_ficha_muestra_cifras_ficha_tecnica_y_partidos(): void
    {
        $argentina = Team::create(['slug' => 'argentina-de-prueba', 'name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor']);
        $rival = Team::create(['slug' => 'rival-de-prueba', 'name' => 'Rival de prueba', 'kind' => 'seleccion', 'country' => 'ZZ', 'category' => 'mayor']);
        $club = Team::create(['slug' => 'club-de-prueba', 'name' => 'Club de prueba', 'kind' => 'club']);
        $competencia = Competition::create(['slug' => 'copa-de-prueba', 'name' => 'Copa de prueba', 'type' => 'copa_bilateral']);
        $edicion = CompetitionEdition::create(['slug' => 'copa-de-prueba-1910', 'competition_id' => $competencia->id, 'year_start' => 1910, 'label' => 'Copa de prueba 1910']);
        $jugador = Person::create(['slug' => 'jugador-de-prueba', 'first_name' => 'Jugador', 'last_name' => 'De Prueba', 'nickname' => 'Pruebita']);

        $partido = fn (string $slug, string $fecha, int $a, int $r, bool $oficial) => Game::create([
            'slug' => $slug, 'played_on' => $fecha, 'competition_edition_id' => $edicion->id,
            'argentina_team_id' => $argentina->id, 'rival_team_id' => $rival->id, 'city' => 'Ciudad de prueba',
            'argentina_goals' => $a, 'rival_goals' => $r, 'official' => $oficial, 'official_basis' => 'Criterio de prueba',
        ]);
        foreach ([$partido('p1', '1910-05-01', 2, 0, true), $partido('p2', '1911-05-01', 1, 1, true), $partido('p3', '1911-06-01', 0, 3, false)] as $p) {
            $p->lineupEntries()->create(['team_id' => $argentina->id, 'person_id' => $jugador->id, 'raw_name' => 'J. De Prueba',
                'source_club' => 'Club de prueba', 'source_club_team_id' => $club->id, 'role' => 'titular', 'source_order' => 1]);
        }
        Game::where('slug', 'p1')->first()->events()->create(['team_id' => $argentina->id, 'person_id' => $jugador->id, 'raw_name' => 'J. De Prueba', 'type' => 'gol']);

        $this->get('/jugador/jugador-de-prueba')->assertOk()
            ->assertSee('Jugador «Pruebita» De Prueba')
            ->assertSee('Representó a: <a href="'.route('clubes.show', 'club-de-prueba').'">Club de prueba</a>', false)   // a la ficha del club
            ->assertSee('partidos oficiales')
            ->assertSee('1-1-0')            // ganados, empatados, perdidos (el no oficial no cuenta)
            ->assertSee('1910–1911')
            ->assertSee('Copa de prueba')
            // ✔ Nico (2026-12-28): lo que falta va junto en una sola fila, y el fallecimiento cuenta
            // como dato que falta porque jugó antes de 1930.
            ->assertSee('Nacimiento, fallecimiento y puesto')
            ->assertSee('Además jugó 1 no oficial, que no cuenta en las cifras.')
            // Sus partidos, por año (2 años, cerrados), con su club y sus goles al pie de la fila.
            ->assertSee('class="sa-anio"', false)
            ->assertSee('Club de prueba · 1 gol')
            // Sin foto, sin píldora y sin la fila «Total» que repetía las cifras.
            ->assertDontSee('Sin foto')
            ->assertDontSee('Ganó')
            ->assertDontSee('Total');
    }

    public function test_quien_no_jugo_para_argentina_no_tiene_ficha(): void
    {
        Person::create(['slug' => 'arbitro-de-prueba', 'first_name' => 'Árbitro', 'last_name' => 'De Prueba']);

        $this->get('/jugador/arbitro-de-prueba')->assertNotFound();
        $this->get('/jugador/no-existe')->assertNotFound();
    }
}
