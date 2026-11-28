<?php

namespace App\Support;

/**
 * La dirección de un CSS o JS propio con su versión (paquete D6, 2026-10-15).
 *
 * `public/.htaccess` le dice al navegador que guarde estos archivos un año. Para que después de
 * un deploy no siga usando el viejo, la dirección lleva la fecha de modificación del archivo
 * (`site.css?v=1760000000`): si el archivo cambia, cambia la dirección.
 */
class Recurso
{
    public static function url(string $ruta): string
    {
        $archivo = public_path($ruta);

        return asset($ruta).(is_file($archivo) ? '?v='.filemtime($archivo) : '');
    }
}
