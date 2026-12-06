<?php

namespace App\Actions;

use App\Jobs\ConfirmerDemandeCandidat;
use App\Jobs\NotifierClienteDemande;
use App\Models\Commande;
use App\Models\HistoriqueStatut;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

// RM-01, RM-02 : la demande est enregistrée AVANT tout envoi de message.
// Le jeton évite qu'un double envoi crée deux commandes (Q-07).
class EnregistrerDemandeCommande
{
    public function __invoke(array $donnees, ?string $jeton = null): Commande
    {
        $jeton ??= (string) Str::uuid();

        $existante = Commande::where('jeton_demande', $jeton)->first();

        if ($existante) {
            return $existante;
        }

        try {
            $commande = DB::transaction(function () use ($donnees, $jeton) {
                $commande = Commande::create([
                    'numero' => Commande::prochainNumero(),
                    'jeton_demande' => $jeton,
                    'service_id' => $donnees['service_id'],
                    'format' => $donnees['format'],
                    'description' => $donnees['description'],
                    'nom' => $donnees['nom'],
                    'telephone' => $donnees['telephone'],
                    'pays' => $donnees['pays'],
                    'email' => $donnees['email'] ?? null,
                    'statut' => Commande::STATUT_NOUVELLE,
                    'consentement_at' => now(),
                ]);

                HistoriqueStatut::create([
                    'commande_id' => $commande->id,
                    'ancien_statut' => null,
                    'nouveau_statut' => Commande::STATUT_NOUVELLE,
                ]);

                return $commande;
            });
        } catch (QueryException $e) {
            // Double envoi simultané : l'index unique sur le jeton a déjà gardé la première demande.
            $existante = Commande::where('jeton_demande', $jeton)->first();

            if ($existante) {
                return $existante;
            }

            throw $e;
        }

        // Après l'enregistrement uniquement. Un échec d'envoi ne défait jamais la commande (RM-02).
        $this->programmerNotifications($commande);

        return $commande;
    }

    private function programmerNotifications(Commande $commande): void
    {
        foreach ([
            fn () => NotifierClienteDemande::dispatch($commande->id),
            fn () => ConfirmerDemandeCandidat::dispatch($commande->id),
        ] as $envoi) {
            try {
                $envoi();
            } catch (Throwable $e) {
                // File d'attente indisponible (ou envoi synchrone en échec) : la commande reste enregistrée.
                report($e);
            }
        }
    }
}
