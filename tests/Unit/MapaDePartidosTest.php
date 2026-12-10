<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * ⭐ LOS MAPAS DE PARTIDOS DICEN LO QUE DICE LA FUENTE.
 *
 * Coteja cada mapa de `database/data/partidos-*.php` contra las copias guardadas de las páginas
 * (storage/app/private/snapshots/): el sha256 de la copia, que cada renglón literal y cada jugador
 * estén en el HTML original, y que las cuentas cierren. Existe porque al escribir el primer mapa se
 * coló un sha256 a medio inventar (2026-11-14): un dato copiado a mano tiene que poder comprobarse.
 *
 * Si la copia no está (otra compu, repo recién clonado), los cotejos contra el HTML se saltean y
 * quedan sólo los de coherencia interna.
 */
class MapaDePartidosTest extends TestCase
{
    /** @return array<string, array{0: string}> */
    public static function mapas(): array
    {
        $mapas = [];

        foreach (glob(__DIR__.'/../../database/data/partidos-*.php') as $archivo) {
            $mapas[basename($archivo)] = [$archivo];
        }

        return $mapas;
    }

    #[DataProvider('mapas')]
    public function test_cada_partido_tiene_lo_minimo_y_sus_cuentas_cierran(string $archivo): void
    {
        $mapa = require $archivo;
        $claves = [];

        foreach ($mapa['partidos'] as $p) {
            $donde = $p['clave'];
            $claves[] = $donde;

            $this->assertArrayHasKey($p['fuente'], $mapa['fuentes'], "{$donde}: fuente desconocida");
            $this->assertContains($p['precision'], ['dia', 'mes', 'ano'], $donde);
            $this->assertCount(2, $p['goles'], $donde);
            $this->assertIsBool($p['oficial'], $donde);
            $this->assertNotEmpty($p['base_oficial'], "{$donde}: falta decir por qué es (o no es) oficial");

            if (isset($p['argentina'])) {
                $this->assertCount(11, $p['argentina'], "{$donde}: la formación no tiene 11");
            }

            if (isset($p['goles_detalle'])) {
                foreach (['argentina' => 0, 'rival' => 1] as $lado => $i) {
                    $suma = array_sum(array_map(
                        fn ($g) => $g['cantidad'],
                        array_filter($p['goles_detalle'], fn ($g) => $g['lado'] === $lado),
                    ));
                    $this->assertSame($p['goles'][$i], $suma, "{$donde}: los goles de {$lado} no suman el resultado");
                }
            }
        }

        $this->assertSame($claves, array_unique($claves), 'Hay claves de partido repetidas');
    }

    #[DataProvider('mapas')]
    public function test_el_mapa_coincide_con_la_copia_guardada_de_la_fuente(string $archivo): void
    {
        $mapa = require $archivo;
        $carpeta = __DIR__.'/../../storage/app/private/snapshots/';
        $textos = [];

        foreach ($mapa['fuentes'] as $clave => $fuente) {
            if (\App\Support\CargaDeMapa::esImpresa($fuente)) {
                continue; // impresa: la coteja Nico en su PDF
            }
            $ruta = $carpeta.$fuente['snapshot'];

            if (! is_file($ruta)) {
                $this->markTestSkipped("No está la copia {$fuente['snapshot']}: no se puede cotejar en esta compu.");
            }

            $this->assertSame($fuente['sha256'], hash_file('sha256', $ruta), "La copia de {$clave} no es la que se leyó");
            $textos[$clave] = $this->normalizar(mb_convert_encoding(file_get_contents($ruta), 'UTF-8', 'ISO-8859-1'));
        }

        foreach ($mapa['partidos'] as $p) {
            if (! isset($textos[$p['fuente']])) {
                $this->assertNotEmpty($p['base_oficial'], "{$p['clave']}: un partido de fuente impresa dice por qué está");

                continue;
            }
            $this->assertStringContainsString(
                $this->normalizar($p['crudo']), $textos[$p['fuente']],
                "{$p['clave']}: el renglón literal no está en la fuente",
            );

            foreach ($p['argentina'] ?? [] as [$nombre, $club, $renglon]) {
                $this->assertStringContainsString(
                    $this->normalizar($renglon), $textos[$p['fuente_detalle']],
                    "{$p['clave']}: «{$renglon}» no está en la fuente",
                );
            }

            if (isset($p['rival_formacion'])) {
                $this->assertStringContainsString(
                    $this->normalizar($p['rival_formacion']), $textos[$p['fuente_detalle']],
                    "{$p['clave']}: la formación del rival no está en la fuente",
                );
            }
        }
    }

    /** Sin etiquetas HTML ni espacios repetidos: así se compara texto, no maquetación. */
    private function normalizar(string $texto): string
    {
        $texto = html_entity_decode(strip_tags($texto), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', $texto)));
    }
}
