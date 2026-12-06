# Plan de réalisation — Koubra Digital Service, version 1

Source : `Cahier_des_charges_Koubra_Digital_Service_v2.docx` (racine du dossier KDS, daté du 05/12/2026).
Le fichier `docs/cahier-des-charges.md` demandé par la méthode n'existe pas : le cahier est le `.docx` ci-dessus. Il n'a pas été modifié.

Phases : 0 Lecture et plan · 1 Socle · 2 Pages publiques · 3 Commande · 4 Tableau de bord · 5 Finitions · 6 Recette et livraison.

Légende des phases : une exigence peut être « construite » dans une phase et « vérifiée » dans une autre (indiqué « → »).

---

## 1. Exigences V1 (section 11 du cahier)

| Réf. | Besoin | Priorité | Phase | Remarque |
|---|---|---|---|---|
| V1-01 | Services et prix lus depuis la base | Must | 1 → 2 | Modification visible sur toutes les pages en moins d'une minute |
| V1-02 | Formulaire de commande validé | Must | 3 | Toutes les règles de 7.1 et messages d'erreur |
| V1-03 | Enregistrement de chaque demande | Must | 3 | Enregistrement avant tout envoi (RM-02) |
| V1-04 | E-mail à la cliente pour chaque demande | Must | 3 | File d'attente, nouvelles tentatives |
| V1-05 | Page de confirmation avec numéro de commande | Must | 3 | Accessible seulement après envoi valide |
| V1-06 | Bouton WhatsApp avec message prérempli | Should | 3 | Service + numéro de commande |
| V1-07 | Liste des commandes, filtres et recherche | Must | 4 | Filtre par statut strict |
| V1-08 | Détail de commande et changement de statut | Must | 4 | Transitions de la section 8 uniquement (côté serveur) |
| V1-09 | Historique des statuts | Must | 4 | Ajout seul (DO-02) |
| V1-10 | Note interne | Should | 4 | Jamais affichée côté public |
| V1-11 | Gestion des services, packs et prix | Must | 1 (seeders) → 4 | Désactivation = retrait du site, commandes anciennes intactes |
| V1-12 | Gestion des réalisations | Should | 4 (+ affichage 2) | Publication refusée sans accord (TB-03) |
| V1-13 | Gestion des témoignages | Should | 4 (+ affichage 2) | Masquage immédiat |
| V1-14 | Éditeur de contenu (accueil, FAQ, horaires) | Should | 4 | Visible après enregistrement |
| V1-15 | Paramètres de contact et de notification | Must | 1 (seeders) → 4 | Numéro WhatsApp affiché = paramètre |
| V1-16 | Gestion des utilisateurs administrateurs | Should | 4 | Compte désactivé = connexion refusée |
| V1-17 | Journal d'activité | Must | 4 | Actions de TB-05, lecture seule |
| V1-18 | Export CSV des commandes | Could | 4 | UTF-8, colonnes visibles (voir question Q-08) |
| V1-19 | Anonymisation 30 jours après clôture | Must | 4 | Tâche planifiée quotidienne 00 h 30 |
| V1-20 | Sauvegarde quotidienne et restauration testée | Must | 1 (config) → 6 | Restauration sur environnement séparé |
| V1-21 | Pages légales et consentement | Must | 2 (pages) → 3 (case) | Case obligatoire, politique accessible |
| V1-22 | Partage Facebook (titre, description, image) | Must | 5 | Image 1200 × 630 |
| V1-23 | Version responsive | Must | 2, 3, 5, 6 | Aucun défilement horizontal à 375 px |

## 2. Règles de gestion

### Commandes (RM)
| Réf. | Règle | Phase |
|---|---|---|
| RM-01 | Demande valide → commande « Nouvelle », numéro lisible KDS-AAAA-NNNN | 3 |
| RM-02 | Demande enregistrée avant tout envoi ; e-mail en échec = demande conservée + nouvelle tentative | 3 |
| RM-03 | E-mail à la cliente à chaque nouvelle demande (résumé + lien tableau de bord) | 3 |
| RM-04 | Page de confirmation avec le numéro de commande | 3 |
| RM-05 | Aucune donnée de commande affichée publiquement | 3 |
| RM-06 | Demande incomplète reste « Nouvelle » ; passage en « En vérification » après complément | 4 |
| RM-07 | 14 jours sans complément → marquage « À relancer » (sans annulation automatique) | 4 |
| RM-08 | Délai indicatif compté à partir du passage en « En vérification » | 4 |
| RM-09 | Délai = indication ; dépassement motivé communiqué avec nouvelle date | 4 |

