<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Exemple en PDF (CV ou lettre anonymisés) joint à une réalisation. Affiché seulement si la réalisation est publiée.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('realisations', function (Blueprint $table) {
            $table->string('document_path')->nullable()->after('avant_image_path');
        });
    }

    public function down(): void
    {
        Schema::table('realisations', function (Blueprint $table) {
            $table->dropColumn('document_path');
        });
    }
};
