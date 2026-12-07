<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Lignes de commande (RT-03 à RT-05). Montants entiers en FCFA (DO-05).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lignes_commande', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')->constrained('commandes')->cascadeOnDelete();
            $table->string('libelle', 150);
            $table->unsignedInteger('quantite')->default(1);
            $table->bigInteger('prix_unitaire_fcfa');             // négatif pour une remise (RT-03)
            $table->string('type', 10);                           // service, option, remise
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lignes_commande');
    }
};
