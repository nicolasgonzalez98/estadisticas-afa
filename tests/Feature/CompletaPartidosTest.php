<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Person;
use App\Models\Team;
use App\Models\TeamAlias;
use App\Support\CargaDeMapa;
use App\Support\CompletaPartidos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

/**
 * ⭐ COMPLETAR PARTIDOS QUE YA ESTÁN (`App\Support\CompletaPartidos`), con los mapas reales: carga
 * 1901-1904 desde RSSSF y le suma el detalle de 1902-1903 en `seleccion_test`. Se saltea si en esta
 * compu no están las copias (de RSSSF o de Albicelestes).
 */
class CompletaPartidosTest extends TestCase
{
    use RefreshDatabase;

    private string $copias;

    protected function setUp(): void
    {
        parent::setUp();

        $this->copias = storage_path('app/private/snapshots');
        if (! is_file($this->copias.'/rsssf/arg-intres.html') || ! is_file($this->copias.'/albicelestes/1902/1902_uruguay-argentina.html')) {
            $this->markTestSkipped('No están las copias de RSSSF o de Albicelestes en esta compu.');
        }

        (new CargaDeMapa(require base_path('database/data/partidos-1901-1904.php'), $this->copias))->escribir();
    }

    private function detalle(): CompletaPartidos
    {
        return new CompletaPartidos(require base_path('database/data/detalle-1902-1903.php'), $this->copias);
    }

    public function test_completa_los_dos_oficiales_con_lo_que_trae_el_mapa(): void
    {
        $this->assertSame([], $this->detalle()->problemas());
        $this->detalle()->escribir();

        $p1902 = Game::where('slug', '1902-07-20-uruguay')->first();
        $this->assertSame(22, $p1902->lineupEntries()->count());
        $this->assertSame(6, $p1902->events()->count());
        $this->assertSame(2, $p1902->events()->where('type', 'gol_en_contra')->count());
        $this->assertSame('Paso del Molino', $p1902->venue->name);
        $this->assertSame(8000, (int) $p1902->attendance);
        $this->assertSame('Roberto W. Ruud', $p1902->referee->fullName());

        $p1903 = Game::where('slug', '1903-09-13-uruguay')->first();
        $this->assertSame($p1902->referee_person_id, $p1903->referee_person_id); // Ruud en los dos
        $this->assertSame(4500, (int) $p1903->attendance);
        $this->assertSame('Hípica', $p1903->venue->name);

        // Las mismas personas que en 1904, con el nombre de Albicelestes y el de RSSSF como alias.
        $jorge = Person::where('slug', 'jorge-gibson-brown')->first();
        $this->assertSame(3, $jorge->lineupEntries()->count()); // 1902, 1903 y 1904
        $this->assertFalse(Person::where('slug', 'jorge-brown')->exists());
        $this->assertFalse(Person::where('slug', 'charles-buchanan')->exists());
        $this->assertTrue(Person::where('slug', 'carlos-buchanan')->first()->aliases()->where('name', 'Charles Buchanan')->exists());
        $this->assertTrue(TeamAlias::where('name', 'Belgrano')->exists());
        $this->assertSame('Belgrano Athletic', Team::where('slug', 'belgrano-athletic')->value('name'));
        $this->assertTrue(TeamAlias::where('name', 'Belgrano AC')->exists());
        $this->assertSame('Rosario Athletic', Team::where('slug', 'rosario-athletic')->value('name'));
        $this->assertSame('Barracas Athletic Club', Team::where('slug', 'barracas-athletic')->value('full_name'));
        $this->assertStringContainsString('Juan Osvaldo', Person::where('slug', 'james-oswald-anderson')->value('notes'));

        // Capitanes, local y hora.
        $this->assertSame('Juan José Moore', $p1902->lineupEntries()->where('captain', true)->where('team_id', $p1902->argentina_team_id)->first()->raw_name);
        $this->assertSame('Miguel Nebel', $p1902->lineupEntries()->where('captain', true)->where('team_id', $p1902->rival_team_id)->first()->raw_name);
        $this->assertSame($p1902->rival_team_id, $p1902->home_team_id);
        $this->assertSame('14:35', substr($p1902->kickoff_at, 0, 5));
        $this->assertSame($p1903->argentina_team_id, $p1903->home_team_id);

        $this->get('/partido/1902-07-20-uruguay')->assertOk()
            ->assertSee('Paso del Molino')->assertSee('José Buruca Laforia')->assertSee('Enrique Sardeson')
            ->assertSee('Historia de la Selección Argentina de Fútbol')->assertSee('formación del rival')
            ->assertSee('Barracas Athletic')->assertSee('Belgrano Athletic')->assertSee('(Argentina)', false)
            ->assertSee('Clásico del Río de la Plata');

        $this->get('/partido/1904-07-09-southampton')->assertOk()
            ->assertSee('Jorge Gibson Brown')->assertSee('Rosario Athletic')->assertSee('Belgrano Athletic');
    }

