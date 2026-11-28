<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * EQUIPOS, PERSONAS Y CANCHAS (docs/modelo.md, «Identidad»).
 *
 * ⚠️ `country` es un texto de hasta 4 letras en todas las tablas (✔ Nico, 2026-11-28, dudas §7):
 * dos para los países de hoy (ISO 3166-1) y cuatro para los que ya no existen (ISO 3166-3:
 * `CSHH` Checoslovaquia, `SUHH` URSS, `YUCS` Yugoslavia, `DDDE` RDA).
 *
 * ⚠️ Los años van como enteros y no como `year`: en MariaDB `year` va de 1901 a 2155, y hay clubes
 * fundados antes.
 */
return new class extends Migration
{
    public function up(): void
    {
        /*
         * Selecciones, clubes y combinados en una sola tabla: un club puede ser rival (Southampton,
         * 1904) y club de un jugador a la vez. Cada selección por categoría es un equipo distinto
         * («Argentina», «Argentina Sub-20»): así no hay que filtrar por categoría en cada cuenta.
         */
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('full_name')->nullable();
            $table->enum('kind', ['seleccion', 'club', 'combinado']);

            // Sólo las selecciones tienen categoría. Es texto y no enum a propósito: sumar una
            // categoría (dudas §2, «y más») es sumar un caso a App\Enums\Category, sin migración.
            $table->string('category', 20)->nullable();

            // La selección mayor de ese país: agrupa «todas las categorías de Brasil».
            $table->foreignId('parent_team_id')->nullable()->constrained('teams')->nullOnDelete();

            $table->string('country', 4)->nullable();
            $table->string('city')->nullable();
            $table->unsignedSmallInteger('founded_year')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['kind', 'country', 'category']);
        });

        // Las fuentes escriben los nombres a su manera y los países cambian de nombre.
        Schema::create('team_aliases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('year_from')->nullable();
            $table->unsignedSmallInteger('year_to')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('name');
        });

        // Jugadores, técnicos y árbitros son la misma tabla: hay jugadores que después dirigieron.
        // Nunca se enlaza una persona por parecido de nombre.
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('first_name')->nullable();        // fuentes viejas: sólo el apellido
            $table->string('last_name');
            $table->string('display_name')->nullable();
            $table->string('nickname')->nullable();
            $table->date('born_on')->nullable();
            $table->unsignedSmallInteger('born_year')->nullable();  // cuando la fuente da sólo el año
            $table->string('birth_place')->nullable();
            $table->date('died_on')->nullable();
            $table->string('death_place')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('last_name');
        });

        Schema::create('person_nationalities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $table->string('country', 4);
            $table->timestamps();

            $table->unique(['person_id', 'country']);
        });

        Schema::create('person_aliases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $table->string('name');
            $table->enum('kind', ['apodo', 'parcial', 'variante', 'error_de_fuente'])->default('variante');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('name');
        });

        Schema::create('person_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $table->string('position', 40);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->unique(['person_id', 'position']);
        });

        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('city')->nullable();
            $table->string('country', 4)->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->foreignId('owner_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venues');
        Schema::dropIfExists('person_positions');
        Schema::dropIfExists('person_aliases');
        Schema::dropIfExists('person_nationalities');
        Schema::dropIfExists('people');
        Schema::dropIfExists('team_aliases');
        Schema::dropIfExists('teams');
    }
};
