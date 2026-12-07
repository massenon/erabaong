<?php

namespace App\Support;

use App\Enums\LeadStatus;
use App\Models\ClickEvent;
use App\Models\ContactMessage;
use App\Models\Donation;
use App\Models\GuidanceRequest;
use App\Models\Initiation;
use App\Models\NewsletterSubscriber;
use App\Models\Visit;
use App\Models\VisitRequest;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Indicateurs du tableau de bord pour une période, comparés à la période précédente de même durée.
 */
class DashboardStats
{
    public const PERIODS = [
        'today' => "Aujourd'hui",
        '7d' => '7 derniers jours',
        '30d' => '30 derniers jours',
        'month' => 'Mois en cours',
        'custom' => 'Personnalisé',
    ];

    public const LEAD_LABELS = [
        'contacts' => 'Contact',
        'initiations' => 'Initiation',
        'guidance' => 'Guidance',
        'visits' => 'Visite',
        'newsletter' => 'Newsletter',
    ];

    public function __construct(
        public readonly string $period,
        public readonly CarbonImmutable $from,
        public readonly CarbonImmutable $to,
    ) {}

    public static function fromRequest(Request $request): self
    {
        $period = $request->query('period', '30d');
        $period = array_key_exists($period, self::PERIODS) ? $period : '30d';
        $now = CarbonImmutable::now();

        if ($period === 'custom') {
            try {
                $from = CarbonImmutable::parse((string) $request->query('from'))->startOfDay();
                $to = CarbonImmutable::parse((string) $request->query('to'))->endOfDay();
            } catch (\Throwable) {
                return self::fromRequest(new Request(['period' => '30d']));
            }

            if ($from->greaterThan($to) || $from->diffInDays($to) > 366 || $to->greaterThan($now->endOfDay())) {
                $to = $to->greaterThan($now->endOfDay()) ? $now->endOfDay() : $to;
                $from = $from->greaterThan($to) ? $to->startOfDay() : $from;
                $from = $from->diffInDays($to) > 366 ? $to->subDays(366)->startOfDay() : $from;
            }

            return new self('custom', $from, $to);
        }

        return match ($period) {
            'today' => new self($period, $now->startOfDay(), $now->endOfDay()),
            '7d' => new self($period, $now->subDays(6)->startOfDay(), $now->endOfDay()),
            'month' => new self($period, $now->startOfMonth(), $now->endOfDay()),
            default => new self('30d', $now->subDays(29)->startOfDay(), $now->endOfDay()),
        };
    }

    public function days(): int
    {
        return (int) $this->from->startOfDay()->diffInDays($this->to->startOfDay()) + 1;
    }

    public function previous(): self
    {
        $days = $this->days();
        $to = $this->from->subSecond();

        return new self($this->period, $to->subDays($days - 1)->startOfDay(), $to);
    }

    public function label(): string
    {
        return $this->from->format('d/m/Y') . ' → ' . $this->to->format('d/m/Y');
    }

