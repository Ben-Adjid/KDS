# Guide de l'administration : Koubra Digital Service

Version 1 · Document en français · Pages 1 et 2

## Page 1 : Connexion et tableau de bord

**Se connecter.** Ouvrez l'adresse de l'administration (`/admin`), puis saisissez votre adresse e-mail et votre mot de passe. Après cinq erreurs, le compte est bloqué 15 minutes. Il n'existe pas d'inscription : votre compte est créé par le développeur.

**Tableau de bord.** Il affiche les nouvelles demandes, les commandes à relancer, celles en cours et en validation, les livraisons du mois, le chiffre d'affaires du mois et les cinq dernières demandes. Le chiffre d'affaires n'inclut que les commandes confirmées, sans les annulées.

**Commandes.**
- La liste se filtre par statut, service et période. La recherche porte sur le nom, le téléphone et le numéro (KDS-AAAA-NNNN).
- Le bouton *Exporter en CSV* télécharge les commandes filtrées (UTF-8, ouvrable dans un tableur).
- Le détail d'une commande permet de :
  - changer le statut (seules les étapes prévues sont proposées) ;
  - modifier le montant, tant que la commande est « En vérification » ;
  - enregistrer une correction demandée par le client, dans les 7 jours suivant la livraison ;
  - écrire une note interne, qui n'apparaît jamais sur le site ;
  - copier le message WhatsApp prérempli.

**Statuts.** Nouvelle → En vérification → En traitement → En validation → Livrée → Clôturée. Une commande peut être annulée tant qu'elle n'est pas terminée. Une annulation, une réouverture ou une correction demande un motif écrit. Une commande annulée ne se rouvre pas : le client doit passer une nouvelle commande.

**Automatismes.** Une demande restée sans complément pendant 14 jours est marquée « À relancer » ; elle n'est jamais annulée automatiquement. Une commande livrée est clôturée 7 jours après livraison, si aucune correction n'a été demandée. Les données personnelles d'une commande clôturée depuis plus de 30 jours sont remplacées ; le numéro et le montant sont conservés.

**Messages de contact.** Les messages du formulaire de contact sont listés. Le bouton *Marquer traité* les retire de la liste des messages à traiter.

## Page 2 : Services, contenus et réglages

**Services et packs.** Modifiez le nom, le prix, le délai, les corrections incluses et l'ordre d'affichage. Désactiver un service le retire du site, mais ses anciennes commandes restent visibles. Le prix d'une commande déjà en vérification ne change pas quand vous modifiez le catalogue.

**Réalisations (exemples anonymisés).** Une réalisation ne peut être publiée que si la case *anonymisation confirmée* est cochée **et** si la date de l'accord écrit de la personne est renseignée. Sans accord écrit, elle reste masquée.

**Témoignages.** Un témoignage ne peut être publié qu'avec la date de l'accord écrit. Le masquer le retire du site immédiatement.

**Contenu du site.** Les titres, textes de l'accueil, pages détail, questions de la FAQ et horaires se modifient ici. Un texte vide affiche « À FOURNIR » sur le site.

**Paramètres.** Le numéro WhatsApp affiché sur le site, l'adresse e-mail publique, l'adresse de notification et les horaires se règlent ici. Le numéro WhatsApp doit inclure l'indicatif du pays (+235 pour le Tchad).

**Utilisateurs.** Vous pouvez créer un compte, désactiver un accès ou changer un mot de passe (12 caractères minimum). Un compte désactivé ne peut plus se connecter.

**Journal.** Il enregistre les connexions, les changements de statut, les modifications de prix, les publications et les suppressions. Il se consulte seulement : aucune entrée ne peut être modifiée ou effacée.

**Clients.** Liste des personnes ayant commandé, regroupées par téléphone, avec le nombre de commandes.

**E-mails.** Vous recevez un e-mail à chaque nouvelle demande. Le client reçoit un e-mail à chaque changement de statut, s'il a donné son adresse.

**En cas de problème.** Si un e-mail n'arrive pas, la demande reste enregistrée dans l'administration : rien n'est perdu. Contactez le développeur pour toute anomalie technique.
