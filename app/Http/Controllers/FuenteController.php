<?php

namespace App\Http\Controllers;

use App\Models\Source;
use App\Support\RegistroDeFuentes;
use Illuminate\View\View;

/**
 * FUENTES (`/fuentes`, 2026-12-29): cada fuente con su autor, su licencia y cuándo se leyó, agrupadas
 * por sitio. Es como se cumple la licencia de RSSSF (docs/mapa-del-sitio.md). Ver
 * `App\Support\RegistroDeFuentes`.
 */
class FuenteController extends Controller
{
    public function index(): View
    {
        return view('fuentes.index', [
            'grupos' => RegistroDeFuentes::grupos(),
            'total' => Source::count(),
            'sinFuente' => RegistroDeFuentes::partidosSinFuente(),
        ]);
    }
}
