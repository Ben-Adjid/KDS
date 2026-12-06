# Rapport de recette : Koubra Digital Service, version 1

Date : 2026-12-06 · Environnement : local (PHP 8.5, MySQL 8.0, SQLite en mémoire pour les tests automatisés).

## Méthode

- **Tests automatisés** : `php artisan test`, 88 tests, 400 assertions, tous réussis. Les tests sont regroupés par phase dans `tests/Feature/`. Les numéros T-xx citées dans les commentaires des tests renvoient à ce rapport.
- **Vérifications manuelles** : navigateur à 375 px (T-01, dont les quatre pages de détail restantes et la fiche de commande), audit d'accessibilité avec axe-core 4 (T-17), mesure de performance locale (T-18), restauration de sauvegarde sur base de test (T-14).
- **Mise en ligne** : aucune. Les tests qui dépendent d'une adresse publique ou d'un environnement séparé sont marqués « à exécuter en ligne ».

## Résultats

| Réf. | Cas de test | Méthode | Résultat | Où |
|---|---|---|---|---|
| T-01 | Pages publiques à 375 px sans défilement horizontal | Manuel, 15 pages | Réussi | Mesure au navigateur, 2026-12-06 |
| T-02 | Formulaire avec champ vide : erreur, rien d'enregistré | Automatisé | Réussi | `CommandeTest.php` (phase 3) |
| T-03 | Demande valide : commande créée, confirmation, e-mail | Automatisé | Réussi | `CommandeTest.php` (phase 3) |
| T-04 | E-mail en panne : commande enregistrée, nouvel envoi programmé | Automatisé | Réussi | `CommandeTest.php` (phase 3) |
| T-05 | Modification de prix : commandes existantes inchangées | Automatisé | Réussi | `AdministrationTest.php` |
| T-06 | « Nouvelle » vers « Livrée » directement : refusé | Automatisé | Réussi | `AdministrationTest.php` |
| T-07 | Changement de statut : historique avec date et auteur | Automatisé | Réussi | `AdministrationTest.php` |
| T-08 | Publication de réalisation sans accord : refusée | Automatisé | Réussi | `AdministrationTest.php` |
| T-09 | Masquage de témoignage : disparition immédiate | Automatisé | Réussi | `AdministrationTest.php` |
| T-10 | URL inconnue : page 404 avec deux boutons | Automatisé | Réussi | `PagesPubliquesTest.php` |
| T-11 | Partage Facebook de l'accueil : titre, description, image | Partiel en local (balises Open Graph vérifiées) | **À exécuter en ligne** | `SeoTest.php` ; partage réel exige une URL publique (Q-71) |
| T-12 | Accès à `/admin` sans connexion : redirection | Automatisé | Réussi | `SocleV1Test.php` |
| T-13 | Cinq mots de passe erronés : blocage 15 minutes | Automatisé | Réussi | `SocleV1Test.php` |
| T-14 | Restauration de sauvegarde : données identiques | Local : export réel, restauration dans une base de test, 22 tables comparées | **Local réussi ; à rejouer sur un environnement séparé** | `SauvegardeTest.php` ; Q-46 |
| T-15 | Anonymisation d'une commande clôturée depuis plus de 30 jours | Automatisé | Réussi | `AdministrationTest.php` |
| T-16 | Journal après plusieurs actions, non modifiable | Automatisé | Réussi | `AdministrationTest.php` |
| T-17 | Contrastes niveau AA avec un outil d'audit | axe-core 4, 12 pages | Réussi : aucune violation WCAG 2.1 AA | `docs/mesures-phase-5.md` |
| T-18 | Accueil utilisable en moins de 3 s sur connexion lente simulée | Local seulement : page de 102 Ko, environ 435 ms sans throttling | **Partiel ; à mesurer sur le site hébergé avec connexion lente simulée (Q-70)** | `docs/mesures-phase-5.md` |

Suite complète après les dernières modifications : **88/88 réussis**.

## Anomalies trouvées et corrigées pendant le développement

- **Champs non enregistrés** : `date_confirmation`, `date_livraison`, `note_interne` et `anonymisee_at` manquaient dans les champs remplissables du modèle `Commande`. Ils étaient ignorés sans erreur. Corrigé en phase 4, détecté par les tests.
- **Filtre Filament en erreur 500** : une fonction de rappel portait un paramètre nommé `$donnees`, que le conteneur ne pouvait pas résoudre. Renommé `$data`.
- **Journal sans slug correct** : la ressource générait `journal/journals`. Corrigé avec `journal`.
- **Trait de journalisation absent** : le modèle `Parametre` importait le trait sans l'utiliser. Corrigé.
- **Lien illisible pour les daltoniens** : un lien dans un paragraphe ne se distinguait que par la couleur. Souligné (audit axe, phase 5).
- **Honeypot visible** : le champ piège du formulaire était visible à cause d'une classe Tailwind non compilée. Remplacé par un style en ligne.
- **Test de sauvegarde** : la première version supposait qu'aucun export n'existait, alors que des exports réels étaient présents. Le test compare désormais le nombre de fichiers avant et après.
- **Tests de pages publiques** : deux tests insérant des réalisations sans accord ont été adaptés, car les garde-fous du modèle les refusent désormais. Ils insèrent directement en base pour garder leur intention.

## Points restants avant la mise en ligne

1. **T-11** : partage Facebook, à tester après publication sur le domaine définitif (Q-13, Q-71).
2. **T-14** : rejouer la restauration sur un environnement séparé, à partir d'un export réel du serveur (Q-46).
3. **T-18** : mesure sur le site hébergé avec connexion lente simulée (Q-70).
4. **Tâches planifiées et sauvegarde quotidienne** : nécessitent un cron `schedule:run` sur l'hébergement (Q-02, Q-65, Q-66). Non vérifiées en production.
5. **E-mails** : tests réalisés avec le mode `log` et un envoi en file synchrone. Aucun envoi réel vers un serveur SMTP n'a été fait.
6. **Commandes Filament** : la fiche de commande a été vérifiée à l'écran à 375 px avec une commande de test (2026-12-06, supprimée ensuite). Les actions du détail (changer le statut, modifier le montant, correction, note) sont couvertes par les tests, pas encore cliquées à l'écran.
7. **Hors V1** : lignes de commande détaillées (DO-01, Q-57), retenue sur annulation (AN-02, Q-61), brouillon hors ligne (Q-07, Q-59) et messages de contact envoyés par e-mail (Q-56) ne sont pas implémentés.

## Validation

- Recette réalisée par : [À COMPLÉTER]
- Recette validée par la cliente : [À COMPLÉTER, date et signature]
