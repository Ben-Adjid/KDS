<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Promotions réglées par la fondatrice : pourcentage ou prix fixe, sur un service ou sur tout le catalogue.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 120);
            $table->string('type', 20);                       // pourcentage | prix_fixe
            $table->unsignedInteger('valeur');                // de 1 à 100 (%) ou montant FCFA
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete(); // null = tout le catalogue
            $table->date('debut')->nullable();
            $table->date('fin')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