### Corrections (CO)
| Réf. | Règle | Phase |
|---|---|---|
| CO-01 | Une correction incluse par service, sans changer le service | 4 |
| CO-02 | Demande de correction dans les 7 jours après livraison, enregistrée dans la commande | 4 |
| CO-03 | Correction incluse → « En traitement », même délai que le premier jet | 4 |
| CO-04 | Correction au-delà de l'incluse : tarif de la fiche service, accord écrit | 4 |
| CO-05 | Changement de service = nouvelle commande | 4 |

### Annulation, remboursement, litiges (AN)
| Réf. | Règle | Phase |
|---|---|---|
| AN-01 | Annulation possible tant que la commande n'est pas « En traitement » | 4 |
| AN-02 | Après « En traitement » : retenue selon conditions de service (texte affiché, pas de calcul automatique) | 4 |
| AN-03 | Remboursement intégral de l'acompte si livraison impossible | Sans objet en V1 (pas d'acompte) → note de question Q-10 |
| AN-04 | Remboursement par le même moyen, 7 jours ouvrés, trace dans la commande | Sans objet en V1 → Q-10 |
| AN-05 | Litige traité par écrit, réponse sous 72 h ouvrées (affiché dans les conditions) | 2 (texte), 4 (trace) |

### Clôture (CL)
| Réf. | Règle | Phase |
|---|---|---|
| CL-01 | Clôture automatique 7 jours après livraison sans correction demandée, ou manuelle | 4 |
| CL-02 | Commande clôturée non modifiable ; réouverture par l'administratrice avec motif | 4 |
| CL-03 | Conservation des données jusqu'à l'anonymisation (section 17) | 4 |

### Traitement (TR) et statuts (section 8)
| Réf. | Règle | Phase |
|---|---|---|
| TR-01 | Seules les transitions du tableau sont acceptées, refus côté serveur | 4 |
| TR-02 | Chaque transition : date, heure, auteur, motif si nécessaire | 4 |
| TR-03 | « Livrée » → « En traitement » seulement pour une correction dans les 7 jours | 4 |
| TR-04 | « Annulée » ne se rouvre pas | 4 |
| TR-05 | Notification de changement de statut seulement si une adresse e-mail est fournie | 4 |
| 8.2 | Événements automatiques : nouvelle demande, 14 jours, 7 jours après livraison, anonymisation à 00 h 30, sauvegarde quotidienne | 3, 4, 5 |

### Tarification (RT)
| Réf. | Règle | Phase |
|---|---|---|
| RT-01 | Prix figé au passage en « En vérification » ; une modification du catalogue ne change pas les commandes | 1 (schéma), 4 |
| RT-02 | Pack : prix saisi directement, économie affichée seulement si positive | 1 (données), 2 (affichage), 4 |
| RT-03 | Réduction = ligne négative distincte, visible dans le récapitulatif | 4 |
| RT-04 | Total = somme des lignes, entier FCFA | 4 |
| RT-05 | Options (format supplémentaire, délai accéléré) = lignes à prix fixe | 4 |
| RT-06 | Mention « tarif définitif confirmé avant le début du travail » ; pas de traitement sans montant confirmé | 2 (mention), 4 (blocage) |
| RT-07 | Aucune taxe ajoutée — à confirmer (Q-12) | 4 |

### Données (DO) et tableau de bord (TB)
| Réf. | Règle | Phase |
|---|---|---|
| DO-01 | Une commande a au moins une ligne ; montant = somme des lignes | 1, 4 |
| DO-02 | Historique de statut en ajout seul | 1, 4 |
| DO-03 | Numéro de commande unique, jamais réutilisé | 1, 3 |
| DO-04 | Suppression logique partout ; suppression physique seulement par anonymisation | 1, 4 |
| DO-05 | Montants en entiers FCFA | 1 |
| TB-01 | Une modification de prix ne change pas les commandes existantes | 4 |
| TB-02 | Pas de suppression de commande ; annulation seulement | 4 |
| TB-03 | Réalisation ou témoignage non publiable sans case d'accord | 4 |
| TB-04 | Chiffre d'affaires = montants de commandes confirmées, hors annulées | 4 |
| TB-05 | Actions sensibles (prix, publication, suppression de contenu) journalisées | 4 |

