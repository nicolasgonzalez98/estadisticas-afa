<?php

namespace App\Console\Commands;

use App\Providers\AppServiceProvider;
use App\Support\Backup;
use App\Support\CargaDeMapa;
use App\Support\CargaDeTorneo;
use App\Support\CompletaPartidos;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * ⭐ CARGAR UN MAPA DE PARTIDOS. En seco por defecto (reemplaza a `seleccion:plan`).
 *
 *   php artisan seleccion:cargar database/data/partidos-1901-1904.php              ← muestra qué haría
 *   php artisan seleccion:cargar database/data/partidos-1901-1904.php --confirmar  ← backup y escribe
 *   php artisan seleccion:cargar --deshacer=partidos-1901-1904-20261128_150000.json
 *
 * Con `--confirmar` hace el backup antes (regla dura; si falla, no escribe), escribe en una sola
 * transacción y deja en `storage/app/imports/` el registro de lo que creó, para `--deshacer`.
 */
class CargarMapa extends Command
{
    protected $signature = 'seleccion:cargar
        {mapa? : Ruta del mapa, p. ej. database/data/partidos-1901-1904.php}
        {--confirmar : Escribe en la base (con backup antes)}
        {--deshacer= : Borra lo que creó una carga, con el registro que dejó en storage/app/imports}';

    protected $description = 'Carga un mapa de partidos en la base (en seco salvo --confirmar)';

    public const CARPETA_DE_REGISTROS = 'app/imports';

    public function handle(): int
    {
        if ($this->option('deshacer')) {
            return $this->deshacer((string) $this->option('deshacer'));
        }

        $ruta = (string) $this->argument('mapa');
        $archivo = is_file($ruta) ? $ruta : base_path($ruta);
        if ($ruta === '' || ! is_file($archivo)) {
            $this->error($ruta === '' ? 'Falta el mapa.' : "No existe el mapa {$ruta}.");

            return self::FAILURE;
        }

        $mapa = require $archivo;
        if (isset($mapa['completar'])) {
            return $this->completar($mapa, $archivo);
        }
        if (isset($mapa['torneo'])) {
            return $this->torneo($mapa, $archivo);
        }
        $carga = new CargaDeMapa($mapa, storage_path('app/private/snapshots'));
        $plan = $carga->plan();

        $this->info(($this->option('confirmar') ? 'Carga' : 'Carga en seco').' de '.basename($archivo).'.');
        $this->tabla($mapa, $plan['partidos']);

        $nuevos = collect($plan['partidos'])->where('ya_esta', false)->count();
        $this->line(sprintf('%d partidos en el mapa: %d nuevos, %d ya estaban.', count($plan['partidos']), $nuevos, count($plan['partidos']) - $nuevos));
        foreach (['fuentes' => 'Fuentes nuevas', 'equipos' => 'Equipos nuevos', 'personas' => 'Personas nuevas', 'canchas' => 'Canchas nuevas', 'ediciones' => 'Ediciones nuevas'] as $clave => $rotulo) {
            if ($plan['nuevos'][$clave] !== []) {
                $this->line("  {$rotulo} (".count($plan['nuevos'][$clave]).'): '.implode(', ', $plan['nuevos'][$clave]));
            }
        }

        $dudas = collect($plan['partidos'])->where('ya_esta', false)->flatMap(fn ($p) => array_map(fn ($d) => "{$p['clave']}: {$d}", $p['dudas']));
        if ($dudas->isNotEmpty()) {
            $this->newLine();
            $this->warn('Dudas que trae el mapa:');
            $dudas->each(fn ($d) => $this->line("  · {$d}"));
        }

        $problemas = $carga->problemas();
        if ($problemas !== []) {
            $this->newLine();
            foreach ($problemas as $problema) {
                $this->error("⛔ {$problema}");
            }
            $this->line('No se escribió nada.');

            return self::FAILURE;
        }

        if (! $this->option('confirmar')) {
            $this->newLine();
            $this->line('No se escribió nada. Para cargarlo, agregá --confirmar.');

            return self::SUCCESS;
        }

        if ($nuevos === 0) {
            $this->info('Nada nuevo: todos los partidos del mapa ya estaban.');

            return self::SUCCESS;
        }

        if (! $this->backup('antes-de-cargar')) {
            return self::FAILURE;
        }

        $carga->escribir();

        $registro = storage_path(self::CARPETA_DE_REGISTROS.'/'.pathinfo($archivo, PATHINFO_FILENAME).'-'.now()->format('Ymd_His').'.json');
        if (! is_dir(dirname($registro))) {
            mkdir(dirname($registro), 0755, true);
        }
        file_put_contents($registro, json_encode(['mapa' => basename($archivo), 'creado' => $carga->registro], JSON_PRETTY_PRINT));

        $this->newLine();
        $this->info('⭐ Cargado: '.collect($carga->registro)->map(fn ($ids, $tabla) => "{$tabla} ".count($ids))->implode(' · '));
        $this->line("   Registro: {$registro}");
        $this->line('   Para deshacerlo: php artisan seleccion:cargar --deshacer='.basename($registro));

        return self::SUCCESS;
    }

