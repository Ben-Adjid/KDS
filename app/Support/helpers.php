<?php

use App\Models\Contenu;
use App\Models\Parametre;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

// Contenu éditable d'une clé. Si le texte n'a pas encore été fourni par la cliente,
// un repère visible « À FOURNIR » est affiché (règle de la méthode : aucun texte inventé).
if (! function_exists('texte')) {
    function texte(string $cle): HtmlString
    {
        $valeur = Contenu::valeur($cle);

        return $valeur !== null && $valeur !== ''
            ? new HtmlString(nl2br(e($valeur)))
            : a_fournir();
    }
}

// Lien WhatsApp (wa.me) construit à partir du numéro du paramètre (V1-15).
if (! function_exists('lien_whatsapp')) {
    function lien_whatsapp(?string $message = null): ?string
    {
        $numero = preg_replace('/\D/', '', (string) Parametre::valeur('whatsapp_numero', ''));

        if ($numero === '') {
            return null;
        }

        return 'https://wa.me/'.$numero.($message ? '?text='.rawurlencode($message) : '');
    }
}

// URL publique d'une image téléversée (logo, photo) ; null si rien n'est envoyé ou si le fichier manque.
if (! function_exists('parametre_image')) {
    function parametre_image(string $cle): ?string
    {
        $chemin = Parametre::valeur($cle);

        return $chemin && Storage::disk('public')->exists($chemin)
            ? Storage::disk('public')->url($chemin)
            : null;
    }
}

// Repère visible d'un contenu manquant.
if (! function_exists('a_fournir')) {
    function a_fournir(string $libelle = 'À FOURNIR'): HtmlString
    {
        return new HtmlString('<mark class="rounded bg-amber-100 px-1.5 py-0.5 text-sm font-semibold text-amber-900">'.e($libelle).'</mark>');
    }
}
