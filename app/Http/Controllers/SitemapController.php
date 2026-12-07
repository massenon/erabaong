<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    /**
     * Pages statiques : nom de route => [priorité, fréquence de mise à jour].
     */
    private const STATIC_ROUTES = [
        'home' => [1.0, Url::CHANGE_FREQUENCY_WEEKLY],
        'a-propos.mission' => [0.8, Url::CHANGE_FREQUENCY_MONTHLY],
        'a-propos.histoire' => [0.8, Url::CHANGE_FREQUENCY_MONTHLY],
        'a-propos.guide' => [0.8, Url::CHANGE_FREQUENCY_MONTHLY],
        'a-propos.sanctuaire' => [0.8, Url::CHANGE_FREQUENCY_MONTHLY],
        'a-propos.temoignages' => [0.6, Url::CHANGE_FREQUENCY_MONTHLY],
        'a-propos.galerie' => [0.6, Url::CHANGE_FREQUENCY_WEEKLY],
        'enseignements.principes' => [0.8, Url::CHANGE_FREQUENCY_MONTHLY],
        'enseignements.guidance' => [0.8, Url::CHANGE_FREQUENCY_MONTHLY],
        'enseignements.consultation' => [0.7, Url::CHANGE_FREQUENCY_MONTHLY],
        'enseignements.bain-de-purification' => [0.7, Url::CHANGE_FREQUENCY_MONTHLY],
        'enseignements.rituels-de-benediction' => [0.7, Url::CHANGE_FREQUENCY_MONTHLY],
        'enseignements.desenvoutement' => [0.7, Url::CHANGE_FREQUENCY_MONTHLY],
        'enseignements.les-16-principes' => [0.7, Url::CHANGE_FREQUENCY_MONTHLY],
        'enseignements.vodoun-parole-vivante' => [0.7, Url::CHANGE_FREQUENCY_MONTHLY],
        'enseignements.creer-son-paradis' => [0.7, Url::CHANGE_FREQUENCY_MONTHLY],
        'soutenir.don' => [0.7, Url::CHANGE_FREQUENCY_MONTHLY],
        'soutenir.initie' => [0.7, Url::CHANGE_FREQUENCY_MONTHLY],
        'soutenir.visite' => [0.7, Url::CHANGE_FREQUENCY_MONTHLY],
        'actualites' => [0.9, Url::CHANGE_FREQUENCY_DAILY],
        'boutique' => [0.8, Url::CHANGE_FREQUENCY_WEEKLY],
        'faq' => [0.6, Url::CHANGE_FREQUENCY_MONTHLY],
        'contact' => [0.6, Url::CHANGE_FREQUENCY_YEARLY],
        'legal.mentions' => [0.2, Url::CHANGE_FREQUENCY_YEARLY],
        'legal.confidentialite' => [0.2, Url::CHANGE_FREQUENCY_YEARLY],
        'legal.plan-site' => [0.2, Url::CHANGE_FREQUENCY_YEARLY],
    ];

    public function __invoke()
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), fn () => $this->build()->render());

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    private function build(): Sitemap
    {
        $sitemap = Sitemap::create();

        foreach (self::STATIC_ROUTES as $name => [$priority, $frequency]) {
            $sitemap->add(
                Url::create(route($name))->setPriority($priority)->setChangeFrequency($frequency)
            );
        }

        Post::published()->orderByDesc('updated_at')->get(['slug', 'updated_at'])->each(
            fn ($post) => $sitemap->add(
                Url::create(route('posts.show', $post->slug))
                    ->setLastModificationDate(Carbon::parse($post->updated_at))
                    ->setPriority(0.7)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            )
        );

        Product::where('is_visible', true)->get(['slug', 'updated_at'])->each(
            fn ($product) => $sitemap->add(
                Url::create(route('products.show', $product->slug))
                    ->setLastModificationDate(Carbon::parse($product->updated_at))
                    ->setPriority(0.6)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            )
        );

        \App\Models\Page::published()->get(['slug', 'updated_at'])->each(
            fn ($page) => $sitemap->add(
                Url::create(route('cms.page', $page->slug))
                    ->setLastModificationDate(Carbon::parse($page->updated_at))
                    ->setPriority(0.5)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            )
        );

        return $sitemap;
    }
}