    /**
     * Indicateurs de la période.
     */
    public function metrics(): array
    {
        $sessions = Visit::query()
            ->whereBetween('created_at', [$this->from, $this->to])
            ->selectRaw('session_id, MIN(created_at) as first_at, MAX(created_at) as last_at, COUNT(*) as hits')
            ->groupBy('session_id')
            ->get();

        $pageViews = (int) $sessions->sum('hits');
        $sessionCount = $sessions->count();
        $bounces = $sessions->where('hits', 1)->count();

        $durations = $sessions->where('hits', '>', 1)->map(
            fn ($s) => CarbonImmutable::parse($s->first_at)->diffInSeconds(CarbonImmutable::parse($s->last_at))
        );

        // Visiteur unique = identifiant anonyme du navigateur (cookie) ; repli sur l'adresse IP pour les anciennes visites.
        $visitors = (int) Visit::query()
            ->whereBetween('created_at', [$this->from, $this->to])
            ->selectRaw('COUNT(DISTINCT COALESCE(visitor_id, ip_address)) as total')
            ->value('total');

        // Visiteurs récurrents : déjà venus avant le début de la période.
        $returning = (int) Visit::query()
            ->whereBetween('created_at', [$this->from, $this->to])
            ->whereNotNull('visitor_id')
            ->whereIn('visitor_id', Visit::query()->whereNotNull('visitor_id')->where('created_at', '<', $this->from)->select('visitor_id'))
            ->distinct()
            ->count('visitor_id');

        $contactClicks = $this->contactClicks();

        $leads = $this->leadCounts();
        $totalLeads = array_sum($leads);

        return [
            'visitors' => $visitors,
            'returning_visitors' => $returning,
            'sessions' => $sessionCount,
            'page_views' => $pageViews,
            'bounce_rate' => $sessionCount ? round($bounces / $sessionCount * 100, 1) : 0.0,
            'avg_duration' => $durations->isNotEmpty() ? (int) round($durations->avg()) : 0,
            'leads' => $totalLeads,
            'direct_contacts' => array_sum($contactClicks),
            'conversion_rate' => $visitors ? round($totalLeads / $visitors * 100, 1) : 0.0,
            'donations' => (float) Donation::where('status', 'completed')
                ->whereBetween('created_at', [$this->from, $this->to])
                ->sum('amount'),
        ];
    }

    /**
     * Contacts directs de la période : clics WhatsApp, téléphone, e-mail et conversations de chat.
     *
     * @return array<string, int> type => nombre
     */
    public function contactClicks(): array
    {
        $counts = ClickEvent::query()
            ->whereBetween('created_at', [$this->from, $this->to])
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return collect(array_keys(ClickEvent::TYPES))
            ->mapWithKeys(fn ($type) => [$type => (int) ($counts[$type] ?? 0)])
            ->all();
    }

    /**
     * Demandes reçues dans la période, par type.
     *
     * @return array<string, int>
     */
    public function leadCounts(): array
    {
        $counts = [];

        foreach ($this->leadModels() as $key => $model) {
            $counts[$key] = $model::whereBetween('created_at', [$this->from, $this->to])->count();
        }

        return $counts;
    }

    /**
     * Instantané (indépendant de la période) : demandes à traiter et délai moyen de réponse.
     */
    public function inbox(): array
    {
        $pending = 0;
        $delays = collect();

        foreach (['contacts' => ContactMessage::class, 'initiations' => Initiation::class, 'guidance' => GuidanceRequest::class, 'visits' => VisitRequest::class] as $model) {
            $pending += $model::where('status', LeadStatus::New->value)->count();

            $model::whereNotNull('handled_at')
                ->whereBetween('created_at', [$this->from, $this->to])
                ->get(['created_at', 'handled_at'])
                ->each(fn ($row) => $delays->push($row->created_at->diffInMinutes($row->handled_at)));
        }

        return [
            'pending' => $pending,
            'avg_response_hours' => $delays->isNotEmpty() ? round($delays->avg() / 60, 1) : null,
        ];
    }

    /**
     * Variation en % entre deux valeurs (null si la base de comparaison est nulle).
     */
    public static function delta(float|int $current, float|int $previous): ?float
    {
        if ($previous == 0) {
            return $current == 0 ? 0.0 : null;
        }

        return round(($current - $previous) / $previous * 100, 1);
    }

    /**
     * Courbes de trafic : pages vues et sessions par jour (ou par mois au-delà de 92 jours).
     *
     * @return array{labels: array<int, string>, page_views: array<int, int>, sessions: array<int, int>}
     */
    public function trafficSeries(): array
    {
        $monthly = $this->days() > 92;

        $rows = Visit::query()
            ->whereBetween('created_at', [$this->from, $this->to])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as page_views, COUNT(DISTINCT session_id) as sessions')
            ->groupBy('day')
            ->get()
            ->keyBy('day');

        $labels = $pageViews = $sessions = [];

        foreach ($this->buckets($monthly) as $key => [$label, $days]) {
            $labels[] = $label;
            $pageViews[] = (int) collect($days)->sum(fn ($d) => $rows->get($d)?->page_views ?? 0);
            // Les sessions ne s'additionnent pas exactement d'un jour à l'autre ; approximation acceptable pour la courbe.
            $sessions[] = (int) collect($days)->sum(fn ($d) => $rows->get($d)?->sessions ?? 0);
        }

        return compact('labels', 'pageViews', 'sessions');
    }

