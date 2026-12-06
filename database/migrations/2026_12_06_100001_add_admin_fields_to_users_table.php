<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Utilisateurs administrateurs (cahier §9, V1-16, TB et §3).
// Pas d'inscription publique : les comptes sont créés par l'administration.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('administratrice')->after('email');
            $table->boolean('actif')->default(true)->after('role');
            $table->unsignedSmallInteger('tentatives_echouees')->default(0)->after('actif');
            $table->timestamp('bloque_jusqu_a')->nullable()->after('tentatives_echouees');
            $table->timestamp('derniere_connexion')->nullable()->after('bloque_jusqu_a');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['role', 'actif', 'tentatives_echouees', 'bloque_jusqu_a', 'derniere_connexion']);
        });
    }
};
