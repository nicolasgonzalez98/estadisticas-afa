<?php

namespace App\Http\Controllers;

use App\Models\GameEvent;
use App\Models\LineupEntry;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * /jugador/{slug}: LA FICHA DE UN JUGADOR (chunk 1.5; diseño elegido por Nico el 2026-12-28, la
 * opción C del artifact): cabecera con las cifras, ficha técnica al costado y, a la derecha, el
 * resumen por competencia y por rival y todos sus partidos oficiales, por año.
 *
 * Cuentan sólo los oficiales de la mayor; los no oficiales se dicen aparte. Lo que la base no tiene
 * (nacimiento, puesto) va junto en «Sin dato», nunca se rellena. Una persona que nunca jugó para
 * Argentina (un árbitro) no tiene ficha de jugador: 404.
 */
class JugadorController extends Controller
{
    /** Los órdenes de /jugadores, que se eligen desde los encabezados de la tabla. */
    public const ORDENES = ['pj', 'goles', 'apellido'];

    public const POR_PAGINA = 50;

    /**
     * /jugadores: todos los que jugaron para Argentina, con partidos oficiales, goles y período.
     *
     * Filtros (formulario GET, en vivo con filtros-vivos.js): `?competencia=` cuenta sólo los partidos
     * de esa competencia (ofrece las que tienen formaciones de Argentina), `?busqueda=` busca en el
     * nombre y en los otros nombres con que figura (sin acentos ni mayúsculas). `?orden=` sale de los
     * encabezados. De a 50 por página.
     */
    public function index(Request $request): View
    {
        $renglones = LineupEntry::whereNotNull('person_id')->with(['game.edition.competition', 'person.aliases'])->get()
            ->filter(fn (LineupEntry $e) => $e->game && $e->team_id === $e->game->argentina_team_id);

        $competencias = $renglones->map(fn (LineupEntry $e) => $e->game->edition?->competition)->filter()
            ->unique('id')->sortBy(fn ($c) => Str::ascii($c->name))->values();
        $competencia = $competencias->firstWhere('slug', $request->query('competencia'))?->slug;
        $busqueda = Str::limit(trim((string) $request->query('busqueda')), 60, '') ?: null;
        $orden = in_array($request->query('orden'), self::ORDENES, true) ? $request->query('orden') : 'pj';

        if ($competencia) {
            $renglones = $renglones->filter(fn (LineupEntry $e) => $e->game->edition?->competition?->slug === $competencia);
        }
        $goles = GameEvent::whereNotNull('person_id')->whereIn('type', ['gol', 'penal_convertido'])
            ->whereIn('game_id', $renglones->filter(fn ($e) => $e->game->official)->pluck('game_id')->unique())
            ->get()->countBy('person_id');

        $filas = $renglones->groupBy('person_id')->map(function (Collection $es, int $id) use ($goles) {
            $anios = $es->map(fn ($e) => $e->game->played_on?->format('Y'))->filter();

            return (object) [
                'persona' => $es->first()->person,
                'pj' => $es->filter(fn ($e) => $e->game->official)->count(),
                'noOficiales' => $es->reject(fn ($e) => $e->game->official)->count(),
                'goles' => $goles[$id] ?? 0,
                'periodo' => $anios->min() === $anios->max() ? $anios->min() : $anios->min().'–'.$anios->max(),
            ];
        });

        if ($busqueda) {
            $normal = fn (?string $s) => Str::lower(Str::ascii((string) $s));
            $buscado = $normal($busqueda);
            $filas = $filas->filter(fn ($f) => collect([$f->persona->fullName(), $f->persona->first_name.' '.$f->persona->last_name])
                ->merge($f->persona->aliases->pluck('name'))
                ->contains(fn ($nombre) => str_contains($normal($nombre), $buscado)));
        }

        $apellido = fn ($a, $b) => strcmp(Str::ascii($a->persona->last_name.' '.$a->persona->first_name), Str::ascii($b->persona->last_name.' '.$b->persona->first_name));
        $filas = $filas->sortBy(match ($orden) {
            'goles' => [fn ($a, $b) => $b->goles <=> $a->goles, fn ($a, $b) => $b->pj <=> $a->pj, $apellido],
            'apellido' => [$apellido],
            default => [fn ($a, $b) => $b->pj <=> $a->pj, fn ($a, $b) => $b->goles <=> $a->goles, $apellido],
        })->values();

        $pagina = LengthAwarePaginator::resolveCurrentPage();
        $jugadores = new LengthAwarePaginator($filas->forPage($pagina, self::POR_PAGINA)->values(), $filas->count(),
            self::POR_PAGINA, $pagina, ['path' => $request->url(), 'query' => $request->query()]);

        return view('jugadores.index', [
            'jugadores' => $jugadores,
            'competencias' => $competencias,
            'filtros' => ['competencia' => $competencia, 'busqueda' => $busqueda, 'orden' => $orden],
        ]);
    }

