<?php

namespace App\Services;

use App\Models\LandingAnalyticsEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

/**
 * Landing page analytics.
 *
 * Records the visit itself (and where the visitor came from), plus the
 * actions that matter on a contact page: WhatsApp clicks, call clicks and
 * successfully submitted booking forms, all tied back to that same source.
 */
class LandingAnalyticsTracker
{
    // Keep admin visits out of the numbers.
    private const EXCLUDE_AUTHENTICATED_USERS = true;

    private const VISITOR_COOKIE = 'landing_visitor_id';
    private const SESSION_COOKIE = 'landing_session_id';
    private const IGNORE_COOKIE = 'landing_analytics_ignore';

    public function trackPageView(Request $request): void
    {
        if ($this->shouldIgnore($request)) {
            return;
        }

        $ids = $this->resolveIds($request);
        // Resolve the source before the duplicate check, so a visitor who
        // arrives through another platform link mid-session still updates
        // the stored source, even if this view is not counted again.
        $attribution = $this->resolveAttribution($request);
        $pagePath = '/' . ltrim($request->path(), '/');

        // A refresh inside the same session is not a new visit.
        $alreadyCounted = LandingAnalyticsEvent::query()
            ->where('session_id', $ids['session_id'])
            ->where('event_type', LandingAnalyticsEvent::TYPE_PAGE_VIEW)
            ->where('page_path', $pagePath)
            ->where('created_at', '>=', now()->subMinutes(30))
            ->exists();

        if ($alreadyCounted) {
            return;
        }

        $this->record($request, LandingAnalyticsEvent::TYPE_PAGE_VIEW, $ids, $attribution, $pagePath, null);
    }

    public function trackClick(Request $request, string $eventType, ?string $buttonPosition, ?string $pagePath): void
    {
        if ($this->shouldIgnore($request)) {
            return;
        }

        $ids = $this->resolveIds($request);
        $position = $buttonPosition ? Str::limit(trim($buttonPosition), 100, '') : null;

        // Ignore accidental double taps on the same button.
        $duplicate = LandingAnalyticsEvent::query()
            ->where('session_id', $ids['session_id'])
            ->where('event_type', $eventType)
            ->where('button_position', $position)
            ->where('created_at', '>=', now()->subSeconds(3))
            ->exists();

        if ($duplicate) {
            return;
        }

        $this->record($request, $eventType, $ids, $this->resolveAttribution($request), $pagePath, $position);
    }

    /**
     * Call this from the booking controller AFTER the booking has been saved
     * successfully, so only real submissions are counted, not attempts that
     * failed validation. The visitor source is read from the attribution
     * cookie saved when they first arrived through a platform link.
     */
    public function trackFormSubmit(Request $request, ?string $formName = null, ?string $pagePath = null): void
    {
        if ($this->shouldIgnore($request)) {
            return;
        }

        $ids = $this->resolveIds($request);
        $position = $formName ? Str::limit(trim($formName), 100, '') : 'booking_form';

        // Guard against a double submit of the same form in quick succession.
        $duplicate = LandingAnalyticsEvent::query()
            ->where('session_id', $ids['session_id'])
            ->where('event_type', LandingAnalyticsEvent::TYPE_FORM_SUBMIT)
            ->where('button_position', $position)
            ->where('created_at', '>=', now()->subSeconds(10))
            ->exists();

        if ($duplicate) {
            return;
        }

        $this->record(
            $request,
            LandingAnalyticsEvent::TYPE_FORM_SUBMIT,
            $ids,
            $this->resolveAttribution($request),
            $pagePath ?? ('/' . ltrim($request->path(), '/')),
            $position
        );
    }

    private function record(Request $request, string $eventType, array $ids, array $attribution, ?string $pagePath, ?string $buttonPosition): void
    {

        LandingAnalyticsEvent::create([
            'visitor_id' => $ids['visitor_id'],
            'session_id' => $ids['session_id'],
            'event_type' => $eventType,
            'source' => $attribution['source'],
            'medium' => $attribution['medium'],
            'campaign' => $attribution['campaign'],
            'content' => $attribution['content'],
            'term' => $attribution['term'],
            'page_path' => $pagePath ? Str::limit($pagePath, 500, '') : null,
            'button_position' => $buttonPosition,
            'referrer' => $this->externalReferrer($request),
            'device_type' => $this->deviceType($request),
            'user_agent' => Str::limit((string) $request->userAgent(), 1000, ''),
            'ip_hash' => hash('sha256', $request->ip() . '|' . config('app.key')),
        ]);
    }

