<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Composition d'un pack : quels services il regroupe (RT-02).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pack_service', function (Blueprint $table) {
            $table->foreignId('pack_id')->constrained('services')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
            $table->primary(['pack_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pack_service');
    }
};
