<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Person;
use App\Models\Source;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ⭐ LAS PÁGINAS DE PARTIDOS (chunk 1.3): /partidos, /partidos/{año} y /partido/{slug}.
 *
 * Con la base vacía, cada página dice qué falta. Con partidos de prueba (sólo en `seleccion_test`,
 * con nombres que no se confunden con datos reales), se ven completos.
 */
class PartidosTest extends TestCase
{
    use RefreshDatabase;

    public function test_con_la_base_vacia_cada_pagina_dice_que_falta(): void
    {
        $this->get('/partidos')->assertOk()->assertSee('Todavía no hay partidos cargados');
        $this->get('/partidos/1902')->assertOk()->assertSee('No hay partidos cargados de 1902');
        $this->get('/partidos?categoria=sub-20')->assertOk()->assertSee('Todavía no hay partidos de la categoría Sub-20');
    }

    public function test_lo_que_no_existe_es_un_404(): void
    {
        $this->get('/partidos/1800')->assertNotFound();
        $this->get('/partidos/2999')->assertNotFound();
        $this->get('/partidos?categoria=no-existe')->assertNotFound();
        $this->get('/partido/no-existe')->assertNotFound();
    }

    public function test_un_partido_de_prueba_se_ve_en_el_indice_en_su_anio_y_en_su_ficha(): void
    {
        $partido = $this->partido(['slug' => 'partido-de-prueba', 'played_on' => '1950-07-20', 'argentina_goals' => 2, 'rival_goals' => 1]);

        $fuente = Source::create(['type' => 'sitio', 'title' => 'Fuente de prueba', 'author' => 'Autor de prueba', 'url' => 'https://example.org/fuente']);
        $partido->factSources()->create(['source_id' => $fuente->id, 'field' => 'result']);

        $jugador = Person::create(['slug' => 'jugador-de-prueba', 'first_name' => 'Jugador', 'last_name' => 'De Prueba']);
        $partido->lineupEntries()->create([
            'team_id' => $partido->argentina_team_id, 'person_id' => $jugador->id, 'raw_name' => 'J.De Prueba',
            'source_club' => 'Club de prueba', 'role' => 'titular', 'source_order' => 1, 'captain' => true,
        ]);
        $partido->events()->create(['team_id' => $partido->argentina_team_id, 'person_id' => $jugador->id, 'raw_name' => 'J.De Prueba', 'type' => 'gol', 'minute' => 10]);
        $partido->events()->create(['team_id' => $partido->argentina_team_id, 'person_id' => $jugador->id, 'raw_name' => 'J.De Prueba', 'type' => 'gol']);
        $partido->events()->create(['team_id' => $partido->rival_team_id, 'raw_name' => 'Goleador Rival de prueba', 'type' => 'gol']);

        // Tanda 5 del estilo: el índice, en un recuadro con su cifra; el año, con la cabecera de las fichas.
        $this->get('/partidos')->assertOk()
            ->assertSee('1950')
            ->assertSee('1 victoria')
            ->assertSee('1 partido en 1 año')
            ->assertSee(route('partidos.anio', 1950), false);

        $this->get('/partidos/1950')->assertOk()
            ->assertSee('class="sa-cabecera"', false)
            ->assertSeeInOrder(['partido oficial', '>1<', 'ganados, empatados, perdidos', '>1-0-0<', 'goles a favor y en contra', '>2-1<'], false)
            ->assertSee('Partidos oficiales')
            ->assertDontSee('Partidos no oficiales')
            ->assertSee('Rival de prueba')
            ->assertSee('20/07/1950')
            ->assertSee(route('partidos.show', 'partido-de-prueba'), false);

        $this->get('/partido/partido-de-prueba')->assertOk()
            ->assertSeeInOrder(['Argentina de prueba', '2', '–', '1', 'Rival de prueba'], false)
            // Una línea por goleador: con un minuto y otro sin, dice cuántos.
            ->assertSee('Jugador De Prueba')
            ->assertSee('(2)')
            ->assertSee('Goleador Rival de prueba')
            // La formación, con el club que da la fuente; la del rival, que falta.
            ->assertSee('· Club de prueba')
            ->assertSee('Formación sin cargar')
            // La cabecera con el marcador (✔ Nico, 2026-12-29): la ciudad en la línea de la fecha; lo que
            // no se sabe no se dibuja, y un oficial no lo aclara.
            ->assertSee('class="sa-marcador"', false)
            ->assertSee('20/07/1950 · Ciudad de prueba')
            ->assertDontSee('Sin dato')
            ->assertDontSee('No oficial')
            ->assertDontSee('Criterio de prueba')
            // La fuente con su autor visible y lo que respalda.
            ->assertSee('Fuente de prueba')
            ->assertSee('por Autor de prueba')
            ->assertSee('· resultado');
    }

    public function test_el_local_se_muestra_solo_si_la_fuente_lo_dice(): void
    {
        $sinLocal = $this->partido(['slug' => 'sin-local-de-prueba', 'played_on' => '1950-01-10']);
        $conLocal = $this->partido(['slug' => 'con-local-de-prueba', 'played_on' => '1950-02-10']);
        $conLocal->update(['home_team_id' => $conLocal->rival_team_id]);

        $this->get('/partido/sin-local-de-prueba')->assertOk()->assertDontSee('>Local</dt>', false);
        $this->get('/partido/con-local-de-prueba')->assertOk()->assertSee('>Local</dt>', false);
        $this->get('/partidos/1950')->assertSee('Rival de prueba, de local');
    }

