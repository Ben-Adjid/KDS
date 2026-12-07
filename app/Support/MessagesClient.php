<?php

namespace App\Support;

use App\Models\Commande;
use App\Models\Contenu;

// Messages WhatsApp envoyés au client à chaque étape du suivi (V1). Le texte peut être remplacé
// dans « Textes du site » (clé whatsapp_{étape}) ; à défaut, le texte par défaut ci-dessous est utilisé.
class MessagesClient
{
    public const RECEPTION = 'reception';

    public const EN_COURS = 'en_cours';

    public const VALIDATION = 'validation';

    public const ARCHIVAGE = 'archivage';

    public static function modeles(): array
    {
        return [
            self::RECEPTION => 'Bonjour {nom}, votre demande {numero} pour le service « {service} » est bien reçue. Nous revenons vers vous rapidement. Koubra Digital Service',
            self::EN_COURS => 'Bonjour {nom}, votre dossier {numero} est en cours de traitement. Koubra Digital Service',
            self::VALIDATION => 'Bonjour {nom}, votre travail « {service} » ({numero}) est prêt. Consultez l\'aperçu ici : {lien}. Pour télécharger le fichier complet, validez d\'abord votre travail avec un commentaire (au moins 10 caractères) : le téléchargement s\'ouvre ensuite sur la même page. Koubra Digital Service',
            self::ARCHIVAGE => 'Bonjour {nom}, votre dossier {numero} est clôturé. Merci pour votre confiance. Koubra Digital Service',
        ];
    }

    public static function texte(string $etape, Commande $commande): string
    {
        $modele = Contenu::valeur('whatsapp_'.$etape) ?: (self::modeles()[$etape] ?? '');

        return strtr($modele, [
            '{nom}' => $commande->nom,
            '{numero}' => $commande->numero,
            '{service}' => $commande->service?->nom ?? '',
            '{lien}' => (string) $commande->lienValidation(),
        ]);
    }

    // Lien wa.me vers le numéro du client (et non celui de la fondatrice, cf. lien_whatsapp()).
    public static function lien(Commande $commande, string $etape): ?string
    {
        $numero = preg_replace('/\D/', '', (string) $commande->telephone);

        if ($numero === '') {
            return null;
        }

        return 'https://wa.me/'.$numero.'?text='.rawurlencode(self::texte($etape, $commande));
    }
}
