<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Los paises que el archivo puede llegar a nombrar, y como se escriben en castellano.
 *
 * Existe porque el dato se guarda en ISO de dos letras (`venues.country`, `clubs.country`,
 * `person_nationalities.country`) y la pagina tiene que decir «Argentina», no «AR». Es un mapa chico a
 * proposito: no es una tabla de paises del mundo, son los lugares donde un partido de Huracan
 * pudo haberse jugado.
 *
 * ⚠️ Un codigo que no este en la lista NO se descarta ni se inventa: se muestra tal cual vino.
 * Perder el dato por no tener la traduccion seria peor que mostrar «SE».
 */
class Paises
{
    /** @var array<string, string> */
    public const NOMBRES = [
        'AR' => 'Argentina',
        'UY' => 'Uruguay',
        'BR' => 'Brasil',
        'CL' => 'Chile',
        'CH' => 'Suiza',
        'PY' => 'Paraguay',
        'BO' => 'Bolivia',
        'PE' => 'Perú',
        'EC' => 'Ecuador',
        'CO' => 'Colombia',
        'VE' => 'Venezuela',
        'GT' => 'Guatemala',
        'MX' => 'México',
        'US' => 'Estados Unidos',
        'ES' => 'España',
        'PT' => 'Portugal',
        'IT' => 'Italia',
        'JP' => 'Japón',
        'GR' => 'Grecia',
        'AL' => 'Albania',
        'AM' => 'Armenia',
        'DE' => 'Alemania',
        'HR' => 'Croacia',
        'IL' => 'Israel',
        'SK' => 'Eslovaquia',
        'FR' => 'Francia',
        'ID' => 'Indonesia',
        'PL' => 'Polonia',
        'RO' => 'Rumania',
        'TR' => 'Turquía',
        'AE' => 'Emiratos Árabes Unidos',
        'CR' => 'Costa Rica',
        'QA' => 'Catar',
        'SA' => 'Arabia Saudita',
        'CA' => 'Canadá',
        'KR' => 'Corea del Sur',
        'SV' => 'El Salvador',
        'HU' => 'Hungría',
        'LT' => 'Lituania',
        'IQ' => 'Irak',
        'TH' => 'Tailandia',
        // ✔ Nico (2026-10-19): «Inglaterra», como se dice en el fútbol. Hoy el código lo usan
        // Middlesbrough y su cancha, Ayresome Park.
        'GB' => 'Inglaterra',
        // Brisbane City y Marconi, clubes de los traspasos de Globopedia (2026-10-21).
        'AU' => 'Australia',
        // Clubes de los traspasos de Transfermarkt (2026-10-22): el país ya estaba en
        // `clubes-transfermarkt.php`, faltaba el nombre y la bandera.
        'BE' => 'Bélgica',
        'BG' => 'Bulgaria',
        'CN' => 'China',
        'CY' => 'Chipre',
        'FI' => 'Finlandia',
        'IE' => 'Irlanda',
        'LI' => 'Liechtenstein',
        'LV' => 'Letonia',
        'MY' => 'Malasia',
        'NL' => 'Países Bajos',
        'RU' => 'Rusia',
        // ⚠️ No es un código ISO de país: es la subdivisión del Reino Unido (ISO 3166-2), como
        // `gb-sct.svg` de flag-icons. Rangers FC, de Glasgow.
        'GB-SCT' => 'Escocia',
    ];

    /**
     * Otras formas en que una fuente escribe un país entre paréntesis: Globopedia pone «Al Ahli
     * (Emiratos Árabes)», sin el «Unidos».
     *
     * @var array<string, string> slug del texto => código
     */
    private const OTRAS_ESCRITURAS = [
        'emiratos-arabes' => 'AE',
    ];

    /** El nombre de un pais, o el propio codigo si no lo tenemos traducido. */
    public static function nombre(?string $codigo): ?string
    {
        if (blank($codigo)) {
            return null;
        }

        $codigo = strtoupper($codigo);

        return self::NOMBRES[$codigo] ?? $codigo;
    }

    /**
     * El codigo que corresponde a un pedazo de URL (`argentina` → `AR`).
     *
     * ⭐ La URL lleva el NOMBRE en slug y no el codigo: en este sitio las direcciones se leen
     * (`/partido/san-lorenzo-huracan-clausura-2026`), y `/estadios/pais/ar` no dice nada. Se
     * acepta igual el codigo, porque una direccion escrita a mano no tiene por que fallar.
     */
    public static function desdeSlug(string $slug): ?string
    {
        $slug = Str::slug($slug);

        foreach (self::NOMBRES as $codigo => $nombre) {
            if (Str::slug($nombre) === $slug || strtolower($codigo) === $slug) {
                return $codigo;
            }
        }

        return null;
    }

    /**
     * ⭐ El nombre de un club sin el país entre paréntesis, y el código de ese país:
     * «Morelia (México)» → ['Morelia', 'MX'] (✔ Nico, 2026-10-21: el país va como bandera).
     *
     * ⚠️ Sólo si el paréntesis es un país de la lista. «Huracán (Luján)» o «Sarmiento (Santiago)»
     * dicen una ciudad, y ésa sí distingue al club: quedan como están, con el código en NULL.
     *
     * @return array{0: string, 1: string|null}
     */
    public static function separarDelNombre(string $nombre): array
    {
        if (! preg_match('/^(.+?)\s*\(([^()]+)\)$/u', trim($nombre), $m)) {
            return [$nombre, null];
        }

        $texto = Str::slug($m[2]);
        $codigo = self::OTRAS_ESCRITURAS[$texto] ?? null;

        foreach (self::NOMBRES as $clave => $pais) {
            if ($codigo === null && Str::slug($pais) === $texto) {
                $codigo = $clave;
            }
        }

        return $codigo === null ? [$nombre, null] : [$m[1], $codigo];
    }

    /** El pedazo de URL de un pais: `AR` → `argentina`. */
    public static function slug(string $codigo): string
    {
        return Str::slug(self::nombre($codigo) ?? $codigo);
    }
}
