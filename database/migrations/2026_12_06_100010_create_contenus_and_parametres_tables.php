<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Contenus éditables par clé (§10, V1-14) et paramètres de contact (V1-15).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contenus', function (Blueprint $table) {
            $table->id();
            $table->string('cle', 120);
            $table->string('langue', 5)->default('fr');
            $table->text('valeur');
            $table->timestamps();
            $table->unique(['cle', 'langue']);
        });

        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->string('cle', 80)->unique();
            $table->text('valeur')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres');
        Schema::dropIfExists('contenus');
    }
};
