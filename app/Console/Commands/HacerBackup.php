<?php

namespace App\Console\Commands;

use App\Support\Backup;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * `seleccion:backup`: el dump fechado de la base, a mano (chunk 0.3).
 *
 * Los imports lo van a llamar solos antes de escribir, y `migrate` también (ver AppServiceProvider).
 */
class HacerBackup extends Command
{
    protected $signature = 'seleccion:backup
        {--motivo=manual : Una palabra que queda en el nombre del archivo}
        {--contenedor='.Backup::CONTENEDOR.' : Contenedor de Docker donde corre MariaDB}';

    protected $description = 'Hace un dump fechado de la base en storage/app/backups y comprueba que quedó entero';

    public function handle(): int
    {
        $base = DB::connection()->getDatabaseName();
        $this->line("Haciendo el backup de <info>{$base}</info>…");

        try {
            $ruta = Backup::hacer($this->option('motivo'), $this->option('contenedor'));
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());
            $this->line('Si el backup no se puede hacer, no se sigue con la operación (regla dura de CLAUDE.md).');

            return self::FAILURE;
        }

        $tablas = count(DB::select('SHOW TABLES'));
        $this->line('⭐ Backup listo: <info>'.$ruta.'</info>');
        $this->line(sprintf(
            '   %s bytes comprimido, %d tablas en la base.',
            number_format(filesize($ruta), 0, ',', '.'),
            $tablas,
        ));

        return self::SUCCESS;
    }
}
