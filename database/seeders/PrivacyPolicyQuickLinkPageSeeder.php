<?php

namespace Database\Seeders;

use App\Models\QuickLinkPage;
use Illuminate\Database\Seeder;

class PrivacyPolicyQuickLinkPageSeeder extends Seeder
{
    public function run(): void
    {
        $page = QuickLinkPage::firstOrCreate(
            ['slug' => 'privacy-policy'],
            ['title' => 'Privacy & Policy', 'sort_order' => 3, 'is_published' => false]
        );
        $wasUnconfigured = blank($page->privacy_data);

        $defaults = [
            'tagline' => 'Votre confiance compte. Vos données aussi.',
            'intro' => 'Cette politique explique, en termes clairs, comment EUNITAL — HUB DIGITAL traite les informations personnelles lorsque vous consultez son site, utilisez ses formulaires ou échangez avec ses équipes. Elle décrit les pratiques liées aux services effectivement disponibles et peut être mise à jour lorsque ceux-ci évoluent.',
            'controller' => 'Le responsable du traitement présenté sur cette page est EUNITAL — HUB DIGITAL. Pour toute question ou demande relative à vos données, vous pouvez contacter l’équipe en utilisant le formulaire de contact disponible sur le site. Merci de préciser le moyen par lequel vous avez interagi avec EUNITAL afin que votre demande soit orientée correctement.',
            'data_collected' => "Selon votre interaction avec le site et les services utilisés, les informations peuvent inclure :\n• les coordonnées et informations d’identification que vous choisissez de transmettre ;\n• le nom de votre organisation et les éléments communiqués dans une demande, une candidature ou un formulaire ;\n• les messages, pièces jointes et préférences que vous adressez à nos équipes ;\n• des données techniques de connexion et de navigation, telles que le type de navigateur, les journaux techniques et les préférences de cookies, lorsque ces fonctions sont activées.\nNe transmettez que les informations nécessaires à votre demande.",
            'purposes' => "Les informations sont utilisées pour répondre à vos demandes, fournir et administrer les services sollicités, organiser les échanges et rendez-vous, assurer le fonctionnement et la sécurité du site, prévenir les abus, améliorer les parcours proposés et respecter les obligations applicables. Les communications d’information ou de prospection sont envoyées conformément aux choix et autorisations recueillis lorsque ceux-ci sont requis.",
            'legal_basis' => 'Selon le contexte et les règles applicables, le traitement peut être nécessaire pour répondre à votre demande ou exécuter un service sollicité, reposer sur votre consentement lorsqu’il est demandé, contribuer à la sécurité et à la gestion des activités d’EUNITAL, ou satisfaire une obligation légale. Lorsqu’un traitement repose sur un consentement, vous pouvez le retirer pour l’avenir en contactant EUNITAL.',
            'sharing' => 'Les informations ne sont accessibles qu’aux personnes qui en ont besoin pour traiter votre demande ou assurer le service. Elles peuvent être communiquées à des prestataires techniques intervenant pour le site ou à des partenaires concernés par votre demande, dans la mesure nécessaire et selon des garanties appropriées. Elles ne sont pas vendues. Une communication peut également être faite lorsqu’elle est exigée par une autorité compétente ou nécessaire à la défense de droits.',
            'retention' => 'Les données sont conservées pendant la durée nécessaire à la finalité pour laquelle elles ont été recueillies, puis supprimées ou archivées lorsque leur conservation reste nécessaire à la gestion d’un dossier ou au respect d’obligations applicables. Les durées peuvent varier selon le type de demande, le service concerné et les règles de conservation qui lui sont applicables.',
            'security' => 'EUNITAL met en œuvre des mesures organisationnelles et techniques adaptées pour limiter les accès non autorisés, la perte ou la divulgation des informations. Aucun échange sur Internet ni dispositif de stockage ne pouvant garantir un risque nul, évitez d’envoyer par un formulaire des informations particulièrement sensibles qui ne sont pas nécessaires à votre demande.',
            'cookies' => 'Le site peut utiliser des cookies ou technologies similaires nécessaires à son fonctionnement et, lorsque ces outils sont activés, à la mesure d’audience ou à l’amélioration de la navigation. Les choix disponibles sont présentés par le navigateur ou l’outil de consentement du site, s’il est proposé. Vous pouvez aussi gérer les cookies depuis les réglages de votre navigateur ; certaines fonctions peuvent alors être limitées.',
            'rights' => 'Sous réserve des règles applicables à votre situation, vous pouvez demander l’accès à vos données, leur rectification ou leur suppression, solliciter une limitation ou vous opposer à certains traitements, et retirer un consentement donné. Pour exercer une demande, contactez EUNITAL via le formulaire du site. Une vérification raisonnable de votre identité pourra être nécessaire afin de protéger vos informations.',
            'contact' => 'Pour toute question, demande d’exercice de droits ou signalement lié à la confidentialité, utilisez le formulaire de contact du site EUNITAL et indiquez « Confidentialité des données » dans l’objet. L’équipe vous orientera vers le bon interlocuteur.',
            'last_updated' => now()->format('d/m/Y'),
        ];

        $page->title = $page->title === 'Privacy & policy' ? 'Privacy & Policy' : $page->title;
        $page->privacy_data = array_merge($defaults, $page->privacy_data ?? []);
        if (blank($page->content)) {
            $page->content = null;
            if ($wasUnconfigured) {
                $page->is_published = true;
            }
        }
        $page->save();
    }
}
