<?php

namespace Tests\Feature;

use App\Console\Commands\CargarMapa;
use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Person;
use App\Models\Source;
use App\Models\Team;
use App\Support\CargaDeMapa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

/**
 * ⭐ LA CARGA DE UN MAPA (`App\Support\CargaDeMapa` y `seleccion:cargar`).
 *
 * Con un mapa sintético (nombres «de prueba», copia de la fuente en una carpeta temporal): en seco no
 * escribe, carga todo lo que el mapa trae y nada más, no duplica, se niega si la copia cambió o si
 * hay un posible homónimo, y se deshace. Y, si están las copias de RSSSF en esta compu, carga el mapa
 * real de 1901-1904 en `seleccion_test` y mira la ficha.
 */
class CargaDeMapaTest extends TestCase
{
    use RefreshDatabase;

    private string $carpeta;

    protected function setUp(): void
    {
        parent::setUp();

        $this->carpeta = sys_get_temp_dir().'/seleccion-copias-'.uniqid();
        mkdir($this->carpeta.'/prueba', 0755, true);
        file_put_contents($this->carpeta.'/prueba/fuente.html', '<p>Copia de prueba</p>');
    }

    protected function tearDown(): void
    {
        @unlink($this->carpeta.'/prueba/fuente.html');
        @rmdir($this->carpeta.'/prueba');
        @rmdir($this->carpeta);

        parent::tearDown();
    }

    public function test_en_seco_dice_que_haria_y_no_escribe_nada(): void
    {
        $plan = (new CargaDeMapa($this->mapa(), $this->carpeta))->plan();

        $this->assertCount(2, $plan['partidos']);
        $this->assertContains('Jugador De Prueba', $plan['nuevos']['personas']);
        $this->assertContains('Club De Prueba FC (club)', $plan['nuevos']['equipos']);
        $this->assertSame(0, Game::count());
        $this->assertSame(0, Person::count());
    }

    public function test_carga_lo_que_trae_el_mapa_y_nada_mas(): void
    {
        $carga = new CargaDeMapa($this->mapa(), $this->carpeta);
        $carga->escribir();

        $this->assertSame(2, Game::count());

        $partido = Game::with(['lineupEntries', 'events', 'factSources.source', 'externalRefs', 'venue', 'argentina', 'rival'])
            ->where('slug', '1950-07-01-rival-de-prueba')->sole();

        $this->assertSame('ano', Game::where('slug', '1951-rival-de-prueba')->value('date_precision'));
        $this->assertTrue($partido->argentina->isArgentina());
        $this->assertNull($partido->home_team_id, 'La fuente no dice quién fue local');
        $this->assertNull($partido->argentina_coach_person_id, 'La fuente no da el DT');
        $this->assertSame('Ciudad de prueba', $partido->city);
        $this->assertSame('Cancha de prueba', $partido->venue->name);
        $this->assertSame('Nota de prueba', $partido->notes);
        $this->assertNull($partido->rival->country, 'El país de un club no se deduce de la ciudad');

        // La formación de Argentina con persona y club; la del rival en filas, sin ficha.
        $argentinos = $partido->lineupEntries->where('team_id', $partido->argentina_team_id);
        $this->assertSame(['Jugador DE PRUEBA', 'Otro Jugador DE PRUEBA'], $argentinos->pluck('raw_name')->all());
        $this->assertSame('Club De Prueba FC', $argentinos->first()->source_club);
        $this->assertNotNull($argentinos->first()->source_club_team_id);
        $this->assertSame(['Jugador', 'De Prueba'], [Person::first()->first_name, Person::first()->last_name]);
        $this->assertSame(['A.Rival', 'B.Rival', 'C.Rival'], $partido->lineupEntries->where('team_id', $partido->rival_team_id)->pluck('raw_name')->values()->all());
        $this->assertTrue($partido->lineupEntries->where('team_id', $partido->rival_team_id)->every(fn ($l) => $l->person_id === null));

        // «A.Rival (2)» son dos goles, sin minuto.
        $this->assertSame(2, $partido->events->where('raw_name', 'A.Rival')->count());
        $this->assertTrue($partido->events->every(fn ($e) => $e->minute === null));

        // Las fuentes: el renglón literal respalda el partido; el detalle, formaciones, goles y cancha.
        $this->assertSame('renglón literal de prueba', $partido->factSources->firstWhere('field', null)->stated_value);
        $this->assertEqualsCanonicalizing(['lineups', 'events', 'venue'], $partido->factSources->pluck('field')->filter()->values()->all());
        $this->assertSame('Licencia de prueba', Source::first()->license_text);
        $this->assertSame(hash_file('sha256', $this->carpeta.'/prueba/fuente.html'), DB::table('source_snapshots')->value('content_sha256'));
        $this->assertSame('5', $partido->externalRefs->sole()->external_id);

        $this->assertSame(1, Competition::count());
        $this->assertSame(['amistosos-1950', 'amistosos-1951'], CompetitionEdition::orderBy('slug')->pluck('slug')->all());
    }

