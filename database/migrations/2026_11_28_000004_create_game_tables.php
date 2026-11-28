<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PARTIDOS, FORMACIONES, EVENTOS, PLANTELES Y TÉCNICOS (docs/modelo.md, «Partidos»).
 *
 * La tabla se llama `games` y no `matches`: `match` es palabra reservada de PHP 8 y de SQL (igual que
 * en Archivo Quemero). En la UI es «partido».
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();

            $table->foreignId('competition_edition_id')->constrained()->restrictOnDelete();
            $table->foreignId('stage_id')->nullable()->constrained()->nullOnDelete();
            $table->string('round_label')->nullable();

            // De un partido de 1902 a veces se sabe el año y nada más («??-??-1902»). Con
            // precision = 'ano' se guarda 1902-01-01 y la UI muestra «1902»: no se inventa el día.
            $table->date('played_on')->nullable();
            $table->enum('date_precision', ['dia', 'mes', 'ano'])->default('dia');
            $table->time('kickoff_at')->nullable();

            /*
             * ⭐ ARGENTINA Y RIVAL, NO LOCAL Y VISITANTE (✔ Nico, 2026-11-28, dudas §13).
             * Las listas de RSSSF siempre ponen primero a Argentina y no dicen quién fue local.
             * `home_team_id` queda NULO salvo que una fuente lo diga, y tiene que ser uno de los dos
             * (lo controla App\Models\Game). No se deduce por la ciudad.
             */
            $table->foreignId('argentina_team_id')->constrained('teams')->restrictOnDelete();
            $table->foreignId('rival_team_id')->constrained('teams')->restrictOnDelete();
            $table->foreignId('home_team_id')->nullable()->constrained('teams')->restrictOnDelete();
            $table->boolean('neutral_venue')->nullable();    // NULL = no se sabe

            // El lugar como lo da la fuente. Las viejas dan la ciudad y no la cancha: sin estas
            // columnas habría que inventar una cancha para guardar «Montevideo».
            $table->foreignId('venue_id')->nullable()->constrained()->nullOnDelete();
            $table->string('city')->nullable();
            $table->string('country', 4)->nullable();

            // NULL = no se sabe. Distinto de 0.
            $table->unsignedTinyInteger('argentina_goals')->nullable();
            $table->unsignedTinyInteger('rival_goals')->nullable();
            $table->unsignedTinyInteger('argentina_halftime_goals')->nullable();
            $table->unsignedTinyInteger('rival_halftime_goals')->nullable();
            $table->unsignedTinyInteger('argentina_penalties')->nullable();
            $table->unsignedTinyInteger('rival_penalties')->nullable();

            // La fuente dice quién ganó y no da el marcador. Sólo con los goles en NULL.
            $table->enum('unscored_outcome', ['victoria', 'empate', 'derrota'])->nullable();

            $table->foreignId('referee_person_id')->nullable()->constrained('people')->nullOnDelete();
            $table->foreignId('argentina_coach_person_id')->nullable()->constrained('people')->nullOnDelete();
            $table->foreignId('rival_coach_person_id')->nullable()->constrained('people')->nullOnDelete();

            $table->unsignedInteger('attendance')->nullable();
            $table->boolean('attendance_estimated')->default(false);

            $table->enum('status', [
                'jugado', 'suspendido', 'anulado', 'no_presentado', 'puertas_cerradas', 'programado',
            ])->default('jugado');

            // Partido por partido, sin valor por defecto: siempre se decide y se dice con qué
            // criterio y qué fuente (dudas §2).
            $table->boolean('official');
            $table->string('official_basis');

            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('played_on');
            $table->index(['argentina_team_id', 'played_on']);
            $table->index(['rival_team_id', 'played_on']);
        });

        Schema::create('lineup_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->restrictOnDelete();

            // raw_name = lo que DICE la fuente (siempre); person_id = quién creemos que ES (puede
            // faltar). Los jugadores rivales no tienen ficha (✔ Nico, 2026-11-28, dudas §8).
            $table->foreignId('person_id')->nullable()->constrained('people')->nullOnDelete();
            $table->string('raw_name');

            // El club TAL CUAL lo escribe la fuente al lado del nombre, en ese partido. Manda sobre
            // cualquier otra cosa que sepamos del jugador; el enlace va sólo si es seguro.
            $table->string('source_club')->nullable();
            $table->foreignId('source_club_team_id')->nullable()->constrained('teams')->nullOnDelete();

            $table->unsignedTinyInteger('shirt_number')->nullable();
            $table->enum('role', ['titular', 'suplente_ingreso', 'suplente_sin_ingreso']);
            $table->unsignedTinyInteger('minute_in')->nullable();
            $table->unsignedTinyInteger('minute_in_extra')->nullable();
            $table->unsignedTinyInteger('minute_out')->nullable();
            $table->unsignedTinyInteger('minute_out_extra')->nullable();
            $table->string('position', 40)->nullable();
            $table->boolean('captain')->default(false);
            $table->unsignedTinyInteger('source_order')->nullable();  // el orden en que la fuente los lista
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['game_id', 'team_id']);
            $table->index('person_id');
        });

        Schema::create('game_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->restrictOnDelete();
            $table->foreignId('person_id')->nullable()->constrained('people')->nullOnDelete();
            $table->string('raw_name');
            $table->foreignId('related_person_id')->nullable()->constrained('people')->nullOnDelete();

            // Sin 'cambio': quién entró y cuándo vive en lineup_entries.
            $table->enum('type', [
                'gol', 'gol_en_contra', 'penal_convertido', 'penal_errado',
                'amarilla', 'segunda_amarilla', 'roja',
            ]);
            $table->unsignedTinyInteger('minute')->nullable();
            $table->unsignedTinyInteger('minute_extra')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['game_id', 'type']);
            $table->index('person_id');
        });

        Schema::create('shootout_kicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->restrictOnDelete();
            $table->foreignId('person_id')->nullable()->constrained('people')->nullOnDelete();
            $table->string('raw_name');
            $table->unsignedTinyInteger('order');
            $table->boolean('scored');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['game_id', 'order']);
        });

        Schema::create('game_co_coaches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->restrictOnDelete();
            $table->foreignId('person_id')->constrained('people')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['game_id', 'team_id', 'person_id']);
        });

        // Estar convocado no es jugar: el plantel completo va aparte de las formaciones.
        Schema::create('squad_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_edition_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->restrictOnDelete();
            $table->foreignId('person_id')->nullable()->constrained('people')->nullOnDelete();
            $table->string('raw_name');
            $table->string('source_club')->nullable();
            $table->foreignId('source_club_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->unsignedTinyInteger('shirt_number')->nullable();
            $table->string('position', 40)->nullable();
            $table->foreignId('source_id')->nullable()->constrained()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['competition_edition_id', 'team_id']);
            $table->index('person_id');
        });

        // Se guarda el ciclo que da la fuente y no se infiere de los partidos (el interino que la
        // fuente no ve, lección de Archivo Quemero).
        Schema::create('coach_spells', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->restrictOnDelete();
            $table->date('started_on')->nullable();
            $table->date('ended_on')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['team_id', 'started_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coach_spells');
        Schema::dropIfExists('squad_entries');
        Schema::dropIfExists('game_co_coaches');
        Schema::dropIfExists('shootout_kicks');
        Schema::dropIfExists('game_events');
        Schema::dropIfExists('lineup_entries');
        Schema::dropIfExists('games');
    }
};
