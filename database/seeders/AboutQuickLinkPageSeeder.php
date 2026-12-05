<?php

namespace Database\Seeders;

use App\Models\QuickLinkPage;
use Illuminate\Database\Seeder;

class AboutQuickLinkPageSeeder extends Seeder
{
    public function run(): void
    {
        $page = QuickLinkPage::firstOrCreate(
            ['slug' => 'about'],
            ['title' => 'À propos', 'sort_order' => 1, 'is_published' => false]
        );

        $wasEmpty = blank($page->content);
        $defaults = [
            'tagline' => 'L’Afrique de demain se construit aujourd’hui.',
            'intro' => 'EUNITAL est une entreprise technologique et un Hub d’innovation numérique conçu comme une infrastructure physique, technologique et humaine dédiée à l’accélération de la transformation numérique en Afrique.',
            'who' => 'EUNITAL ne se limite ni à une agence informatique ni à un centre de formation. Le projet associe une infrastructure physique à une infrastructure digitale pour rapprocher les compétences humaines et techniques, les entreprises, les institutions, les entrepreneurs, les chercheurs, les investisseurs, les partenaires et les technologies numériques.',
            'vision' => 'Faire d’EUNITAL un écosystème technologique et digital de référence au Burkina Faso, puis contribuer à la révolution numérique à l’échelle panafricaine.',
            'mission' => 'Contribuer à la souveraineté numérique, promouvoir l’innovation technologique, renforcer la cybersécurité et la protection numérique, développer les usages de l’intelligence artificielle, former les talents et accompagner la transformation digitale des entreprises et des institutions.',
            'approach' => 'EUNITAL part des besoins réels : identifier les attentes, étudier les problématiques, concevoir les solutions adaptées, développer les technologies et accompagner les organisations dans leur transformation numérique.',
            'location' => 'Le projet prévoit une implantation à Ziniaré, dans la région du Plateau-Central au Burkina Faso. EUNITAL entend contribuer à décentraliser les opportunités technologiques et bâtir progressivement un rayonnement national puis panafricain. Les infrastructures envisagées relèvent du projet et ne sont pas présentées comme déjà réalisées.',
            'founder_text' => 'Josué Pawendtaoré OUEDRAOGO est l’initiateur et le promoteur du projet EUNITAL. Il porte l’ambition de contribuer au développement technologique africain par la création d’un écosystème numérique intégré, ouvert aux compétences, aux entreprises et aux institutions.',
            'chambers' => implode("\n", [
                'Ingénierie',
                'Développement',
                'Juridique',
                'Marketing',
                'Graphisme',
                'Studios',
                'Sécurité',
                'Ressources humaines et commerciaux',
                'Formations',
                'Secrétariat',
                'Direction générale et partenariats',
            ]),
            'business_description' => 'Explorez le document de référence qui présente le projet EUNITAL, sa vision, son organisation, ses orientations et ses perspectives de développement.',
            'access_mode' => 'paid',
            'price' => null,
            'currency' => 'FCFA',
            'button_text' => 'Acheter le Business Plan',
            'download_enabled' => true,
            'show_logo' => true,
            'show_hub' => true,
            'show_founder' => true,
            'show_vision' => true,
            'show_mission' => true,
            'show_chambers' => true,
            'show_location' => true,
            'show_business' => true,
            'logo_path' => null,
            'hub_photo_path' => null,
            'founder_photo_path' => null,
            'business_plan_filename' => null,
            'business_plan_imported_at' => null,
        ];

        $page->about_data = array_merge($defaults, $page->about_data ?? []);
        if ($wasEmpty) {
            $page->title = $page->title === 'About' ? 'À propos' : $page->title;
            $page->content = 'EUNITAL — Le Hub du monde digital. Un lieu pour apprendre, créer, collaborer, innover et transformer.';
            $page->is_published = true;
        }
        $page->save();
    }
}