    public function test_completa_los_oficiales_de_1905_a_1910_con_penales_alias_y_renombres(): void
    {
        if (! is_file($this->copias.'/albicelestes/1910/1910_argentina-uruguay.html')) {
            $this->markTestSkipped('No están las copias de Albicelestes de 1905-1910.');
        }
        $this->detalle()->escribir();
        (new CargaDeMapa(require base_path('database/data/partidos-1905-1910.php'), $this->copias))->escribir();
        $carga = new CompletaPartidos(require base_path('database/data/detalle-1905-1910.php'), $this->copias);
        $this->assertSame([], $carga->problemas());
        $carga->escribir();

        // Penal convertido de un argentino, enlazado a su ficha (Watson Hutton, 13/09/1908).
        $p1908 = Game::where('slug', '1908-09-13-uruguay')->first();
        $penal = $p1908->events()->where('type', 'penal_convertido')->first();
        $this->assertSame('Arnoldo Watson Hutton', $penal->person->fullName());
        // Gol en contra de un uruguayo que suma para Argentina (García, 09/09/1909: fecha de la guía).
        $this->assertSame(1, Game::where('slug', '1909-09-09-uruguay')->first()->events()->where('type', 'gol_en_contra')->count());

        // «Belgrano» va al club por su alias; los nombres que decidió Nico, con el de la copia como alias.
        $this->assertSame(0, Team::where('slug', 'belgrano')->count());
        $this->assertTrue(TeamAlias::where('name', 'Estudiantes')->whereHas('team', fn ($q) => $q->where('slug', 'estudiantes-ba'))->exists());
        $this->assertSame('Campo de la Sociedad Sportiva', Game::where('slug', '1904-07-09-southampton')->first()->venue->name);
        $this->assertSame(3, Person::where('slug', 'arturo-forrester')->first()->lineupEntries()->count()); // 1904, 1905 y 1907
        $this->assertSame(16, Person::where('slug', 'jorge-gibson-brown')->first()->lineupEntries()->count()); // 3 de 1902-1904 y 13 de 1905-1910 (Río incluido)

        // Nombre corregido con apodo; el de la copia queda como alias.
        $hayes = Person::where('slug', 'juan-enrique-hayes')->first();
        $this->assertSame('Harry', $hayes->nickname);
        $this->assertTrue($hayes->aliases()->where('name', 'Harry Hayes')->exists());
        $this->assertTrue(Person::where('slug', 'jb-sheridan')->where('first_name', 'J.B.')->exists());

        // Local por la ciudad, nota que se suma a la de la carga y goles del rival sin autor.
        $this->assertSame('Argentina', $p1908->home->name);
        $this->assertStringContainsString('Alfredo Brown', Game::where('slug', '1907-08-15-uruguay')->first()->notes);
        $rio = Game::where('slug', '1908-07-09-brasil')->first();
        $this->assertTrue($rio->official); // ✔ Nico: el partido 8 de la guía
        $this->assertSame('Campo de la Liga Metropolitana', $rio->venue->name);
        $this->assertSame(5, $rio->events()->count()); // 3 de la guía y 2 de Brasil de Ciullini
        $this->assertSame(11, $rio->lineupEntries()->where('team_id', $rio->rival_team_id)->count());
        $this->assertSame(34, $rio->events()->where('type', 'penal_convertido')->where('team_id', $rio->rival_team_id)->value('minute'));
        $this->assertSame('Mariano Reyna', $rio->referee->fullName());
        // 27/05/1910, todo de Partidos de la Roja (✔ Nico, 2026-12-29): los nombres largos van a las fichas
        // que ya estaban y quedan como alias; Gallino con el club de la guía; Bergalli, chileno.
        $chile = Game::where('slug', '1910-05-27-chile')->first();
        $this->assertSame(22, $chile->lineupEntries()->count());
        $this->assertSame([11, 38, 43, 68], $chile->events()->orderBy('minute')->pluck('minute')->all());
        $this->assertSame('juan-enrique-hayes', $chile->lineupEntries()->where('raw_name', 'John Henry Hayes')->first()->person->slug);
        $this->assertTrue(Person::where('slug', 'maximiliano-susan')->first()->aliases()->where('name', 'Maximiliano Antonio Susán')->exists());
        $this->assertSame('Arturo Chiappe', Person::where('slug', 'arturo-chiappe')->first()->fullName());
        $this->assertSame('gimnasia-y-esgrima-ba', $chile->lineupEntries()->where('raw_name', 'Santiago Pío Gallino')->first()->sourceClub->slug);
        $this->assertSame('Armando Bergalli', $chile->referee->fullName());
        $this->assertSame('Belgrano Athletic', $chile->venue->name);
        $this->assertStringContainsString('Ginocchio erró un penal', $chile->notes);
        $this->assertSame('Gran Premio de Honor Argentino 1908', Game::where('slug', '1908-10-04-uruguay')->first()->edition->label);

        // Capitanes de la guía (✔ Nico): uno por partido con formación; Gibson Brown, por su nombre de la copia.
        $capitanes = \App\Models\LineupEntry::where('captain', true)->whereIn('game_id', Game::whereYear('played_on', '>=', 1905)->pluck('id'));
        $this->assertSame(18, $capitanes->count());
        $this->assertSame('alfredo-brown', $p1908->lineupEntries()->where('captain', true)->first()->person->slug); // n.º 10
        $this->assertSame('jorge-gibson-brown', Game::where('slug', '1908-07-09-brasil')->first()->lineupEntries()->where('captain', true)->first()->person->slug); // n.º 8
        $this->assertSame('Juan José Rithner', Game::where('slug', '1910-11-27-uruguay')->first()->lineupEntries()->where('captain', true)->value('raw_name'));

        // Árbitros: todos los oficiales (el 27/05/1910, de Partidos de la Roja); nombres completos y país que decidió Nico.
        $this->assertSame(21, Game::where('official', true)->whereNotNull('referee_person_id')->count());
        $this->assertSame('Cecil B. Poole', Game::where('slug', '1907-10-06-uruguay')->first()->referee->fullName());
        $this->assertSame(3, Game::whereHas('referee', fn ($q) => $q->where('slug', 'guillermo-a-jordan'))->count());
        $this->assertTrue(Person::where('slug', 'armando-bergalli')->first()->nationalities()->where('country', 'CL')->exists());

        // Deshacer devuelve las notas y el local.
        CompletaPartidos::deshacer($carga->registro);
        $p1907 = Game::where('slug', '1907-08-15-uruguay')->first();
        $this->assertNull($p1907->home_team_id);
        $this->assertNull($p1907->notes);
    }

