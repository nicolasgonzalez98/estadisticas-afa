<?php

namespace App\Support;

/**
 * ⭐ QUÉ BANDERAS HAY EN `public/banderas/`.
 *
 * Gemelo chico de `Escudos`: mismo patrón (se sirven derecho desde `public/`, sin build, con
 * el mismo criterio de «la clave natural nunca es el texto que imprime la fuente»), pero acá
 * la clave es el **código ISO** de `Paises::NOMBRES` y no un slug que arma cada club.
 *
 * ⚠️ Vendorizadas a mano desde flag-icons (MIT) — ver `public/banderas/LEEME.md`. Un código sin
 * archivo no rompe nada: `<x-bandera>` cae al nombre del país solo, sin bandera.
 */
class Banderas
{
    public const CARPETA = 'banderas';

    /** La URL de la bandera de un país, o NULL si no la tenemos. */
    public static function de(?string $codigo): ?string
    {
        if (blank($codigo)) {
            return null;
        }

        $codigo = strtolower($codigo);

        // Dos letras, o una subdivisión como `gb-sct` (Escocia).
        if (! preg_match('/^[a-z]{2}(-[a-z]{3})?$/', $codigo)) {
            return null;
        }

        $ruta = public_path(self::CARPETA.'/'.$codigo.'.svg');

        return is_file($ruta) ? asset(self::CARPETA.'/'.$codigo.'.svg') : null;
    }
}
