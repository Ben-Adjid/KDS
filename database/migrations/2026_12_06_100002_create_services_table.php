<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Services et packs (cahier §6, source unique de l'offre).
// Les packs sont des fiches de service avec est_pack = true (voir docs/questions.md, Q-24).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 120)->unique();
            $table->string('slug', 150)->unique();
            $table->text('description')->nullable();
            $table->string('promesse', 255)->nullable();
            $table->unsignedBigInteger('prix_fcfa');
            $table->unsignedSmallInteger('delai_min_h')->default(24);
            $table->unsignedSmallInteger('delai_max_h')->default(48);
            $table->unsignedSmallInteger('corrections_incluses')->default(1);
            // Prix d'une correction supplémentaire : à confirmer (Q-15), donc nullable.
            $table->unsignedBigInteger('prix_correction_fcfa')->nullable();
            $table->json('formats');
            $table->boolean('est_pack')->default(false);
            $table->boolean('actif')->default(true);
            $table->unsignedInteger('ordre')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
