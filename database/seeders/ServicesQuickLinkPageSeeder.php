<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\QuickLinkPage;
use Illuminate\Database\Seeder;

class ServicesQuickLinkPageSeeder extends Seeder
{
    public function run(): void
    {
        $page = QuickLinkPage::firstOrCreate(
            ['slug' => 'services'],
            ['title' => 'Services · Hub Digital SaaS · L’Unique en Afrique - EUNITAL', 'sort_order' => 6, 'is_published' => false]
        );
        $wasUnconfigured = blank($page->services_data);
        $cards = [
            ['key' => 'engineering', 'category' => 'ingenierie', 'name' => 'Ingénierie', 'summary' => 'Études, architecture technique et conception de solutions adaptées aux besoins concrets des organisations.'],
            ['key' => 'marketing', 'category' => 'marketing', 'name' => 'Marketing', 'summary' => 'Stratégie de marque, acquisition et campagnes numériques suivies par des indicateurs clairs.'],
            ['key' => 'studio-photo', 'category' => 'studio', 'name' => 'Studio Photo', 'summary' => 'Portraits, photographie de produits, reportage et visuels professionnels pour vos projets.'],
            ['key' => 'studio-video-audio', 'category' => 'studio', 'name' => 'Studio Vidéo & Audio', 'summary' => 'Production vidéo, prise de son, podcast, montage et création de contenus audiovisuels.'],
            ['key' => 'graphisme', 'category' => 'graphisme', 'name' => 'Graphisme', 'summary' => 'Identité visuelle, direction artistique, supports de communication et design numérique.'],
            ['key' => 'juridique', 'category' => 'juridique', 'name' => 'Juridique', 'summary' => 'Accompagnement documentaire, contrats, formalités et orientation vers des professionnels habilités.'],
            ['key' => 'rh', 'category' => 'rh', 'name' => 'Ressources humaines', 'summary' => 'Recrutement, organisation du personnel, gestion des parcours et développement des compétences.'],
            ['key' => 'commerciale', 'category' => 'commerciale', 'name' => 'Commercial', 'summary' => 'Prospection, relation client, développement des ventes et détection de besoins sur le terrain.'],
            ['key' => 'innovation', 'category' => 'innovation', 'name' => 'Innovation', 'summary' => 'Recherche, expérimentation, prototypage et transformation des idées en solutions testables.'],
            ['key' => 'developpement', 'category' => 'developpement', 'name' => 'Développement', 'summary' => 'Sites web, applications, plateformes SaaS, intégrations, déploiement et maintenance logicielle.'],
            ['key' => 'formation', 'category' => 'formation', 'name' => 'Formation', 'summary' => 'Parcours pratiques pour développer des compétences numériques, techniques et professionnelles.'],
            ['key' => 'finance', 'category' => 'finance', 'name' => 'Finance', 'summary' => 'Budgets, plans financiers, dossiers de financement et pilotage des ressources de vos projets.'],
            ['key' => 'cybersecurite', 'category' => 'cybersecurite', 'name' => 'Cybersécurité', 'summary' => 'Prévention, audit autorisé, protection des systèmes et accompagnement face aux incidents.'],
            ['key' => 'strategie', 'category' => 'strategie', 'name' => 'DG & Partenariats', 'summary' => 'Relations institutionnelles, alliances stratégiques et partenariats de développement.'],
            ['key' => 'secretariat', 'category' => 'secretariat', 'name' => 'Secrétariat', 'summary' => 'Assistance administrative, mise en forme documentaire, reprographie et services bureautiques.'],
        ];

        $existingCards = $page->services_data['cards'] ?? [];
        $seededCards = [];
        foreach ($cards as $index => $card) {
            $category = Category::withTrashed()->where('slug', $card['category'])->first();
            $article = $category
                ? Article::where('category_id', $category->id)->where('isActive', true)->orderBy('id')->first()
                : null;
            $defaults = [
                'key' => $card['key'],
                'category_slug' => $card['category'],
                'name' => $card['name'],
                'summary' => $card['summary'],
                'article_slug' => $article?->slug,
                'fallback_image' => $article?->image,
                'image_path' => null,
                'is_visible' => true,
            ];
            $seededCards[] = array_merge($defaults, $existingCards[$index] ?? []);
        }

        $defaults = [
            'tagline' => 'De la conception au déploiement, des solutions digitales complètes.',
            'intro' => 'EUNITAL mobilise ses chambres spécialisées pour accompagner les entreprises, institutions, entrepreneurs et porteurs de projets. Chaque besoin est orienté vers les compétences adaptées : conseil, conception, réalisation, mise en œuvre et suivi.',
            'purpose' => 'Un Hub Digital SaaS qui réunit des expertises complémentaires pour faire avancer les idées, structurer les organisations et créer des solutions utiles, évolutives et adaptées à chaque contexte.',
            'cards' => $seededCards,
            'hero_image_path' => null,
        ];
        if (in_array($page->title, ['Services', 'Services · Hub Digital SaaS'], true)) {
            $page->title = 'Services · Hub Digital SaaS · L’Unique en Afrique - EUNITAL';
        }
        $page->services_data = array_merge($defaults, $page->services_data ?? [], ['cards' => $seededCards]);
        if (blank($page->content)) $page->content = $page->services_data['intro'];
        if ($wasUnconfigured) $page->is_published = true;
        $page->save();
    }
}
