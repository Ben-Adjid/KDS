# Suivi de commande et livraison : architecture et checkpoint

Document de référence du processus complet, de la demande du candidat à la purge du fichier livré.

## 1. Processus de bout en bout

| Étape | Qui | Ce qui se passe | Statut après |
|---|---|---|---|
| Demande | Candidat (site) | Formulaire, consentement, numéro KDS-AAAA-NNNN | `nouvelle` |
| Prise en charge | Admin | « Mettre en cours » | `en_verification` |
| Traitement | Admin | « Démarrer le traitement », fixation du montant | `en_traitement` |
| Dépôt du travail | Admin | « Téléverser le travail » : fichier (PDF, DOCX, DOC, 20 Mo max) et aperçu PDF pour Word | reste `en_traitement` |
| Envoi pour validation | Admin | Crée le lien personnel (`jeton_validation`), message WhatsApp prêt | `en_validation` |
| Aperçu | Client | Pages en image filigranée (10 pages max) | reste `en_validation` |
| Correction avant validation | Client | Motif obligatoire (10 caractères min.), le dossier repasse en traitement | `en_traitement` |
| Validation | Client | Commentaire obligatoire (10 à 1000 caractères), lien de témoignage affiché | `livree` |
| Téléchargement | Client | Seulement après validation, tracé (`nb_telechargements`) | reste `livree` |
| Signalement après validation | Client | Dans le délai fixé par la fondatrice (24 h ou 48 h par défaut) | `en_traitement` (correction) |
| Clôture | Système | `kds:cloturer-commandes` | `cloturee` |
| Anonymisation | Système | `kds:anonymiser-commandes` (30 jours après clôture) | données personnelles effacées |
| Purge du fichier | Système | `kds:purger-fichiers` (conservation 12 mois après livraison) | fichier supprimé, `fichier_supprime_at` renseigné |

### Règles de reprise après signalement

- Un signalement après validation renvoie la commande en `en_traitement`.
- Quand l'admin renvoie une nouvelle version pour validation, la validation précédente est **remise à zéro** (`validation_client_at`, `commentaire_validation`). Le client doit valider à nouveau. L'ancienne validation reste dans le journal (`validation_client`).
- Le lien personnel ne change pas entre les versions.

## 2. Statuts et transitions

Définis dans `App\Support\StatutCommande`, contrôlés par `App\Actions\ChangerStatutCommande`.

- `nouvelle` → `en_verification` → `en_traitement` → `en_validation` → `livree` → `cloturee`
- `livree` → `en_traitement` : correction après validation (client ou administration)
- `en_validation` → `en_traitement` : correction avant validation
Le détail exact des transitions est dans `StatutCommande::transitions()` : c'est la seule référence.

Chaque changement est historisé (relation `historique` de la commande) avec l'auteur (vide pour le client ou l'automatique).

## 3. Données (table `commandes`)

Colonnes ajoutées par les migrations `2026_12_08_100000` (validation) et `2026_12_09_100000` (fichier et signalements) :

- Validation : `jeton_validation` (UUID unique), `validation_client_at`, `commentaire_validation`, `validation_vue_at`
- Fichier : `fichier_chemin`, `fichier_nom`, `fichier_taille`, `fichier_envoye_at`, `fichier_supprime_at`, `apercu_pages`, `nb_telechargements`, `date_livraison`
- Signalements : `signalement_phase` (`avant` ou `apres`), `signalement_texte`, `signalement_client_at`, `signalement_vu_at`
- Témoignage : `jeton_temoignage`, `temoignage_demande_at`

Les jetons et les champs fichier ne sont pas `fillable` : ils sont posés avec `forceFill`.

## 4. Réglages de la fondatrice (table `parametres`)

| Clé | Défaut | Bornes | Effet |
|---|---|---|---|
| `fenetre_signalement_heures` | 48 | 24 à 168 | Délai pour signaler un problème après validation |
| `conservation_fichier_mois` | 12 | (lu tel quel) | Durée avant suppression du fichier livré |
| `delai_reponse_texte` | 48 heures ouvrées | texte | Phrase affichée au client |

Les réglages sont modifiables dans l'administration (Paramètres). Le seeder crée les clés si elles manquent.

## 5. Accès et sécurité

- Le lien client repose uniquement sur le jeton UUID, non devinable. Un jeton inconnu renvoie 404.
- Le fichier n'est jamais servi directement : il sort par contrôleur, dans `storage/app/private`.
- L'aperçu est servi en `image/png`, `Cache-Control: private, no-store`, et seulement si le fichier existe et que l'étape l'autorise.
- Le téléchargement n'est possible qu'à partir de `livree` avec validation faite.
- Limitation de débit : `throttle:contact` (5 par heure et par IP) sur correction et signalement. Le message de limite est affiché au client.
- Chaque action client est tracée dans le journal (`validation_client`, `correction_client_avant_validation`, `telechargement_client`, `fichier_purge`).

## 6. Fichiers et aperçus

