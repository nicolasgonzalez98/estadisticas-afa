<?php

namespace App\Support;

use App\Models\Game;
use App\Models\GameEvent;
use App\Models\LineupEntry;
use App\Models\Person;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * RÉCORDS Y CURIOSIDADES (`/records`, 2026-12-29, ✔ Nico: «seguí con récords»). Copiado de
 * `App\Support\RegistroDeRecords` de Archivo Quemero (el índice de rankings al costado y la tabla del
 * elegido), con los rankings que los datos de acá sostienen.
 *
 * - Cuentan **sólo los oficiales** (la regla de todas las cifras del sitio).
 * - Todas las filas tienen la MISMA forma, así una sola tabla las muestra:
 *   nombre · url · sub (línea gris debajo) · extra · extraUrl (otra columna) · cifra · cifraUrl.
 * - Quedaron afuera los de Archivo Quemero que acá no tienen datos: tarjetas, cambios, edades (no
 *   hay ninguna fecha de nacimiento), jugadores por DT (no hay técnicos hasta 1924). «Más partidos» y
 *   «más goles» ya son /jugadores y /goleadores.
 * - Un ranking que se apoya en un dato incompleto (minutos, capitanes) lo dice al pie (`nota()`).
 */
class RegistroDeRecords
{
    public const POR_PAGINA = 25;

    /** Lo que ofrece el índice, agrupado. El primero es el que se abre sin elegir. */
    public const RANKINGS = [
        'goleadas' => ['grupo' => 'Equipo', 'titulo' => 'Mayores goleadas', 'bajada' => 'Las victorias por más diferencia de gol.', 'columna' => 'Partido', 'extra' => null, 'cifra' => 'Resultado'],
        'derrotas' => ['grupo' => 'Equipo', 'titulo' => 'Peores derrotas', 'bajada' => 'Las derrotas por más diferencia de gol.', 'columna' => 'Partido', 'extra' => null, 'cifra' => 'Resultado'],
        'mas-goles' => ['grupo' => 'Equipo', 'titulo' => 'Partidos con más goles', 'bajada' => 'Los partidos con más goles entre los dos equipos.', 'columna' => 'Partido', 'extra' => null, 'cifra' => 'Goles'],
        'invicto' => ['grupo' => 'Equipo', 'titulo' => 'Invictos más largos', 'racha' => 'Invicto de :n partidos', 'bajada' => 'Partidos seguidos sin perder.', 'columna' => 'Racha', 'extra' => null, 'cifra' => 'Partidos'],
        'victorias-seguidas' => ['grupo' => 'Equipo', 'titulo' => 'Victorias seguidas', 'racha' => ':n victorias seguidas', 'bajada' => 'Partidos seguidos ganados.', 'columna' => 'Racha', 'extra' => null, 'cifra' => 'Partidos'],
        'sin-ganar' => ['grupo' => 'Equipo', 'titulo' => 'Rachas sin ganar', 'racha' => ':n partidos sin ganar', 'bajada' => 'Partidos seguidos sin una victoria.', 'columna' => 'Racha', 'extra' => null, 'cifra' => 'Partidos'],
        'derrotas-seguidas' => ['grupo' => 'Equipo', 'titulo' => 'Derrotas seguidas', 'racha' => ':n derrotas seguidas', 'bajada' => 'Partidos seguidos perdidos.', 'columna' => 'Racha', 'extra' => null, 'cifra' => 'Partidos'],
        'trayectorias' => ['grupo' => 'Jugadores', 'titulo' => 'Trayectorias más largas', 'bajada' => 'Del primer al último partido oficial con la Selección.', 'columna' => 'Jugador', 'extra' => null, 'cifra' => 'Tiempo'],
        'gol-en-el-debut' => ['grupo' => 'Jugadores', 'titulo' => 'Gol en el debut', 'bajada' => 'Los que convirtieron en su primer partido oficial.', 'columna' => 'Jugador', 'extra' => 'Debut', 'cifra' => 'Goles'],
        'goles-en-un-partido' => ['grupo' => 'Jugadores', 'titulo' => 'Más goles en un partido', 'bajada' => 'Tres goles o más en un mismo partido.', 'columna' => 'Jugador', 'extra' => 'Partido', 'cifra' => 'Goles'],
        'goles-rapidos' => ['grupo' => 'Jugadores', 'titulo' => 'Goles más rápidos', 'bajada' => 'Los goles convertidos más temprano en un partido.', 'columna' => 'Jugador', 'extra' => 'Partido', 'cifra' => 'Minuto'],
        'capitanes' => ['grupo' => 'Jugadores', 'titulo' => 'Más veces capitán', 'bajada' => 'Los que más partidos oficiales jugaron de capitán.', 'columna' => 'Jugador', 'extra' => null, 'cifra' => 'Partidos'],
    ];