    private function deshacer(string $archivo): int
    {
        $ruta = is_file($archivo) ? $archivo : storage_path(self::CARPETA_DE_REGISTROS.'/'.$archivo);
        if (! is_file($ruta)) {
            $this->error("No existe el registro {$archivo}.");

            return self::FAILURE;
        }

        if (! $this->backup('antes-de-deshacer')) {
            return self::FAILURE;
        }

        $registro = json_decode(file_get_contents($ruta), true);
        $creado = $registro['creado'] ?? [];
        $resultado = match ($creado['tipo'] ?? null) {
            'completar' => CompletaPartidos::deshacer($creado),
            'torneo' => CargaDeTorneo::deshacer($creado),
            default => CargaDeMapa::deshacer($creado),
        };

        $this->info('Deshecho: '.(collect($resultado['borrados'])->map(fn ($n, $t) => "{$t} {$n}")->implode(' · ') ?: 'nada para borrar'));
        if ($resultado['quedan'] !== []) {
            $this->line('   Quedan porque otra cosa los usa: '.collect($resultado['quedan'])->map(fn ($n, $t) => "{$t} {$n}")->implode(' · '));
        }

        return self::SUCCESS;
    }

    /**
     * Un mapa `completar`: suma el detalle (formaciones, goles, cancha, árbitro, público) a partidos que
     * ya están. Mismo camino que la carga: en seco salvo --confirmar, backup y registro para deshacer.
     */
    private function completar(array $mapa, string $archivo): int
    {
        $carga = new CompletaPartidos($mapa, storage_path('app/private/snapshots'));
        $plan = $carga->plan();

        $this->info(($this->option('confirmar') ? 'Detalle' : 'Detalle en seco').' de '.basename($archivo).': completa partidos que ya están.');
        $this->table(['Partido', 'Cancha', 'Árbitro', 'Público', 'Formaciones', 'Goles', 'En la base'], array_map(fn ($p) => [
            "{$p['clave']} ({$p['goles'][0]}-{$p['goles'][1]})",
            $p['cancha'] ?? '—',
            $p['arbitro'] ? "{$p['arbitro']['nombre']} {$p['arbitro']['apellido']}" : '—',
            $p['publico'] ?? '—',
            count($p['argentina']).' + '.count($p['rival_formacion']),
            count($p['goles_detalle']).' ('.count(array_filter($p['goles_detalle'], fn ($g) => $g['minuto'] !== null)).' con minuto)',
            $p['ya_esta'] ? 'ya completo' : 'se completa',
        ], $plan['partidos']));

        $rotulos = ['fuentes' => 'Fuentes nuevas', 'renombres' => 'Cambian de nombre', 'alias' => 'Alias de clubes',
            'personas' => 'Personas nuevas', 'equipos' => 'Equipos nuevos', 'canchas' => 'Canchas nuevas'];
        foreach ($rotulos as $clave => $rotulo) {
            if ($plan['nuevos'][$clave] !== []) {
                $this->line("  {$rotulo} (".count($plan['nuevos'][$clave]).'): '.implode(', ', $plan['nuevos'][$clave]));
            }
        }

        $dudas = collect($plan['partidos'])->where('ya_esta', false)->flatMap(fn ($p) => array_map(fn ($d) => "{$p['clave']}: {$d}", $p['dudas'] ?? []));
        if ($dudas->isNotEmpty()) {
            $this->newLine();
            $this->warn('Dudas que trae el mapa:');
            $dudas->each(fn ($d) => $this->line("  · {$d}"));
        }

        if ($problemas = $carga->problemas()) {
            $this->newLine();
            foreach ($problemas as $problema) {
                $this->error("⛔ {$problema}");
            }
            $this->line('No se escribió nada.');

            return self::FAILURE;
        }

        if (! $this->option('confirmar')) {
            $this->newLine();
            $this->line('No se escribió nada. Para cargarlo, agregá --confirmar.');

            return self::SUCCESS;
        }
        if (collect($plan['partidos'])->where('ya_esta', false)->isEmpty()) {
            $this->info('Nada nuevo: todos los partidos del mapa ya estaban completos.');

            return self::SUCCESS;
        }
        if (! $this->backup('antes-de-completar')) {
            return self::FAILURE;
        }

        $carga->escribir();
        $this->guardarRegistro($archivo, $carga->registro);

        return self::SUCCESS;
    }

