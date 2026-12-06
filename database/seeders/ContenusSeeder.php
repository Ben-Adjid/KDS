<?php

namespace Database\Seeders;

use App\Models\Contenu;
use Illuminate\Database\Seeder;

// Textes repris du cahier (§5.1, §5.7, §5.8). Modifiables dans l'administration (phase 4).
// Toute clé absente s'affiche « À FOURNIR » : aucun texte n'est inventé.
class ContenusSeeder extends Seeder
{
    public function run(): void
    {
        $contenus = [
            // Accueil (§5.1)
            'accueil.titre' => 'Votre profil mérite un dossier professionnel.',
            'accueil.sous_titre' => 'Des CV soignés et des lettres de motivation personnalisées.',
            'accueil.engagement_1' => 'Chaque demande est examinée personnellement.',
            'accueil.engagement_2' => 'Le document est préparé selon votre parcours et votre objectif.',
            'accueil.engagement_3' => 'La version finale est livrée en PDF ou en Word.',
            'accueil.etape_1' => 'Vous commandez',
            'accueil.etape_2' => 'Nous échangeons',
            'accueil.etape_3' => 'Nous réalisons',
            'accueil.etape_4' => 'Vous recevez',

            // À propos (§5.8)
            'apropos.presentation' => "Koubra Digital Service, petite entreprise en cours de formalisation au Tchad, qui propose des services de rédaction et d'accompagnement numérique.",
            'apropos.mission' => "Faciliter l'accès aux services numériques et aider les étudiants, les jeunes diplômés et les demandeurs d'emploi à valoriser leurs compétences.",
            'apropos.vision' => 'Devenir une référence des services numériques et de la communication digitale au Tchad et à l\'international.',
            'apropos.valeurs' => 'Professionnalisme, innovation, accessibilité, engagement, confiance.',
            'apropos.fondatrice' => "Koubra Ali Abdoulaye : étudiante en Informatique Appliquée à la Gestion, titulaire d'un BTS national obtenu en 2026, fondatrice de Koubra Digital Service.",

            // FAQ (§5.7) : réponses proposées, à valider
            'faq.1.question' => 'Comment passer une commande ?',
            'faq.1.reponse' => 'Choisissez votre service, remplissez le formulaire ou écrivez-nous sur WhatsApp.',
            'faq.2.question' => 'Quels sont les tarifs ?',
            'faq.2.reponse' => 'Les prix sont affichés sur la page Tarifs. Le tarif définitif est confirmé avant le début du travail.',
            'faq.3.question' => 'Quels sont les délais ?',
            'faq.3.reponse' => 'Le délai indicatif est de 24 à 48 heures après réception de toutes les informations nécessaires.',
            'faq.4.question' => 'Comment envoyer mes documents ?',
            'faq.4.reponse' => 'Par WhatsApp ou par e-mail, avec votre ancien CV, vos diplômes et vos informations.',
            'faq.5.question' => 'Combien de corrections sont incluses ?',
            'faq.5.reponse' => 'Une correction est incluse dans chaque prix. Les corrections supplémentaires sont proposées avec leur tarif.',
            'faq.6.question' => 'Comment payer ?',
            'faq.6.reponse' => 'Le mode de paiement est convenu avec vous lors de la confirmation. Les moyens acceptés sont indiqués dans la confirmation.',
            'faq.7.question' => 'Acceptez-vous Airtel Money ?',
            'faq.7.reponse' => 'Réponse à confirmer avec la cliente.',
            'faq.8.question' => 'Puis-je faire appel à vous à distance ?',
            'faq.8.reponse' => 'Oui. Les services sont réalisés à distance, par WhatsApp, e-mail et appel.',
            'faq.9.question' => 'Mes informations sont-elles confidentielles ?',
            'faq.9.reponse' => 'Oui. Les données sont utilisées uniquement pour traiter votre demande. Voir la politique de confidentialité.',
        ];

        foreach ($contenus as $cle => $valeur) {
            Contenu::updateOrCreate(['cle' => $cle, 'langue' => 'fr'], ['valeur' => $valeur]);
        }
    }
}