    /** Los rankings que son rachas: cada uno tiene su página con todos los partidos. */
    public const RACHAS = ['invicto', 'victorias-seguidas', 'sin-ganar', 'derrotas-seguidas'];

    /** «Goles más rápidos» muestra los primeros, no los 94 goles con minuto. */
    private const RAPIDOS = 50;

    /** Lo que cuenta como haber jugado (la misma regla de la ficha del jugador). */
    private const JUGO = ['titular', 'suplente_ingreso'];

    /** Los goles de un jugador (el gol en contra suma a Argentina, pero no es de un argentino). */
    private const DE_JUGADOR = ['gol', 'penal_convertido'];

    public static function elegido(?string $slug): string
    {
        return array_key_exists((string) $slug, self::RANKINGS) ? $slug : array_key_first(self::RANKINGS);
    }

    /** @return Collection<int, array{nombre: string, url: ?string, sub: ?string, extra: ?string, extraUrl: ?string, cifra: string}> */
    public static function filas(string $slug): Collection
    {
        return match ($slug) {
            'goleadas', 'derrotas', 'mas-goles' => self::resultados($slug),
            'invicto', 'victorias-seguidas', 'sin-ganar', 'derrotas-seguidas' => self::rachas($slug),
            'trayectorias' => self::trayectorias(),
            'gol-en-el-debut' => self::golEnElDebut(),
            'goles-en-un-partido' => self::golesEnUnPartido(),
            'goles-rapidos' => self::golesRapidos(),
            'capitanes' => self::capitanes(),
            default => collect(),
        };
    }

    /**
     * Lo que falta para que el ranking esté completo, dicho al pie: los partidos sin formación (no se
     * sabe quién jugó), los goles sin autor o sin minuto y los partidos sin capitán. Sólo en los
     * rankings que dependen de eso, y sólo si falta algo.
     */
    public static function nota(string $slug): ?string
    {
        $oficiales = self::oficiales();
        $formaciones = self::formacionesDeArgentina($oficiales);
        $goles = self::golesDeArgentina($oficiales);
        $deJugadores = (int) $oficiales->sum('argentina_goals') - $goles->where('type', 'gol_en_contra')->count();
        $conAutor = $goles->whereIn('type', self::DE_JUGADOR)->whereNotNull('person_id');

        $sinFormacion = fn () => ($n = $formaciones->pluck('game_id')->unique()->count()) < $oficiales->count()
            ? 'Sólo los partidos con formación cargada: '.$n.' de '.$oficiales->count().'.' : null;
        $afuera = fn (int $n, string $motivo) => $n > 0 ? 'Quedan afuera '.$n.' '.($n === 1 ? 'gol' : 'goles').' '.$motivo.'.' : null;

        $partes = match ($slug) {
            'trayectorias' => [$sinFormacion()],
            'gol-en-el-debut' => [$sinFormacion(), $afuera($deJugadores - $conAutor->count(), 'sin autor')],
            'goles-en-un-partido' => [$afuera($deJugadores - $conAutor->count(), 'sin autor')],
            'goles-rapidos' => [$afuera($deJugadores - $conAutor->whereNotNull('minute')->count(), 'sin autor o sin minuto')],
            'capitanes' => [($n = $formaciones->where('captain', true)->pluck('game_id')->unique()->count()) < $oficiales->count()
                ? 'Sólo los partidos con capitán cargado: '.$n.' de '.$oficiales->count().'.' : null],
            default => [],
        };

        return implode(' ', array_filter($partes)) ?: null;
    }

