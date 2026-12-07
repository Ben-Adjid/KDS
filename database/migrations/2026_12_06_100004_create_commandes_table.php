<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Commandes (cahier §10). Les colonnes de contact sont anonymisées 30 jours après clôture (V1-19).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 20)->unique();              // KDS-AAAA-NNNN (DO-03)
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
            $table->string('format', 20);                         // pdf, docx, pdf_docx
            $table->text('description');
            $table->string('nom', 80);
            $table->string('telephone', 20);
            $table->string('pays', 2);
            $table->string('email', 255)->nullable();
            $table->string('statut', 30)->default('nouvelle')->index();
            $table->boolean('a_relancer')->default(false);       // RM-07 : marquage, pas un statut
            $table->unsignedBigInteger('montant_fcfa')->nullable();
            $table->timestamp('date_confirmation')->nullable();
            $table->timestamp('date_livraison')->nullable();
            $table->timestamp('consentement_at');
            $table->text('note_interne')->nullable();
            $table->timestamp('anonymisee_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
