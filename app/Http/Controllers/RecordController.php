<?php

namespace App\Http\Controllers;

use App\Support\Balance;
use App\Support\RegistroDeRecords;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

/**
 * RÉCORDS Y CURIOSIDADES (`/records`, 2026-12-29), copiado de Archivo Quemero: el índice de rankings
 * al costado (en el celular, un selector) y la tabla del elegido, de a 25. Las rachas tienen su página
 * con todos los partidos. Ver `App\Support\RegistroDeRecords`.
 */
class RecordController extends Controller
{
    public function index(Request $request): View
    {
        $slug = RegistroDeRecords::elegido($request->query('ranking'));

        // El puesto con empates: misma cifra, mismo puesto (1, 2, 2, 4).
        $anterior = null;
        $puesto = 0;
        $filas = RegistroDeRecords::filas($slug)->values()->map(function (array $f, int $i) use (&$anterior, &$puesto) {
            if ($f['cifra'] !== $anterior) {
                $puesto = $i + 1;
                $anterior = $f['cifra'];
            }

            return $f + ['puesto' => $puesto];
        });

        $pagina = LengthAwarePaginator::resolveCurrentPage();
        $paginador = new LengthAwarePaginator($filas->forPage($pagina, RegistroDeRecords::POR_PAGINA)->values(),
            $filas->count(), RegistroDeRecords::POR_PAGINA, $pagina,
            ['path' => $request->url(), 'query' => $request->query()]);

        return view('records.index', [
            'slug' => $slug,
            'ranking' => RegistroDeRecords::RANKINGS[$slug],
            'filas' => $paginador,
            'nota' => RegistroDeRecords::nota($slug),
        ]);
    }

    /** Todos los partidos de una racha, identificada por el ranking y su primer partido. */
    public function racha(string $ranking, string $partido): View
    {
        abort_unless(in_array($ranking, RegistroDeRecords::RACHAS, true), 404);
        $partidos = RegistroDeRecords::racha($ranking, $partido);
        abort_if($partidos === null, 404);
        $partidos = collect($partidos);

        return view('records.racha', [
            'slug' => $ranking,
            'ranking' => RegistroDeRecords::RANKINGS[$ranking],
            'partidos' => $partidos,
            'balance' => Balance::de($partidos),
        ]);
    }
}
