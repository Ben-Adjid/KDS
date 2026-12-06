<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Demandes du formulaire de contact. Table absente de la liste d'entités du cahier :
// écart signalé dans docs/questions.md (Q-55). Contact anonymisable comme une commande (V1-19).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_contact', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 80);
            $table->string('email', 255)->nullable();
            $table->string('telephone', 20)->nullable();
            $table->text('message');
            $table->timestamp('consentement_at');
            $table->timestamp('traitee_at')->nullable();
            $table->timestamp('anonymisee_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_contact');
    }
};