    public function test_los_no_oficiales_van_aparte_y_no_cuentan_en_el_balance(): void
    {
        $this->partido(['slug' => 'no-oficial-de-prueba', 'played_on' => '1950-05-01', 'argentina_goals' => 5, 'rival_goals' => 0, 'official' => false, 'official_basis' => 'No oficial de prueba']);

        $this->get('/partidos')->assertSee('1 no oficial')->assertSee('sin resultados oficiales')->assertDontSee('1 victoria');
        $this->get('/partidos/1950')->assertSee('Partidos no oficiales')->assertDontSee('Partidos oficiales');
        // El criterio queda en la base pero no se muestra (✔ Nico, 2026-11-29).
        $this->get('/partido/no-oficial-de-prueba')->assertSee('No oficial')->assertDontSee('No oficial de prueba');
    }

    public function test_el_indice_va_del_anio_mas_nuevo_al_mas_viejo(): void
    {
        $this->partido(['slug' => 'viejo-de-prueba', 'played_on' => '1930-05-01']);
        $this->partido(['slug' => 'nuevo-de-prueba', 'played_on' => '1990-05-01']);

        $this->get('/partidos')->assertSeeInOrder(['/partidos/1990', '/partidos/1930'], false);
    }

    public function test_de_un_partido_del_que_solo_se_sabe_el_anio_no_se_inventa_el_dia(): void
    {
        $this->partido(['slug' => 'solo-anio-de-prueba', 'played_on' => '1950-01-01', 'date_precision' => 'ano']);

        $this->get('/partidos/1950')->assertSee('1950')->assertDontSee('01/01/1950');
        $this->get('/partido/solo-anio-de-prueba')->assertDontSee('01/01/1950')->assertSee('resultado sin dato');
    }

    public function test_las_flechas_saltean_los_anios_sin_partidos(): void
    {
        $this->partido(['slug' => 'a-de-prueba', 'played_on' => '1950-03-01']);
        $this->partido(['slug' => 'b-de-prueba', 'played_on' => '1953-03-01']);

        $this->get('/partidos/1950')->assertSee(route('partidos.anio', 1953), false)->assertSee('aria-label="Año siguiente: 1953"', false)
            ->assertDontSee('rel="prev"', false);
        $this->get('/partidos/1953')->assertSee(route('partidos.anio', 1950), false)->assertDontSee('rel="next"', false);
    }

    public function test_la_ficha_lleva_al_partido_anterior_y_al_siguiente_del_mismo_tipo(): void
    {
        $this->partido(['slug' => 'oficial-1-de-prueba', 'played_on' => '1950-03-01']);
        $this->partido(['slug' => 'no-oficial-de-prueba', 'played_on' => '1950-04-01', 'official' => false, 'official_basis' => 'No oficial']);
        $this->partido(['slug' => 'oficial-2-de-prueba', 'played_on' => '1950-05-01']);
        $this->partido(['slug' => 'oficial-3-de-prueba', 'played_on' => '1950-05-01']); // el mismo día: va después

        // ✔ Nico, 2026-12-29: de un oficial al oficial de antes y al de después, salteando el no oficial.
        $this->get('/partido/oficial-2-de-prueba')->assertOk()
            ->assertSee(route('partidos.show', 'oficial-1-de-prueba'), false)
            ->assertSee(route('partidos.show', 'oficial-3-de-prueba'), false)
            ->assertDontSee(route('partidos.show', 'no-oficial-de-prueba'), false)
            ->assertSee('Partido anterior: Rival de prueba, 01/03/1950');
        $this->get('/partido/oficial-1-de-prueba')->assertDontSee('rel="prev"', false)->assertSee('rel="next"', false);
        // El no oficial no tiene otro no oficial: sin flechas.
        $this->get('/partido/no-oficial-de-prueba')->assertDontSee('sa-cabecera__vecinos', false);
    }

    public function test_el_selector_de_categoria_aparece_solo_con_mas_de_una_y_filtra(): void
    {
        $this->partido(['slug' => 'mayor-de-prueba', 'played_on' => '1950-03-01']);

        $this->get('/partidos')->assertDontSee('id="sa-categoria"', false);

        $sub20 = Team::create(['slug' => 'sub20-de-prueba', 'name' => 'Argentina Sub-20 de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'sub_20']);
        $this->partido(['slug' => 'sub20-partido-de-prueba', 'played_on' => '1960-03-01', 'argentina_team_id' => $sub20->id]);

        $this->get('/partidos')->assertSee('id="sa-categoria"', false)->assertSee('Sub-20')
            ->assertSee('1950')->assertDontSee('1960');
        $this->get('/partidos?categoria=sub-20')->assertOk()->assertSee('Partidos · Sub-20')
            ->assertSee('1960')->assertDontSee('1950');
        $this->get('/partidos/1960?categoria=sub-20')->assertOk()->assertSee('Argentina Sub-20 de prueba');
    }

    private function partido(array $datos): Game
    {
        $argentina = Team::firstOrCreate(['slug' => 'argentina-de-prueba'], ['name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor']);
        $rival = Team::firstOrCreate(['slug' => 'rival-de-prueba'], ['name' => 'Rival de prueba', 'kind' => 'seleccion', 'country' => 'ZZ', 'category' => 'mayor']);
        $competencia = Competition::firstOrCreate(['slug' => 'competencia-de-prueba'], ['name' => 'Competencia de prueba', 'type' => 'amistoso']);
        $edicion = CompetitionEdition::firstOrCreate(['slug' => 'edicion-de-prueba'], ['competition_id' => $competencia->id, 'year_start' => 1950, 'label' => 'Edición de prueba']);

        return Game::create($datos + [
            'competition_edition_id' => $edicion->id,
            'argentina_team_id' => $argentina->id,
            'rival_team_id' => $rival->id,
            'city' => 'Ciudad de prueba',
            'official' => true,
            'official_basis' => 'Criterio de prueba',
        ]);
    }
}
