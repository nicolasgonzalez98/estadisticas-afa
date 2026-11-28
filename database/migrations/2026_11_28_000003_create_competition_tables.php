<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * COMPETENCIAS (docs/modelo.md, «Competencias»).
 *
 * Sin temporadas: una edición de la Selección no vive en una temporada de liga, y las
 * Eliminatorias duran años (por eso `year_start` / `year_end`). Los amistosos se agrupan por año
 * («Amistosos 1902»), igual que en Archivo Quemero. La oficialidad NO va en la edición sino en
 * cada partido (`games.official`).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            // Texto y no enum: copa_america, mundial, eliminatorias, copa_bilateral, amistoso… y los
            // que aparezcan al cargar (el índice de RSSSF ya usa esas categorías).
            $table->string('type', 30);
            $table->string('organizer', 20)->nullable();     // conmebol, fifa, bilateral, ninguno
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('type');
        });

        Schema::create('competition_editions', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('competition_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('year_start');
            $table->unsignedSmallInteger('year_end')->nullable();
            $table->string('label');                         // «Copa América 1916», «Amistosos 1902»
            $table->string('format')->nullable();
            $table->foreignId('champion_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['competition_id', 'year_start']);
        });

        /*
         * País organizador (✔ Nico, 2026-11-13). Tabla aparte porque hay ediciones con más de uno.
         * Sale de la fuente, NO se deduce de los estadios.
         */
        Schema::create('edition_hosts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_edition_id')->constrained()->cascadeOnDelete();
            $table->string('country', 4);
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->foreignId('source_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->unique(['competition_edition_id', 'country']);
        });

        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_edition_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->boolean('knockout')->default(false);
            $table->timestamps();
        });

        // La tabla de la fuente, importada y citada. No se calcula desde los partidos: los partidos
        // entre terceros no se cargan. Se coteja la fila de Argentina contra sus partidos.
        Schema::create('standings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_edition_id')->constrained()->cascadeOnDelete();
            $table->foreignId('stage_id')->nullable()->constrained()->nullOnDelete();
            $table->string('group_label', 40)->nullable();   // «Grupo A» (Archivo Quemero lo sumó después)
            $table->foreignId('team_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('position')->nullable();
            $table->unsignedTinyInteger('played')->nullable();
            $table->unsignedTinyInteger('won')->nullable();
            $table->unsignedTinyInteger('drawn')->nullable();
            $table->unsignedTinyInteger('lost')->nullable();
            $table->unsignedSmallInteger('goals_for')->nullable();
            $table->unsignedSmallInteger('goals_against')->nullable();
            $table->unsignedSmallInteger('points')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['competition_edition_id', 'stage_id', 'group_label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standings');
        Schema::dropIfExists('stages');
        Schema::dropIfExists('edition_hosts');
        Schema::dropIfExists('competition_editions');
        Schema::dropIfExists('competitions');
    }
};
