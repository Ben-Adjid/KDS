<?php

// Réglages techniques de l'application (les réglages métier sont dans « Identité du site », cf. Parametre).
return [
    // Outil de conversion PDF → images (Poppler). Chemin complet si l'outil n'est pas dans le PATH du serveur.
    'pdftoppm' => env('PDFTOPPM_PATH', 'pdftoppm'),

    // Nombre maximal de pages affichées en aperçu au client.
    'apercu_pages_max' => 10,
];
