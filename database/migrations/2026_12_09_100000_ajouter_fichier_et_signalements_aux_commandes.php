<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Travail livré (fichier et aperçu), téléchargements, et signalements du client (avant ou après validation).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->string('fichier_chemin')->nullable()->after('validation_vue_at');
            $table->string('fichier_nom')->nullable()->after('fichier_chemin');
            $table->unsignedBigInteger('fichier_taille')->nullable()->after('fichier_nom');
            $table->timestamp('fichier_envoye_at')->nullable()->after('fichier_taille');
            $table->timestamp('fichier_supprime_at')->nullable()->after('fichier_envoye_at');
            $table->unsignedSmallInteger('apercu_pages')->default(0)->after('fichier_supprime_at');
            $table->unsignedInteger('nb_telechargements')->default(0)->after('apercu_pages');
            $table->string('signalement_phase', 10)->nullable()->after('nb_telechargements');
            $table->text('signalement_texte')->nullable()->after('signalement_phase');
            $table->timestamp('signalement_client_at')->nullable()->after('signalement_texte');
            $table->timestamp('signalement_vu_at')->nullable()->after('signalement_client_at');
        });
    }

    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->dropColumn([
                'fichier_chemin', 'fichier_nom', 'fichier_taille', 'fichier_envoye_at', 'fichier_supprime_at',
                'apercu_pages', 'nb_telechargements', 'signalement_phase', 'signalement_texte',
                'signalement_client_at', 'signalement_vu_at',
            ]);
        });
    }
};
