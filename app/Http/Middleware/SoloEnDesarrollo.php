<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Páginas de trabajo que no son para el visitante (`/dudas`, `/estilo`): en producción dan 404,
 * como si no existieran (✔ Nico, 2026-10-14). En local y en la suite se ven como siempre.
 *
 * ⚠️ 404 y no 403: un 403 confirma que ahí hay algo.
 */
class SoloEnDesarrollo
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(app()->environment(['local', 'testing']), 404);

        return $next($request);
    }
}
