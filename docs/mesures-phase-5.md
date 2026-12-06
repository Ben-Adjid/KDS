# Mesures de la phase 5 (référencement, accessibilité, performance)

Date : 6 décembre 2026. Environnement : serveur de développement local (`php artisan serve`), sans compression HTTP ; les mesures de poids sont donc des tailles réelles non compressées, plus élevées qu'en production.

## Accessibilité (T-17)

Outil : axe-core 4.x, règles WCAG 2.0 A/AA et WCAG 2.1 A/AA, exécuté dans le navigateur intégré.

| Page | Violations | Vérifications incomplètes |
|---|---|---|
| Accueil `/` | 0 | 0 |
| `/services` | 0 | 0 |
| `/services/cv-professionnel` | 0 | 0 |
| `/commander` | 0 | 0 |
| `/tarifs` | 0 | 0 |
| `/realisations` | 0 | 0 |
| `/temoignages` | 0 | 0 |
| `/faq` | 0 | 0 |
| `/contact` | 0 | 0 |
| `/a-propos` | 0 | 0 |
| `/confidentialite` | 0 après correction (1 lien distingué par la couleur seule, souligné) | 0 |
| Page 404 | 0 | 0 |

Le contraste du texte et des liens est vérifié par la même analyse (règle `color-contrast`) : aucune violation sur les pages testées. Un audit automatique ne remplace pas un test au clavier et avec lecteur d'écran : la recette manuelle reste à faire en phase 6.

## Performance (T-18, section 16)

Page d'accueil, mesurée dans le navigateur intégré :

| Mesure | Valeur | Objectif |
|---|---|---|
| Poids total transféré (HTML, CSS, JS, police) | 102 Ko | moins de 500 Ko |
| Chargement complet | environ 435 ms en local | moins de 3 s sur connexion mobile moyenne |

Limite : la simulation d'une connexion lente n'est pas faite ici. Le test de 3 secondes sur connexion lente simulée reste à exécuter en phase 6, une fois le site hébergé.

## Images

Aucune photo n'est encore fournie : aucune image n'est servie en WebP à ce stade. L'image de partage est au format PNG, car les plateformes de partage n'acceptent pas toutes le WebP. Les photos fournies par la cliente seront converties en WebP lors de leur intégration.

## Partage (V1-22, T-11)

Balises Open Graph présentes sur chaque page publique (titre, description, URL, image 1200 × 630, locale fr_FR). Le test de partage Facebook exige une adresse publique : il sera exécuté en phase 6, après la mise en ligne.