    // ------------------------------------------------------------------ equipo

    private static function resultados(string $cual): Collection
    {
        $dif = fn (Game $g) => $g->argentina_goals - $g->rival_goals;

        return self::oficiales()->filter(fn (Game $g) => $g->hasScore())
            ->filter(fn (Game $g) => match ($cual) {
                'goleadas' => $dif($g) > 0,
                'derrotas' => $dif($g) < 0,
                default => true,
            })
            ->sortBy(match ($cual) {
                'goleadas' => [fn ($a, $b) => $dif($b) <=> $dif($a), fn ($a, $b) => $b->argentina_goals <=> $a->argentina_goals],
                'derrotas' => [fn ($a, $b) => $dif($a) <=> $dif($b), fn ($a, $b) => $b->rival_goals <=> $a->rival_goals],
                default => [fn ($a, $b) => ($b->argentina_goals + $b->rival_goals) <=> ($a->argentina_goals + $a->rival_goals)],
            })
            ->values()
            ->map(fn (Game $g) => [
                // Argentina siempre primero, como en todo el sitio: el resultado se lee desde Argentina
                // (6-0, 2-6); en «Partidos con más goles» va en el nombre (como en Archivo Quemero).
                'nombre' => $cual === 'mas-goles'
                    ? $g->argentina->name.' '.$g->argentina_goals.' – '.$g->rival->name.' '.$g->rival_goals
                    : $g->argentina->name.' – '.$g->rival->name,
                'url' => route('partidos.show', $g->slug),
                'sub' => $g->edition?->label.' · '.$g->dateLabel(),
                'extra' => null, 'extraUrl' => null,
                'cifra' => $cual === 'mas-goles'
                    ? (string) ($g->argentina_goals + $g->rival_goals)
                    : $g->argentina_goals.'-'.$g->rival_goals,
            ]);
    }

    private static function sigue(string $ranking): callable
    {
        return match ($ranking) {
            'invicto' => fn (string $r) => $r !== 'p',
            'victorias-seguidas' => fn (string $r) => $r === 'g',
            'sin-ganar' => fn (string $r) => $r !== 'g',
            default => fn (string $r) => $r === 'p',
        };
    }

    /**
     * Las rachas: partidos oficiales seguidos que cumplen la condición, de la más larga a la más corta
     * (a igual largo, la más vieja primero). Un partido sin resultado la corta: no se sabe cómo salió,
     * y saltearlo uniría dos rachas que quizás no lo fueron. Cada una es la lista de sus partidos.
     *
     * @return list<list<Game>>
     */
    public static function rachasDe(string $ranking): array
    {
        $sigue = self::sigue($ranking);
        $rachas = [];
        $actual = [];
        foreach (self::oficiales() as $g) {
            $r = $g->outcome();
            if ($r !== null && $sigue($r)) {
                $actual[] = $g;

                continue;
            }
            if (count($actual) > 1) {
                $rachas[] = $actual;
            }
            $actual = [];
        }
        if (count($actual) > 1) {
            $rachas[] = $actual;
        }

        return collect($rachas)->sortBy([fn ($a, $b) => count($b) <=> count($a)])->values()->all();
    }

    /** La racha de `$ranking` que empieza en el partido `$slug`, o null. */
    public static function racha(string $ranking, string $slug): ?array
    {
        return collect(self::rachasDe($ranking))->first(fn (array $r) => $r[0]->slug === $slug);
    }

    private static function rachas(string $ranking): Collection
    {
        return collect(self::rachasDe($ranking))->map(function (array $r) use ($ranking) {
            $url = route('records.racha', [$ranking, $r[0]->slug]);
            $balance = collect($r)->countBy(fn (Game $g) => $g->outcome());

            return [
                'nombre' => $r[0]->dateLabel().' – '.end($r)->dateLabel(),
                'url' => $url,
                'sub' => collect(['g' => 'G', 'e' => 'E', 'p' => 'P'])
                    ->filter(fn ($l, $k) => $balance->has($k))
                    ->map(fn ($l, $k) => $balance[$k].' '.$l)->implode(' · '),
                'extra' => null, 'extraUrl' => null,
                'cifra' => (string) count($r),
            ];
        });
    }