    /**
     * Origine des sessions (source de la première page de chaque session).
     *
     * @return array<string, int> libellé => sessions
     */
    public function sources(): array
    {
        $firstHits = Visit::query()
            ->whereBetween('created_at', [$this->from, $this->to])
            ->selectRaw('MIN(id) as id')
            ->groupBy('session_id')
            ->pluck('id');

        $counts = Visit::query()
            ->whereIn('id', $firstHits)
            ->selectRaw("COALESCE(NULLIF(source, 'internal'), 'direct') as src, COUNT(*) as total")
            ->groupBy('src')
            ->pluck('total', 'src');

        $result = [];

        foreach (TrafficSource::LABELS as $key => $label) {
            if (($counts[$key] ?? 0) > 0) {
                $result[$label] = (int) $counts[$key];
            }
        }

        return $result;
    }

    /**
     * @return Collection<int, object{url: string, total: int}>
     */
    public function topPages(int $limit = 8): Collection
    {
        return Visit::query()
            ->whereBetween('created_at', [$this->from, $this->to])
            ->selectRaw('url, COUNT(*) as total')
            ->groupBy('url')
            ->orderByDesc('total')
            ->limit($limit)
            ->get();
    }

    /**
     * Histogramme des demandes reçues par type (par jour, semaine ou mois selon la durée).
     *
     * @return array{labels: array<int, string>, series: array<int, array{name: string, data: array<int, int>}>}
     */
    public function conversionSeries(): array
    {
        $days = $this->days();
        $mode = $days > 92 ? 'month' : ($days > 31 ? 'week' : 'day');
        $buckets = $this->buckets($mode === 'month', $mode === 'week');

        $series = [];

        foreach ($this->leadModels() as $key => $model) {
            $perDay = $model::query()
                ->whereBetween('created_at', [$this->from, $this->to])
                ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
                ->groupBy('day')
                ->pluck('total', 'day');

            $series[] = [
                'name' => self::LEAD_LABELS[$key],
                'data' => collect($buckets)->map(fn ($b) => (int) collect($b[1])->sum(fn ($d) => $perDay->get($d, 0)))->values()->all(),
            ];
        }

        return ['labels' => collect($buckets)->pluck(0)->values()->all(), 'series' => $series];
    }

    /**
     * @return array<string, class-string>
     */
    private function leadModels(): array
    {
        return [
            'contacts' => ContactMessage::class,
            'initiations' => Initiation::class,
            'guidance' => GuidanceRequest::class,
            'visits' => VisitRequest::class,
            'newsletter' => NewsletterSubscriber::class,
        ];
    }

    /**
     * Découpe la période en jours, semaines ou mois : clé => [libellé, [jours Y-m-d]].
     */
    private function buckets(bool $monthly = false, bool $weekly = false): array
    {
        $buckets = [];

        for ($day = $this->from->startOfDay(); $day->lessThanOrEqualTo($this->to); $day = $day->addDay()) {
            [$key, $label] = match (true) {
                $monthly => [$day->format('Y-m'), $day->translatedFormat('M Y')],
                $weekly => [$day->startOfWeek()->format('Y-m-d'), 'Sem. ' . $day->startOfWeek()->format('d/m')],
                default => [$day->format('Y-m-d'), $day->format('d/m')],
            };

            $buckets[$key] ??= [$label, []];
            $buckets[$key][1][] = $day->format('Y-m-d');
        }

        return $buckets;
    }
}