### Sécurité et données personnelles (section 17, section 6 de la méthode)
Accès admin protégé côté serveur, pas d'inscription publique, blocage 5 échecs / 15 min, mots de passe hachés, HTTPS, CSRF, limitation de débit (formulaire et connexion), aucune donnée personnelle dans les URL ou les journaux, anonymisation (remplacement du nom, téléphone, e-mail, description ; numéro et montant conservés), pas de cookie publicitaire → Phase 1 (socle) et Phase 3 (formulaire), vérifié Phases 4 et 6.

## 3. Pages (section 4 et section 5 du cahier)

| Page | Adresse | Phase |
|---|---|---|
| Accueil | `/` | 2 |
| Services (liste) | `/services` | 2 |
| Six pages détail (gabarit commun) : CV professionnel, lettre de motivation, pack CV et lettre, demande d'emploi ou de stage, lettre administrative, amélioration de CV | `/services/{slug}` | 2 |
| Tarifs | `/tarifs` | 2 |
| Réalisations | `/realisations` | 2 (état vide) |
| Témoignages | `/temoignages` | 2 (état vide) |
| FAQ (accordéon) | `/faq` | 2 |
| À propos | `/a-propos` | 2 |
| Contact (formulaire court) | `/contact` | 2 (affichage), 3 (enregistrement) |
| Commander | `/commander` | 3 |
| Confirmation | `/merci` | 3 |
| Mentions légales | `/mentions-legales` | 2 |
| Politique de confidentialité | `/confidentialite` | 2 |
| Conditions de service | `/conditions` | 2 |
| Page 404 | toute autre adresse | 2 |
| Connexion administrateur | `/admin` | 1 |
| Tableau de bord | `/admin/tableau-de-bord` | 1 (vide), 4 |
| Commandes (liste, détail) | `/admin/commandes`, `/admin/commandes/{numéro}` | 4 |
| Clients (regroupés depuis les commandes) | `/admin/clients` | 4 |
| Services, packs | `/admin/services`, `/admin/packs` | 4 |
| Réalisations, témoignages | `/admin/realisations`, `/admin/temoignages` | 4 |
| Contenu, paramètres, utilisateurs, journal | `/admin/contenu`, `/admin/parametres`, `/admin/utilisateurs`, `/admin/journal` | 4 |

Navigation (section 4.1) : menu principal, bouton « Menu » sur téléphone, bouton Commander toujours visible (Phase 2). Pied de page (section 4.2) : nom, slogan, WhatsApp, e-mail, horaires, pages légales, année en cours (Phase 2).
Hors V1 (non construit) : `/en`, `/compte/*`, `/admin/paiements`, `/admin/documents`, `/admin/collaborateurs`, `/admin/statistiques`.

## 4. Référencement, finitions et qualité (phase 5)

| Exigence | Phase |
|---|---|
| Titre et description par page, adresses lisibles (section 16) | 2 |
| Plan du site, balises Open Graph 1200 × 630, données structurées pour les services | 5 |
| Pages légales avec toutes les mentions de la section 11 du cahier (5.12 et 17) | 2 (contenu), 5 (complétude) |
| Images WebP, cache, page d'accueil sous 500 Ko | 5 |
| Accessibilité WCAG 2.1 niveau AA, clavier, libellés | 2 (conception), 5 (mesure) |
| Mesure d'audience respectueuse de la vie privée (section 16) | Question Q-14, pas de code en V1 avant décision |
| Date `jj/mm/aaaa`, fuseau Africa/Ndjamena, FCFA sans décimales, espace pour les milliers | 1 |
| Journalisation des erreurs techniques | 1 |

## 5. Tests automatisés et recette (section 22)

| Test | Cas | Phase de réalisation | Phase d'exécution |
|---|---|---|---|
| T-01 | Pages publiques à 375 px sans défilement horizontal | 2 | 2 (et 6) |
| T-02 | Formulaire avec champ vide : erreur, rien d'enregistré | 3 | 3 |
| T-03 | Demande valide : commande créée, confirmation, e-mail | 3 | 3 |
| T-04 | Demande avec e-mail en panne : commande enregistrée, nouvel envoi programmé | 3 | 3 |
| T-05 | Modification de prix : partout, commandes existantes inchangées | 4 | 4 |
| T-06 | « Nouvelle » → « Livrée » direct : refusé | 4 | 4 |
| T-07 | Changement de statut : historique avec date et auteur | 4 | 4 |
| T-08 | Publication de réalisation sans accord : refusée | 4 | 4 |
| T-09 | Masquage de témoignage : disparition immédiate | 4 | 4 |
| T-10 | URL inconnue : page 404 avec deux boutons | 2 | 2 |
| T-11 | Partage Facebook de l'accueil : titre, description, image | 5 | 6 (site en ligne requis, Q-13) |
| T-12 | Accès `/admin` sans connexion : redirection | 1 | 1 |
| T-13 | Cinq mots de passe erronés : blocage 15 minutes | 1 | 1 |
| T-14 | Restauration de sauvegarde sur environnement de test : données identiques | 1 (script) | 6 |
| T-15 | Anonymisation d'une commande clôturée depuis plus de 30 jours | 4 | 6 |
| T-16 | Journal après plusieurs actions, non modifiable | 4 | 4 |
| T-17 | Contrastes niveau AA avec un outil d'audit | 5 | 5 |
| T-18 | Accueil utilisable en moins de 3 s sur connexion lente simulée | 5 | 5 et 6 |