    public function test_completa_los_no_oficiales_de_1905_a_1910_desde_ciullini(): void
    {
        if (! is_file($this->copias.'/albicelestes/1910/1910_argentina-uruguay.html')) {
            $this->markTestSkipped('No están las copias de Albicelestes de 1905-1910.');
        }
        $this->detalle()->escribir();
        (new CargaDeMapa(require base_path('database/data/partidos-1905-1910.php'), $this->copias))->escribir();
        (new CompletaPartidos(require base_path('database/data/detalle-1905-1910.php'), $this->copias))->escribir();
        $carga = new CompletaPartidos(require base_path('database/data/detalle-no-oficiales-1905-1910.php'), $this->copias);
        $this->assertSame([], $carga->problemas());
        $carga->escribir();

        // Nombres de RSSSF traducidos, con el original como alias, y la bandera del país.
        $liga = Team::where('slug', 'liga-de-valparaiso')->first();
        $this->assertSame('CL', $liga->country);
        $this->assertTrue($liga->aliases()->where('name', 'Valparaíso League')->exists());
        $this->assertSame('UY', Team::where('slug', 'uruguay')->value('country'));
        $this->assertNull(Team::where('slug', 'nottingham-forest')->value('country')); // un club no lleva país deducido

        // Goles con minuto enlazados a la ficha; la cancha de Ciullini es la de la guía (✔ Nico).
        $rio = Game::where('slug', '1908-07-12-liga-de-rio-de-janeiro')->first();
        $this->assertSame([1, 55, 70], $rio->events()->orderBy('minute')->pluck('minute')->all());
        $this->assertSame('ernesto-brown', $rio->events()->first()->person->slug);
        $this->assertSame('campo-de-la-liga-metropolitana', $rio->venue->slug);

        // Identidades decididas por Nico: los parecidos son la misma persona, Frederick Dickinson no.
        $this->assertSame('guillermo-campbell', Game::where('slug', '1908-07-07-combinado-del-estado-de-sao-paulo')->first()
            ->lineupEntries()->where('raw_name', 'William Campbell')->first()->person->slug);
        $this->assertTrue(Person::where('slug', 'frederick-dickinson')->exists());
        $reyna = Person::where('slug', 'mariano-reyna')->first();
        $this->assertSame(1, $reyna->lineupEntries()->count()); // jugó en 1906
        $this->assertSame(8, Game::where('referee_person_id', $reyna->id)->count()); // 6 de la gira de 1908 (Río incluido) y 2 oficiales con Uruguay
        $this->assertSame(5, Game::whereHas('referee', fn ($q) => $q->where('slug', 'guillermo-a-jordan'))->count()); // «Guillermo Jordán» en Ciullini (✔ Nico)

        // Sin formación: los goles quedan por nombre. Club «[?]»: sin club. Local de Rosario: el combinado.
        $chile = Game::where('slug', '1910-09-13-britanicos-de-chile')->first();
        $this->assertSame(5, $chile->events()->whereNull('person_id')->count());
        $wanderers = Game::where('slug', '1910-10-09-montevideo-wanderers')->first();
        $this->assertNull($wanderers->lineupEntries()->where('raw_name', 'Casavalle')->value('source_club_team_id'));
        $this->assertSame(1, $wanderers->events()->where('type', 'gol_en_contra')->where('team_id', $wanderers->rival_team_id)->count());
        $rosario = Game::where('slug', '1910-11-20-combinado-de-rosario')->first();
        $this->assertSame($rosario->rival_team_id, $rosario->home_team_id);
        $this->assertSame('Rosario', $rosario->venue->city);

        $this->get('/partido/1910-09-18-liga-de-valparaiso')->assertOk()
            ->assertSee('Liga de Valparaíso')->assertSee('banderas/cl.svg', false)->assertSee('Pablo Ciullini');

        // Otra vez no duplica (los partidos sin formación se reconocen por sus goles) y se deshace.
        (new CompletaPartidos(require base_path('database/data/detalle-no-oficiales-1905-1910.php'), $this->copias))->escribir();
        $this->assertSame(5, $chile->events()->count());
        CompletaPartidos::deshacer($carga->registro);
        $this->assertSame(0, $rio->events()->count());
        $this->assertFalse(Person::where('slug', 'frederick-dickinson')->exists());
        $this->assertTrue(Person::where('slug', 'mariano-reyna')->exists()); // el árbitro de Río sigue
    }

