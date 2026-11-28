<?php

namespace App\Providers;

use App\Models\Competition;
use App\Models\CompetitionEdition;
use App\Models\Game;
use App\Models\GameEvent;
use App\Models\LineupEntry;
use App\Models\Person;
use App\Models\SquadEntry;
use App\Models\Standing;
use App\Models\Team;
use App\Models\Venue;
use App\Support\Backup;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Events\MigrationsStarted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** La única base donde se puede borrar todo: la de la suite. */
    public const BASE_DE_PRUEBAS = 'seleccion_test';

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $base = (string) config('database.connections.'.config('database.default').'.database');
        $esLaDePruebas = $base === self::BASE_DE_PRUEBAS;

        // ⛔ Regla dura de CLAUDE.md: nunca migrate:fresh, db:wipe (ni refresh ni reset) sobre la
        // base de desarrollo. Laravel los niega solo fuera de la base de la suite.
        DB::prohibitDestructiveCommands(! $esLaDePruebas);

        // Las tablas polimórficas (fact_sources, external_refs) guardan un nombre corto y estable,
        // no el nombre de la clase: en Archivo Quemero hizo falta una migración para arreglar filas
        // que habían guardado `App\Models\…`. Una clase que no está acá no se puede guardar.
        Relation::enforceMorphMap([
            'competition' => Competition::class,
            'edition' => CompetitionEdition::class,
            'game' => Game::class,
            'lineup_entry' => LineupEntry::class,
            'game_event' => GameEvent::class,
            'person' => Person::class,
            'squad_entry' => SquadEntry::class,
            'standing' => Standing::class,
            'team' => Team::class,
            'venue' => Venue::class,
        ]);

        // ⭐ Backup antes de `migrate` (y de `migrate:rollback`) en local, sin depender de acordarse.
        // Sólo corre si hay migraciones pendientes: Laravel no dispara el evento con «Nothing to
        // migrate». Si el backup falla, la excepción corta la migración antes de tocar nada.
        if ($this->app->environment('local') && ! $esLaDePruebas) {
            Event::listen(MigrationsStarted::class, function (): void {
                $ruta = Backup::hacer('antes-de-migrar');
                fwrite(STDOUT, "   Backup antes de migrar: {$ruta}\n");
            });
        }
    }
}