    /**
     * Un mapa `torneo`: organizador, campeón, tabla y planteles de una edición que ya está. Mismo
     * camino: en seco salvo --confirmar, backup y registro para deshacer.
     */
    private function torneo(array $mapa, string $archivo): int
    {
        $carga = new CargaDeTorneo($mapa, storage_path('app/private/snapshots'));
        $t = $mapa['torneo'];

        $this->info(($this->option('confirmar') ? 'Torneo' : 'Torneo en seco').' de '.basename($archivo).": {$t['edicion']}.");
        $this->line("  Campeón: {$t['campeon']} · Organizador: ".implode(', ', $t['organizadores']));
        $this->table(['Pos.', 'Equipo', 'PJ', 'G', 'E', 'P', 'GF', 'GC', 'Pts.'], array_map(
            fn ($f) => [$f['pos'], $f['equipo'], $f['pj'], $f['g'], $f['e'], $f['p'], $f['gf'], $f['gc'], $f['pts']],
            $t['tabla'],
        ));
        foreach ($t['planteles'] as $equipo => $jugadores) {
            $this->line("  Plantel de {$equipo}: ".count($jugadores).' jugadores');
        }
        if ($carga->yaEsta()) {
            $this->line('  La edición ya tiene tabla o planteles: no se vuelve a cargar.');
        }

        if ($problemas = $carga->problemas()) {
            $this->newLine();
            foreach ($problemas as $problema) {
                $this->error("⛔ {$problema}");
            }
            $this->line('No se escribió nada.');

            return self::FAILURE;
        }
        if (! $this->option('confirmar')) {
            $this->newLine();
            $this->line('No se escribió nada. Para cargarlo, agregá --confirmar.');

            return self::SUCCESS;
        }
        if ($carga->yaEsta()) {
            return self::SUCCESS;
        }
        if (! $this->backup('antes-del-torneo')) {
            return self::FAILURE;
        }

        $carga->escribir();
        $this->guardarRegistro($archivo, $carga->registro);

        return self::SUCCESS;
    }

    private function guardarRegistro(string $archivo, array $creado): void
    {
        $registro = storage_path(self::CARPETA_DE_REGISTROS.'/'.pathinfo($archivo, PATHINFO_FILENAME).'-'.now()->format('Ymd_His').'.json');
        if (! is_dir(dirname($registro))) {
            mkdir(dirname($registro), 0755, true);
        }
        file_put_contents($registro, json_encode(['mapa' => basename($archivo), 'creado' => $creado], JSON_PRETTY_PRINT));

        $this->newLine();
        $this->info('⭐ Cargado: '.collect($creado)->except('tipo')->map(fn ($ids, $tabla) => "{$tabla} ".count($ids))->implode(' · '));
        $this->line("   Registro: {$registro}");
        $this->line('   Para deshacerlo: php artisan seleccion:cargar --deshacer='.basename($registro));
    }

    /** El backup antes de escribir. En la base de la suite no hace falta (y no hay Docker en los tests). */
    private function backup(string $motivo): bool
    {
        if (DB::connection()->getDatabaseName() === AppServiceProvider::BASE_DE_PRUEBAS) {
            return true;
        }

        try {
            $this->line('   Backup: '.Backup::hacer($motivo));

            return true;
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());
            $this->line('Sin backup no se escribe nada (regla dura de CLAUDE.md).');

            return false;
        }
    }

    private function tabla(array $mapa, array $partidos): void
    {
        $filas = array_map(fn ($p) => [
            $this->fecha($p),
            $p['ciudad'].($p['cancha'] ? " ({$p['cancha']})" : ''),
            "Argentina {$p['goles'][0]}-{$p['goles'][1]} {$p['rival']['nombre']}",
            $p['oficial'] ? 'oficial' : 'no oficial',
            isset($p['argentina']) ? 'formación y goles' : 'sólo el resultado',
            $mapa['fuentes'][$p['fuente']]['author']
                .(isset($p['fuente_detalle']) ? ' · detalle: '.$mapa['fuentes'][$p['fuente_detalle']]['author'] : ''),
            $p['ya_esta'] ? 'ya está' : 'nuevo',
        ], $partidos);

        $this->table(['Fecha', 'Lugar', 'Partido', 'Tipo', 'Detalle', 'Fuente', 'En la base'], $filas);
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
