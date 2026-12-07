<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Support\LeadTypes;
use Illuminate\Http\Request;

class NewsletterSubscriberController extends Controller
{
    public function index(Request $request)
    {
        $subscribers = NewsletterSubscriber::query()
            ->when($request->filled('q'), fn ($q) => $q->where('email', 'like', '%' . $request->query('q') . '%'))
            ->when($request->query('state') === 'active', fn ($q) => $q->active())
            ->when($request->query('state') === 'unsubscribed', fn ($q) => $q->whereNotNull('unsubscribed_at'))
            ->orderByDesc('subscribed_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.pages.newsletter.index', [
            'subscribers' => $subscribers,
            'activeCount' => NewsletterSubscriber::active()->count(),
        ]);
    }

    public function export(Request $request)
    {
        $rows = (function () use ($request) {
            $query = NewsletterSubscriber::query()
                ->when($request->query('state') === 'active', fn ($q) => $q->active())
                ->orderBy('subscribed_at');

            foreach ($query->lazyById(500) as $s) {
                yield [
                    $s->email,
                    $s->name,
                    $s->subscribed_at?->format('d/m/Y H:i'),
                    $s->isActive() ? 'Inscrit' : 'Désinscrit',
                    $s->source_url,
                ];
            }
        })();

        return LeadTypes::streamCsv(
            'newsletter-' . now()->format('Y-m-d') . '.csv',
            ['Email', 'Nom', 'Inscrit le', 'Statut', 'Page d\'origine'],
            $rows
        );
    }

    public function destroy(NewsletterSubscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('success', 'Abonné supprimé.');
    }
}
