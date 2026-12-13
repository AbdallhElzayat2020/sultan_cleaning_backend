<?php

namespace App\Http\Middleware;

use App\Services\LandingAnalyticsTracker;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Attach this to the landing page route only.
 * It logs the visit before the page is rendered.
 */
class TrackLandingPageView
{
    public function __construct(private LandingAnalyticsTracker $tracker)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        // Only track page views for GET requests that are not AJAX or JSON.
        if ($request->isMethod('GET') && !$request->ajax() && !$request->expectsJson()) {
            // Tracking must never break the page for a real visitor.
            try {
                $this->tracker->trackPageView($request);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $next($request);
    }
}
