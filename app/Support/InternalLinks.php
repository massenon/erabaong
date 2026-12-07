<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Product;

/**
 * Maillage interne : propose, au bas de chaque page, des liens contextuels vers les pages proches
 * (enseignements entre eux, article vers boutique et enseignements, produit vers produits voisins, etc.).
 * Les liens sont déduits de la route courante : aucune saisie n'est nécessaire en administration.
 */
class InternalLinks
{
    /** Libellé et phrase d'accroche de chaque page proposable. */
    private const PAGES = [
        'a-propos.mission' => ['Notre mission', 'Révéler le paradis qui est en chaque personne.'],
        'a-propos.histoire' => ['Notre histoire', "D'où vient ERABA et comment la parole de Mahou-Adimoula a été transmise."],
        'a-propos.guide' => ['Le guide Edomahoussi', 'Celui qui accompagne les initiés sur le chemin.'],
        'a-propos.sanctuaire' => ['Le sanctuaire SOCLOGBO', "Le lieu de purification et d'abondance à Doudoua."],
        'a-propos.temoignages' => ['Témoignages', 'Ce que vivent celles et ceux que nous accompagnons.'],
        'a-propos.galerie' => ['Galerie', 'Le sanctuaire et les cérémonies en images.'],
        'enseignements.principes' => ['Les principes', "L'essentiel de l'enseignement de Mahou-Adimoula."],
        'enseignements.les-16-principes' => ['Les 16 principes de Mahou', 'Les seize principes pour réussir sa vie sur terre.'],
        'enseignements.vodoun-parole-vivante' => ['Le Vodoun, parole vivante', 'Comprendre le Vodoun comme source de vie.'],
        'enseignements.creer-son-paradis' => ['Créer son paradis sur terre', "Mettre les principes en pratique, jour après jour."],
        'enseignements.guidance' => ['Guidance spirituelle', 'Un accompagnement personnel pour avancer.'],
        'enseignements.consultation' => ['Consultation personnelle', 'Poser sa situation et recevoir des orientations.'],
        'enseignements.bain-de-purification' => ['Bain de purification', 'Se libérer des charges et recommencer.'],
        'enseignements.rituels-de-benediction' => ['Rituels de bénédiction', 'Attirer protection et prospérité.'],
        'enseignements.desenvoutement' => ['Désenvoûtement', 'Rompre les blocages et retrouver la paix.'],
        'soutenir.don' => ['Faire un don', "Soutenir l'action du sanctuaire et de l'ONG."],
        'soutenir.initie' => ['Devenir initié', 'Demander à rejoindre le chemin.'],
        'soutenir.visite' => ['Organiser une visite', 'Venir au sanctuaire avec un groupe ou en famille.'],
        'boutique' => ['La boutique', 'Objets sacrés, livres et produits du sanctuaire.'],
        'actualites' => ['Actualités', 'Les nouvelles et les réflexions de la communauté.'],
        'faq' => ['Questions fréquentes', 'Les réponses aux questions que l\'on nous pose le plus.'],
        'contact' => ['Nous contacter', 'Écrire à l\'équipe ou nous appeler.'],
    ];

