<?php

namespace App\Http\Controllers\Admin;

use App\Models\LandingAnalyticsEvent;
use App\Services\LandingAnalyticsTracker;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class LandingAnalyticsClickController extends Controller
{
    public function __construct(private LandingAnalyticsTracker $tracker)
    {
    }

    /**
     * Receives a WhatsApp / call click from the tracking script.
     * Returns 204 with no body; the visitor is already on their way out.
     */
    public function store(Request $request): Response
    {
        $validated = $request->validate([
            'event_type' => ['required', Rule::in([
                LandingAnalyticsEvent::TYPE_WHATSAPP_CLICK,
                LandingAnalyticsEvent::TYPE_CALL_CLICK,
            ])],
            'button_position' => ['nullable', 'string', 'max:100'],
            'page_path' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->tracker->trackClick(
                $request,
                $validated['event_type'],
                $validated['button_position'] ?? null,
                $validated['page_path'] ?? null,
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->noContent();
    }
}