    // ------------------------------------------------------------------ jugadores

    /** Los partidos oficiales que jugó cada persona, en orden (para debut y trayectoria). */
    private static function presencias(Collection $oficiales): Collection
    {
        $orden = $oficiales->pluck('id')->flip();

        return self::formacionesDeArgentina($oficiales)
            ->whereIn('role', self::JUGO)->whereNotNull('person_id')
            ->sortBy(fn (LineupEntry $l) => $orden[$l->game_id])
            ->groupBy('person_id')
            ->map(fn (Collection $l) => $l->map(fn (LineupEntry $e) => $oficiales->firstWhere('id', $e->game_id))->values());
    }

    private static function trayectorias(): Collection
    {
        $presencias = self::presencias(self::oficiales())
            ->filter(fn (Collection $p) => $p->first()->played_on->lt($p->last()->played_on));
        $personas = Person::whereIn('id', $presencias->keys())->get()->keyBy('id');

        return $presencias
            ->map(fn (Collection $p, $id) => [
                'p' => $personas[$id],
                'desde' => $p->first()->played_on,
                'hasta' => $p->last()->played_on,
            ])
            ->sortBy([
                fn ($a, $b) => (int) $b['desde']->diffInDays($b['hasta']) <=> (int) $a['desde']->diffInDays($a['hasta']),
                fn ($a, $b) => strcmp(self::orden($a['p']), self::orden($b['p'])),
            ])
            ->values()
            ->map(fn (array $f) => self::fila($f['p'], self::aniosYMeses($f['desde'], $f['hasta']),
                sub: $f['desde']->format('Y') === $f['hasta']->format('Y') ? $f['desde']->format('Y') : $f['desde']->format('Y').'–'.$f['hasta']->format('Y')));
    }

    private static function golEnElDebut(): Collection
    {
        $oficiales = self::oficiales();
        $debuts = self::presencias($oficiales)->map(fn (Collection $p) => $p->first()->id);
        $goles = self::golesDeArgentina($oficiales)
            ->whereIn('type', self::DE_JUGADOR)->whereNotNull('person_id')
            ->filter(fn (GameEvent $e) => ($debuts[$e->person_id] ?? null) === $e->game_id)
            ->groupBy('person_id');

        return self::porJugadorEnPartido($goles, $oficiales);
    }

    private static function golesEnUnPartido(): Collection
    {
        $oficiales = self::oficiales();
        $goles = self::golesDeArgentina($oficiales)
            ->whereIn('type', self::DE_JUGADOR)->whereNotNull('person_id')
            ->groupBy(fn (GameEvent $e) => $e->person_id.'|'.$e->game_id)
            ->filter(fn (Collection $g) => $g->count() >= 3);

        return self::porJugadorEnPartido($goles, $oficiales);
    }

    /** Una fila por grupo de goles de un jugador en un partido: más goles primero, después el más viejo. */
    private static function porJugadorEnPartido(Collection $grupos, Collection $oficiales): Collection
    {
        $orden = $oficiales->pluck('id')->flip();

        return $grupos->values()
            ->sortBy([
                fn ($a, $b) => $b->count() <=> $a->count(),
                fn ($a, $b) => $orden[$a->first()->game_id] <=> $orden[$b->first()->game_id],
            ])
            ->values()
            ->map(fn (Collection $g) => self::fila($g->first()->person, (string) $g->count(),
                partido: $oficiales->firstWhere('id', $g->first()->game_id)));
    }

