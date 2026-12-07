<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Jeton d'envoi du formulaire (Q-07) : un double envoi (réseau instable) ne crée jamais deux commandes.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->string('jeton_demande', 36)->nullable()->unique()->after('numero');
        });
    }

    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->dropUnique(['jeton_demande']);
            $table->dropColumn('jeton_demande');
        });
    }
};
