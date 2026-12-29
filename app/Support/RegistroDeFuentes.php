<?php

namespace App\Support;

use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\Source;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * LAS FUENTES DEL ARCHIVO (`/fuentes`, 2026-12-29). Es la página que cumple la licencia de RSSSF
 * (docs/mapa-del-sitio.md): cada fuente con su autor a la vista, su licencia copiada textual y cuándo
 * se leyó (la lección de Globopedia, CLAUDE.md).
 *
 * Se agrupan por sitio (RSSSF, AUF, Wikipedia…) y las que no tienen dirección van a «Libros y
 * revistas». Las fichas sueltas de un solo partido con el mismo autor y la misma licencia (las 28 de
 * la AUF) van en un solo renglón, con la fecha de cada partido: 28 renglones iguales no dicen nada.
 * Cuenta todas las citas de `fact_sources`, oficiales y no oficiales: acá no se juzga el partido, se
 * dice de dónde sale.
 */
class RegistroDeFuentes
{
    /** Los sitios conocidos: el nombre del grupo y el prefijo que llevan sus títulos («RSSSF — …»). */
    public const SITIOS = [
        'rsssf.org' => ['nombre' => 'RSSSF', 'completo' => 'Rec.Sport.Soccer Statistics Foundation', 'prefijo' => 'RSSSF'],
        'auf.org.uy' => ['nombre' => 'Asociación Uruguaya de Fútbol', 'completo' => null, 'prefijo' => 'AUF'],
        'wikipedia.org' => ['nombre' => 'Wikipedia', 'completo' => null, 'prefijo' => 'Wikipedia'],
        'partidosdelaroja.com' => ['nombre' => 'Partidos de la Roja', 'completo' => null, 'prefijo' => 'Partidos de la Roja'],
    ];

    public const IMPRESAS = 'Libros y revistas';

    /** Qué respalda cada cita, en el orden en que se leen (los mismos rótulos que la ficha del partido). */
    public const CAMPOS = [
        'date' => 'fecha', 'kickoff' => 'hora', 'result' => 'resultado', 'official' => 'oficialidad',
        'home_team' => 'local', 'venue' => 'lugar', 'lineups' => 'formaciones',
        'lineup_argentina' => 'formación de Argentina', 'lineup_rival' => 'formación del rival',
        'events' => 'goles', 'coach' => 'técnico', 'referee' => 'árbitro', 'attendance' => 'público',
        'notes' => 'nota', 'champion' => 'campeón', 'hosts' => 'organizador', 'standings' => 'tabla',
        'squads' => 'planteles',
    ];

    /** @return Collection<int, object> los grupos, del que respalda más partidos al que menos */
    public static function grupos(): Collection
    {
        $citas = DB::table('fact_sources')->get(['source_id', 'subject_type', 'subject_id', 'field'])
            ->groupBy('source_id');

        $fuentes = Source::query()->orderBy('id')->get()->map(function (Source $s) use ($citas) {
            $deLaFuente = $citas->get($s->id, collect());

            return (object) [
                'source' => $s,
                'partidos' => $deLaFuente->where('subject_type', 'game')->pluck('subject_id')->unique()->values(),
                'ediciones' => $deLaFuente->where('subject_type', 'edition')->pluck('subject_id')->unique()->values(),
                'campos' => $deLaFuente->pluck('field')->filter()->unique()->values(),
            ];
        });

        $idsDePartidos = $fuentes->flatMap(fn ($f) => $f->partidos)->unique();
        $partidos = Game::query()->whereIn('id', $idsDePartidos)->get()->keyBy('id');
        $ediciones = CompetitionEdition::query()->with('competition')
            ->whereIn('id', $fuentes->flatMap(fn ($f) => $f->ediciones)->unique())->get()->keyBy('id');

        return $fuentes->groupBy(fn ($f) => self::sitio($f->source->url))
            ->map(function (Collection $delGrupo, string $clave) use ($partidos, $ediciones) {
                $sitio = self::SITIOS[$clave] ?? null;
                $nombre = $clave === '' ? self::IMPRESAS : ($sitio['nombre'] ?? $clave);

                return (object) [
                    'nombre' => $nombre,
                    'completo' => $sitio['completo'] ?? null,
                    'unidad' => $clave === '' ? ['publicación', 'publicaciones'] : ['página', 'páginas'],
                    'fuentes' => $delGrupo->count(),
                    'partidos' => $delGrupo->flatMap(fn ($f) => $f->partidos)->unique()->count(),
                    'filas' => self::filas($delGrupo, $sitio['prefijo'] ?? null, $partidos, $ediciones),
                ];
            })
            ->sortBy([fn ($a, $b) => $b->partidos <=> $a->partidos, fn ($a, $b) => strcmp($a->nombre, $b->nombre)])
            ->values();
    }

