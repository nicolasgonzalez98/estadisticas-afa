<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortadaTest extends TestCase
{
    public function test_la_portada_carga_con_la_base_vacia_y_lo_dice(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Selección Argentina')
            ->assertSee('Todavía no hay partidos cargados');
    }

    public function test_el_pie_dice_que_el_sitio_no_es_oficial(): void
    {
        $this->get('/')->assertSee('Sitio no oficial, sin relación con la Asociación del Fútbol Argentino (AFA)', false);
    }

    public function test_el_menu_muestra_las_secciones_sin_enlazar_a_paginas_que_no_existen(): void
    {
        // Mientras no exista la página, la entrada se ve apagada y no es un enlace.
        $html = $this->get('/')->getContent();

        foreach (['Técnicos', 'Clubes', 'Récords y curiosidades', 'Fuentes'] as $seccion) {
            $this->assertMatchesRegularExpression('/is-apagado"[^>]*>\s*'.preg_quote($seccion, '/').'\s*</u', $html, $seccion);
        }

        // Las que ya tienen página se encienden solas: Partidos (1.3), Copas, Jugadores y Rivales (2026-12-28),
        // Goleadores, Árbitros y Estadios (2026-12-29).
        foreach (['partidos.index' => 'Partidos', 'copas.index' => 'Copas', 'jugadores.index' => 'Jugadores', 'rivales.index' => 'Rivales',
            'goleadores.index' => 'Goleadores', 'arbitros.index' => 'Árbitros', 'estadios.index' => 'Estadios'] as $ruta => $seccion) {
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
