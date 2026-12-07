<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Témoignages (§5.6). Publication seulement avec accord écrit (TB-03).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('temoignages', function (Blueprint $table) {
            $table->id();
            $table->string('prenom', 60);
            $table->string('ville', 80)->nullable();
            $table->string('type_service', 40)->nullable();
            $table->text('texte');
            $table->unsignedTinyInteger('note')->nullable();
            $table->timestamp('accord_at')->nullable();
            $table->boolean('publie')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temoignages');
    }
};
