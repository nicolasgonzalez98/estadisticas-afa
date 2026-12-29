<?php

namespace App\Http\Controllers;

use App\Support\Buscador;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * EL BUSCADOR (1.8 del plan, 2026-12-29; ✔ Nico: «Campo en la barra»). `/buscar?q=` muestra todos
 * los resultados agrupados; `/buscar/sugerencias?q=` devuelve el pedacito de HTML que la barra
 * despliega mientras se escribe (`public/js/buscador.js`). Ver `App\Support\Buscador`.
 */
class BuscadorController extends Controller
{
    /** Cuántas sugerencias por grupo en la barra; el resto, en «Ver los N resultados». */
    public const SUGERENCIAS = 4;

    public function index(Request $request): View
    {
        $grupos = Buscador::buscar($this->q($request));

        return view('buscar.index', [
            'q' => trim($this->q($request)),
            'valida' => Buscador::limpiar($this->q($request)) !== null,
            'grupos' => $grupos,
            'total' => $grupos->sum('total'),
        ]);
    }

    public function sugerencias(Request $request): View
    {
        $q = Buscador::limpiar($this->q($request));
        $grupos = Buscador::buscar($q, self::SUGERENCIAS);

        return view('buscar._sugerencias', ['q' => $q, 'grupos' => $grupos, 'total' => $grupos->sum('total')]);
    }

    /** `?q[]=x` llega como arreglo: se toma como búsqueda vacía. */
    private function q(Request $request): string
    {
        $q = $request->query('q');

        return is_string($q) ? $q : '';
    }
}
