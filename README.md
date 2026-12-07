# Koubra Digital Service (KDS)

Site public et espace d'administration de Koubra Digital Service, service de rédaction de CV, de lettres de motivation et de documents administratifs (Tchad).

Le cahier des charges complet est dans [Cahier_des_charges_Koubra_Digital_Service_v2.docx](Cahier_des_charges_Koubra_Digital_Service_v2.docx).

## Ce que contient le projet

- **Site public** : services et tarifs, commande en ligne, réalisations anonymisées, témoignages, FAQ, contact.
- **Suivi de commande** : étapes, messages WhatsApp prêts à envoyer, validation du travail par le client via un lien personnel.
- **Livraison du travail** : dépôt du fichier par l'administration, aperçu filigrané, téléchargement après validation, corrections avant et après validation.
- **Administration** (Filament) : commandes, témoignages, services, réglages, journal d'activité, sauvegardes.
- **Automatismes** : relance, clôture, anonymisation, purge des fichiers, sauvegarde quotidienne.

## Technologies

- PHP 8.5 et Laravel 13
- Filament 5 pour l'administration
- Blade et Tailwind CSS 4 pour le site public
- Vite pour les ressources front-end
- MySQL 8 en production, SQLite ou MySQL en local
- Poppler (`pdftoppm`) pour les aperçus de documents

## Installation en local

Prérequis : PHP 8.5, Composer, Node.js, MySQL (ou SQLite pour les essais), Poppler.

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Puis ouvrir `http://127.0.0.1:8000`. L'administration est sur `/admin`. Pour créer un compte administrateur :

```powershell
php artisan kds:creer-administratrice
```

Si Poppler n'est pas dans le PATH, renseigner `PDFTOPPM_PATH` dans `.env`.

## Tests

```powershell
php artisan test
```

## Mise en ligne

La procédure (domaine, serveur, variables `.env` de production, Brevo pour les e-mails, planificateur, file d'attente, sauvegardes) n'est pas publiée dans ce dépôt. Elle se prépare avec la personne qui administre le serveur.

## Licence

Usage réservé à Koubra Digital Service. Tous droits réservés.
