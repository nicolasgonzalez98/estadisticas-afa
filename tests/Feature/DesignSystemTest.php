<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * El Design System (/estilo), copiado de Archivo Quemero.
 *
 * Existe para que la consistencia sea VERIFICABLE y no una promesa. Cuida que la página no se
 * rompa con la base vacía, que no haya estilos inline, que la paleta sea la elegida y, sobre todo,
 * que NINGUNA clase llegue a una página sin pasar antes por /estilo (el trinquete de Archivo
 * Quemero, que nació de un buscador que salió con el estilo crudo del navegador).
 */
class DesignSystemTest extends TestCase
{
    public function test_la_pagina_de_estilo_carga_con_la_base_vacia(): void
    {
        $this->get('/estilo')
            ->assertOk()
            ->assertSee('Design System')
            ->assertSee('La base está vacía', false)
            ->assertSee('Componente: estado vacío', false)
            ->assertSee('Componente: paginación', false);
    }

    public function test_la_pagina_de_estilo_no_existe_en_produccion(): void
    {
        $this->app['env'] = 'production';

        $this->get('/estilo')->assertNotFound();
    }

    public function test_la_paleta_es_azul_noche(): void
    {
        // ✔ Nico, 2026-11-13 («me gusta mas la 2»). Si alguien la cambia, que sea a propósito.
        $raiz = $this->bloque(':root');

        $this->assertStringContainsString('--sa-accent: #174a7e', $raiz);
        $this->assertStringContainsString('--sa-masthead-bg: #0b2545', $raiz);
        $this->assertStringContainsString('--sa-masthead-stripe: #74acdf', $raiz);
    }

    public function test_el_celeste_nunca_es_color_de_texto(): void
    {
        // Mide 2,41:1 sobre blanco: sólo puede ser raya o relleno.
        $css = file_get_contents(public_path('css/site.css'));

        $this->assertDoesNotMatchRegularExpression('/(?<![-\w])color:\s*(var\(--sa-masthead-stripe\)|#74acdf)/i', $css);
    }

    public function test_los_dos_temas_oscuros_dicen_lo_mismo(): void
    {
        // El oscuro va dos veces (por preferencia del sistema y por elección con el botón): si las
        // dos listas se separan, el sitio cambia según cómo se llegó al tema.
        $css = file_get_contents(public_path('css/site.css'));

        preg_match('/@media \(prefers-color-scheme: dark\)\s*\{\s*:root:not\(\[data-theme="light"\]\)\s*\{([^}]*)\}/', $css, $sistema);
        $elegido = $this->bloque(':root[data-theme="dark"]');

        $this->assertNotEmpty($sistema);
        $this->assertSame($this->tokens($sistema[1]), $this->tokens($elegido));
    }

    public function test_la_banda_no_usa_el_azul_de_los_enlaces(): void
    {
        // De noche el acento se aclara para leerse como enlace: si la banda lo usara de fondo,
        // el texto blanco encima dejaría de leerse. La banda tiene su propio token.
        $regla = $this->bloque('.sa-masthead');

        $this->assertStringContainsString('var(--sa-masthead-bg)', $regla);
        $this->assertStringNotContainsString('var(--sa-accent)', $regla);
    }

    public function test_no_queda_nada_de_huracan_en_el_sitio(): void
    {
        foreach (['/', '/estilo'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertStringNotContainsStringIgnoringCase('huracán', $html, $url);
            $this->assertStringNotContainsString('aq-', $html, $url);
        }

        // /estilo nombra a Archivo Quemero a propósito (cuenta de dónde sale el sistema); el sitio
        // público, no.
        $this->assertStringNotContainsStringIgnoringCase('quemero', strip_tags($this->get('/')->getContent()));
    }

    public function test_las_vistas_no_tienen_estilos_inline(): void
    {
        $conInline = array_filter($this->vistas(), fn ($v) => str_contains(file_get_contents($v), 'style="'));

        $this->assertSame([], array_values($conInline), 'Estas vistas tienen estilos inline.');
    }

    /**
     * ⭐ NADA LLEGA A UNA PÁGINA SI ANTES NO PASÓ POR `/estilo`. Acá arranca sin deuda: la lista de
     * excepciones de Archivo Quemero no se copió, así que cualquier clase nueva rompe la suite hasta
     * que se muestre en /estilo.
     */
    public function test_toda_clase_del_sistema_esta_en_la_pagina_de_estilo(): void
    {
        $usadas = [];

        foreach ($this->vistas() as $vista) {
            if (basename($vista) !== 'estilo.blade.php') {
                $usadas = array_merge($usadas, $this->clasesDe(file_get_contents($vista)));
            }
        }

        $enEstilo = $this->clasesDe($this->get('/estilo')->assertOk()->getContent());
        $afuera = array_values(array_diff(array_unique($usadas), $enEstilo));

        $this->assertSame([], $afuera, 'Estas clases se usan en una página y no están en /estilo: '
            .implode(', ', $afuera).'. Mostralas ahí (con sus estados) antes de usarlas.');
    }

    public function test_cada_clase_de_las_vistas_existe_en_el_css(): void
    {
        $css = file_get_contents(public_path('css/site.css'));
        $usadas = [];

        foreach ($this->vistas() as $vista) {
            $usadas = array_merge($usadas, $this->clasesDe(file_get_contents($vista)));
        }

        $sinRegla = array_values(array_filter(array_unique($usadas), fn ($c) => ! preg_match('/\.'.preg_quote($c, '/').'(?![\w-])/', $css)));

        $this->assertSame([], $sinRegla, 'Clases sin regla en site.css: '.implode(', ', $sinRegla));
    }

    /** El contenido entre llaves de la primera regla con ese selector. */
    private function bloque(string $selector): string
    {
        $css = file_get_contents(public_path('css/site.css'));
        preg_match('/(?:^|\n)'.preg_quote($selector, '/').'\s*\{([^}]*)\}/', $css, $m);

        $this->assertNotEmpty($m, "No se encontró la regla {$selector}.");

        return $m[1];
    }

    /** @return array<string, string> token => valor, sin comentarios. */
    private function tokens(string $bloque): array
    {
        $bloque = preg_replace('#/\*.*?\*/#s', '', $bloque);
        preg_match_all('/(--sa-[\w-]+):\s*([^;]+);/', $bloque, $m);

        $tokens = array_combine($m[1], array_map('trim', $m[2]));
        ksort($tokens);

        return $tokens;
    }

    /** Las clases `sa-` que un HTML (o un Blade) escribe en un atributo `class`. */
    private function clasesDe(string $contenido): array
    {
        preg_match_all('/class="([^"]*)"/', $contenido, $m);

        $clases = [];

        foreach ($m[1] as $atributo) {
            foreach (preg_split('/\s+/', $atributo) as $clase) {
                // Se saltean las que el Blade arma en tiempo de ejecución (`sa-swatch--{{ $x }}`).
                if (str_starts_with($clase, 'sa-') && ! str_contains($clase, '{') && ! str_ends_with($clase, '--')) {
                    $clases[] = $clase;
                }
            }
        }

        return array_values(array_unique($clases));
    }

    /** @return array<int, string> */
    private function vistas(): array
    {
        return array_merge(
            glob(resource_path('views/**/*.blade.php')),
            glob(resource_path('views/*.blade.php')),
        );
    }
}