    public function test_completa_los_oficiales_de_1911_a_1916(): void
    {
        if (! is_file($this->copias.'/albicelestes/1916/1916_argentina-uruguay.html')) {
            $this->markTestSkipped('No están las copias de Albicelestes de 1911-1916.');
        }
        $this->detalle()->escribir();
        (new CargaDeMapa(require base_path('database/data/partidos-1905-1910.php'), $this->copias))->escribir();
        (new CompletaPartidos(require base_path('database/data/detalle-1905-1910.php'), $this->copias))->escribir();
        (new CompletaPartidos(require base_path('database/data/detalle-no-oficiales-1905-1910.php'), $this->copias))->escribir();
        (new CargaDeMapa(require base_path('database/data/partidos-1911-1916.php'), $this->copias))->escribir();
        $carga = new CompletaPartidos(require base_path('database/data/detalle-1911-1916.php'), $this->copias);
        $this->assertSame([], $carga->problemas());
        $carga->escribir();

        $this->assertSame(33, Game::whereYear('played_on', '>=', 1911)->where('official', true)->whereHas('lineupEntries')->count());
        // Las mismas personas que antes (✔ Nico): Juan Hospital, del 1-2 con Wanderers de 1910.
        $this->assertGreaterThan(1, Person::where('slug', 'juan-hospital')->first()->lineupEntries()->count());
        // Decisiones de Nico: Belvedere, los clubes de Rosario con «(R)» y las notas de la guía.
        $montevideo = Game::where('slug', '1916-10-01-uruguay-montevideo')->first();
        $this->assertSame('belvedere', $montevideo->venue->slug);
        $this->assertStringContainsString('Carlos Isola', $montevideo->notes);
        $this->assertTrue(Team::where('slug', 'tiro-federal-r')->first()->aliases()->where('name', 'Tiro Federal')->exists());
        $this->assertSame('Gimnasia y Esgrima (R)', Team::where('slug', 'gimnasia-y-esgrima-r')->value('name'));
        $this->assertSame('Gran Premio de Honor Uruguayo 1916', $montevideo->edition->label);
        $this->assertSame(1, Game::where('slug', '1914-09-27-brasil')->first()->events()->count());
        // Árbitros y público con su fuente (AUF, RSSSF, Partidos de la Roja, la guía): 32 de los 33.
        $this->assertSame(32, Game::whereYear('played_on', '>=', 1911)->where('official', true)->whereNotNull('referee_person_id')->count());
        // ✔ Nico, 2026-12-29: Saralegui es Álvaro; Charles Williams con «Carlos» de alias; José Susán,
        // árbitro, en una ficha aparte del jugador hasta saber si es el mismo.
        $this->assertSame('alvaro-saralegui', Game::where('slug', '1912-08-25-uruguay')->first()->referee->slug);
        $williams = Game::where('slug', '1915-09-12-uruguay')->first()->referee;
        $this->assertSame('Charles Williams', $williams->fullName());
        $this->assertSame(['AR'], $williams->nationalities()->pluck('country')->all());
        $this->assertTrue($williams->aliases()->where('name', 'Carlos Williams')->exists());
        $this->assertSame('jose-susan-arbitro', Game::where('slug', '1913-08-15-uruguay')->first()->referee->slug);
        $this->assertSame(0, Person::where('slug', 'jose-susan-arbitro')->first()->lineupEntries()->count());
        $this->assertSame('hugo-gondra', Game::where('slug', '1913-10-05-uruguay')->first()->referee->slug);
        $this->assertSame('Álvaro Saralegui', Game::where('slug', '1911-09-17-uruguay')->first()->referee->fullName());
        $this->assertSame(18000, (int) Game::where('slug', '1916-07-06-chile')->first()->attendance);

        // Copa América 1916: organizador, campeón, tabla y planteles de Argentina y del campeón (✔ Nico).
        $torneo = new \App\Support\CargaDeTorneo(require base_path('database/data/torneo-copa-america-1916.php'), $this->copias);
        $this->assertSame([], $torneo->problemas());
        $torneo->escribir();
        $edicion = \App\Models\CompetitionEdition::where('slug', 'copa-america-1916')->first();
        $this->assertSame('uruguay', $edicion->champion->slug);
        $this->assertSame(['AR'], $edicion->hosts()->pluck('country')->all());
        $this->assertSame(4, (int) $edicion->standings()->where('team_id', $edicion->games()->value('argentina_team_id'))->value('points'));
        $argentina = $edicion->squadEntries()->whereHas('team', fn ($q) => $q->where('slug', 'argentina'));
        $this->assertSame(23, $argentina->count());
        $this->assertSame(23, $argentina->whereNotNull('person_id')->count());
        $this->assertSame(19, $edicion->squadEntries()->whereNull('person_id')->count()); // Uruguay, por nombre
        $this->assertSame('huracan', $edicion->squadEntries()->where('raw_name', 'José Laguna')->first()->sourceClub?->slug);
        $torneo->escribir(); // otra vez no duplica
        $this->assertSame(42, $edicion->squadEntries()->count());
        \App\Support\CargaDeTorneo::deshacer($torneo->registro);
        $this->assertSame(0, $edicion->standings()->count());
        $this->assertNull($edicion->fresh()->champion_team_id);
    }

