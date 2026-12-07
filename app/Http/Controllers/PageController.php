<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;
use App\Models\Product; // Ajouter l'import
use App\Models\Album; 


class PageController extends Controller
{
    // Pages principales
    public function home()
    {
        $latestPosts = Post::published()->with('category')->orderByDesc('published_at')->orderByDesc('id')->take(4)->get();

        return view('pages.home', compact('latestPosts'));
    }
    public function contact() { return view('pages.contact'); }
    public function faq() { return $this->staticView('pages.faq'); }

    // Section "À Propos"
    public function mission() { return $this->staticView('pages.a-propos.mission'); }
    public function histoire() { return $this->staticView('pages.a-propos.histoire'); }
    public function guide() { return $this->staticView('pages.a-propos.guide'); }
    public function sanctuaire() { return $this->staticView('pages.a-propos.sanctuaire'); }
    public function temoignages() { return $this->staticView('pages.a-propos.temoignages'); }

    // Section "Enseignements"
    public function guidance() { return view('pages.enseignements.guidance'); }
    public function principes() { return $this->staticView('pages.enseignements.principes'); }

    // Section "Nous Soutenir"
    public function don() { return view('pages.soutenir.don'); }
    public function initie() { return view('pages.soutenir.initie'); }
    public function visite() { return view('pages.soutenir.visite'); }

    // Pages légales
    public function mentions() { return $this->staticView('pages.legal.mentions'); }
    public function confidentialite() { return $this->staticView('pages.legal.confidentialite'); }
    public function planSite() { return view('pages.legal.plan-site'); }

    public function bainDePurification() { 
    return $this->staticView('pages.enseignements.bain-de-purification'); 
    }

    public function rituelsDeBenediction() { 
        return $this->staticView('pages.enseignements.rituels-de-benediction'); 
    }

    public function consultation() { 
        return $this->staticView('pages.enseignements.consultation'); 
    }

    public function desenvoutement() { 
        return $this->staticView('pages.enseignements.desenvoutement'); 
    }

    public function les16Principes() { 
    return $this->staticView('pages.enseignements.les-16-principes'); 
    }

    public function vodounParoleVivante() { 
        return $this->staticView('pages.enseignements.vodoun-parole-vivante'); 
    }

    public function creerSonParadis() { 
        return $this->staticView('pages.enseignements.creer-son-paradis'); 
    }


    public function actualites()
    {
        // On récupère tous les articles, avec leur catégorie associée (pour éviter les requêtes N+1)
        // On trie par date de création, les plus récents en premier.
        // paginate(6) permet de n'afficher que 6 articles par page.
        $posts = Post::with('category')
                     ->published()
                     ->orderByDesc('published_at')
                     ->orderByDesc('created_at')
                     ->paginate(6); // Vous pouvez changer 6 par le nombre d'articles que vous voulez par page

        // On envoie les articles à la vue
        return view('pages.actualites', [
            'posts' => $posts
        ]);
    }

    public function showPost(Post $post)
    {
        abort_unless(Post::published()->whereKey($post->id)->exists(), 404);

        $post->loadMissing('category');

        $recentPosts = Post::published()
                           ->where('id', '!=', $post->id)
                           ->orderBy('created_at', 'desc')
                           ->take(4)
                           ->get();

        return view('pages.post-show', [
            'post' => $post,
            'recentPosts' => $recentPosts
        ]);
    }

    public function boutique()
    {
        $products = Product::with('category')
                           ->where('is_visible', true)
                           ->orderBy('created_at', 'desc')
                           ->paginate(9);

        return view('pages.boutique', compact('products'));
    }


    public function showProduct(Product $product)
    {
        abort_unless($product->is_visible, 404);

        $product->loadMissing('category');

        return view('pages.product-show', compact('product'));
    }

    /**
     * Page éditoriale d'origine : remplace la mise en page du thème par le texte saisi dans l'administration,
     * si l'option « Utiliser ma version » est activée ; sinon affiche la vue d'origine.
     */
    private function staticView(string $view)
    {
        $override = \App\Models\StaticPage::forRoute((string) request()->route()?->getName());

        if ($override && $override->use_custom_body && filled($override->body)) {
            $label = \App\Models\StaticPage::pages()[$override->route_name]['label'] ?? 'Page';

            return view('pages.static-page', [
                'override' => $override,
                'heading' => $override->title ?: $label,
            ]);
        }

        return view($view);
    }

    public function cmsPage(\App\Models\Page $page)
    {
        abort_unless($page->is_published, 404);

        return view('pages.cms-page', compact('page'));
    }

    public function galerie()
    {
        // On récupère tous les albums avec leurs photos
        $albums = Album::with('photos')->orderBy('title')->get();
        return view('pages.a-propos.galerie', compact('albums'));
    }

}