    public function test_correrla_otra_vez_no_duplica(): void
    {
        (new CargaDeMapa($this->mapa(), $this->carpeta))->escribir();
        $otra = new CargaDeMapa($this->mapa(), $this->carpeta);
        $otra->escribir();

        $this->assertSame(2, $otra->salteados);
        $this->assertSame([], $otra->registro);
        $this->assertSame(2, Game::count());
        $this->assertSame(2, Person::count());
        $this->assertSame(1, Source::count());
    }

    public function test_se_niega_si_la_copia_de_la_fuente_cambio(): void
    {
        $mapa = $this->mapa(); // con el sha256 de la copia que se leyó
        file_put_contents($this->carpeta.'/prueba/fuente.html', '<p>Otra cosa</p>');
        $carga = new CargaDeMapa($mapa, $this->carpeta);

        $this->assertStringContainsString('cambió desde que se leyó', implode(' ', $carga->problemas()));
        $this->expectException(RuntimeException::class);
        $carga->escribir();
    }

    public function test_un_posible_homonimo_frena_la_carga(): void
    {
        Person::create(['slug' => 'jugador-de-prueba', 'first_name' => 'Jugador', 'last_name' => 'De Prueba']);

        $problemas = (new CargaDeMapa($this->mapa(), $this->carpeta))->problemas();

        $this->assertStringContainsString('ya hay una persona «jugador-de-prueba»', implode(' ', $problemas));
        $this->assertSame(0, Game::count());
    }

    public function test_deshacer_borra_lo_que_creo_y_deja_lo_que_otro_usa(): void
    {
        $carga = new CargaDeMapa($this->mapa(), $this->carpeta);
        $carga->escribir();

        // Un partido cargado después usa al mismo rival: el rival tiene que quedar.
        $rival = Team::where('slug', 'rival-de-prueba')->sole();
        Game::create([
            'slug' => 'otro-de-prueba', 'competition_edition_id' => CompetitionEdition::first()->id,
            'argentina_team_id' => Team::where('slug', 'argentina')->value('id'), 'rival_team_id' => $rival->id,
            'official' => true, 'official_basis' => 'Criterio de prueba',
        ]);

        $resultado = CargaDeMapa::deshacer($carga->registro);

        $this->assertSame(2, $resultado['borrados']['games']);
        $this->assertSame(['otro-de-prueba'], Game::pluck('slug')->all());
        $this->assertSame(0, Person::count());
        $this->assertSame(0, DB::table('lineup_entries')->count());
        $this->assertSame(0, DB::table('fact_sources')->count());
        $this->assertSame(0, DB::table('external_refs')->count());
        $this->assertSame(0, Source::count());
        $this->assertSame(0, DB::table('source_snapshots')->count());
        $this->assertTrue(Team::where('slug', 'rival-de-prueba')->exists(), 'El rival lo usa otro partido');
        $this->assertFalse(Team::where('slug', 'club-de-prueba-fc')->exists());
    }

