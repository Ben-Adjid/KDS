<?php

namespace Tests\Feature;

use Tests\TestCase;

// Phase 6 : sauvegarde (V1-20). La restauration réelle est testée à part (voir docs/rapport-recette.md, T-14).
class SauvegardeTest extends TestCase
{
    public function test_une_sauvegarde_echoue_proprement_si_l_outil_d_export_est_absent(): void
    {
        config(['database.default' => 'mysql']);
        putenv('KDS_MYSQLDUMP=/chemin/inexistant/mysqldump');
        $_ENV['KDS_MYSQLDUMP'] = '/chemin/inexistant/mysqldump';

        $avant = count(glob(storage_path('app/sauvegardes/kds-*.sql.gz')) ?: []);

        $this->artisan('kds:sauvegarder')
            ->expectsOutputToContain('Échec de la sauvegarde')
            ->assertFailed();

        $this->assertSame($avant, count(glob(storage_path('app/sauvegardes/kds-*.sql.gz')) ?: []));
    }

    public function test_la_sauvegarde_refuse_une_base_qui_n_est_pas_mysql(): void
    {
        $this->artisan('kds:sauvegarder')->assertFailed();
    }
}
