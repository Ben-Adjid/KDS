# Déploiement et sauvegarde

Ce document s'adresse au développeur ou à l'hébergeur. Il ne doit pas contenir de mot de passe.

## Prérequis d'hébergement (Q-02)

- PHP 8.5 ou version compatible avec `composer.json`, MySQL 8.0, HTTPS sur tout le domaine.
- Accès au planificateur : `php artisan schedule:run` doit être lancé **chaque minute** (cron). Les tâches quotidiennes (relance, clôture, anonymisation, sauvegarde) n'existent que si ce cron est actif.
- Un worker de file d'attente pour les e-mails : `php artisan queue:work --tries=3`, ou une tâche qui l'exécute en continu. Sans worker, les e-mails restent en attente sans être perdus.
- Un serveur SMTP pour l'envoi des e-mails (variables `MAIL_*`).

## Mise en ligne

1. Copier le code, puis renseigner `.env` à partir de `.env.example` (base, SMTP, `APP_URL` en HTTPS). Ne jamais versionner `.env`.
2. `composer install --no-dev --optimize-autoloader`
3. `npm ci && npm run build`
4. `php artisan key:generate` (une seule fois) puis `php artisan migrate --force`
5. `php artisan db:seed --force` (services, paramètres, contenus de départ ; sans effet sur les données existantes)
6. `php artisan kds:creer-administratrice` pour créer le compte nominatif.
7. `php artisan config:cache && php artisan route:cache && php artisan view:cache`

## Sauvegarde

- `php artisan kds:sauvegarder` crée un export compressé dans `storage/app/sauvegardes/`. Il est lancé chaque jour à 01 h 00 par le planificateur. Les exports de plus de 30 jours sont supprimés.
- Le chemin de `mysqldump` peut être donné par la variable `KDS_MYSQLDUMP` si l'outil n'est pas dans le PATH.
- Copier régulièrement les fichiers de `storage/app/sauvegardes/` hors du serveur (sauvegarde externe).

## Restauration (testée en phase 6)

Restaurer un export sur une base de test, jamais directement sur la production :

1. Décompresser le fichier `.sql.gz`.
2. Créer une base vide, puis importer le fichier SQL avec le client `mysql`.
3. Comparer le nombre de lignes des tables avec la source.

Le test effectué en phase 6 est décrit dans `docs/rapport-recette.md` (T-14).