    public function show(string $slug): View
    {
        $persona = Person::where('slug', $slug)->with('aliases')->firstOrFail();

        $renglones = LineupEntry::where('person_id', $persona->id)
            ->with(['game.edition.competition', 'game.rival', 'game.argentina', 'game.home', 'sourceClub'])
            ->get()
            ->filter(fn (LineupEntry $e) => $e->game && $e->team_id === $e->game->argentina_team_id)
            ->sortBy(fn (LineupEntry $e) => $e->game->played_on)
            ->values();
        abort_if($renglones->isEmpty(), 404);

        $goles = GameEvent::where('person_id', $persona->id)->whereIn('type', GameEvent::GOLES)
            ->where('type', '!=', 'gol_en_contra')->get()->countBy('game_id');
        $oficiales = $renglones->filter(fn (LineupEntry $e) => $e->game->official)->values();

        $partidos = $oficiales->map(fn (LineupEntry $e) => (object) [
            'partido' => $e->game,
            'resultado' => $e->game->outcome(),
            'goles' => $n = $goles[$e->game_id] ?? 0,
            'club' => $club = $e->sourceClub?->name ?? $e->source_club,
            // El renglón al pie de su fila en «Partidos»: «Rosario Central · 1 gol».
            'nota' => implode(' · ', array_filter([$club, $n ? $n.($n === 1 ? ' gol' : ' goles') : null])) ?: null,
            'competencia' => $e->game->edition?->competition?->name,
            'competenciaSlug' => $e->game->edition?->competition?->slug,
            'anio' => $e->game->edition?->year_start,
            'rival' => $e->game->rival?->name,
            'rivalSlug' => $e->game->rival?->slug,
        ]);

        return view('jugadores.show', [
            'persona' => $persona,
            'partidos' => $partidos,
            'noOficiales' => $renglones->count() - $oficiales->count(),
            // «Representó a»: cada club con su ficha (/club/{slug}), si la fuente lo enlazó a uno.
            'clubes' => $oficiales->map(fn (LineupEntry $e) => ['nombre' => $e->sourceClub?->name ?? $e->source_club, 'slug' => $e->sourceClub?->slug])
                ->filter(fn ($c) => $c['nombre'])->unique('nombre')->values(),
            'balance' => $this->balance($partidos),
            'porCompetencia' => $this->agrupar($partidos, 'competencia'),
            'porRival' => $this->agrupar($partidos, 'rival'),
        ]);
    }

    /** @return array{pj: int, g: int, e: int, p: int, goles: int} */
    private function balance(Collection $partidos): array
    {
        return [
            'pj' => $partidos->count(),
            'g' => $partidos->where('resultado', 'g')->count(),
            'e' => $partidos->where('resultado', 'e')->count(),
            'p' => $partidos->where('resultado', 'p')->count(),
            'goles' => $partidos->sum('goles'),
        ];
    }

    private function agrupar(Collection $partidos, string $campo): Collection
    {
        return $partidos->groupBy($campo)
            ->map(fn (Collection $grupo, string $nombre) => ['nombre' => $nombre, 'slug' => $grupo->first()->{$campo.'Slug'}] + $this->balance($grupo))
            ->sortByDesc('pj')->values();
    }
}
