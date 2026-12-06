<?php

namespace App\Filament\Widgets;

use App\Models\Commande;
use App\Support\Montant;
use App\Support\StatutCommande;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

// Tableau de bord (cahier §9) : indicateurs de l'activité. TB-04 : le chiffre d'affaires exclut les annulées.
class StatistiquesCommandes extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $debutMois = now()->startOfMonth();

        $chiffreAffaires = (int) Commande::query()
            ->whereIn('statut', StatutCommande::confirmes())
            ->where('date_confirmation', '>=', $debutMois)
            ->sum('montant_fcfa');

        return [
            Stat::make('Nouvelles', Commande::where('statut', StatutCommande::NOUVELLE)->count()),
            Stat::make('À relancer', Commande::where('a_relancer', true)->whereNull('anonymisee_at')->count()),
            Stat::make('En cours', Commande::where('statut', StatutCommande::EN_TRAITEMENT)->count()),
            Stat::make('En validation', Commande::where('statut', StatutCommande::EN_VALIDATION)->count()),
            Stat::make('Livrées ce mois', Commande::whereIn('statut', [StatutCommande::LIVREE, StatutCommande::CLOTUREE])
                ->where('date_livraison', '>=', $debutMois)->count()),
            Stat::make('Chiffre d\'affaires du mois', Montant::fcfa($chiffreAffaires)),
        ];
    }
}
