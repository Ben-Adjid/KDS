<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Validation du travail par le client (V1 du suivi) : lien personnel, commentaire obligatoire, date et vue admin.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->uuid('jeton_validation')->nullable()->unique()->after('jeton_temoignage');
            $table->timestamp('validation_client_at')->nullable()->after('jeton_validation');
            $table->text('commentaire_validation')->nullable()->after('validation_client_at');
            $table->timestamp('validation_vue_at')->nullable()->after('commentaire_validation');
        });
    }

    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->dropUnique(['jeton_validation']);
            $table->dropColumn(['jeton_validation', 'validation_client_at', 'commentaire_validation', 'validation_vue_at']);
        });
    }
};
