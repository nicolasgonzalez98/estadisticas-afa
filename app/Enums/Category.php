<?php

namespace App\Enums;

/**
 * LAS CATEGORÍAS DE UNA SELECCIÓN (docs/modelo.md, «Categorías»; ✔ Nico, 2026-11-13).
 *
 * En la base es texto (`teams.category`) a propósito: sumar una categoría (dudas §2, «y más»:
 * femenina, futsal, playa…) es sumar un caso acá, sin migración. Las cuentas SIEMPRE se separan
 * por categoría: mezclar un partido Sub-17 con uno de la mayor en un mismo total es un dato falso.
 */
enum Category: string
{
    case Mayor = 'mayor';
    case Olimpica = 'olimpica';
    case Sub23 = 'sub_23';
    case Sub20 = 'sub_20';
    case Sub17 = 'sub_17';
    case Sub15 = 'sub_15';
    case B = 'b';

    /** Cómo va en la URL (`?categoria=sub-20`): con guion, como el resto de las URLs del sitio. */
    public function slug(): string
    {
        return str_replace('_', '-', $this->value);
    }

    /**
     * La categoría de un `?categoria=`. Sin parámetro es la Mayor (docs/mapa-del-sitio.md); un valor
     * que no es una categoría devuelve NULL (la página contesta 404).
     */
    public static function fromSlug(?string $slug): ?self
    {
        if ($slug === null || $slug === '') {
            return self::Mayor;
        }

        return self::tryFrom(str_replace('-', '_', $slug));
    }

    /** Cómo se nombra en el sitio. */
    public function label(): string
    {
        return match ($this) {
            self::Mayor => 'Mayor',
            self::Olimpica => 'Olímpica',
            self::Sub23 => 'Sub-23',
            self::Sub20 => 'Sub-20',
            self::Sub17 => 'Sub-17',
            self::Sub15 => 'Sub-15',
            self::B => 'Selección B',
        };
    }
}
