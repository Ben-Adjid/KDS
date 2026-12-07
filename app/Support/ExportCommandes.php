<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

// V1-18 : export CSV UTF-8 des commandes filtrées, avec les colonnes visibles dans la liste.
class ExportCommandes
{
    public static function telecharger(Builder $requete): StreamedResponse
    {
        $nom = 'commandes-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($requete) {
            $sortie = fopen('php://output', 'w');

            // BOM UTF-8 : le fichier s'ouvre correctement dans les tableurs.
            fwrite($sortie, "\xEF\xBB\xBF");
            fputcsv($sortie, ['Numéro', 'Date', 'Service', 'Format', 'Statut', 'Nom', 'Téléphone', 'Pays', 'E-mail', 'Montant (FCFA)', 'À relancer']);

            $requete->with('service')->orderBy('created_at')->chunkById(200, function ($commandes) use ($sortie) {
                foreach ($commandes as $commande) {
                    fputcsv($sortie, [
                        $commande->numero,
                        $commande->created_at?->format('d/m/Y H:i'),
                        $commande->service?->nom,
                        $commande->format,
                        StatutCommande::libelle($commande->statut),
                        $commande->nom,
                        $commande->telephone,
                        $commande->pays,
                        $commande->email,
                        $commande->montant_fcfa,
                        $commande->a_relancer ? 'Oui' : 'Non',
                    ]);
                }
            }, 'id');

            fclose($sortie);
        }, $nom, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
