<?php

namespace App\Http\Controllers;

use App\Enums\Category;
use App\Support\EjemplosDeEstilo;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * La página del Design System (/estilo), copiada de Archivo Quemero.
 *
 * Existe para que la consistencia sea VERIFICABLE: muestra cada componente en todos sus estados,
 * incluido el vacío. Todo se muestra con ejemplos sintéticos armados en memoria (App\Support\EjemplosDeEstilo).
 */
class StyleGuideController extends Controller
{
    public function show(): View
    {
        $hayPartidos = Schema::hasTable('games') && DB::table('games')->exists();

        return view('estilo', [
            'hayPartidos' => $hayPartidos,
            // Paginadores sin filas: sólo hace falta la cuenta para dibujar los controles.
            'paginaDelMedio' => new LengthAwarePaginator([], 137, 50, 2, ['path' => route('styleguide')]),
            'primeraPagina' => new LengthAwarePaginator([], 137, 50, 1, ['path' => route('styleguide')]),
            'paginaLejana' => new LengthAwarePaginator([], 1240, 50, 12, ['path' => route('styleguide')]),
            // Los partidos de ejemplo: en memoria, nunca en la base (ver EjemplosDeEstilo).
            'partidoCompleto' => EjemplosDeEstilo::completo(),
            'partidoMinimo' => EjemplosDeEstilo::minimo(),
            'partidoSinMarcador' => EjemplosDeEstilo::sinMarcador(),
            'indiceDeAnios' => EjemplosDeEstilo::indice(),
            'fuenteDeEjemplo' => EjemplosDeEstilo::fuente(),
            'categoriasDeEjemplo' => [Category::Mayor, Category::Sub20],
        ]);
    }
}
