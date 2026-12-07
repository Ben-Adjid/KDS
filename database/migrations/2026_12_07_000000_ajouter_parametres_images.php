<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Logo et photo de la fondatrice : repères créés vides s'ils n'existent pas encore (sans écraser une image envoyée).
return new class extends Migration
{
    public function up(): void
    {
        foreach (['logo', 'photo_fondatrice'] as $cle) {
            if (! DB::table('parametres')->where('cle', $cle)->exists()) {
                DB::table('parametres')->insert([
                    'cle' => $cle, 'valeur' => null, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('parametres')->whereIn('cle', ['logo', 'photo_fondatrice'])->whereNull('valeur')->delete();
    }
};
