<?php

namespace App\Http\Controllers;

use App\Http\Middleware\TrackPageView;
use App\Http\Requests\StoreClickEventRequest;
use App\Models\ClickEvent;
use Illuminate\Http\Response;

class ClickEventController extends Controller
{
    /**
     * Store a validated outbound/CTA click beacon and return HTTP 204.
     */
    public function __invoke(StoreClickEventRequest $request): Response
    {
        $validated = $request->validated();

        ClickEvent::query()->create([
            'type' => $validated['type'],
            'label' => $validated['label'] ?? null,
            'target' => $validated['target'] ?? null,
            'path' => $validated['path'],
            'visitor_hash' => TrackPageView::visitorHash($request),
            'created_at' => now(),
        ]);

        return response()->noContent();
    }
}
