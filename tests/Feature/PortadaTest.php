<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Person;
use App\Models\Team;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PortadaTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_portada_carga_con_la_base_vacia_y_lo_dice(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Selección Argentina')
            ->assertSee('Todavía no hay partidos cargados');
    }

    public function test_con_partidos_cada_seccion_lleva_su_cifra(): void
    {
        // La portada nueva (✔ Nico, 2026-12-29: «Secciones con su cifra»). Un oficial con Uruguay (cancha,
        // árbitro, un jugador con un gol) y un no oficial con un club, sin nada más.
        $argentina = Team::create(['slug' => 'argentina-de-prueba', 'name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor']);
        $uruguay = Team::create(['slug' => 'uruguay-de-prueba', 'name' => 'Uruguay de prueba', 'kind' => 'seleccion', 'country' => 'UY', 'category' => 'mayor']);
        $club = Team::create(['slug' => 'club-de-prueba', 'name' => 'Club de prueba', 'kind' => 'club', 'category' => 'mayor']);
        $competencia = Competition::create(['slug' => 'copa-de-prueba', 'name' => 'Copa de prueba', 'type' => 'copa_bilateral']);
        $edicion = CompetitionEdition::create(['slug' => 'copa-de-prueba-1902', 'competition_id' => $competencia->id, 'year_start' => 1902, 'label' => 'Copa de prueba 1902']);
        $cancha = Venue::create(['slug' => 'cancha-de-prueba', 'name' => 'Cancha de prueba', 'city' => 'Montevideo', 'country' => 'UY']);
        $arbitro = Person::create(['slug' => 'arbitro-de-prueba', 'first_name' => 'Árbitro', 'last_name' => 'De Prueba']);
        $jugador = Person::create(['slug' => 'jugador-de-prueba', 'first_name' => 'Jugador', 'last_name' => 'De Prueba']);
        $comun = ['competition_edition_id' => $edicion->id, 'argentina_team_id' => $argentina->id, 'city' => 'Montevideo', 'official_basis' => 'Criterio de prueba'];
        $oficial = Game::create($comun + ['slug' => 'p1', 'played_on' => '1902-07-20', 'rival_team_id' => $uruguay->id, 'argentina_goals' => 1, 'rival_goals' => 0,
            'official' => true, 'venue_id' => $cancha->id, 'referee_person_id' => $arbitro->id]);
        Game::create($comun + ['slug' => 'p2', 'played_on' => '1904-07-09', 'rival_team_id' => $club->id, 'argentina_goals' => 0, 'rival_goals' => 8, 'official' => false]);
        $oficial->lineupEntries()->create(['team_id' => $argentina->id, 'person_id' => $jugador->id, 'raw_name' => 'Jugador De Prueba', 'role' => 'titular',
            'source_club' => 'Club de prueba', 'source_club_team_id' => $club->id]);
        $oficial->events()->create(['team_id' => $argentina->id, 'person_id' => $jugador->id, 'raw_name' => 'Jugador De Prueba', 'type' => 'gol']);

        $html = $this->get('/')->assertOk()
            ->assertSee('Por ahora, los partidos de 1902 a 1904, cada uno con su fuente.')
            ->assertDontSee('Todavía no hay partidos cargados')
            ->getContent();
        $tarjetas = Str::between($html, '<ul class="sa-secciones">', '</ul>');
        $tarjeta = function (string $nombre, string $cifra, string $rotulo, ?string $detalle = null) use ($tarjetas): void {
            $patron = '/'.preg_quote($nombre, '/').'<\/span>\s*<span class="sa-secciones__cifra">'.$cifra.'<\/span>\s*'
                .'<span class="sa-secciones__rotulo">'.preg_quote($rotulo, '/').'<\/span>\s*'
                .($detalle ? '<span class="sa-secciones__detalle">'.preg_quote($detalle, '/').'<\/span>' : '<\/a>').'/u';
            $this->assertMatchesRegularExpression($patron, $tarjetas, $nombre);
        };

        $tarjeta('Partidos', '2', 'partidos', '1 oficial y 1 no oficial');
        $tarjeta('Copas', '1', 'competencia', '1 edición');
        $tarjeta('Jugadores', '1', 'jugador', 'que jugaron para Argentina');
        $tarjeta('Clubes', '1', 'club en partidos oficiales');
        $tarjeta('Rivales', '1', 'rival en partidos oficiales', 'y 1 sólo en no oficiales');
        $tarjeta('Goleadores', '1', 'goleador en partidos oficiales');
        $tarjeta('Árbitros', '1', 'árbitro en partidos oficiales');
        $tarjeta('Estadios', '1', 'cancha', 'en 1 país');
        // Con 8 secciones entran justas en dos filas de 4: Partidos no se estira (con 7, ocupaba dos columnas).
        $this->assertStringNotContainsString('sa-secciones__item--principal', $tarjetas);
        $this->assertStringContainsString('href="'.route('partidos.index').'"', $tarjetas);
        // Una sección sin página no tiene tarjeta (el menú ya la muestra apagada).
        $this->assertStringNotContainsString('Técnicos', $tarjetas);
    }

    public function test_el_pie_dice_que_el_sitio_no_es_oficial(): void
    {
        $this->get('/')->assertSee('Sitio no oficial, sin relación con la Asociación del Fútbol Argentino (AFA)', false);
    }

    public function test_el_menu_muestra_las_secciones_sin_enlazar_a_paginas_que_no_existen(): void
    {
        // Mientras no exista la página, la entrada se ve apagada y no es un enlace.
        $html = $this->get('/')->getContent();

        foreach (['Técnicos'] as $seccion) {
            $this->assertMatchesRegularExpression('/is-apagado"[^>]*>\s*'.preg_quote($seccion, '/').'\s*</u', $html, $seccion);
        }

        // Las que ya tienen página se encienden solas: Partidos (1.3), Copas, Jugadores y Rivales (2026-12-28),
        // Goleadores, Árbitros, Estadios, Clubes, Récords y Fuentes (2026-12-29).
        foreach (['partidos.index' => 'Partidos', 'copas.index' => 'Copas', 'jugadores.index' => 'Jugadores', 'rivales.index' => 'Rivales',
            'goleadores.index' => 'Goleadores', 'arbitros.index' => 'Árbitros', 'estadios.index' => 'Estadios', 'clubes.index' => 'Clubes',
            'records.index' => 'Récords y curiosidades', 'fuentes.index' => 'Fuentes'] as $ruta => $seccion) {
            $this->assertStringContainsString('href="'.route($ruta).'"', $html);
            $this->assertDoesNotMatchRegularExpression('/is-apagado"[^>]*>\s*'.$seccion.'\s*</u', $html);
        }
    }

    public function test_no_hay_escudo_ni_logo_de_la_afa(): void
    {
        // El sitio no es oficial y no puede parecerlo (CLAUDE.md).
        $this->get('/')->assertDontSee('escudo', false)->assertDontSee('logo-afa', false);
    }
}