    /** Pages à suggérer depuis chaque page. */
    private const RELATED = [
        'a-propos.mission' => ['a-propos.histoire', 'a-propos.guide', 'enseignements.principes', 'soutenir.initie'],
        'a-propos.histoire' => ['a-propos.mission', 'a-propos.guide', 'a-propos.sanctuaire', 'a-propos.temoignages'],
        'a-propos.guide' => ['a-propos.histoire', 'enseignements.guidance', 'enseignements.les-16-principes', 'contact'],
        'a-propos.sanctuaire' => ['soutenir.visite', 'a-propos.galerie', 'enseignements.bain-de-purification', 'a-propos.histoire'],
        'a-propos.temoignages' => ['enseignements.guidance', 'soutenir.initie', 'a-propos.galerie', 'contact'],
        'a-propos.galerie' => ['a-propos.sanctuaire', 'soutenir.visite', 'a-propos.temoignages', 'soutenir.don'],
        'enseignements.principes' => ['enseignements.les-16-principes', 'enseignements.vodoun-parole-vivante', 'enseignements.creer-son-paradis', 'a-propos.guide'],
        'enseignements.les-16-principes' => ['enseignements.vodoun-parole-vivante', 'enseignements.creer-son-paradis', 'enseignements.principes', 'a-propos.guide'],
        'enseignements.vodoun-parole-vivante' => ['enseignements.les-16-principes', 'enseignements.creer-son-paradis', 'a-propos.histoire', 'enseignements.guidance'],
        'enseignements.creer-son-paradis' => ['enseignements.les-16-principes', 'enseignements.vodoun-parole-vivante', 'enseignements.guidance', 'soutenir.initie'],
        'enseignements.guidance' => ['enseignements.consultation', 'enseignements.bain-de-purification', 'enseignements.rituels-de-benediction', 'enseignements.desenvoutement'],
        'enseignements.consultation' => ['enseignements.guidance', 'enseignements.bain-de-purification', 'soutenir.visite', 'contact'],
        'enseignements.bain-de-purification' => ['enseignements.rituels-de-benediction', 'enseignements.desenvoutement', 'a-propos.sanctuaire', 'enseignements.guidance'],
        'enseignements.rituels-de-benediction' => ['enseignements.bain-de-purification', 'enseignements.desenvoutement', 'enseignements.guidance', 'boutique'],
        'enseignements.desenvoutement' => ['enseignements.bain-de-purification', 'enseignements.rituels-de-benediction', 'enseignements.consultation', 'contact'],
        'soutenir.don' => ['soutenir.initie', 'soutenir.visite', 'boutique', 'actualites'],
        'soutenir.initie' => ['enseignements.principes', 'a-propos.guide', 'soutenir.visite', 'contact'],
        'soutenir.visite' => ['a-propos.sanctuaire', 'a-propos.galerie', 'soutenir.don', 'contact'],
        'boutique' => ['actualites', 'soutenir.don', 'enseignements.principes', 'a-propos.sanctuaire'],
        'actualites' => ['boutique', 'enseignements.principes', 'a-propos.mission', 'soutenir.don'],
        'faq' => ['contact', 'enseignements.guidance', 'soutenir.initie', 'a-propos.mission'],
        'contact' => ['faq', 'soutenir.visite', 'enseignements.guidance', 'a-propos.sanctuaire'],
    ];

    /** Libellé et accroche d'une page proposable : [libellé, phrase]. */
    public static function page(string $route): array
    {
        return self::PAGES[$route];
    }

    /**
     * Blocs de liens à afficher pour la route courante.
     *
     * @return array<int, array{title: string, links: array<int, array{label: string, url: string, hint: ?string}>}>
     */
    public static function sections(?string $route, mixed $post = null, mixed $product = null): array
    {
        if (! $route || $route === 'home') {
            return [];
        }

        $sections = [];

        if ($post instanceof Post) {
            $links = Post::published()
                ->where('id', '!=', $post->id)
                ->when($post->category_id, fn ($q) => $q->where('category_id', $post->category_id))
                ->latest('published_at')->take(3)->get()
                ->map(fn (Post $p) => ['label' => $p->title, 'url' => route('posts.show', $p), 'hint' => null])->all();
            if ($links) {
                $sections[] = ['title' => 'À lire aussi', 'links' => $links];
            }
            $route = 'actualites';
        }

        if ($product instanceof Product) {
            $links = Product::where('is_visible', true)
                ->where('id', '!=', $product->id)
                ->when($product->product_category_id, fn ($q) => $q->where('product_category_id', $product->product_category_id))
                ->latest()->take(3)->get()
                ->map(fn (Product $p) => ['label' => $p->name, 'url' => route('products.show', $p), 'hint' => null])->all();
            if ($links) {
                $sections[] = ['title' => 'Dans la même catégorie', 'links' => $links];
            }
            $route = 'boutique';
        }

        $related = self::RELATED[$route] ?? null;
        if ($related) {
            $sections[] = [
                'title' => 'Pour aller plus loin',
                'links' => array_map(fn ($r) => [
                    'label' => self::PAGES[$r][0],
                    'url' => route($r),
                    'hint' => self::PAGES[$r][1],
                ], array_values(array_filter($related, fn ($r) => $r !== $route))),
            ];
        }

        return $sections;
    }
}
