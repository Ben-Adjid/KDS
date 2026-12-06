# Questions et points à confirmer — Koubra Digital Service, version 1

Source : `Cahier_des_charges_Koubra_Digital_Service_v2.docx` (05/12/2026). Chaque point indique la valeur par défaut appliquée dans le travail. Le code la marquera « à confirmer ». Aucune de ces réponses ne bloque la phase 1.

Le cahier n'a pas été modifié. Les points de la section 25 du cahier sont repris avec leur numéro d'origine entre parenthèses.

---

## A. Points à confirmer du cahier (section 25)

| N° | Point | Valeur par défaut appliquée | Avant la phase |
|---|---|---|---|
| Q-01 (25.1) | Formulation exacte du statut de l'entreprise | « en cours de formalisation » (cahier §5.8). Le mot « virtuelle » est absent. | 2 |
| Q-03 (25.2) | Fichiers du logo et couleurs exactes | Aucun logo fourni. Palette neutre provisoire (bleu sombre, gris, blanc), contrastes vérifiés AA, marquée « à confirmer » dans les tokens. Logo remplacé par le nom en texte. | 2 (maquette) |
| Q-04 (25.3) | Trois sites de référence design | Style épuré du cahier §19 utilisé à défaut. | 2 |
| Q-05 (25.4) | Durée de conservation des données de commande et des documents | 30 jours après clôture pour l'anonymisation (V1-19) ; documents : sans objet en V1 (pas de téléversement). | 4 |
| Q-06 (25.5) | Acceptation d'Airtel Money | Réponse FAQ : « Les moyens acceptés sont indiqués dans la confirmation. » Question affichée avec mention « à confirmer ». | Mise en ligne |
| Q-09 (25.6) | Services de communication digitale et informatiques | Non publiés en V1 (les six services du cahier seulement). | 2 |
| Q-11 (25.8) | Date souhaitée de mise en ligne | Non connue : planning en jours ouvrés (cahier §21). | Planning |
| Q-12 (25.12) | Taxes sur les prix | Aucune taxe ajoutée (RT-07), mention « à confirmer » dans le code. | 4 |
| Q-13 (25.10) | Adresse e-mail sur un nom de domaine | Adresse actuelle `koubradigitalservice@gmail.com` utilisée. Le domaine personnalisé est nécessaire pour T-11 (partage Facebook) et pour la mise en ligne. | Mise en ligne |
| Q-15 (25.7) | Prix d'une correction supplémentaire | Champ de la fiche service vide par défaut : la correction supplémentaire n'est affichée qu'avec son tarif. | 4 |
| Q-16 (25.9) | Horaires précis | « Lundi à samedi, horaires précis à confirmer » (brief et cahier §5.10). | 2 |
| Q-17 (25.11) | Délai de 24 à 48 heures | Affiché tel quel, « délai indicatif ». | 2 |
| Q-18 (25.13) | Délai avant marquage d'une demande incomplète | 14 jours, marquage « À relancer » sans annulation automatique (RM-07). | 4 |
| Q-19 (25.14) | Taux et montant minimal de l'acompte | Version 2 uniquement. Non codé en V1. | Version 2 |
| Q-20 (25.15) | Nombre de collaborateurs | Version 2 uniquement. Non codé en V1. | Version 2 |
| Q-21 (25.16) | Connexion client (mot de passe ou code à usage unique) | Version 2 uniquement. Non codé en V1. | Version 2 |
| Q-22 (25.17) | Budget disponible pour la version 1 | Non indiqué. Le cahier propose 180 000 à 250 000 FCFA ; sans effet sur le code. | Planning |

## B. Contenus manquants (section 18 et 5)

