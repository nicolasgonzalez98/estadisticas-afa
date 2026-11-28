<?php

namespace App\Support;

/**
 * Los íconos de Tabler vendorizados en `resources/svg/tabler/` (MIT, ver el LEEME ahí).
 *
 * ⭐ También sirve para los contornos de provincia de `resources/svg/provincias/` (IGN, CC BY 4.0;
 * ver el LEEME ahí): misma forma de leer y de dibujar, otra carpeta.
 *
 * Gemelo chico de `Banderas`: busca el archivo por nombre y devuelve null si no está, sin
 * romper nada. Devuelve el SVG listo para ir EN LÍNEA —sin tamaño ni la clase de Tabler, con la
 * del sistema y `aria-hidden`—, así hereda `currentColor` y se tiñe desde el CSS.
 */
class Iconos
{
    /** @var array<string, string|null> Un archivo se lee una vez por request. */
    private static array $leidos = [];

    public static function svg(string $nombre, string $clase = '', string $carpeta = 'tabler'): ?string
    {
        $crudo = self::$leidos[$carpeta.'/'.$nombre] ??= self::leer($nombre, $carpeta);

        if ($crudo === null) {
            return null;
        }

        $svg = preg_replace('/\s(width|height|class)="[^"]*"/', '', $crudo);

        return preg_replace(
            '/<svg\b/',
            '<svg class="'.e(trim('sa-icono '.$clase)).'" aria-hidden="true" focusable="false"',
            $svg,
            1
        );
    }

    private static function leer(string $nombre, string $carpeta): ?string
    {
        $ruta = resource_path('svg/'.basename($carpeta).'/'.basename($nombre).'.svg');

        return is_file($ruta) ? file_get_contents($ruta) : null;
    }
}
