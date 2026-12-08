<?php

namespace Database\Seeders;

use App\Models\QuickLinkPage;
use Illuminate\Database\Seeder;

class TermsConditionsQuickLinkPageSeeder extends Seeder
{
    public function run(): void
    {
        $page = QuickLinkPage::firstOrCreate(
            ['slug' => 'terms-and-conditions'],
            ['title' => 'Terms & Conditions', 'sort_order' => 4, 'is_published' => false]
        );
        $wasUnconfigured = blank($page->terms_data);

        $defaults = [
            'tagline' => 'Des règles claires pour utiliser les services EUNITAL.',
            'intro' => 'Les présentes conditions décrivent les règles générales d’accès et d’utilisation du site EUNITAL — HUB DIGITAL et des services qui y sont présentés. En naviguant sur le site ou en sollicitant un service, vous reconnaissez en avoir pris connaissance. Des conditions particulières ou un contrat signé peuvent compléter ces règles pour un service donné.',
            'scope' => 'Ces conditions s’appliquent aux visiteurs du site et aux personnes qui utilisent ses formulaires, espaces ou services en ligne. Elles s’appliquent sous réserve des conditions spécifiques présentées lors d’une inscription, d’une commande, d’une formation ou d’un accompagnement. En cas de différence, les conditions particulières communiquées pour le service concerné prévalent pour ce service.',
            'services' => 'EUNITAL présente un écosystème de services numériques, d’accompagnement, de formation et de mise en relation. La disponibilité, le contenu, le calendrier et les modalités d’un service peuvent varier. Une demande envoyée via le site ne vaut pas automatiquement acceptation, réservation ou engagement de fournir un service. EUNITAL confirme les modalités applicables par le canal approprié.',
            'account' => 'Lorsque l’accès à une fonctionnalité nécessite un compte, vous devez fournir des informations exactes et les tenir à jour. Vous êtes responsable de la confidentialité de vos identifiants et des activités réalisées depuis votre compte. Signalez rapidement toute utilisation non autorisée. EUNITAL peut demander une vérification ou suspendre un accès en cas de risque pour le compte, les personnes ou le service.',
            'user_conduct' => "Vous vous engagez à utiliser le site conformément aux lois applicables et à respecter les droits des autres personnes. Il est notamment interdit de :\n• perturber le fonctionnement ou la sécurité du site ;\n• tenter d’accéder à un compte, système ou donnée sans autorisation ;\n• transmettre un contenu illicite, trompeur, malveillant ou portant atteinte aux droits d’autrui ;\n• utiliser les formulaires ou services pour du spam, une fraude ou une collecte non autorisée.\nVous restez responsable des contenus et documents que vous transmettez.",
            'orders_payments' => 'Les tarifs, devis, échéanciers, modalités de paiement, annulation et remboursement sont indiqués dans l’offre ou les conditions particulières du service concerné. Aucun montant ni engagement de paiement ne peut être déduit de la seule consultation du site. Lorsqu’un service fait l’objet d’un devis ou d’un contrat, celui-ci précise les conditions applicables. Contactez EUNITAL avant toute commande si un point n’est pas clair.',
            'intellectual_property' => 'Les marques, logos, textes, visuels, logiciels et autres éléments du site appartiennent à EUNITAL ou sont utilisés avec autorisation. Ils ne peuvent être copiés, modifiés, diffusés ou exploités en dehors des usages permis par la loi ou d’une autorisation écrite. Les droits sur les livrables créés pour un client sont déterminés par le devis, le contrat ou les conditions propres à la prestation.',
            'liability' => 'EUNITAL s’efforce de présenter des informations à jour et de maintenir le site disponible, sans garantir l’absence d’erreur, d’interruption ou d’indisponibilité. Les informations générales du site ne remplacent pas un conseil professionnel adapté à une situation particulière. Dans les limites autorisées par les règles applicables, EUNITAL ne peut être tenue responsable d’un dommage résultant d’un usage non conforme du site, d’un incident extérieur raisonnablement hors de son contrôle ou d’une information fournie par un tiers.',
            'external_services' => 'Le site peut contenir des liens vers des plateformes ou sites tiers. Ces services sont gérés par leurs propres éditeurs et peuvent appliquer leurs propres conditions et politiques. EUNITAL ne contrôle pas leur contenu ni leur disponibilité. L’accès à un service tiers se fait sous votre responsabilité et selon les règles de son éditeur.',
            'changes' => 'EUNITAL peut mettre à jour ces conditions pour refléter l’évolution du site, des services ou des règles applicables. La version publiée sur cette page indique la date de sa dernière mise à jour. Les changements s’appliquent à compter de leur publication ; lorsqu’un service nécessite une information ou un accord spécifique, les modalités correspondantes sont communiquées séparément.',
            'contact' => 'Pour toute question sur ces conditions, utilisez le formulaire de contact du site EUNITAL en indiquant « Terms & Conditions » dans l’objet. Pour une prestation déjà engagée, mentionnez sa référence afin que votre demande soit orientée vers le bon interlocuteur.',
            'effective_date' => now()->format('d/m/Y'),
        ];

        $page->title = $page->title === 'Terms & conditions' ? 'Terms & Conditions' : $page->title;
        $page->terms_data = array_merge($defaults, $page->terms_data ?? []);
        if (blank($page->content)) {
            $page->content = null;
            if ($wasUnconfigured) {
                $page->is_published = true;
            }
        }
        $page->save();
    }
}