    public function test_el_mapa_real_de_1901_1904_se_carga_y_se_ve_en_la_ficha(): void
    {
        $mapa = base_path('database/data/partidos-1901-1904.php');
        $copias = storage_path('app/private/snapshots');
        if ((new CargaDeMapa(require $mapa, $copias))->problemas() !== []) {
            $this->markTestSkipped('No están las copias de RSSSF en esta compu.');
        }

        $antes = glob(storage_path(CargarMapa::CARPETA_DE_REGISTROS.'/*.json')) ?: [];

        $this->artisan('seleccion:cargar', ['mapa' => 'database/data/partidos-1901-1904.php'])
            ->expectsOutputToContain('No se escribió nada')->assertSuccessful();
        $this->assertSame(0, Game::count());

        $this->artisan('seleccion:cargar', ['mapa' => 'database/data/partidos-1901-1904.php', '--confirmar' => true])
            ->expectsOutputToContain('Cargado')->assertSuccessful();

        // El registro que dejó la carga es de la suite: se borra para no mezclarlo con los de verdad.
        foreach (array_diff(glob(storage_path(CargarMapa::CARPETA_DE_REGISTROS.'/*.json')) ?: [], $antes) as $nuevo) {
            unlink($nuevo);
        }

        $this->assertSame(5, Game::count());
        $this->assertSame(2, Game::where('official', true)->count());
        // ✔ Nico: los cuatro goles de «T.Bluff» son de «E.Bluff», el de la formación.
        $this->assertSame(4, Game::where('slug', '1904-07-09-southampton')->first()->events()->where('raw_name', 'E.Bluff')->count());

        $this->get('/partido/1904-07-09-southampton')->assertOk()
            ->assertSee('Southampton')
            ->assertSee('Federico Boardman')
            ->assertSee('· Rosario AC')
            ->assertSee('Sociedad Sportiva')
            ->assertSee('T.Bluff') // en la nota: así escribe la fuente los goles
            ->assertSee('(4)')
            ->assertSee('E.Bluff')
            ->assertSee('por Pablo Ciullini')
            ->assertSee('por Héctor Darío Pelayes');

        $this->get('/partidos')->assertOk()->assertSee('1901')->assertSee('1904');
        $this->get('/partidos/1902')->assertOk()->assertSee('Uruguay')->assertSee('Albion')->assertDontSee('01/01/1902');
    }

    private function mapa(): array
    {
        $copia = $this->carpeta.'/prueba/fuente.html';

        return [
            'fuentes' => [
                'fuente-de-prueba' => [
                    'title' => 'Fuente de prueba', 'url' => 'https://example.org/prueba', 'author' => 'Autor de prueba',
                    'snapshot' => 'prueba/fuente.html', 'sha256' => hash_file('sha256', $copia),
                    'license_text' => 'Licencia de prueba', 'license_checked_on' => '2026-11-28',
                ],
            ],
            'partidos' => [
                [
                    'clave' => '1950-07-01-rival-de-prueba', 'fecha' => '1950-07-01', 'precision' => 'dia',
                    'ciudad' => 'Ciudad de prueba', 'pais' => 'ZZ', 'cancha' => 'Cancha de prueba',
                    'rival' => ['nombre' => 'Rival de prueba', 'tipo' => 'club'], 'competencia' => 'Friendly',
                    'goles' => [1, 2], 'oficial' => false, 'base_oficial' => 'Criterio de prueba',
                    'fuente' => 'fuente-de-prueba', 'fuente_detalle' => 'fuente-de-prueba',
                    'ref_externa' => ['proveedor' => 'prueba', 'id' => '5'],
                    'crudo' => 'renglón literal de prueba', 'nota' => 'Nota de prueba',
                    'goles_detalle' => [
                        ['lado' => 'argentina', 'autor' => 'Jugador DE PRUEBA', 'cantidad' => 1, 'minuto' => null],
                        ['lado' => 'rival', 'autor' => 'A.Rival', 'cantidad' => 2, 'minuto' => null],
                    ],
                    'argentina' => [
                        ['Jugador De Prueba', 'Club De Prueba FC', 'Jugador DE PRUEBA [Club De Prueba FC]'],
                        ['Otro Jugador De Prueba', 'Club De Prueba FC', 'Otro Jugador DE PRUEBA [Club De Prueba FC]'],
                    ],
                    'rival_formacion' => 'A.Rival; B.Rival, C.Rival.',
                    'dudas' => ['Duda de prueba'],
                ],
                [
                    'clave' => '1951-rival-de-prueba', 'fecha' => '1951-01-01', 'precision' => 'ano',
                    'ciudad' => 'Ciudad de prueba', 'pais' => 'ZZ', 'cancha' => null,
                    'rival' => ['nombre' => 'Rival de prueba', 'tipo' => 'club'], 'competencia' => 'Friendly',
                    'goles' => [0, 0], 'oficial' => false, 'base_oficial' => 'Criterio de prueba',
                    'fuente' => 'fuente-de-prueba', 'crudo' => 'otro renglón de prueba', 'dudas' => [],
                ],
            ],
        ];
    }
}
