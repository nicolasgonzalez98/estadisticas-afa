<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\FactSource;
use App\Models\Game;
use App\Models\Source;
use App\Models\Team;
use App\Support\RegistroDeFuentes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** /fuentes (2026-12-29, ✔ Nico: «seguí con fuentes»): cada fuente con su autor y su licencia, por sitio. */
class FuentesTest extends TestCase
{
    use RefreshDatabase;

    private CompetitionEdition $edicion;

    /** @var array<int, Game> */
    private array $partidos = [];

    protected function setUp(): void
    {
        parent::setUp();
        $argentina = Team::create(['slug' => 'argentina-de-prueba', 'name' => 'Argentina de prueba', 'kind' => 'seleccion', 'country' => 'AR', 'category' => 'mayor']);
        $rival = Team::create(['slug' => 'rival-de-prueba', 'name' => 'Rival de prueba', 'kind' => 'seleccion', 'country' => 'UY', 'category' => 'mayor']);
        $competencia = Competition::create(['slug' => 'copa-de-prueba', 'name' => 'Copa de prueba', 'type' => 'copa_bilateral']);
        $this->edicion = CompetitionEdition::create(['slug' => 'copa-de-prueba-1910', 'competition_id' => $competencia->id, 'year_start' => 1910, 'label' => 'Copa de prueba 1910']);

        foreach (['1910-01-01', '1910-02-01', '1910-03-01', '1910-04-01'] as $i => $fecha) {
            $this->partidos[] = Game::create([
                'slug' => 'p'.($i + 1), 'played_on' => $fecha, 'competition_edition_id' => $this->edicion->id,
                'argentina_team_id' => $argentina->id, 'rival_team_id' => $rival->id, 'city' => 'Ciudad de prueba',
                'argentina_goals' => 1, 'rival_goals' => 0, 'official' => true, 'official_basis' => 'Criterio de prueba',
            ]);
        }
    }

    private function cita(Source $fuente, Game|CompetitionEdition $sujeto, ?string $campo = null): void
    {
        FactSource::create(['source_id' => $fuente->id, 'subject_type' => $sujeto->getMorphClass(),
            'subject_id' => $sujeto->id, 'field' => $campo]);
    }

    public function test_las_fuentes_van_por_sitio_con_su_autor_y_su_licencia(): void
    {
        [$p1, $p2, $p3] = $this->partidos;

        $rsssf = Source::create(['type' => 'sitio', 'title' => 'RSSSF — Página de prueba', 'author' => 'Autor de prueba',
            'url' => 'https://www.rsssf.org/tablesa/prueba.html', 'license_checked_on' => '2026-11-14',
            'license_text' => 'You are free to copy this document provided that proper acknowledgement is given to the author.']);
        foreach ([$p1, $p2, $p3] as $p) {
            $this->cita($rsssf, $p);
        }

        // Dos fichas sueltas de un partido, mismo autor y sin licencia: un solo renglón con las fechas.
        foreach ([[$p2, 'b', '2026-12-10'], [$p1, 'a', '2026-12-09']] as [$p, $letra, $revisada]) {
            $ficha = Source::create(['type' => 'sitio', 'title' => 'AUF — Ficha '.$letra, 'attribution' => 'Asociación de prueba',
                'url' => 'https://www.auf.org.uy/'.$letra.'/', 'license_checked_on' => $revisada]);
            $this->cita($ficha, $p, 'referee');
        }

        $libro = Source::create(['type' => 'libro', 'title' => 'Libro de prueba', 'author' => 'Escritor de prueba']);
        $this->cita($libro, $p1, 'events');
        $this->cita($libro, $p1, 'lineup_argentina');
        $this->cita($libro, $p2, 'date');

        $wiki = Source::create(['type' => 'sitio', 'title' => 'Wikipedia (español) — Artículo de prueba',
            'url' => 'https://es.wikipedia.org/wiki/Prueba', 'attribution' => 'Colaboradores de Wikipedia']);
        $this->cita($wiki, $this->edicion, 'champion');

        $html = $this->get('/fuentes')->assertOk()
            ->assertSee('Créditos')->assertSee('5 fuentes')
            // Del grupo que respalda más partidos al que menos; los empatados, por nombre.
            ->assertSeeInOrder(['>RSSSF</abbr>', 'Asociación Uruguaya de Fútbol', 'Libros y revistas', 'Wikipedia'], false)
            // El título sin el nombre del sitio adelante, enlazado afuera, con el autor a la vista.
            ->assertSee('<span class="sa-fuentes__texto">Página de prueba</span>', false)
            ->assertSee('href="https://www.rsssf.org/tablesa/prueba.html"', false)
            ->assertSee('· por Autor de prueba')
            ->assertSee('Licencia: You are free to copy this document')->assertSee('Leída el 14/11/2026.')
            // Las fichas, juntas y por fecha.
            ->assertSee('Fichas de los partidos')->assertSee('· por Asociación de prueba')
            ->assertSeeInOrder(['01/01/1910', '01/02/1910'])
            ->assertSee('title="AUF — Ficha a"', false)
            ->assertSee('No publican aviso de licencia · Revisadas entre el 09/12/2026 y el 10/12/2026.')
            // El libro: sin enlace, con lo que respalda en el orden en que se lee.
            ->assertSee('<span class="sa-fuentes__titulo">Libro de prueba</span>', false)
            ->assertSee('Fecha, formación de Argentina y goles')
            // Wikipedia: el idioma se queda, y la edición enlaza a su página.
            ->assertSee('Artículo de prueba (español)')
            ->assertSee('href="'.route('copas.edicion', ['copa-de-prueba', 1910]).'"', false)
            // El partido 4 no tiene ninguna fuente.
            ->assertSee('De 1 partido todavía no tenemos la fuente cargada.')
            ->getContent();

        // Un renglón por fuente, salvo las dos fichas, que van en uno.
        $this->assertSame(4, substr_count($html, 'class="sa-fuentes__fila"'));
        $this->assertStringNotContainsString('RSSSF — Página de prueba', $html);
    }

    public function test_el_titulo_pierde_el_prefijo_del_sitio_y_conserva_el_idioma(): void
    {
        $this->assertSame('Copa Newton', RegistroDeFuentes::titulo('RSSSF — Copa Newton', 'RSSSF'));
        $this->assertSame('Un partido (inglés)', RegistroDeFuentes::titulo('Wikipedia (inglés) — Un partido', 'Wikipedia'));
        $this->assertSame('Copa Lipton', RegistroDeFuentes::titulo('Copa Lipton', 'RSSSF'));
        $this->assertSame('Otro — Título', RegistroDeFuentes::titulo('Otro — Título', 'RSSSF'));
        $this->assertSame('rsssf.org', RegistroDeFuentes::sitio('https://www.rsssf.org/x.html'));
        $this->assertSame('wikipedia.org', RegistroDeFuentes::sitio('https://es.wikipedia.org/wiki/X'));
        $this->assertSame('ejemplo.com', RegistroDeFuentes::sitio('https://www.ejemplo.com/'));
        $this->assertSame('', RegistroDeFuentes::sitio(null));
    }

    public function test_sin_fuentes_muestra_el_estado_vacio(): void
    {
        Game::query()->delete();

        $this->get('/fuentes')->assertOk()
            ->assertSee('El archivo no tiene ninguna fuente')
            ->assertDontSee('todavía no tenemos la fuente');
    }
}
