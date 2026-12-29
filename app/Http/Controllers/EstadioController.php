<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Venue;
use App\Support\Balance;
use App\Support\Paises;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * /estadios y /estadio/{slug}: dónde jugó Argentina (tanda 3 del estilo, 2026-12-29). El listado,
 * por país en desplegables cerrados, con un buscador por nombre o ciudad (✔ Nico, 2026-12-29); la
 * ficha, como la del árbitro.
 *
 * - Cuentan sólo los oficiales; los no oficiales se dicen aparte.
 * - Un partido sin cancha identificada no está en ninguna: se dice al pie cuántos son.
 */
class EstadioController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = Str::limit(trim((string) $request->query('busqueda')), 60, '') ?: null;
        $normal = fn (?string $s) => Str::lower(Str::ascii((string) $s));

        $canchas = Venue::with('games')->get()->filter(fn (Venue $v) => $v->games->isNotEmpty())
            ->filter(fn (Venue $v) => ! $busqueda || str_contains($normal($v->name.' '.$v->city), $normal($busqueda)))
            ->map(fn (Venue $v) => (object) [
                'cancha' => $v,
                'partidos' => $v->games->count(),
                'noOficiales' => $v->games->where('official', false)->count(),
            ]);

        $paises = $canchas->groupBy(fn ($f) => (string) $f->cancha->country)
            ->map(fn ($filas, $codigo) => (object) [
                'codigo' => $codigo,
                'nombre' => Paises::nombre($codigo) ?? ($codigo ?: 'País sin cargar'),
                'canchas' => $filas->sortBy([
                    fn ($a, $b) => $b->partidos <=> $a->partidos,
                    fn ($a, $b) => strcmp(\Illuminate\Support\Str::ascii($a->cancha->name), \Illuminate\Support\Str::ascii($b->cancha->name)),
                ])->values(),
                'partidos' => $filas->sum('partidos'),
            ])
            ->sortByDesc('partidos')->values();

        return view('estadios.index', [
            'paises' => $paises,
            'canchas' => $canchas->count(),
            'busqueda' => $busqueda,
            'sinCancha' => Game::whereNull('venue_id')->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $cancha = Venue::where('slug', $slug)->with('owner')->firstOrFail();
        $partidos = $cancha->games()->with(['argentina', 'rival', 'home', 'edition'])->orderBy('played_on')->orderBy('id')->get();
        abort_if($partidos->isEmpty(), 404);
        $oficiales = $partidos->where('official', true)->values();

        return view('estadios.show', [
            'cancha' => $cancha,
            'oficiales' => $oficiales,
            'noOficiales' => $partidos->where('official', false)->values(),
            'balance' => Balance::de($oficiales),
            'primero' => $partidos->first(),
            'ultimo' => $partidos->last(),
        ]);
    }
}
