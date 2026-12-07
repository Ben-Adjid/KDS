# Mise en ligne : domaine, serveur, e-mails

Ce document liste ce qui doit être fait avant et pendant la mise en ligne. Il ne contient aucun mot de passe ni clé : ils se saisissent uniquement dans le fichier `.env` du serveur.

## 1. Ce que vous devez créer vous-même

Certaines étapes demandent votre identité, un moyen de paiement ou un accès à votre compte. Je ne peux pas les faire à votre place.

| Élément | Pourquoi c'est à vous | Exemple |
|---|---|---|
| Nom de domaine | Achat et identité du titulaire | `koubradigital.com` |
| Serveur (VPS) | Achat, choix de l'hébergeur | Un VPS Linux Ubuntu, PHP 8.5, MySQL 8 |
| Compte Brevo | Création de compte, clé SMTP | `app.brevo.com` |
| Boîte e-mail professionnelle | Réception des messages (Brevo n'héberge pas de boîte de réception) | Google Workspace, Zoho Mail, ou l'hébergeur du domaine |

Une fois ces éléments créés, donnez-moi un accès au serveur (une session SSH ouverte dans votre terminal, jamais un mot de passe dans la conversation) pour que j'installe la plateforme.

## 2. Ce que je peux faire ensuite, avec cet accès

- Installer les prérequis : PHP, MySQL, Poppler (`poppler-utils`), GD, Composer, Node.
- Déployer le code, créer le `.env` de production, générer la clé, lancer les migrations et le seeder.
- Configurer HTTPS (certificat gratuit), le planificateur (cron chaque minute) et le worker de file d'attente (supervisé).
- Vérifier le parcours complet sur le domaine réel, et la sauvegarde.

## 3. Fichier `.env` de production

À copier depuis `.env.example`, puis à renseigner. Les valeurs entre `< >` sont à remplacer.

```
APP_NAME="Koubra Digital Service"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<votre-domaine>

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<base>
DB_USERNAME=<utilisateur>
DB_PASSWORD=<mot de passe>

FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=<hôte SMTP fourni par Brevo>
MAIL_PORT=587
MAIL_USERNAME=<identifiant SMTP Brevo>
MAIL_PASSWORD=<clé SMTP Brevo>
MAIL_SCHEME=tls
MAIL_FROM_ADDRESS="<adresse professionnelle, ex. contact@votre-domaine>"
MAIL_FROM_NAME="Koubra Digital Service"

PDFTOPPM_PATH=pdftoppm
KDS_MYSQLDUMP=mysqldump
```

Points importants :
- `APP_URL` doit être l'adresse finale en HTTPS. Les liens de validation, de témoignage et les messages WhatsApp en sont construits.
- `MAIL_FROM_ADDRESS` est actuellement l'adresse Gmail du projet. Elle doit être remplacée par l'adresse professionnelle dès qu'elle existe.
- Après toute modification, relancer `php artisan config:cache`.

## 4. Brevo (e-mails)

1. Créer le compte Brevo, puis ajouter le domaine comme expéditeur.
2. Brevo fournit des enregistrements DNS à créer chez l'hébergeur du domaine : **SPF**, **DKIM** et **DMARC**. Sans eux, les e-mails finissent en spam. Les valeurs exactes sont dans le tableau de bord Brevo, je ne les invente pas ici.
3. Générer une **clé SMTP** dans Brevo, et la mettre dans `MAIL_PASSWORD`.
4. Envoyer un e-mail de test depuis le serveur (`php artisan tinker`, puis `Mail::raw('test', fn ($m) => $m->to('<votre adresse>')->subject('Test'));`) et vérifier la réception.

Les e-mails automatiques de la plateforme (confirmation de demande, changement de statut, nouvelle demande) passent par une file d'attente : sans worker, ils restent en attente.

## 5. Boîte e-mail professionnelle

Brevo envoie les messages, mais ne reçoit pas les réponses de vos clients. Il faut une boîte aux lettres sur le domaine (Google Workspace, Zoho Mail, ou l'hébergeur) et les enregistrements **MX** correspondants. C'est votre choix et votre abonnement.

## 6. Liens créés en local

- Le lien de validation n'est **pas** stocké avec son adresse complète. Seul l'identifiant aléatoire est en base. L'adresse est calculée à chaque affichage à partir de `APP_URL`.
- Donc si vous migrez la base vers le serveur et mettez `APP_URL` au domaine final, **les liens affichés dans l'administration sont corrects sans rien renvoyer**.
- Seuls les messages WhatsApp déjà envoyés avec l'ancienne adresse (`127.0.0.1`) ne fonctionnent plus. Aucun client réel n'en a reçu à ce jour.
- Les données de test locales ne doivent pas être migrées vers la production. Il vaut mieux repartir d'une base propre et ne reprendre que les services, paramètres et contenus.

## 7. Fichiers livrés et sauvegarde

- Les fichiers livrés sont stockés hors du dossier public, dans `storage/app/private/fichiers`. Ils ne sont accessibles que par le contrôleur.
- Chaque nuit à 01 h, `kds:sauvegarder` crée deux sauvegardes : la base (`.sql.gz`) et les fichiers livrés (`.zip`), conservées 30 jours dans `storage/app/sauvegardes`.
- **Point à décider** : les archives gardent 30 jours des copies de fichiers, y compris ceux déjà supprimés à l'anonymisation. C'est une conséquence de la sauvegarde. Il faut la mentionner dans votre politique de confidentialité, ou réduire la durée de conservation des sauvegardes.
- Copier régulièrement `storage/app/sauvegardes` hors du serveur. Une sauvegarde qui reste sur le même serveur ne protège pas d'une panne.

## 8. Planificateur et file d'attente

Ajouter au cron du serveur (une seule ligne) :

```
* * * * * cd /chemin/vers/kds && php artisan schedule:run >> /dev/null 2>&1
```

Le worker de file d'attente doit tourner en continu, supervisé (par exemple avec Supervisor) :

```
php artisan queue:work --tries=3
```

## 9. Paquets sur le serveur (Linux)

- `poppler-utils` (fournit `pdftoppm`, utilisé pour les aperçus).
- Extensions PHP : `gd`, `zip`, `pdo_mysql`, `mbstring`, `xml`.
- `mysqldump` (client MySQL) pour les sauvegardes.

## 10. Vérifications avant d'ouvrir au public

- [ ] `https://<votre-domaine>` s'ouvre avec un certificat valide.
- [ ] Le formulaire de demande envoie bien l'e-mail de confirmation (Brevo).
- [ ] Une commande de test passe jusqu'à la validation, avec aperçu, téléchargement et témoignage.
- [ ] `php artisan kds:sauvegarder` crée les deux archives, et une restauration de test fonctionne.
- [ ] Le cron et le worker tournent (vérifier avec `php artisan queue:failed` et les journaux).
- [ ] Le compte administrateur est créé par `php artisan kds:creer-administratrice`, et le mot de passe est choisi par vous, jamais écrit dans un document.
- [ ] Les données de test sont supprimées de la base de production.

## 11. Décisions à prendre avant la mise en ligne

- Durée de conservation des sauvegardes (30 jours actuellement), au regard des copies de fichiers.
- Adresse e-mail professionnelle et son hébergeur.
- Politique de confidentialité à mettre à jour (durée de conservation des fichiers, sauvegardes, Brevo comme sous-traitant).
