<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingAnalyticsEvent;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class LandingAnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        [$from, $to, $period] = $this->resolvePeriod($request);

        $base = fn () => LandingAnalyticsEvent::query()->whereBetween('created_at', [$from, $to]);

        $totalViews = (clone $base())
            ->where('event_type', LandingAnalyticsEvent::TYPE_PAGE_VIEW)->count();

        $uniqueVisitors = (clone $base())
            ->where('event_type', LandingAnalyticsEvent::TYPE_PAGE_VIEW)
            ->distinct()->count('visitor_id');

        $whatsappClicks = (clone $base())
            ->where('event_type', LandingAnalyticsEvent::TYPE_WHATSAPP_CLICK)->count();

        $callClicks = (clone $base())
            ->where('event_type', LandingAnalyticsEvent::TYPE_CALL_CLICK)->count();

        $formSubmissions = (clone $base())
            ->where('event_type', LandingAnalyticsEvent::TYPE_FORM_SUBMIT)->count();

        // Visitors who converted at least once: WhatsApp click, call click
        // or a successfully submitted booking form.
        $contactVisitors = (clone $base())
            ->whereIn('event_type', [LandingAnalyticsEvent::TYPE_WHATSAPP_CLICK, LandingAnalyticsEvent::TYPE_CALL_CLICK, LandingAnalyticsEvent::TYPE_FORM_SUBMIT])
            ->distinct()->count('visitor_id');

        $conversionRate = $uniqueVisitors > 0
            ? round($contactVisitors / $uniqueVisitors * 100, 1)
            : 0;

        return view('admin.landing-analytics.index', [
            'period' => $period,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'totalViews' => $totalViews,
            'uniqueVisitors' => $uniqueVisitors,
            'whatsappClicks' => $whatsappClicks,
            'callClicks' => $callClicks,
            'formSubmissions' => $formSubmissions,
            'contactVisitors' => $contactVisitors,
            'conversionRate' => $conversionRate,
            'sources' => $this->ensureMainPlatforms($this->breakdown($base, ['source'])),
            'campaigns' => $this->breakdown($base, ['source', 'medium', 'campaign'])
                ->filter(fn ($row) => !empty($row['campaign']))
                ->take(20)
                ->values(),
            'daily' => $this->daily($base, $from, $to),
        ]);
    }

    /**
     * Per-source (or per-campaign) numbers for the comparison tables.
     */
    private function breakdown(callable $base, array $groupBy): Collection
    {
        $views = (clone $base())
            ->where('event_type', LandingAnalyticsEvent::TYPE_PAGE_VIEW)
            ->select($groupBy)
            ->selectRaw('COUNT(*) as views, COUNT(DISTINCT visitor_id) as unique_visitors')
            ->groupBy($groupBy)
            ->get();

        $clicks = (clone $base())
            ->whereIn('event_type', [LandingAnalyticsEvent::TYPE_WHATSAPP_CLICK, LandingAnalyticsEvent::TYPE_CALL_CLICK, LandingAnalyticsEvent::TYPE_FORM_SUBMIT])
            ->select([...$groupBy, 'event_type'])
            ->selectRaw('COUNT(*) as clicks')
            ->groupBy([...$groupBy, 'event_type'])
            ->get();

        $contactVisitors = (clone $base())
            ->whereIn('event_type', [LandingAnalyticsEvent::TYPE_WHATSAPP_CLICK, LandingAnalyticsEvent::TYPE_CALL_CLICK, LandingAnalyticsEvent::TYPE_FORM_SUBMIT])
            ->select($groupBy)
            ->selectRaw('COUNT(DISTINCT visitor_id) as contact_visitors')
            ->groupBy($groupBy)
            ->get();

        $key = fn ($row) => collect($groupBy)->map(fn ($field) => $row->{$field} ?? '')->implode('|');

        $rows = collect();

        foreach ($views as $view) {
            $rows->put($key($view), [
                'source' => $view->source,
                'medium' => $view->medium ?? null,
                'campaign' => $view->campaign ?? null,
                'views' => (int) $view->views,
                'unique_visitors' => (int) $view->unique_visitors,
                'whatsapp_clicks' => 0,
                'call_clicks' => 0,
                'form_submissions' => 0,
                'contact_visitors' => 0,
            ]);
        }

        foreach ($clicks as $click) {
            $k = $key($click);
            if (!$rows->has($k)) {
                $rows->put($k, [
                    'source' => $click->source,
                    'medium' => $click->medium ?? null,
                    'campaign' => $click->campaign ?? null,
                    'views' => 0,
                    'unique_visitors' => 0,
                    'whatsapp_clicks' => 0,
                    'call_clicks' => 0,
                    'form_submissions' => 0,
                    'contact_visitors' => 0,
                ]);
            }
            $row = $rows->get($k);
            if ($click->event_type === LandingAnalyticsEvent::TYPE_WHATSAPP_CLICK) {
                $row['whatsapp_clicks'] = (int) $click->clicks;
            } elseif ($click->event_type === LandingAnalyticsEvent::TYPE_FORM_SUBMIT) {
                $row['form_submissions'] = (int) $click->clicks;
            } else {
                $row['call_clicks'] = (int) $click->clicks;
            }
            $rows->put($k, $row);
        }

        foreach ($contactVisitors as $contact) {
            $k = $key($contact);
            if ($rows->has($k)) {
                $row = $rows->get($k);
                $row['contact_visitors'] = (int) $contact->contact_visitors;
                $rows->put($k, $row);
            }
        }

        return $rows->map(function ($row) {
            $row['conversion_rate'] = $row['unique_visitors'] > 0
                ? round($row['contact_visitors'] / $row['unique_visitors'] * 100, 1)
                : 0;

            return $row;
        })->sortByDesc('unique_visitors')->values();
    }

    /**
     * The four platforms the client compares always get their own row, even
     * with zero visitors, so an empty platform is visible instead of missing.
     * Any other source (facebook, direct, ...) follows after them.
     */
    private function ensureMainPlatforms(Collection $sources): Collection
    {
        $main = ['tiktok', 'snapchat', 'instagram', 'google'];
        $bySource = $sources->keyBy('source');

        $rows = collect($main)->map(fn ($source) => $bySource->get($source, [
            'source' => $source,
            'medium' => null,
            'campaign' => null,
            'views' => 0,
            'unique_visitors' => 0,
            'whatsapp_clicks' => 0,
            'call_clicks' => 0,
            'form_submissions' => 0,
            'contact_visitors' => 0,
            'conversion_rate' => 0,
        ]));

        return $rows->concat($sources->reject(fn ($row) => in_array($row['source'], $main, true)))->values();
    }

    private function daily(callable $base, Carbon $from, Carbon $to): Collection
    {
        $views = (clone $base())
            ->where('event_type', LandingAnalyticsEvent::TYPE_PAGE_VIEW)
            ->selectRaw('DATE(created_at) as day, COUNT(DISTINCT visitor_id) as visitors')
            ->groupBy('day')->pluck('visitors', 'day');

        $clicks = (clone $base())
            ->whereIn('event_type', [LandingAnalyticsEvent::TYPE_WHATSAPP_CLICK, LandingAnalyticsEvent::TYPE_CALL_CLICK, LandingAnalyticsEvent::TYPE_FORM_SUBMIT])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as clicks')
            ->groupBy('day')->pluck('clicks', 'day');

        return collect(CarbonPeriod::create($from->copy()->startOfDay(), $to->copy()->startOfDay()))
            ->map(fn (Carbon $day) => [
                'day' => $day->toDateString(),
                'visitors' => (int) ($views[$day->toDateString()] ?? 0),
                'clicks' => (int) ($clicks[$day->toDateString()] ?? 0),
            ]);
    }

    private function resolvePeriod(Request $request): array
    {
        $period = $request->query('period', '30');

        if ($period === 'custom' && $request->filled(['from', 'to'])) {
            $from = Carbon::parse($request->query('from'))->startOfDay();
            $to = Carbon::parse($request->query('to'))->endOfDay();

            return [$from, $to, 'custom'];
        }

        return match ($period) {
            'today' => [now()->startOfDay(), now()->endOfDay(), 'today'],
            'yesterday' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay(), 'yesterday'],
            '7' => [now()->subDays(6)->startOfDay(), now()->endOfDay(), '7'],
            default => [now()->subDays(29)->startOfDay(), now()->endOfDay(), '30'],
        };
    }
}
