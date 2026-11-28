<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * La página del Design System (/estilo), copiada de Archivo Quemero.
 *
 * Existe para que la consistencia sea VERIFICABLE: muestra cada componente en todos sus estados,
 * incluido el vacío. Mientras no haya modelo (etapa 1.1), todo se muestra con ejemplos sintéticos.
 */
class StyleGuideController extends Controller
{
    public function show(): View
    {
        // La tabla de partidos todavía no existe: hasta el chunk 1.1, la base está vacía siempre.
        $hayPartidos = Schema::hasTable('games') && DB::table('games')->exists();

        return view('estilo', [
            'hayPartidos' => $hayPartidos,
            // Paginadores sin filas: sólo hace falta la cuenta para dibujar los controles.
            'paginaDelMedio' => new LengthAwarePaginator([], 137, 50, 2, ['path' => route('styleguide')]),
            'primeraPagina' => new LengthAwarePaginator([], 137, 50, 1, ['path' => route('styleguide')]),
            'paginaLejana' => new LengthAwarePaginator([], 1240, 50, 12, ['path' => route('styleguide')]),
        ]);
    }
}