    public function test_completa_los_no_oficiales_de_1911_a_1916_desde_ciullini(): void
    {
        if (! is_file($this->copias.'/albicelestes/1916/1916_argentina-uruguay.html')) {
            $this->markTestSkipped('No están las copias de Albicelestes de 1911-1916.');
        }
        $this->detalle()->escribir();
        (new CargaDeMapa(require base_path('database/data/partidos-1905-1910.php'), $this->copias))->escribir();
        (new CompletaPartidos(require base_path('database/data/detalle-1905-1910.php'), $this->copias))->escribir();
        (new CompletaPartidos(require base_path('database/data/detalle-no-oficiales-1905-1910.php'), $this->copias))->escribir();
        (new CargaDeMapa(require base_path('database/data/partidos-1911-1916.php'), $this->copias))->escribir();
        (new CompletaPartidos(require base_path('database/data/detalle-1911-1916.php'), $this->copias))->escribir();
        $mapa = fn () => new CompletaPartidos(require base_path('database/data/detalle-no-oficiales-1911-1916.php'), $this->copias);
        $carga = $mapa();
        $this->assertSame([], $carga->problemas());
        $carga->escribir();

        $noOficiales = Game::whereYear('played_on', '>=', 1911)->where('official', false);
        $this->assertSame(12, (clone $noOficiales)->whereHas('lineupEntries')->count());

        // Identidades (✔ Nico, 2026-12-29): los nombres de Ciullini son los que ya estaban.
        $paulistano = Game::where('slug', '1912-09-04-paulistano')->first();
        $this->assertSame('cirilo-russ', $paulistano->lineupEntries()->where('raw_name', 'Cecil Russ')->first()->person->slug);
        $this->assertSame('juan-enrique-hayes', $paulistano->events()->where('team_id', $paulistano->argentina_team_id)->first()->person->slug);
        $this->assertSame('antonio-ameal', Game::where('slug', '1913-08-10-liga-de-sao-paulo')->first()
            ->lineupEntries()->where('raw_name', 'A. Ameal Pereyra')->first()->person->slug);
        // «Décio (3-1p)»: tres goles, uno de penal.
        $this->assertSame(1, $paulistano->events()->where('type', 'penal_convertido')->count());

        // Cancha nueva como la escribe la fuente (✔ Nico) y árbitro con país.
        $ingleses = Game::where('slug', '1912-09-14-ingleses-de-rio-de-janeiro')->first();
        $this->assertSame('campo-da-rua-guanabara', $ingleses->venue->slug);
        $this->assertSame(['US'], Game::where('slug', '1913-08-10-liga-de-sao-paulo')->first()->referee->nationalities()->pluck('country')->all());
        // La ciudad de Ciullini sobre la de Pelayes (✔ Nico: «Avellaneda»), con la de Pelayes en la nota.
        $torino = Game::where('slug', '1914-08-30-torino')->first();
        $this->assertSame('Avellaneda', $torino->city);
        $this->assertStringContainsString('Buenos Aires', $torino->notes);

        // Valparaíso: sólo la nota con la fecha de Ciullini (✔ Nico: queda la de Pelayes), y no se repite.
        $valparaiso = Game::where('slug', '1913-09-18-liga-de-valparaiso')->first();
        $this->assertStringContainsString('21/09/1913', $valparaiso->notes);
        $mapa()->escribir();
        $this->assertSame(1, substr_count((string) $valparaiso->fresh()->notes, '21/09/1913'));
        $this->assertSame(10, $ingleses->events()->count());

        CompletaPartidos::deshacer($carga->registro);
        $this->assertSame(0, (clone $noOficiales)->whereHas('lineupEntries')->count());
        $this->assertStringNotContainsString('21/09/1913', (string) $valparaiso->fresh()->notes);
        $this->assertSame('Buenos Aires', $torino->fresh()->city);
        $this->assertFalse(Person::where('slug', 'william-millward')->exists());
        $this->assertTrue(Person::where('slug', 'cirilo-russ')->exists());
    }

