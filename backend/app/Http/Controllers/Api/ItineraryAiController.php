<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use App\Models\Place;
use App\Http\Requests\GenerateItineraryRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ItineraryAiController extends Controller
{
    /**
     * Generate a single-day AI itinerary for the selected places.
     *
     * POST /api/itinerary/generate
     *
     * Body parameters:
     *   place_ids   array<int>  required  IDs of places in tourist-selected order
     *   start_time  string      optional  e.g. "08:00"  (default "08:00")
     *   preferences string      optional  e.g. "relaxed pace", "photography focused"
     */
    public function generate(GenerateItineraryRequest $request): JsonResponse
    {
        // Validation is handled by GenerateItineraryRequest (already passed by this point)
        $placeIds = $request->input('place_ids');
        $startTime = $request->input('start_time', '08:00');
        $preferences = $request->input('preferences');

        // ── 2. Fetch places (preserving tourist-selected order) ─────────────
        $placesById = Place::with('category')
            ->whereIn('id', $placeIds)
            ->get()
            ->keyBy('id');

        // Rebuild in the exact order the tourist chose
        $places = collect($placeIds)
            ->map(fn($id) => $placesById->get($id))
            ->filter()
            ->values();

        // ── 3. Build the Gemini prompt ──────────────────────────────────────
        $prompt = $this->buildPrompt($places, $startTime, $preferences);

        // ── 4. Call Gemini API ──────────────────────────────────────────────
        $apiKey = config('services.gemini.api_key');
        $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview:generateContent';

        // CASE B — missing or placeholder API key
        if (empty($apiKey) || $apiKey === 'your_actual_key_here') {
            Log::error('Gemini API key is missing or not configured.');

            return response()->json([
                'message' => 'AI service unavailable.',
            ], 502);
        }

        $response = Http::withHeaders(['Content-Type' => 'application/json'])
            ->timeout(30)
            ->post("{$endpoint}?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 4096,
                ],
            ]);

        // CASE B — Gemini returned an HTTP error (invalid key, quota exceeded, etc.)
        if ($response->failed()) {
            Log::error('Gemini API request failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json([
                'message' => 'AI service unavailable.',
            ], 502);
        }

        // ── 5. Parse Gemini response ────────────────────────────────────────
        $rawText = $response->json('candidates.0.content.parts.0.text', '');
        $itineraryData = $this->parseGeminiResponse($rawText);

        // CASE A — Gemini returned a non-JSON or structurally invalid payload
        if (!$itineraryData) {
            Log::error('Gemini returned malformed / unparseable JSON', [
                'raw_response' => $rawText,
                'place_ids' => $placeIds,
                'start_time' => $startTime,
            ]);

            return response()->json([
                'message' => 'AI response could not be parsed. Please try again.',
            ], 500);
        }

        // ── 6. Persist for authenticated users ─────────────────────────────
        $saved = null;
        if ($request->user()) {
            $saved = Itinerary::create([
                'user_id' => $request->user()->id,
                'plan_name' => $itineraryData['itinerary_title'] ?? 'My Hatharaliyadda Day Trip',
                'plan_data' => $placeIds,
                'is_ai_generated' => true,
            ]);
        }

        // ── 7. Return structured response ───────────────────────────────────
        return response()->json([
            'itinerary' => $itineraryData,
            'itinerary_id' => $saved?->id,
            'place_ids' => $placeIds,
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Private helpers
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Build the Gemini prompt using the exact expert-guide template.
     *
     * The template contains 9 planning-intelligence rules that Gemini must
     * follow strictly (opening times, travel estimates, geographic sequencing,
     * Pinnawala schedule anchoring, Alagalla first-stop rule, dress codes,
     * 18:30 hard limit, meal break, and friendly local tone).
     *
     * @param  \Illuminate\Support\Collection<int, Place>  $places
     */
    private function buildPrompt($places, string $startTime, ?string $preferences): string
    {
        // ── Build per-place description blocks ─────────────────────────────
        $placeDescriptionsBlock = $places->map(function (Place $place, int $index) {
            $lines = [];
            $lines[] = 'Place ' . ($index + 1) . ':';
            $lines[] = "  Name: {$place->name}";

            if ($place->category) {
                $lines[] = "  Category: {$place->category->category_name}";
            }

            if (!empty($place->distance_km)) {
                $lines[] = "  Distance from Hatharaliyadda: {$place->distance_km} km";
            }

            if (!empty($place->opening_times)) {
                $lines[] = "  Opening Times: {$place->opening_times}";
            }

            if (!empty($place->entry_fee)) {
                $lines[] = "  Entry Fee: {$place->entry_fee}";
            }

            if (!empty($place->dress_code)) {
                $lines[] = "  Dress Code: {$place->dress_code}";
            }

            if (!empty($place->trail_difficulty)) {
                $lines[] = "  Trail Difficulty: {$place->trail_difficulty}";
            }

            if (!empty($place->photography_rules)) {
                $lines[] = "  Photography Rules: {$place->photography_rules}";
            }

            if (!empty($place->travel_tips)) {
                $lines[] = "  Travel Tips: {$place->travel_tips}";
            }

            if (!empty($place->description)) {
                $snippet = mb_substr($place->description, 0, 300);
                $lines[] = "  Description: {$snippet}";
            }

            return implode("\n", $lines);
        })->implode("\n\n");

        $placeCount = $places->count();
        $preferencesText = $preferences ?? 'None specified';

        // ── Exact prompt — do NOT simplify or shorten the rules ────────────
        return <<<PROMPT
You are an expert local travel guide for the Hatharaliyadda region,
Central Province, Sri Lanka. Your knowledge of this area is deep and personal.

TASK: Generate a realistic, practical, and enjoyable ONE-DAY travel itinerary
for a tourist visiting on a single day. The tourist departs from Hatharaliyadda
at {$startTime}.

TOURIST PREFERENCES: {$preferencesText}

SELECTED ATTRACTIONS ({$placeCount} places):
{$placeDescriptionsBlock}

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
PLANNING INTELLIGENCE RULES — follow every rule strictly:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

[RULE 1 — OPENING TIMES ARE ABSOLUTE]
Never schedule an arrival before a place opens or after it closes.
If Royal Botanical Gardens closes at 17:45, the tourist must arrive
no later than 16:30 to have meaningful time there.

[RULE 2 — TRAVEL TIME ESTIMATION]
Estimate road travel time between consecutive stops using distance_km.
Use this realistic rule for Sri Lankan hill-country roads:
  - 0–10 km  → 20–30 minutes
  - 10–20 km → 35–50 minutes
  - 20–25 km → 50–70 minutes
Account for this travel time in all arrival time calculations.
Never teleport the tourist — every minute of transit must be accounted for.

[RULE 3 — REALISTIC VISIT DURATIONS]
Assign a sensible visit duration per place type:
  - Botanical Gardens / Zoo / Orphanage → 90–120 minutes
  - Waterfall / short nature walk        → 45–60 minutes
  - Challenging hike (Alagalla)          → 180–240 minutes
  - Museum / historical monument         → 45–75 minutes
  - Religious temple / Buddhist centre   → 30–60 minutes
  - Tea factory tour                     → 60–90 minutes
  - Fort ruins / outdoor heritage        → 30–45 minutes

[RULE 4 — GEOGRAPHIC SEQUENCING]
Order stops to minimize unnecessary backtracking.
Study the distance_km values: cluster nearby stops together.
Example: Balana Fort (14.6 km) and Pinnawala (14.4 km) are close —
visit them in sequence before heading further to Peradeniya (24.5 km).

[RULE 5 — TIME-SENSITIVE EVENTS FIRST]
If Pinnawala Elephant Orphanage is selected, anchor the route around
its feeding/bathing schedule: 09:15, 13:15 (feeding) / 10:00, 14:00 (bathing).
If Alagalla Mountain Range is selected, it MUST be the first stop of the day
(depart no later than 07:00) due to the challenging hike and heat.

[RULE 6 — DRESS CODE WARNINGS]
For ALL religious sites in the itinerary, include a prominent dress code reminder:
  - Nelligala Buddhist Centre: White or modest clothing, shoulders/knees covered
  - Ranawana Rajamaha Viharaya: Modest clothing, remove footwear at the temple

[RULE 7 — SINGLE DAY HARD LIMIT]
The itinerary must start at {$startTime} and end by 18:30 at the latest.
If selected places cannot all realistically fit in one day given travel times
and opening hours, clearly note which place(s) are at risk and suggest the
best order to prioritize. Do not force an unrealistic schedule.

[RULE 8 — MEAL BREAK]
Include exactly one lunch break between 12:00 and 13:30.
Suggest a realistic local lunch area or town near where the tourist
will be at that time (e.g. Kegalle town near Pinnawala, Kandy city
near Peradeniya/Nelligala, Kadugannawa town near the Railway Museum).

[RULE 9 — FRIENDLY LOCAL TONE]
Write all highlights and tips as a knowledgeable local friend would speak —
warm, enthusiastic, and practical. Avoid generic travel-writing clichés.
Use specific local details where possible.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
OUTPUT FORMAT — CRITICAL
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Respond ONLY with a single valid JSON object.
No markdown. No code fences. No explanation. No preamble.
Start your response with { and end with }.

{
  "itinerary_title": "Creative, specific title for this combination of places",
  "summary": "2–3 sentence overview of the day's theme and flow",
  "feasibility_note": "null OR a warning string if the day is very tight",
  "start_time": "{$startTime}",
  "estimated_end_time": "HH:MM",
  "total_driving_minutes": 0,
  "stops": [
    {
      "order": 1,
      "place_name": "Exact name from the place list",
      "arrival_time": "HH:MM",
      "departure_time": "HH:MM",
      "estimated_duration_minutes": 90,
      "highlights": "What to do, what to see, what makes this stop special",
      "practical_tips": "Dress code, safety, fees, photography rules, what to bring",
      "time_sensitive_note": "null OR e.g. 'Elephant bathing is at 10:00 — arrive by 09:45'",
      "travel_note": "How long to the next stop and how to get there. Empty string for last stop."
    }
  ],
  "meal_break": {
    "suggested_time": "HH:MM",
    "location_suggestion": "Specific town or area name",
    "food_suggestion": "Type of local cuisine or specific restaurant type to look for"
  },
  "closing_tip": "One warm, memorable final tip for the day"
}
PROMPT;
    }

    /**
     * Extract and decode the JSON object from Gemini's raw response text.
     *
     * Gemini sometimes wraps JSON in markdown fences, adds a preamble sentence,
     * or appends trailing commentary. This method is deliberately defensive:
     * it slices from the first '{' to the last '}' before attempting json_decode,
     * which survives all of those variations.
     *
     * @return array<string, mixed>|null
     */
    private function parseGeminiResponse(string $rawText): ?array
    {
        $text = trim($rawText);

        if (empty($text)) {
            return null;
        }

        // Strategy 1 — try the raw text directly (ideal: Gemini obeyed the prompt)
        $decoded = json_decode($text, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Strategy 2 — strip markdown code fences and try again
        $stripped = preg_replace('/^```(?:json)?\s*/i', '', $text);
        $stripped = preg_replace('/\s*```$/i', '', $stripped ?? $text);
        $stripped = trim($stripped ?? $text);

        $decoded = json_decode($stripped, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Strategy 3 — extract from the first '{' to the last '}'
        // This handles preamble text, trailing commentary, and nested fences.
        $start = strpos($text, '{');
        $end = strrpos($text, '}');

        if ($start !== false && $end !== false && $end > $start) {
            $json = substr($text, $start, $end - $start + 1);
            $decoded = json_decode($json, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }
}
