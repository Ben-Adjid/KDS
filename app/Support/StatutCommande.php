<?php

namespace App\Support;

// Statuts et transitions autorisées (cahier §8, TR-01). Toute autre transition est refusée côté serveur.
class StatutCommande
{
    public const NOUVELLE = 'nouvelle';

    public const EN_VERIFICATION = 'en_verification';

    public const EN_TRAITEMENT = 'en_traitement';

    public const EN_VALIDATION = 'en_validation';

    public const LIVREE = 'livree';

    public const CLOTUREE = 'cloturee';

    public const ANNULEE = 'annulee';

    public static function libelles(): array
    {
        return [
            self::NOUVELLE => 'Nouvelle',
            self::EN_VERIFICATION => 'En vérification',
            self::EN_TRAITEMENT => 'En traitement',
            self::EN_VALIDATION => 'En validation',
            self::LIVREE => 'Livrée',
            self::CLOTUREE => 'Clôturée',
            self::ANNULEE => 'Annulée',
        ];
    }

    public static function libelle(string $statut): string
    {
        return self::libelles()[$statut] ?? $statut;
    }

    public static function transitions(): array
    {
        return [
            self::NOUVELLE => [self::EN_VERIFICATION, self::ANNULEE],
            self::EN_VERIFICATION => [self::EN_TRAITEMENT, self::NOUVELLE, self::ANNULEE],
            self::EN_TRAITEMENT => [self::EN_VALIDATION, self::ANNULEE],
            self::EN_VALIDATION => [self::EN_TRAITEMENT, self::LIVREE],
            self::LIVREE => [self::EN_TRAITEMENT, self::CLOTUREE],
            self::CLOTUREE => [self::EN_TRAITEMENT],
            self::ANNULEE => [],
        ];
    }

    public static function peutPasserA(string $de, string $vers): bool
    {
        return in_array($vers, self::transitions()[$de] ?? [], true);
    }

    // Statuts pour lesquels le montant est confirmé (chiffre d'affaires, TB-04).
    public static function confirmes(): array
    {
        return [self::EN_TRAITEMENT, self::EN_VALIDATION, self::LIVREE, self::CLOTUREE];
    }

    // Transitions qui exigent un motif écrit (TR-03, TR-04, CL-02, cahier §8).
    public static function motifObligatoire(string $de, string $vers): bool
    {
        return $vers === self::ANNULEE
            || ($de === self::LIVREE && $vers === self::EN_TRAITEMENT)
            || ($de === self::CLOTUREE && $vers === self::EN_TRAITEMENT);
    }
}