    private static function golesRapidos(): Collection
    {
        $oficiales = self::oficiales();
        $orden = $oficiales->pluck('id')->flip();

        return self::golesDeArgentina($oficiales)
            ->whereIn('type', self::DE_JUGADOR)->whereNotNull('person_id')->whereNotNull('minute')
            ->sortBy([
                fn ($a, $b) => $a->minute <=> $b->minute,
                fn ($a, $b) => ($a->minute_extra ?? 0) <=> ($b->minute_extra ?? 0),
                fn ($a, $b) => $orden[$a->game_id] <=> $orden[$b->game_id],
            ])
            ->take(self::RAPIDOS)->values()
            ->map(fn (GameEvent $e) => self::fila($e->person, $e->minuteLabel(),
                partido: $oficiales->firstWhere('id', $e->game_id)));
    }

    private static function capitanes(): Collection
    {
        $oficiales = self::oficiales();
        $orden = $oficiales->pluck('id')->flip();

        return self::formacionesDeArgentina($oficiales)
            ->where('captain', true)->whereNotNull('person_id')
            ->groupBy('person_id')
            ->map(fn (Collection $l) => [
                'p' => $l->first()->person,
                'n' => $l->count(),
                'partidos' => $l->sortBy(fn ($e) => $orden[$e->game_id])->map(fn ($e) => $oficiales->firstWhere('id', $e->game_id)),
            ])
            ->sortBy([['n', 'desc'], fn ($a, $b) => strcmp(self::orden($a['p']), self::orden($b['p']))])
            ->values()
            ->map(fn (array $f) => self::fila($f['p'], (string) $f['n'],
                sub: \App\Http\Controllers\ArbitroController::periodo($f['partidos'])));
    }

    // ------------------------------------------------------------------ ayudas

    /** Los oficiales en orden de juego (los del mismo día, por hora y después por cómo se cargaron). */
    private static function oficiales(): Collection
    {
        return Game::where('official', true)->whereNotNull('played_on')
            ->with(['argentina', 'rival', 'edition'])
            ->orderBy('played_on')->orderBy('kickoff_at')->orderBy('id')
            ->get();
    }

    private static function golesDeArgentina(Collection $oficiales): Collection
    {
        $argentinaDe = $oficiales->pluck('argentina_team_id', 'id');

        return GameEvent::whereIn('game_id', $oficiales->pluck('id'))->whereIn('type', GameEvent::GOLES)
            ->with('person')->get()
            ->filter(fn (GameEvent $e) => (int) $e->team_id === (int) $argentinaDe[$e->game_id])
            ->values();
    }

    private static function formacionesDeArgentina(Collection $oficiales): Collection
    {
        $argentinaDe = $oficiales->pluck('argentina_team_id', 'id');

        return LineupEntry::whereIn('game_id', $oficiales->pluck('id'))->with('person')->get()
            ->filter(fn (LineupEntry $l) => (int) $l->team_id === (int) $argentinaDe[$l->game_id])
            ->values();
    }

    private static function orden(Person $p): string
    {
        return \Illuminate\Support\Str::ascii($p->last_name.' '.$p->first_name);
    }

    private static function fila(Person $p, string $cifra, ?string $sub = null, ?Game $partido = null): array
    {
        return [
            'nombre' => $p->fullName(),
            'url' => route('jugadores.show', $p->slug),
            'sub' => $sub,
            // El partido, como en la ficha del club: «20/07/1902, 6-0 con Uruguay».
            'extra' => $partido ? $partido->dateLabel().($partido->hasScore() ? ', '.$partido->argentina_goals.'-'.$partido->rival_goals : '').' con '.$partido->rival->name : null,
            'extraUrl' => $partido ? route('partidos.show', $partido->slug) : null,
            'cifra' => $cifra,
        ];
    }

    /** «12 años y 3 meses», «1 año», «5 meses»: el largo de una trayectoria. */
    private static function aniosYMeses(Carbon $desde, Carbon $hasta): string
    {
        $meses = (int) $desde->diffInMonths($hasta);
        $anios = intdiv($meses, 12);
        $meses %= 12;
        $partes = array_filter([
            $anios > 0 ? $anios.' '.($anios === 1 ? 'año' : 'años') : null,
            $meses > 0 ? $meses.' '.($meses === 1 ? 'mes' : 'meses') : null,
        ]);

        return $partes === [] ? 'Menos de un mes' : implode(' y ', $partes);
    }
}