| N° | Contenu manquant | Emplacement en attendant | Responsable |
|---|---|---|---|
| Q-23 | Photo de la fondatrice (§5.8) | Emplacement « À FOURNIR » sur À propos. Aucune photo inventée. | Koubra |
| Q-24 | Logo vectoriel (SVG ou PDF) (§18) | Nom de l'entreprise en texte | Koubra |
| Q-25 | Réalisations anonymisées, six à neuf (§18) | Page vide, message « Des exemples arrivent bientôt », et modèles étiquetés « Exemple fictif » (§5.5) | Koubra, avant la recette |
| Q-26 | Témoignages, trois à cinq avec accord écrit (§18) | Page vide, message « Témoignages bientôt disponibles ». Aucun faux avis. | Koubra, avant la mise en ligne |
| Q-27 | Contenus propres à chaque service : problème du candidat, exemple, questions fréquentes spécifiques, informations à fournir (§5.3) | Texte « À FOURNIR » par emplacement. Exemples marqués « Exemple fictif ». Le titre suit le modèle du cahier (« Rédaction de CV professionnel au Tchad »). | Koubra |
| Q-28 | Questions du questionnaire absentes de la FAQ du cahier : « Comment recevoir mon document ? » et « Est-il possible de modifier un CV ? » (réponses du questionnaire non reprises dans le cahier) | Non ajoutées. À décider : les ajouter à la FAQ (version à valider). | Koubra |
| Q-29 | Image de partage Facebook 1200 × 630 (V1-22) | Visuel provisoire généré avec le nom et le slogan, marqué « Exemple fictif » ; remplacé à la validation. | Koubra |
| Q-30 | Textes juridiques (mentions, confidentialité, conditions) (§18) | Modèle proposé par le développeur, marqué « à valider » sur chaque page. | Koubra |
| Q-31 | Responsable de publication et hébergeur (mentions légales §5.12) | « À FOURNIR » ; propositions : responsable = la fondatrice (à confirmer), hébergeur = à renseigner après choix (Q-02). | Koubra |
| Q-32 | Textes validés des pages (§18) | Textes du cahier utilisés tels quels ; tout texte non fourni est marqué « À FOURNIR ». | Koubra |

## C. Ambiguïtés internes au cahier

