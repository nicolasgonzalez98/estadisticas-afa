<?php

namespace App\Support;

use Illuminate\Support\Facades\Process;
use RuntimeException;

/**
 * ⭐ EL BACKUP DE LA BASE (regla dura de CLAUDE.md, chunk 0.3).
 *
 * Antes de cualquier operación de riesgo (un import, una corrección masiva, `migrate`) se hace un
 * dump fechado en `storage/app/backups/` (no se versiona: lo ignora `storage/app/.gitignore`), se
 * comprueba que existe, que pesa más de cero y que el dump terminó entero, y recién ahí se sigue.
 * Si algo de eso falla, tira una excepción: la operación que lo pidió **se detiene**.
 *
 * El dump se hace con el `mariadb-dump` del contenedor (en esta compu no hay cliente de MariaDB en
 * el PATH), igual que `aq:preparar-subida` en Archivo Quemero.
 */
class Backup
{
    public const CARPETA = 'app/backups';

    public const CONTENEDOR = 'seleccion_db';

    /**
     * Hace el dump de la base de la conexión por defecto y devuelve la ruta del archivo.
     *
     * @throws RuntimeException si el dump no se pudo hacer o quedó incompleto.
     */
    public static function hacer(string $motivo = 'manual', string $contenedor = self::CONTENEDOR): string
    {
        $conexion = config('database.connections.'.config('database.default'));
        $base = (string) $conexion['database'];

        $resultado = Process::timeout(600)
            ->env(['MYSQL_PWD' => (string) $conexion['password']])
            ->run([
                'docker', 'exec', '-e', 'MYSQL_PWD', $contenedor,
                'mariadb-dump', '-u', (string) $conexion['username'],
                '--single-transaction', '--skip-lock-tables', '--routines', $base,
            ]);

        // mariadb-dump escribe «-- Dump completed» al final: si no está, el dump se cortó.
        if (! $resultado->successful() || ! str_contains($resultado->output(), '-- Dump completed')) {
            throw new RuntimeException(
                "El backup de «{$base}» falló: no se escribió ningún archivo. ".trim($resultado->errorOutput())
            );
        }

        $carpeta = storage_path(str_replace('/', DIRECTORY_SEPARATOR, self::CARPETA));
        if (! is_dir($carpeta)) {
            mkdir($carpeta, 0755, true);
        }

        $motivo = preg_replace('/[^a-z0-9]+/', '-', strtolower($motivo));
        $ruta = $carpeta.DIRECTORY_SEPARATOR."{$base}_".now()->format('Ymd_His')."_{$motivo}.sql.gz";
        file_put_contents($ruta, gzencode($resultado->output(), 9));

        clearstatcache(true, $ruta);
        if (! is_file($ruta) || filesize($ruta) === 0) {
            throw new RuntimeException("El backup de «{$base}» no quedó en disco ({$ruta}).");
        }

        return $ruta;
    }
}
