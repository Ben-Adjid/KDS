<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Réalisations (§5.5). La publication sans accord écrit est refusée côté serveur (TB-03).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('realisations', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 150);
            $table->string('type', 40);                           // cv, lettre, stage_emploi, administrative, amelioration
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('image_path')->nullable();
            $table->string('avant_image_path')->nullable();       // uniquement amélioration de CV, avec accord
            $table->boolean('anonymisee')->default(false);
            $table->timestamp('accord_at')->nullable();
            $table->boolean('publiee')->default(false);
            $table->unsignedInteger('ordre')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('realisations');
    }
};