| N° | Ambiguïté | Valeur par défaut appliquée |
|---|---|---|
| Q-08 | Export CSV : §9 le prévoit dans « Commandes », mais V1-18 le classe « Could » | Priorité « Could » (V1-18) : construit en fin de phase 4 si le temps le permet ; sinon reporté et noté dans le rapport. |
| Q-51 | « Six services » : §5.2 et §5.3 comptent le pack CV et lettre parmi les six (six pages détail, dont `pack-cv-lettre`), mais le brief de la phase 1 demande « six services et le pack » (sept). §6 traite le pack comme une entité distincte. | Six offres publiques, dont le pack. Le pack est représenté par une fiche de service de type « pack » qui lie CV professionnel et lettre de motivation, avec son prix saisi (RT-02). |
| Q-10 | AN-03 et AN-04 (remboursement d'acompte) concernent l'acompte, qui n'existe qu'en version 2 | Sans objet en V1. Un champ de note interne permettra de tracer un remboursement manuel. |
| Q-52 | « À relancer » (RM-07, §8.2) : marquage ou statut ? La section 8 ne le liste pas comme statut. | Indicateur (étiquette) sur la commande, pas un statut. Les statuts restent ceux de la section 8. |
| Q-53 | Transition « En vérification » → « Nouvelle » (section 8) : prévue dans le tableau, mais le cahier ne dit pas dans quel cas | Transition autorisée telle qu'écrite dans le tableau ; motif obligatoire. |
| Q-54 | Menu §4.1 : la mention « Version 2 uniquement » est placée après « Commander », alors que la commande est en V1 (§2) | Bouton Commander en V1 ; « Mon compte » et « EN / FR » absents en V1. |
| Q-47 | Pack CV et lettre : « une correction par document » (§5.4) | Deux corrections (une par service), conforme à CO-01. |
| Q-48 | RM-07 et événement « 14 jours » : une demande « À relancer » ne bloque aucune action | Pas d'annulation automatique (Q-18). |

## D. Décisions techniques proposées (non tranchées par le cahier)

| N° | Sujet | Proposition | Pourquoi |
|---|---|---|---|
| Q-02 | Hébergement | Hébergement PHP 8.2+ et MySQL avec accès au planificateur (cron) et à une file d'attente (worker `queue:work` supervisé). Hébergeur à choisir ; si le cron n'est pas disponible, le planificateur ne fonctionnera pas et l'anonymisation et la clôture seront à lancer par la cliente. | Le scheduler et la file d'attente sont exigés (cahier §20). |
| Q-07 | Connexion instable (§16) : une demande ne doit pas être perdue | Jeton unique par formulaire (idempotence) pour éviter les doublons, et sauvegarde du brouillon dans le navigateur (localStorage, sans cookie). La demande est renvoyée à la reconnexion. | Sans JavaScript, une coupure perd le formulaire. |
| Q-14 | Outil de mesure d'audience (§16) | Aucun code de mesure en V1 : aucun outil n'est choisi par le cahier. Proposition : outil auto-hébergé et sans cookie, à choisir par la cliente. | Un outil externe demande un consentement ; le cahier le prévoit « respectueux de la vie privée ». |
| Q-49 | Limites de débit | Formulaire : 5 envois par heure par adresse IP. Connexion admin : 5 tentatives par 15 minutes en plus du blocage du compte. | Le cahier demande une limitation sans chiffres. |
| Q-33 | Sauvegarde | Sauvegarde quotidienne de la base, conservée 30 jours (§16) ; restauration testée sur un environnement séparé (T-14). | Ces valeurs viennent du cahier, pas une décision nouvelle. |
| Q-34 | Notifications | Adresse de notification : `koubradigitalservice@gmail.com` (paramètre modifiable). | Adresse indiquée par le cahier. |
| Q-35 | Service SMTP | Non choisi. Les paramètres SMTP restent dans `.env` (aucun secret dans le dépôt). Les tests utilisent un journal d'envoi ou un serveur de test local. | Choix du fournisseur à faire par la cliente ou le développeur. |
| Q-36 | Nouvelles tentatives d'e-mail (RM-02) | 3 tentatives espacées, puis état « échec d'envoi » visible dans la commande. | Le cahier demande « une nouvelle tentative » sans nombre. |
| Q-37 | Numéro KDS-AAAA-NNNN | Compteur par année, unique en base, jamais réutilisé (DO-03). | Le cahier donne l'exemple KDS-2026-0001 sans règle de remise à zéro. |
| Q-38 | Pays dans le formulaire (7.1) | Liste de pays complète, Tchad en premier. Indicatif +235 par défaut. | Le cahier ne donne pas la liste. |
| Q-39 | Validation du téléphone | Format international vérifié (indicatif obligatoire, longueur plausible). | Le cahier demande un « numéro valide au format international ». |
| Q-40 | Numéro WhatsApp affiché | +235 86 21 76 90 (lien `wa.me/23586217690`), donné dans le brief de la phase 1 ; il n'apparaît pas dans le texte du cahier. À confirmer. | Source différente du cahier. |
| Q-41 | Numéro du développeur | Le numéro +221 de la page de garde du cahier n'est pas affiché sur le site. | Il appartient au développeur, pas à l'entreprise. |
| Q-42 | Langue et date | Français, dates `jj/mm/aaaa`, fuseau Africa/Ndjamena, FCFA sans décimales avec espace pour les milliers. | Cahier §16. |

## E. Points de méthode (à valider)

| N° | Sujet | Constat |
|---|---|---|
| Q-43 | Fichier source | La méthode mentionne `docs/cahier-des-charges.md`, qui n'existe pas. La source est le `.docx` à la racine du dossier. Question : faut-il une version texte dans `docs/` ? Proposition : oui, générée à partir du `.docx`, sans modification, pour que la phase 1 ait une référence consultable. |
| Q-44 | Dépôt Git | Le dossier n'est pas un dépôt Git. Proposition : initialiser le dépôt en phase 0, commiter `docs/` uniquement (les `.docx` ne sont pas commités). |
| Q-45 | Environnement local | PHP 8.5.7 et Composer sont installés ; MySQL n'est pas détecté. Proposition : installer MySQL localement en phase 1 ; SQLite pour les tests automatisés. |
| Q-46 | Tests nécessitant un environnement en ligne | T-11 (partage Facebook) et T-14 (restauration sur environnement séparé) ne peuvent pas être complets en local. Ils seront marqués « à exécuter en ligne » dans le rapport de recette. |
| Q-50 | Visuel de remplacement | Pas de photo de la fondatrice ni de réalisation : aucune image d'archive générique (§19). Seuls des emplacements étiquetés seront utilisés. |

## F. Phase 3 : décisions prises et points à valider

| N° | Sujet | Constat et décision appliquée |
|---|---|---|
| Q-55 | Table des demandes de contact | Le formulaire de contact (§4.3) enregistre dans `demandes_contact`, table absente de la liste d'entités du cahier (§10). Décision : la table est créée (V1, pas V2). Écart à valider par la cliente. |
| Q-56 | Notification des demandes de contact | Aucun e-mail n'est envoyé pour un message de contact en phase 3. Les messages seront consultables dans l'administration en phase 4. Question : faut-il aussi un e-mail à la cliente pour chaque message ? |
| Q-57 | Lignes de commande à la création | Les lignes (`lignes_commande`) ne sont pas créées à la demande, car le prix est figé au passage en « En vérification » (RT-01) et le prix non connu n'est pas enregistré. DO-01 (au moins une ligne) sera contrôlé en phase 4 au changement de statut. |
| Q-58 | Nom et prénom | Lettres, espaces et tirets seulement (cahier §7.1). Un apostrophe (ex. « N'Djamena » dans un nom) est refusé. Question : faut-il autoriser l'apostrophe ? |
| Q-59 | Brouillon hors ligne | Le brouillon du formulaire dans le navigateur (Q-07) n'est pas encore implémenté. Protection en place : jeton unique par formulaire, un double envoi ne crée pas deux commandes. |
| Q-60 | Limite de débit | 5 demandes par heure et par adresse (Q-49) pour la commande et le contact. Réponse en français, sans perte de la saisie. Question : la limite de 5 est-elle acceptable ? |

## G. Phase 4 : décisions prises et points à valider

| N° | Sujet | Constat et décision appliquée |
|---|---|---|
| Q-61 | Annulation après « En traitement » | Le tableau du §8 autorise « En traitement → Annulée » avec motif obligatoire. La retenue prévue par AN-02 n'est pas calculée (aucun montant de retenue défini). Question : quelle retenue appliquer ? |
| Q-62 | Passage à « Livrée » | Aucun fichier n'est joint en V1 (documents en V2). Le passage à « Livrée » enregistre la date de livraison à l'instant du changement. Question : faut-il une confirmation de l'envoi du fichier final ? |
| Q-63 | Correction au-delà de l'incluse | La demande est enregistrée avec « incluse = non », sans changement de statut ni tarif. Le tarif (CO-04) et l'accord écrit restent à traiter à la main. |
| Q-64 | Lignes de commande (DO-01) | Non implémentées (voir Q-57). Le montant est un seul champ, figé au passage en vérification. |
| Q-65 | Sauvegarde quotidienne (V1-20, T-14) | Non implémentée dans cette phase : elle dépend de l'hébergement (Q-02). À traiter en phase 5 ou 6. |
| Q-66 | Planification | `routes/console.php` déclare les tâches quotidiennes (00 h 20 à 00 h 30). Elles ne tourneront qu'avec le planificateur de l'hébergement (`schedule:run` chaque minute). |
| Q-67 | Clients | La page regroupe les commandes par téléphone, sans compte (cahier §9). Aucune fiche détaillée en V1. |

## H. Phase 5 : points à valider

| N° | Sujet | Constat |
|---|---|---|
| Q-68 | Image de partage | L'image 1200 × 630 ne contient que le nom de la marque et le slogan. À remplacer par le logo et la photo une fois fournis. |
| Q-69 | Format des images | Aucune photo fournie à ce stade : pas d'image WebP à convertir. À faire à l'intégration des photos. |
| Q-70 | Test de vitesse T-18 | Mesuré en local sans connexion lente simulée. À exécuter en phase 6 sur le site hébergé. |
| Q-71 | Partage Facebook T-11 | Exige une adresse publique. À exécuter en phase 6. |
| Q-72 | HTTPS annoncé | La politique de confidentialité indique que le site est servi en HTTPS : cela doit être vrai à la mise en ligne (Q-02). |
