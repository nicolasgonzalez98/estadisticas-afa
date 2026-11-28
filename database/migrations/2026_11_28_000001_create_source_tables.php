<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * LAS FUENTES (docs/modelo.md, «Fuentes»). Van primero porque otras tablas las citan.
 *
 * Igual que Archivo Quemero, con tres columnas nuevas en `sources`: la licencia copiada textual,
 * cuándo se verificó y cómo hay que nombrar al autor. Son nuevas porque el sitio es público: la
 * licencia deja de ser una nota y pasa a ser algo que la página y la API tienen que mostrar (la
 * lección de Globopedia, CLAUDE.md).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sources', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['libro', 'diario', 'revista', 'archivo', 'sitio', 'planilla', 'oficial']);
            $table->enum('tier', ['primaria', 'secundaria', 'terciaria'])->nullable();

            // Una fuente que sale de otra NO la corrobora (en Archivo Quemero, la Wikipedia en inglés
            // de 1928 tenía como única referencia a RSSSF).
            $table->foreignId('derives_from_source_id')->nullable()->constrained('sources')->nullOnDelete();

            $table->string('title');
            $table->string('author')->nullable();
            $table->string('publication')->nullable();
            $table->date('published_on')->nullable();
            $table->date('edition_date')->nullable();
            $table->string('page')->nullable();              // texto: «12-13», «Supl. p. 4»
            $table->text('url')->nullable();
            $table->date('consulted_on')->nullable();

            $table->text('license_text')->nullable();        // copiado textual del pie de la fuente
            $table->date('license_checked_on')->nullable();  // cuándo se leyó abriéndola
            $table->string('attribution')->nullable();       // cómo se nombra al autor en el sitio

            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('type');
        });

        // Cada página guardada en disco (storage/app/private/snapshots/). Misma URL con otro
        // sha256 = la fuente se editó.
        Schema::create('source_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_id')->nullable()->constrained()->nullOnDelete();
            $table->text('url')->nullable();                 // nula si la copia la pasó Nico a mano
            $table->char('url_hash', 64)->nullable();
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->char('content_sha256', 64);
            $table->string('storage_path');
            $table->string('content_type')->nullable();
            $table->string('charset', 40)->nullable();
            $table->unsignedInteger('bytes');
            $table->timestamp('fetched_at');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('url_hash');
            $table->index('content_sha256');
        });

        /*
         * Fuente ↔ dato, con granularidad de CAMPO. Polimórfica a propósito: el resultado y la
         * formación de un mismo partido pueden venir de fuentes distintas. Es lo que permite que
         * cada respuesta de la API traiga sus fuentes. Costo asumido: no hay FK real sobre
         * subject_id (igual que Archivo Quemero).
         */
        Schema::create('fact_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_id')->constrained()->cascadeOnDelete();
            $table->morphs('subject');
            $table->string('field')->nullable();             // NULL = el registro entero
            $table->text('stated_value')->nullable();        // lo que dijo la fuente, aunque no haya quedado
            $table->enum('confidence', ['confirmado', 'probable', 'dudoso'])->default('confirmado');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['subject_type', 'subject_id', 'field'], 'fact_sources_subject_field_idx');
        });

        // El número de partido de RSSSF (provider = rsssf-oficiales) es el control de
        // completitud: si falta un número, falta un partido.
        Schema::create('external_refs', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 40);
            $table->morphs('subject');
            $table->string('external_id', 80);
            $table->string('external_label')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'subject_type', 'external_id'], 'external_refs_provider_ext_unq');
            $table->index(['provider', 'subject_type', 'subject_id'], 'external_refs_sujeto_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('external_refs');
        Schema::dropIfExists('fact_sources');
        Schema::dropIfExists('source_snapshots');
        Schema::dropIfExists('sources');
    }
};