- `App\Actions\TeleverserFichierCommande` : valide le statut, l'extension et la taille, stocke sous `fichiers/commandes/{id}/{uuid}.{ext}`, génère l'aperçu.
- Aperçu : `pdftoppm` (Poppler) convertit les pages en PNG (`config/kds.php`, option `pdftoppm`, variable `PDFTOPPM_PATH`), puis GD ajoute un filigrane diagonal. Stockage : `apercus/commandes/{id}/{page}.png`.
- Si l'aperçu échoue, le fichier est gardé et un message d'erreur est renvoyé à l'admin.
- Purge : `kds:purger-fichiers` supprime les fichiers et aperçus dont `date_livraison` dépasse `conservation_fichier_mois`.

## 7. Notifications

- Aucun envoi automatique : l'administration envoie le message WhatsApp elle-même (lien `wa.me` prérempli, `App\Support\MessagesClient`).
- Le numéro de la fondatrice n'étant pas encore disponible, le flux a été simulé sans WhatsApp.
- Les e-mails automatiques (confirmation, changement de statut, nouvelle demande) sont en file d'attente. En local, `MAIL_MAILER` reste en `log`. La mise en place de Brevo est décrite dans [docs/MISE-EN-LIGNE.md](MISE-EN-LIGNE.md).

## 8. Règles du cahier des charges et points à trancher

Règles appliquées selon le cahier (`docs/plan-de-realisation.md`) :

- **CO-02 / TR-03 / CO-03** : une correction après livraison se demande dans les 7 jours (`DemanderCorrection`). La fenêtre de signalement réglée par la fondatrice est bornée entre 24 h et 7 jours, elle reste donc dans cette règle.
- **CO-04** : au-delà de la correction incluse, la demande est enregistrée sans changer le statut (tarif et accord écrit à traiter à la main).
- **CL-01** : clôture automatique 7 jours après livraison si aucune correction n'a été demandée (`kds:cloturer-commandes`).
- **DO-04 / CL-03** : la suppression physique se fait par l'anonymisation. À l'anonymisation (30 jours après clôture, `kds:anonymiser-commandes`), le fichier livré et ses aperçus sont supprimés, car ils contiennent des données personnelles. La conservation de 12 mois réglée par la fondatrice reste une limite maximale : `kds:purger-fichiers` supprime le fichier au plus tard à ce terme.
- **TR-01** : la table de transitions du cahier autorise `en_validation` vers `livree`. Ce passage manuel reste donc possible, comme le prévoit le cahier.
- **Sauvegarde** : `kds:sauvegarder` exporte la base seulement. Les fichiers livrés ne sont pas sauvegardés, ce que le cahier ne demande pas. À traiter avant la mise en ligne.

## 9. Déploiement

- Poppler installé sur le serveur, `PDFTOPPM_PATH` renseigné si le binaire n'est pas dans le PATH.
- Extension GD active.
- Planificateur : `php artisan schedule:run` toutes les minutes (cron ou tâche planifiée).
- Dossier `storage/app/private` accessible en écriture.
- Sauvegardes : `kds:sauvegarder` à 01h00. **À vérifier** : savoir si la sauvegarde inclut `storage/app/private`. Si oui, les fichiers livrés doivent suivre la même durée de conservation dans les sauvegardes.

## 10. Tests et checkpoint

Suite complète : **137 tests réussis, 602 assertions** (`php artisan test`).

Fichiers de tests :
- `tests/Feature/LivraisonFichierTest.php` (14 tests) : dépôt, aperçu, téléchargement, témoignage, correction avant et après validation, délai, purge, reprise après correction.
- `tests/Feature/SuiviCommandeTest.php` (9 tests) : étapes, validation, commentaire obligatoire, validation unique, lien WhatsApp.
- `tests/Feature/GestionTemoignagesTest.php` (3 tests) et `tests/Feature/PromotionsEtTemoignagesTest.php` (13 tests).

Vérifié dans le navigateur sur KDS-2026-0002 :
- Téléversement, aperçu filigrané (image/png), grisage du téléchargement avant validation.
- Validation avec commentaire, téléchargement du PDF (876 octets, `attachment`), lien de témoignage.
- Signalement après validation accepté, section « Demande de correction du client » affichée, commande repassée en traitement.

Vérifié ensuite dans le navigateur :
- Renvoi pour validation après correction post-validation : la validation est remise à zéro (« Pas encore validée »).
- Correction avant validation par le client : le dossier repasse en traitement, la fiche admin affiche « Avant validation » et le motif.
- Pastille de navigation : le compte de la requête est 1 après la correction (vérifié en base, la barre latérale n'est pas visible dans la fenêtre de test étroite).

Non vérifié :
- Affichage visuel de la pastille dans une fenêtre large (le compte en base est correct).
- Purge à 12 mois sur de vrais fichiers (couverte par les tests, pas exécutée sur la base de développement).

## 11. Points ouverts

- Pas d'outil de pilotage de la base de production : la purge et les sauvegardes doivent être vérifiées sur le serveur réel.
- Espace disque : au moment du checkpoint, le lecteur C: ne disposait que d'environ 0,1 Go libre. Il faut libérer de la place avant de déployer ou de lancer Pint.
