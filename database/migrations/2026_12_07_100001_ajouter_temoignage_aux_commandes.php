<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Lien de témoignage envoyé au client après une commande, et lien entre un témoignage et sa commande.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->uuid('jeton_temoignage')->nullable()->unique()->after('jeton_demande');
            $table->timestamp('temoignage_demande_at')->nullable()->after('jeton_temoignage');
        });

        Schema::table('temoignages', function (Blueprint $table) {
            $table->foreignId('commande_id')->nullable()->unique()->after('id')->constrained('commandes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('temoignages', function (Blueprint $table) {
            $table->dropConstrainedForeignId('commande_id');
        });

        Schema::table('commandes', function (Blueprint $table) {
            $table->dropColumn(['jeton_temoignage', 'temoignage_demande_at']);
        });
    }
};