    /**
     * Work out where the visitor came from, in this order:
     * 1) UTM tags on the link. This is the reliable one, and the reason
     *    each platform gets its own link.
     * 2) The source saved in a cookie from an earlier visit (30 days).
     * 3) The referrer, if the browser sent one. Social apps often hide it.
     * 4) Otherwise the visit counts as direct / unknown.
     */
    private function resolveAttribution(Request $request): array
    {
        $utmSource = $this->clean($request->query('utm_source'), 100);

        if ($utmSource) {
            $attribution = [
                'source' => $this->normalizeSource($utmSource),
                'medium' => $this->clean($request->query('utm_medium'), 100),
                'campaign' => $this->clean($request->query('utm_campaign'), 150),
                'content' => $this->clean($request->query('utm_content'), 150),
                'term' => $this->clean($request->query('utm_term'), 150),
            ];

            foreach ($attribution as $key => $value) {
                if ($value) {
                    Cookie::queue(cookie('landing_' . $key, $value, 60 * 24 * 30, '/', null, $request->secure(), true, false, 'lax'));
                }
            }

            return $attribution;
        }

        $cookieSource = $this->clean($request->cookie('landing_source'), 100);
        if ($cookieSource) {
            return [
                'source' => $this->normalizeSource($cookieSource),
                'medium' => $this->clean($request->cookie('landing_medium'), 100),
                'campaign' => $this->clean($request->cookie('landing_campaign'), 150),
                'content' => $this->clean($request->cookie('landing_content'), 150),
                'term' => $this->clean($request->cookie('landing_term'), 150),
            ];
        }

        $referrerSource = $this->sourceFromReferrer($request);
        if ($referrerSource) {
            return [
                'source' => $referrerSource,
                'medium' => in_array($referrerSource, ['google', 'bing'], true) ? 'organic' : 'social',
                'campaign' => null,
                'content' => null,
                'term' => null,
            ];
        }

        return ['source' => 'direct', 'medium' => null, 'campaign' => null, 'content' => null, 'term' => null];
    }

    private function resolveIds(Request $request): array
    {
        $visitorId = $request->cookie(self::VISITOR_COOKIE);
        if (!is_string($visitorId) || !Str::isUuid($visitorId)) {
            $visitorId = (string) Str::uuid();
        }
        // Refresh the cookie on every visit so returning visitors stay recognised.
        Cookie::queue(cookie(self::VISITOR_COOKIE, $visitorId, 60 * 24 * 365, '/', null, $request->secure(), true, false, 'lax'));

        $sessionId = $request->cookie(self::SESSION_COOKIE);
        if (!is_string($sessionId) || !Str::isUuid($sessionId)) {
            $sessionId = (string) Str::uuid();
        }
        Cookie::queue(cookie(self::SESSION_COOKIE, $sessionId, 30, '/', null, $request->secure(), true, false, 'lax'));

        return ['visitor_id' => $visitorId, 'session_id' => $sessionId];
    }

    private function shouldIgnore(Request $request): bool
    {
        // Visit the page once with ?ignore_analytics=1 to exclude your own
        // device from the stats. Use ?ignore_analytics=0 to undo it.
        if ($request->query('ignore_analytics') === '1') {
            Cookie::queue(cookie(self::IGNORE_COOKIE, '1', 60 * 24 * 30, '/', null, $request->secure(), true, false, 'lax'));
            return true;
        }
        if ($request->query('ignore_analytics') === '0') {
            Cookie::queue(Cookie::forget(self::IGNORE_COOKIE));
            return true;
        }
        if ($request->cookie(self::IGNORE_COOKIE) === '1') {
            return true;
        }

        if (self::EXCLUDE_AUTHENTICATED_USERS && auth()->check()) {
            return true;
        }

        $userAgent = (string) $request->userAgent();
        if ($userAgent === '' || preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|headless|lighthouse|pingdom|uptimerobot/i', $userAgent)) {
            return true;
        }

        return false;
    }

    private function sourceFromReferrer(Request $request): ?string
    {
        $referrer = $this->externalReferrer($request);
        if (!$referrer) {
            return null;
        }

        $host = Str::lower((string) parse_url($referrer, PHP_URL_HOST));

        return match (true) {
            str_contains($host, 'tiktok') => 'tiktok',
            str_contains($host, 'snapchat') => 'snapchat',
            str_contains($host, 'instagram') => 'instagram',
            str_contains($host, 'facebook') || str_contains($host, 'fb.') => 'facebook',
            str_contains($host, 'google') => 'google',
            str_contains($host, 'bing') => 'bing',
            str_contains($host, 'youtube') => 'youtube',
            str_contains($host, 'twitter') || $host === 't.co' || str_contains($host, 'x.com') => 'x',
            str_contains($host, 'whatsapp') => 'whatsapp',
            default => null,
        };
    }

    private function externalReferrer(Request $request): ?string
    {
        $referrer = $request->headers->get('referer');
        if (!$referrer) {
            return null;
        }

        $host = parse_url($referrer, PHP_URL_HOST);
        if (!$host || Str::lower($host) === Str::lower($request->getHost())) {
            return null;
        }

        return Str::limit($referrer, 1000, '');
    }

    private function normalizeSource(string $source): string
    {
        $source = Str::lower(trim($source));

        return match ($source) {
            'ig' => 'instagram',
            'fb' => 'facebook',
            'tt' => 'tiktok',
            'snap' => 'snapchat',
            default => $source,
        };
    }

    private function clean(mixed $value, int $max): ?string
    {
        if (!is_string($value) || trim($value) === '') {
            return null;
        }

        return Str::limit(Str::lower(trim($value)), $max, '');
    }

    private function deviceType(Request $request): string
    {
        $userAgent = (string) $request->userAgent();

        if (preg_match('/ipad|tablet/i', $userAgent)) {
            return 'tablet';
        }

        return preg_match('/mobile|android|iphone|ipod/i', $userAgent) ? 'mobile' : 'desktop';
    }
}
