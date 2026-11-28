<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * LA CARGA EN SECO: qué partidos traería un mapa, sin escribir nada.
 *
 * Es el paso 5 de la carga (docs/plan-de-trabajo.md): Nico mira la lista y las dudas antes de dar el
 * OK. Por ahora no hay tablas donde escribir (etapa 1.1); cuando existan, el importador va a usar
 * esta misma lectura y sumar `--confirmar`.
 */
class PlanDeCarga extends Command
{
    protected $signature = 'seleccion:plan {mapa : Ruta del mapa, p. ej. database/data/partidos-1901-1904.php}';

    protected $description = 'Muestra en seco qué partidos cargaría un mapa y qué dudas trae (no escribe nada).';

    public function handle(): int
    {
        $ruta = base_path($this->argument('mapa'));

        if (! is_file($ruta)) {
            $this->error("No existe el mapa {$this->argument('mapa')}.");

            return self::FAILURE;
        }

        $mapa = require $ruta;
        $filas = [];
        $dudas = [];

        foreach ($mapa['partidos'] as $p) {
            $filas[] = [
                $this->fecha($p),
                $p['ciudad'].($p['cancha'] ? " ({$p['cancha']})" : ''),
                "Argentina {$p['goles'][0]}-{$p['goles'][1]} {$p['rival']['nombre']}",
                $p['oficial'] ? 'oficial' : 'no oficial',
                isset($p['argentina']) ? 'formación y goles' : 'sólo el resultado',
                $mapa['fuentes'][$p['fuente']]['author']
                    .(isset($p['fuente_detalle']) ? ' · detalle: '.$mapa['fuentes'][$p['fuente_detalle']]['author'] : ''),
            ];

            foreach ($p['dudas'] as $duda) {
                $dudas[] = "{$p['clave']}: {$duda}";
            }
        }

        $this->info('Carga en seco de '.basename($ruta).' (no se escribe nada).');
        $this->table(['Fecha', 'Lugar', 'Partido', 'Tipo', 'Detalle', 'Fuente'], $filas);

        $oficiales = count(array_filter($mapa['partidos'], fn ($p) => $p['oficial']));
        $this->line(sprintf('%d partidos: %d oficiales y %d no oficiales.', count($filas), $oficiales, count($filas) - $oficiales));

        if ($dudas !== []) {
            $this->newLine();
            $this->warn('Dudas que trae el mapa:');
            foreach ($dudas as $duda) {
                $this->line("  · {$duda}");
            }
        }

        return self::SUCCESS;
    }

    /** La fecha como la puede afirmar la fuente: sin día ni mes si no los da. */
    private function fecha(array $p): string
    {
        [$a, $m, $d] = explode('-', $p['fecha']);

        return match ($p['precision']) {
            'ano' => "??/??/{$a}",
            'mes' => "??/{$m}/{$a}",
            default => "{$d}/{$m}/{$a}",
        };
    }
}