    public function test_completa_los_oficiales_de_1917_a_1920_y_sus_copas_america(): void
    {
        if (! is_file($this->copias.'/albicelestes/1917/1917_argentina-brazil.html') || ! is_file($this->copias.'/albicelestes/1918/1918_argentina-uruguay.html') || ! is_file($this->copias.'/albicelestes/1919/1919_argentina-chile.html') || ! is_file($this->copias.'/albicelestes/1920/1920_chile-argentina.html')) {
            $this->markTestSkipped('No están las copias de Albicelestes de 1917 a 1920.');
        }
        $this->detalle()->escribir();
        (new CargaDeMapa(require base_path('database/data/partidos-1905-1910.php'), $this->copias))->escribir();
        (new CompletaPartidos(require base_path('database/data/detalle-1905-1910.php'), $this->copias))->escribir();
        (new CompletaPartidos(require base_path('database/data/detalle-no-oficiales-1905-1910.php'), $this->copias))->escribir();
        (new CargaDeMapa(require base_path('database/data/partidos-1911-1916.php'), $this->copias))->escribir();
        (new CompletaPartidos(require base_path('database/data/detalle-1911-1916.php'), $this->copias))->escribir();
        (new CargaDeMapa(require base_path('database/data/partidos-1917.php'), $this->copias))->escribir();
        $carga = new CompletaPartidos(require base_path('database/data/detalle-1917.php'), $this->copias);
        $this->assertSame([], $carga->problemas());
        $carga->escribir();

        $anio = Game::whereYear('played_on', 1917);
        $this->assertSame(7, (clone $anio)->whereHas('lineupEntries')->count());
        $this->assertSame(7, (clone $anio)->whereNotNull('referee_person_id')->count());
        // Los mismos de antes (✔ Nico); los nombres largos de Partidos de la Roja quedan como alias.
        $chile = Game::where('slug', '1917-10-21-chile')->first();
        $this->assertSame('pedro-calomino', $chile->lineupEntries()->where('raw_name', 'Bleo Pedro Fournol')->first()->person->slug);
        $this->assertTrue(Person::where('slug', 'juan-perinetti')->first()->aliases()->where('name', 'Juan Nelusco Perinetti')->exists());
        $this->assertGreaterThan(1, Person::where('slug', 'alfredo-martin')->first()->lineupEntries()->count());
        $this->assertTrue(Person::where('slug', 'juan-madero')->exists());
        $this->assertSame('german-guassone', $chile->referee->slug);
        $this->assertStringContainsString('Olazar', $chile->notes);
        // Brasil, con los minutos de RSSSF (✔ Nico) y un penal; Chile, gol en contra; sin local en Montevideo.
        $brasil = Game::where('slug', '1917-10-03-brasil')->first();
        $this->assertSame(6, $brasil->events()->whereNotNull('minute')->count());
        $this->assertSame(1, $brasil->events()->where('type', 'penal_convertido')->count());
        $this->assertNull($brasil->home_team_id);
        $this->assertSame('parque-pereira', $brasil->venue->slug);
        $this->assertSame(1, Game::where('slug', '1917-10-06-chile')->first()->events()->where('type', 'gol_en_contra')->count());
        $this->assertSame(40000, (int) Game::where('slug', '1917-10-14-uruguay')->first()->attendance);
        $this->assertStringContainsString('Isola', Game::where('slug', '1917-09-02-uruguay')->first()->notes);

        // 1918: orden en cancha de la AUF y, el 25/08, de la guía; capitanes de la guía (✔ Nico).
        (new CargaDeMapa(require base_path('database/data/partidos-1918.php'), $this->copias))->escribir();
        $carga18 = new CompletaPartidos(require base_path('database/data/detalle-1918.php'), $this->copias);
        $this->assertSame([], $carga18->problemas());
        $carga18->escribir();
        $anio18 = Game::whereYear('played_on', 1918);
        $this->assertSame(6, (clone $anio18)->whereHas('lineupEntries')->count());
        $this->assertSame(6, (clone $anio18)->whereNotNull('referee_person_id')->count());
        $p2508 = Game::where('slug', '1918-08-25-uruguay')->first();
        $argentina2508 = $p2508->lineupEntries()->where('team_id', $p2508->argentina_team_id)->orderBy('source_order');
        $this->assertSame('antonio-cortella', (clone $argentina2508)->skip(1)->first()->person->slug);
        $this->assertSame('ernesto-matozzi', (clone $argentina2508)->where('captain', true)->first()->person->slug);
        $this->assertSame(12000, (int) $p2508->attendance);
        $this->assertSame('calixto-gardi', $p2508->referee->slug);
        $this->assertTrue(Person::where('slug', 'calixto-gardi')->first()->aliases()->where('name', 'C.Garde')->exists());
        $this->assertSame('jose-laiolo', Game::where('slug', '1918-07-18-uruguay')->first()->events()->where('minute', 5)->first()->person->slug);
        $this->assertSame('gimnasia-y-esgrima', $p2508->venue->slug);

        // Copa América 1917: los cuatro que no jugaron la Copa tienen ficha (Crocce es Marcos Croce, de
        // 1916; Eduardo Blanco, Clarcke y Chavín debutan en 1918).
        $torneo = new \App\Support\CargaDeTorneo(require base_path('database/data/torneo-copa-america-1917.php'), $this->copias);
        $this->assertSame([], $torneo->problemas());
        $torneo->escribir();
        $edicion = \App\Models\CompetitionEdition::where('slug', 'copa-america-1917')->first();
        $this->assertSame('uruguay', $edicion->champion->slug);
        $this->assertSame(['UY'], $edicion->hosts()->pluck('country')->all());
        $argentina = $edicion->squadEntries()->whereHas('team', fn ($q) => $q->where('slug', 'argentina'));
        $this->assertSame(21, (clone $argentina)->count());
        $this->assertSame(21, (clone $argentina)->whereNotNull('person_id')->count());
        $this->assertSame('huracan', $edicion->squadEntries()->where('raw_name', 'Jaime Chavín')->first()->sourceClub?->slug);
        $this->assertSame(49, $edicion->squadEntries()->count());

        // 1919: dos equipos a la vez en mayo (Río y Asunción); orden de la AUF y de RSSSF.
        (new CargaDeMapa(require base_path('database/data/partidos-1919.php'), $this->copias))->escribir();
        $this->assertTrue(Game::where('slug', '1919-05-21-paraguay')->exists()); // la guía; RSSSF: 20/05
        $carga19 = new CompletaPartidos(require base_path('database/data/detalle-1919.php'), $this->copias);
        $this->assertSame([], $carga19->problemas());
        $carga19->escribir();
        $anio19 = Game::whereYear('played_on', 1919);
        $this->assertSame(13, (clone $anio19)->whereHas('lineupEntries')->count());
        $this->assertSame('campo-de-la-liga-metropolitana', Game::where('slug', '1919-05-13-uruguay')->first()->venue->slug);
        // Paraguay y el 01/06, de la guía: orden, capitán, árbitro y público; sin los minutos que no da.
        $p1105 = Game::where('slug', '1919-05-11-paraguay')->first();
        $argentina1105 = $p1105->lineupEntries()->where('team_id', $p1105->argentina_team_id)->orderBy('source_order');
        $this->assertSame('americo-tesoriere', (clone $argentina1105)->first()->person->slug);
        $this->assertSame('jose-alfredo-lopez', (clone $argentina1105)->where('captain', true)->first()->person->slug);
        $this->assertSame(8000, (int) $p1105->attendance);
        $this->assertSame(0, $p1105->events()->whereNotNull('minute')->count());
        $this->assertSame(1, Game::where('slug', '1919-06-01-brasil')->first()->events()->whereNotNull('minute')->count());
        $this->assertSame('juan-jose-rithner', Game::where('slug', '1919-10-19-uruguay')->first()->referee->slug);
        $p2408 = Game::where('slug', '1919-08-24-uruguay')->first();
        $this->assertSame(2, $p2408->events()->where('type', 'gol_en_contra')->count());
        $this->assertSame('marcos-croce', $p2408->lineupEntries()->where('team_id', $p2408->argentina_team_id)->orderBy('source_order')->first()->person->slug);
        $this->assertSame(3, Game::where('slug', '1919-05-18-brasil')->first()->events()->where('team_id', '!=', $p2408->argentina_team_id)->whereNotNull('minute')->count());
        // 1920: orden de la AUF y de RSSSF, capitanes de la guía, el gol de Clarcke a los 46' (la guía).
        (new CargaDeMapa(require base_path('database/data/partidos-1920.php'), $this->copias))->escribir();
        $carga20 = new CompletaPartidos(require base_path('database/data/detalle-1920.php'), $this->copias);
        $this->assertSame([], $carga20->problemas());
        $carga20->escribir();
        $anio20 = Game::whereYear('played_on', 1920);
        $this->assertSame(6, (clone $anio20)->whereHas('lineupEntries')->count());
        $this->assertSame(6, (clone $anio20)->whereNotNull('referee_person_id')->count());
        $p2507 = Game::where('slug', '1920-07-25-uruguay')->first();
        $this->assertSame(46, (int) $p2507->events()->whereHas('person', fn ($q) => $q->where('slug', 'edwin-clarcke'))->first()->minute);
        $this->assertSame('estadio-del-c-sportivo-barracas', $p2507->venue->slug);
        $p2509 = Game::where('slug', '1920-09-25-brasil')->first();
        $this->assertSame('atilio-badalini', $p2509->lineupEntries()->where('team_id', $p2509->argentina_team_id)->where('captain', true)->first()->person->slug);
        $this->assertSame('Belgrano (Córdoba)', Game::where('slug', '1920-09-20-chile')->first()->lineupEntries()->whereHas('person', fn ($q) => $q->where('slug', 'manuel-dellavalle'))->first()->sourceClub->name);
        $this->assertStringContainsString('Instituto (Córdoba)', Game::where('slug', '1920-08-08-uruguay')->first()->notes);
        $this->assertFalse(\App\Models\Team::where('slug', 'instituto-cordoba')->exists());
        $this->assertStringContainsString('Belgrano', Person::where('slug', 'manuel-dellavalle')->value('notes'));
        $this->assertSame('Miguel', Person::where('slug', 'manuel-dellavalle')->value('nickname'));
        $dellavalle = Person::where('slug', 'manuel-dellavalle')->first();
        $this->assertSame('1898-12-01', $dellavalle->born_on->format('Y-m-d'));
        $this->assertSame('Córdoba, Argentina', $dellavalle->death_place);
        $this->assertSame(4, $dellavalle->factSources()->count());
        $this->assertTrue(Person::where('slug', 'antonio-de-miguel')->first()->aliases()->where('name', 'Antonio Miguel')->exists());

        // Dos no oficiales de Ciullini que Pelayes no lista (antes del torneo de 1919, que enlaza a Faivre).
        $noOficiales = new CargaDeMapa(require base_path('database/data/partidos-no-oficiales-1919-1920.php'), $this->copias);
        $noOficiales->escribir();
        $bangu = new CompletaPartidos(require base_path('database/data/detalle-no-oficiales-1919-1920.php'), $this->copias);
        $this->assertSame([], $bangu->problemas());
        $bangu->escribir();
        $pBangu = Game::where('slug', '1919-05-24-bangu-ac')->first();
        $this->assertFalse($pBangu->official);
        $this->assertSame(22, $pBangu->lineupEntries()->count());
        $this->assertSame('juan-perinetti', $pBangu->lineupEntries()->where('team_id', $pBangu->argentina_team_id)->get()->last()->person->slug);
        $pLiga = Game::where('slug', '1920-07-18-liga-cordobesa')->first();
        $this->assertSame(6, $pLiga->events()->count());
        $this->assertSame('José Clarke', $pLiga->events()->whereHas('person', fn ($q) => $q->where('slug', 'edwin-clarcke'))->first()->raw_name);
        $this->assertSame(1, $pLiga->events()->whereHas('person', fn ($q) => $q->where('slug', 'miguel-faivre'))->count());
        $this->assertSame('americo-tesoriere', $pLiga->lineupEntries()->first()->person->slug);


        $torneo19 = new \App\Support\CargaDeTorneo(require base_path('database/data/torneo-copa-america-1919.php'), $this->copias);
        $this->assertSame([], $torneo19->problemas());
        $torneo19->escribir();
        $edicion19 = \App\Models\CompetitionEdition::where('slug', 'copa-america-1919')->first();
        $this->assertSame('brasil', $edicion19->champion->slug);
        $this->assertSame('ernesto-sande', $edicion19->squadEntries()->where('raw_name', 'Emilio Sande')->first()->person->slug);
        $this->assertNull($edicion19->squadEntries()->where('raw_name', 'Juan Germán Cilley')->first()->person_id);
        $this->assertSame('miguel-faivre', $edicion19->squadEntries()->where('raw_name', 'Miguel Faivre')->first()->person->slug);
        $this->assertSame('ernesto-scoffano', $edicion19->squadEntries()->where('raw_name', 'Ernesto Scoffano')->first()->person->slug);
        $torneo20 = new \App\Support\CargaDeTorneo(require base_path('database/data/torneo-copa-america-1920.php'), $this->copias);
        $this->assertSame([], $torneo20->problemas());
        $torneo20->escribir();
        $edicion20 = \App\Models\CompetitionEdition::where('slug', 'copa-america-1920')->first();
        $this->assertSame('uruguay', $edicion20->champion->slug);
        $this->assertSame(['CL'], $edicion20->hosts()->pluck('country')->all());
        $this->assertSame(14, $edicion20->squadEntries()->whereNotNull('person_id')->count());
        $this->assertSame('belgrano-cordoba', $edicion20->squadEntries()->where('raw_name', 'Miguel Dellavalle')->first()->sourceClub?->slug);
        $this->assertSame(31, $edicion20->squadEntries()->count());

        // 1921: los tres amistosos con las fotos de la guía (Chile, el n.º 87, no está en RSSSF) y la Copa
        // América (campeón Argentina).
        (new CargaDeMapa(require base_path('database/data/partidos-1921.php'), $this->copias))->escribir();
        $carga21 = new CompletaPartidos(require base_path('database/data/detalle-1921.php'), $this->copias);
        $this->assertSame([], $carga21->problemas());
        $carga21->escribir();
        $p1404 = Game::where('slug', '1921-04-14-paraguay')->first();
        $this->assertSame('pascual-polimeni', $p1404->lineupEntries()->where('team_id', $p1404->argentina_team_id)->where('captain', true)->first()->person->slug);
        $this->assertSame('victor-cabanas-saguier', $p1404->referee->slug);
        $this->assertSame(2, $p1404->events()->where('raw_name', 'Geronimo Uriarte')->count()); // los dos de Paraguay, del libro de Mantz
        $this->assertStringContainsString('Talleres (Córdoba)', Game::where('slug', '1921-10-30-uruguay')->first()->notes);
        $this->assertSame('sportivo-barracas', Game::where('slug', '1921-10-16-paraguay')->first()->lineupEntries()->whereHas('person', fn ($q) => $q->where('slug', 'blas-saruppo'))->first()->sourceClub->slug);
        $anio21 = Game::whereYear('played_on', 1921)->where('official', true);
        $this->assertSame(6, (clone $anio21)->whereHas('lineupEntries')->count());
        $pChile = Game::where('slug', '1921-09-25-chile')->first();
        $this->assertSame('ernesto-matozzi', $pChile->lineupEntries()->where('captain', true)->first()->person->slug);
        $this->assertSame('francisco-jimenez', $pChile->referee->slug);
        $this->assertSame(3, $pChile->events()->whereHas('person', fn ($q) => $q->where('slug', 'manuel-seoane'))->count());
        $torneo21 = new \App\Support\CargaDeTorneo(require base_path('database/data/torneo-copa-america-1921.php'), $this->copias);
        $this->assertSame([], $torneo21->problemas());
        $torneo21->escribir();
        $edicion21 = \App\Models\CompetitionEdition::where('slug', 'copa-america-1921')->first();
        $this->assertSame('argentina', $edicion21->champion->slug);
        $this->assertSame(16, $edicion21->squadEntries()->count());
        $this->assertSame('alfredo-elli', $edicion21->squadEntries()->where('raw_name', 'Alfredo Elli')->first()->person->slug);
        \App\Support\CargaDeTorneo::deshacer($torneo21->registro);
        CompletaPartidos::deshacer($carga21->registro);
        $this->assertFalse(Person::where('slug', 'blas-saruppo')->exists());
        \App\Support\CargaDeTorneo::deshacer($torneo20->registro);
        \App\Support\CargaDeTorneo::deshacer($torneo19->registro);
        CompletaPartidos::deshacer($bangu->registro);
        $this->assertSame(0, $pBangu->lineupEntries()->count());
        $this->assertFalse(Person::where('slug', 'miguel-faivre')->exists());
        CompletaPartidos::deshacer($carga20->registro);
        $this->assertSame(0, (clone $anio20)->whereHas('lineupEntries')->count());
        $this->assertFalse(\App\Models\Team::where('slug', 'belgrano-cordoba')->exists());
        CompletaPartidos::deshacer($carga19->registro);
        $this->assertSame(0, (clone $anio19)->whereHas('lineupEntries')->count());
        \App\Support\CargaDeTorneo::deshacer($torneo->registro);
        CompletaPartidos::deshacer($carga18->registro);
        $this->assertFalse(Person::where('slug', 'calixto-gardi')->exists());
        CompletaPartidos::deshacer($carga->registro);
        $this->assertSame(0, (clone $anio)->whereHas('lineupEntries')->count());
        $this->assertFalse(Person::where('slug', 'juan-madero')->exists());
        $this->assertFalse(Person::where('slug', 'juan-perinetti')->first()->aliases()->where('name', 'Juan Nelusco Perinetti')->exists());
    }