    /** Cuántos partidos del archivo no tienen ninguna fuente citada (se dice al pie si hay alguno). */
    public static function partidosSinFuente(): int
    {
        return Game::query()->whereNotIn('id', DB::table('fact_sources')->where('subject_type', 'game')->select('subject_id'))->count();
    }

    /** La clave del grupo: el dominio conocido, el que sea, o '' si la fuente no tiene dirección. */
    public static function sitio(?string $url): string
    {
        $host = $url ? strtolower((string) parse_url($url, PHP_URL_HOST)) : '';
        if ($host === '') {
            return '';
        }

        foreach (array_keys(self::SITIOS) as $dominio) {
            if ($host === $dominio || str_ends_with($host, '.'.$dominio)) {
                return $dominio;
            }
        }

        return preg_replace('/^www\./', '', $host);
    }

    /**
     * El título sin el nombre del grupo adelante: adentro de «RSSSF», «RSSSF — Copa Newton» se lee
     * «Copa Newton». Lo que va entre paréntesis después del prefijo (el idioma de Wikipedia) se queda.
     */
    public static function titulo(string $titulo, ?string $prefijo): string
    {
        if ($prefijo === null || ! str_contains($titulo, ' — ')) {
            return $titulo;
        }

        [$antes, $despues] = explode(' — ', $titulo, 2);
        if (! str_starts_with($antes, $prefijo)) {
            return $titulo;
        }

        $resto = trim(substr($antes, strlen($prefijo)));

        return $despues.($resto !== '' ? ' '.$resto : '');
    }

    private static function filas(Collection $delGrupo, ?string $prefijo, Collection $partidos, Collection $ediciones): Collection
    {
        // Las fichas de un solo partido con el mismo autor y la misma licencia, juntas.
        $sueltas = $delGrupo->filter(fn ($f) => $f->partidos->count() === 1 && $f->ediciones->isEmpty())
            ->groupBy(fn ($f) => $f->source->credit().'|'.$f->source->license_text)
            ->filter(fn (Collection $g) => $g->count() > 1);
        $juntadas = $sueltas->flatten(1)->map(fn ($f) => $f->source->id)->all();

        $filas = $delGrupo->reject(fn ($f) => in_array($f->source->id, $juntadas, true))
            ->map(fn ($f) => (object) [
                'titulo' => self::titulo($f->source->title, $prefijo),
                'url' => $f->source->url,
                'autor' => $f->source->credit(),
                'partidos' => $f->partidos->count(),
                'ediciones' => $f->ediciones->map(fn ($id) => $ediciones->get($id))->filter()->values(),
                'campos' => self::campos($f->campos),
                'licencia' => $f->source->license_text,
                'revisada' => self::revisada(collect([$f->source->license_checked_on])),
                'fichas' => null,
            ]);

        foreach ($sueltas as $g) {
            $primera = $g->first()->source;
            $filas->push((object) [
                'titulo' => 'Fichas de los partidos',
                'url' => null,
                'autor' => $primera->credit(),
                'partidos' => $g->count(),
                'ediciones' => collect(),
                'campos' => self::campos($g->flatMap(fn ($f) => $f->campos)->unique()),
                'licencia' => $primera->license_text,
                'revisada' => self::revisada($g->map(fn ($f) => $f->source->license_checked_on)),
                'fichas' => $g->map(function ($f) use ($partidos) {
                    $partido = $partidos->get($f->partidos->first());

                    return (object) [
                        'fecha' => $partido?->dateLabel() ?? $f->source->title,
                        'orden' => $partido?->played_on?->format('Y-m-d') ?? '',
                        'url' => $f->source->url,
                        'titulo' => $f->source->title,
                    ];
                })->sortBy('orden')->values(),
            ]);
        }

        return $filas->sortBy([fn ($a, $b) => $b->partidos <=> $a->partidos, fn ($a, $b) => strcmp($a->titulo, $b->titulo)])->values();
    }

    /** «Fecha, lugar, goles y árbitro» (sin las citas al partido entero, que no nombran un campo). */
    private static function campos(Collection $campos): ?string
    {
        $rotulos = collect(self::CAMPOS)->filter(fn ($r, $campo) => $campos->contains($campo))->values();
        $rotulos = $rotulos->merge($campos->reject(fn ($c) => isset(self::CAMPOS[$c])));

        return $rotulos->isEmpty() ? null : Str::ucfirst($rotulos->join(', ', ' y '));
    }

    /** «el 14/11/2026», o «entre el 09/12/2026 y el 10/12/2026» si las fichas se revisaron en días distintos. */
    private static function revisada(Collection $fechas): ?string
    {
        $fechas = $fechas->filter()->map(fn (Carbon $f) => $f->format('Y-m-d'))->unique()->sort()->values();
        if ($fechas->isEmpty()) {
            return null;
        }

        $formato = fn (string $f) => Carbon::parse($f)->format('d/m/Y');

        return $fechas->count() === 1
            ? 'el '.$formato($fechas->first())
            : 'entre el '.$formato($fechas->first()).' y el '.$formato($fechas->last());
    }
}