Les tests unitaires et fonctionnels seront écrits avec Pest ou PHPUnit à chaque phase ; la recette manuelle (captures 1280 px et 375 px) est faite à chaque checkpoint.

## 6. Découpage par phase

| Phase | Contenu principal | Exigences couvertes |
|---|---|---|
| 0 | Plan et questions (ce document) | — |
| 1 | Projet Laravel, `.env.example` sans secret, MySQL, authentification admin (5 échecs / 15 min, mot de passe haché), mise en page commune, design tokens, seeders (6 offres, paramètres), sauvegarde configurée | V1-01 (données), V1-11, V1-15, V1-20 (config), DO-01 à DO-05, RT-02 (données), T-12, T-13 |
| 2 | Pages publiques, gabarit des six services, tarifs alimentés par la base, états vides, FAQ, À propos, pages légales, 404, SEO de base | V1-01, V1-12/13 (affichage vide), V1-21 (pages), V1-23, RT-06 (mention), AN-05 (texte), T-01, T-10 |
| 3 | Formulaire de commande (7.1), anti-spam, case d'accord, enregistrement avant envoi, e-mail, confirmation, WhatsApp prérempli, page contact | V1-02 à V1-06, RM-01 à RM-05, DO-03, T-02 à T-04 |
| 4 | Statuts et transitions serveur, historique, notes, liste et détail, filtres, recherche, services/packs/prix, réalisations, témoignages, contenu, paramètres, utilisateurs, journal, CSV, planification (clôture, anonymisation, « À relancer »), tableau de bord | V1-07 à V1-19, RM-06 à RM-09, CO-01 à CO-05, AN-01, AN-02, CL-01 à CL-03, TR-01 à TR-05, RT-01, RT-03 à RT-07, TB-01 à TB-05, DO-04, T-05 à T-09, T-15 (code), T-16 |
| 5 | Plan du site, Open Graph, données structurées, WebP, cache, mesures de performance et d'accessibilité | V1-22, T-17, T-18, section 16 |
| 6 | Recette des 18 cas, restauration testée, guide cliente (2 pages), rapport de recette | V1-20 (exécution), T-01 à T-18 (exécution), T-11, T-14, T-15 |

## 7. Hors version 1 (à ne pas construire)

Espace client, paiements Mobile Money (Airtel Money, Moov Money), collaborateurs, statistiques, version anglaise (`/en`), documents privés et téléversement, messages WhatsApp automatiques, comptes clients, réconciliation, remboursements en ligne. Aucune table ni route correspondante ne sera créée. Les entités « Client », « Document », « Paiement », « Remboursement », « Attribution », « Notification » et « Message » de la section 10 sont de version 2 et ne sont pas créées en V1 (les clients de l'administration sont regroupés depuis les commandes, sans table).

## 8. Risques techniques identifiés en phase 0

- **Environnement local** : PHP 8.5.7 et Composer sont installés ; MySQL n'est pas détecté (`mysql` absent). Le développement local utilisera MySQL si installé, sinon une base locale à installer ; SQLite reste réservé aux tests automatisés. À vérifier au début de la phase 1.
- **Hébergement** : le cahier prévoit PHP + MySQL, HTTPS, sauvegarde, mais les tâches planifiées et la file d'attente exigent soit un accès cron, soit un worker. À confirmer avec l'hébergeur (Q-02).
- **Domaine et e-mail** : sans domaine ni SMTP choisi, les e-mails sont testés avec un serveur de test (Mailpit ou journal) ; la livraison réelle sera validée en phase 6.
- **Facebook (T-11)** : le test de partage exige une URL publique ; il ne pourra pas être complet avant la mise en ligne.
- **Connexion instable (section 16)** : une demande ne doit pas être perdue si la connexion coupe. Proposition : jeton d'envoi unique et brouillon local minimal (Q-07).

Aucune ligne de code n'a été écrite en phase 0.
