<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * EL MENÚ DE LA BARRA, tal como lo define `docs/mapa-del-sitio.md` (✔ Nico, 2026-11-13).
 *
 * Copiado de Archivo Quemero con una garantía: **una entrada sólo se vuelve enlace si su ruta
 * existe**. Lo que todavía no tiene página se muestra igual, apagado y con su motivo: lo que falta
 * se dice, no se esconde. A medida que la etapa 1 sume páginas, las entradas se encienden solas.
 *
 * La categoría no es una sección (es un filtro de cada listado), así que acá no aparece.
 */
class NavPrincipal
{
    private const TODAVIA = 'Todavía no está: se arma en la etapa 1.';

    /**
     * `title` + `route` (opcional) + `items` (si es un desplegable) + `activa_en` (rutas extra que
     * cuentan como «estoy acá»).
     */
    private const GRUPOS = [
        ['title' => 'Copas', 'route' => 'copas.index', 'activa_en' => ['copas.index', 'copas.competencia', 'copas.edicion']],
        ['title' => 'Partidos', 'route' => 'partidos.index', 'activa_en' => ['partidos.index', 'partidos.anio', 'partidos.show']],
        ['title' => 'Jugadores', 'route' => 'jugadores.index', 'activa_en' => ['jugadores.index', 'jugadores.show']],
        ['title' => 'Técnicos', 'route' => 'tecnicos.index', 'activa_en' => ['tecnicos.index', 'tecnicos.show']],
        ['title' => 'Clubes', 'route' => 'clubes.index', 'activa_en' => ['clubes.index', 'clubes.show']],
        ['title' => 'Rivales', 'route' => 'rivales.index', 'activa_en' => ['rivales.index', 'rivales.show']],
        [
            'title' => 'Más',
            'items' => [
                ['title' => 'Goleadores', 'route' => 'goleadores.index'],
                ['title' => 'Árbitros', 'route' => 'arbitros.index', 'activa_en' => ['arbitros.index', 'arbitros.show']],
                ['title' => 'Estadios', 'route' => 'estadios.index', 'activa_en' => ['estadios.index', 'estadios.show']],
                ['title' => 'Récords y curiosidades', 'route' => 'records.index', 'activa_en' => ['records.index', 'records.racha']],
                ['title' => 'Fuentes', 'route' => 'fuentes.index'],
            ],
        ],
    ];

    /** El árbol resuelto: cada entrada trae `href` (null si todavía no hay página). */
    public static function grupos(): array
    {
        return array_map(fn (array $grupo) => self::resolver($grupo), self::GRUPOS);
    }

    private static function resolver(array $item): array
    {
        $ruta = $item['route'] ?? null;
        $existe = $ruta !== null && Route::has($ruta);

        $resuelto = [
            'title' => $item['title'],
            'href' => $existe ? route($ruta) : null,
            'note' => $existe || isset($item['items']) ? null : self::TODAVIA,
            'activa_en' => $item['activa_en'] ?? array_filter([$ruta]),
        ];

        if (isset($item['items'])) {
            $resuelto['items'] = array_map(fn (array $hijo) => self::resolver($hijo), $item['items']);
        }

        return $resuelto;
    }
}