    public function test_correrlo_otra_vez_no_duplica(): void
    {
        $this->detalle()->escribir();
        $this->detalle()->escribir();

        $this->assertSame(22, Game::where('slug', '1902-07-20-uruguay')->first()->lineupEntries()->count());
    }

    public function test_se_niega_si_el_resultado_no_coincide_con_la_base(): void
    {
        Game::where('slug', '1902-07-20-uruguay')->update(['argentina_goals' => 5]);

        $this->assertNotEmpty(array_filter($this->detalle()->problemas(), fn ($p) => str_contains($p, 'resultado del mapa')));
        $this->expectException(RuntimeException::class);
        $this->detalle()->escribir();
    }

    public function test_deshacer_deja_la_base_como_estaba(): void
    {
        $carga = $this->detalle();
        $carga->escribir();
        CompletaPartidos::deshacer(json_decode(json_encode($carga->registro), true));

        $p1902 = Game::where('slug', '1902-07-20-uruguay')->first();
        $this->assertSame(0, $p1902->lineupEntries()->count());
        $this->assertSame(0, $p1902->events()->count());
        $this->assertNull($p1902->venue_id);
        $this->assertNull($p1902->referee_person_id);
        $this->assertTrue(Person::where('slug', 'charles-buchanan')->exists());
        $this->assertFalse(Person::where('slug', 'jose-buruca-laforia')->exists());
        $this->assertFalse(TeamAlias::where('name', 'Belgrano')->exists());
        $this->assertSame('Belgrano AC', Team::where('slug', 'belgrano-ac')->value('name'));
        $this->assertFalse(Team::where('slug', 'barracas-athletic')->exists());
        $this->assertNull($p1902->home_team_id);
        $this->assertNull($p1902->kickoff_at);
        $this->assertSame(22, Game::where('slug', '1904-07-09-southampton')->first()->lineupEntries()->count());
    }
}
