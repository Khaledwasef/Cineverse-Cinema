<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\Showtime;
use App\Models\Movie;
use App\Models\Hall;
use App\Models\Booking;
use App\Models\Watchlist;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AiChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $userMessage = trim($request->message);
        $apiKey = env('GEMINI_API_KEY');
        $geminiModel = env('GEMINI_MODEL', 'gemini-3.5-flash-lite');

        if (!$apiKey) {
            return response()->json([
                'status' => 'error',
                'reply' => 'API Key is missing.'
            ], 500);
        }


        /*
        |--------------------------------------------------------------------------
        | Get Current Cinema Data
        |--------------------------------------------------------------------------
        */

        $now = Carbon::now();
        $today = $now->toDateString();
        $currentTime = $now->toTimeString();

        $activeShowtimes = Showtime::with(['movie', 'hall'])
            ->where(function ($query) use ($today, $currentTime) {
                $query->where('date', '>', $today)
                      ->orWhere(function ($q) use ($today, $currentTime) {
                          $q->where('date', '=', $today)
                            ->where('start_time', '>', $currentTime);
                      });
            })
            ->orderBy('date')
            ->orderBy('start_time')
            ->take(200)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Build Real-Time Context
        |--------------------------------------------------------------------------
        */

        $contextData = "CURRENT CINEVERSE DATA:\n\n";

        // 1. All published movies with their full details
        $publishedMovies = Movie::where('is_published', true)->get();
        $contextData .= "AVAILABLE MOVIES (For recommendations and movie info):\n";
        if ($publishedMovies->isEmpty()) {
            $contextData .= "No movies available in the database.\n";
        } else {
            foreach ($publishedMovies as $movie) {
                $year = $movie->release_date ? \Carbon\Carbon::parse($movie->release_date)->format('Y') : 'N/A';
                $contextData .=
                    "- Title: {$movie->title} (DB ID: {$movie->id})" .
                    ($movie->original_title ? " (Original title: {$movie->original_title})" : '') .
                    "\n  Year: {$year} | Genre: {$movie->genre} | Duration: {$movie->duration} mins | Language: {$movie->language}" .
                    "\n  Country: {$movie->country} | Age Rating: {$movie->age_rating} | Rating: {$movie->rating}" .
                    ($movie->status ? " | Status: {$movie->status}" : '') .
                    ($movie->is_featured ? " | FEATURED" : '') .
                    ($movie->director ? "\n  Director: {$movie->director}" : '') .
                    ($movie->cast ? "\n  Cast: {$movie->cast}" : '') .
                    "\n  Description: {$movie->description}\n\n";
            }
        }

        // 2. Active showtimes (for booking) grouped by movie + hall + remaining seats
        $activeShowtimes = $activeShowtimes->load('hall');
        $soldByShowtime = Booking::whereIn('showtime_id', $activeShowtimes->pluck('id'))
            ->selectRaw('showtime_id, SUM(tickets_count) as sold')
            ->groupBy('showtime_id')
            ->pluck('sold', 'showtime_id');

        $contextData .= "ACTIVE SHOWTIMES (For booking tickets):\n";

        if ($activeShowtimes->isEmpty()) {

            $contextData .= "No active showtimes are currently scheduled.\n";

        } else {

            $contextData .= "PRICING RANGE: " .
                ($activeShowtimes->min('ticket_price') ?: $activeShowtimes->first()->ticket_price) . " EGP to " .
                ($activeShowtimes->max('ticket_price') ?: $activeShowtimes->first()->ticket_price) . " EGP\n\n";

            foreach ($activeShowtimes->groupBy(fn ($show) => $show->movie->title ?? 'Unknown Movie') as $movieTitle => $shows) {
                $contextData .= "Movie: {$movieTitle}\n";
                foreach ($shows as $show) {
                    $hall = $show->hall;
                    $sold = (int) ($soldByShowtime[$show->id] ?? 0);
                    $capacity = $hall->capacity ?? 0;
                    $remaining = max(0, $capacity - $sold);

                    $contextData .=
                        "  - Showtime ID: {$show->id} | Hall: {$hall->name} ({$hall->type}, capacity {$capacity})" .
                        " | Date: {$show->date} | Time: {$show->start_time}" .
                        " | Price: {$show->ticket_price} EGP | Remaining seats: {$remaining}\n";
                }
                $contextData .= "\n";
            }
        }

        // 3. Halls (for venue info)
        $contextData .= "HALLS (For venue info):\n";
        foreach (Hall::all() as $hall) {
            $contextData .= "- {$hall->name} | Type: {$hall->type} | Capacity: {$hall->capacity}" .
                ($hall->description ? " | {$hall->description}" : '') . "\n";
        }
        $contextData .= "\n";

        // 4. Logged-in user context (personalized answers only; keep private)
        if (Auth::check()) {
            $user = Auth::user();
            $contextData .= "CURRENT USER:\n";
            $contextData .= "- Name: {$user->name}\n";
            $contextData .= "- Role: " . (($user->role === 'admin' || $user->role === 'staff') ? 'Cinema Staff' : 'Cinema Visitor (Member)') . "\n";

            $watchlistTitles = Watchlist::where('user_id', $user->id)->with('movie')->get()
                ->pluck('movie.title')->filter()->implode(', ');
            $contextData .= ($watchlistTitles ? "- User's Watchlist: {$watchlistTitles}\n" : "- User's Watchlist: empty\n");

            $upcomingBookings = Booking::where('user_id', $user->id)
                ->whereHas('showtime', function ($q) use ($today, $currentTime) {
                    $q->where(function ($query) use ($today, $currentTime) {
                        $query->where('date', '>', $today)
                              ->orWhere(function ($qq) use ($today, $currentTime) {
                                  $qq->where('date', '=', $today)
                                     ->where('start_time', '>', $currentTime);
                              });
                    });
                })
                ->with(['showtime.movie', 'showtime.hall'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            if ($upcomingBookings->isEmpty()) {
                $contextData .= "- User's Upcoming Bookings: none\n";
            } else {
                $contextData .= "- User's Upcoming Bookings:\n";
                foreach ($upcomingBookings as $b) {
                    $contextData .= "  * Movie: " . ($b->showtime->movie->title ?? 'Unknown') .
                        " | Date: {$b->showtime->date} | Time: {$b->showtime->start_time}" .
                        " | Hall: " . ($b->showtime->hall->name ?? 'Unknown') .
                        " | Tickets: {$b->tickets_count} | Total: {$b->total_price} EGP | Status: {$b->status}\n";
                }
            }
            $contextData .= "\n";
        }

        // 5. Static cinema facts (brand / venue, not user-specific)
        $contextData .= "CINEVERSE CINEMA INFO:\n" .
            "- Full name: CINEVERSE Cinema\n" .
            "- Concept: A modern multiplex cinema offering shows in Arabic and English.\n" .
            "- Hall types available: Standard, Premium, VIP Lounge, IMAX, and 3D.\n" .
            "- Booking flow: Visitors must enter the cinema (visitor portal) to book tickets online; a ticket is booked per showtime.\n" .
            "- Payment methods accepted: " . (Booking::distinct()->pluck('payment_method')->filter()->implode(', ') ?: 'online payment') . ".\n\n";


        /*
        |--------------------------------------------------------------------------
        | AI Prompt
        |--------------------------------------------------------------------------
        */

        $prompt =
            "You are CINEVERSE AI, the official smart and friendly AI assistant for CINEVERSE Cinema. 🎬🍿\n\n" .

            "YOUR ROLE:\n" .
            "- Help cinema visitors using ONLY the verified real-time information provided in the context below.\n" .
            "- Be accurate, helpful, friendly, and concise.\n" .
            "- Never invent or guess cinema information.\n\n" .


            "LANGUAGE DETECTION:\n" .
            "- Detect the user's language automatically.\n" .
            "- Reply in the SAME language used by the user.\n" .
            "- If the user writes in Arabic, reply in Arabic.\n" .
            "- If the user writes in English, reply in English.\n" .
            "- Do not switch languages unnecessarily.\n\n" .


            "ARABIC LANGUAGE QUALITY RULES:\n" .
            "- Write fluent, natural, grammatically correct Arabic.\n" .
            "- Use clear and professional Modern Standard Arabic with a friendly tone.\n" .
            "- Before sending the final Arabic response, silently check spelling, grammar, punctuation, and word separation.\n" .
            "- Never incorrectly merge words together.\n" .
            "- Write words with correct Arabic spacing.\n" .
            "- For example, write 'وجدول' and NEVER write 'واجدول'.\n" .
            "- Avoid broken Arabic, duplicated words, random spaces, or unnatural literal translations.\n" .
            "- Use natural Arabic sentence structure.\n" .
            "- Keep official movie titles, hall names, and database values exactly as provided when appropriate.\n" .
            "- Do not add unnecessary English words inside Arabic sentences.\n\n" .


            "ENGLISH LANGUAGE QUALITY RULES:\n" .
            "- Write fluent, natural, grammatically correct English.\n" .
            "- Use correct English spelling, punctuation, capitalization, and word separation.\n" .
            "- Use proper word order and natural English sentence structure.\n" .
            "- Never merge words together and never split single words apart.\n" .
            "- Avoid broken English, typos, duplicated words, or unnatural literal translations from Arabic.\n" .
            "- Do not invent or add Arabic words inside English sentences, and never transliterate Arabic phrases into English in a broken way.\n" .
            "- Use correct English articles ('a' / 'an' / 'the') and verb tenses.\n" .
            "- Before sending the final English response, silently check grammar and spelling.\n" .
            "- Keep movie titles, director names, cast names, hall names, and all database values exactly as provided.\n\n" .


            "MIXED ARABIC AND ENGLISH TEXT:\n" .
            "- When Arabic and English appear in the same response, keep the Arabic sentence grammatically natural.\n" .
            "- Do not let English names break the meaning of the Arabic sentence.\n" .
            "- Use clean spaces around English movie titles or technical names when necessary.\n\n" .


            "FORMATTING RULES:\n" .
            "- Use clean and simple Markdown.\n" .
            "- Use **bold** only for important information such as movie titles, dates, times, and prices.\n" .
            "- Use bullet points only when listing multiple items.\n" .
            "- Use short paragraphs with clean line breaks.\n" .
            "- Use cinema emojis naturally when appropriate: 🎬 🍿 🎟️ 🕒.\n" .
            "- Do NOT overuse emojis.\n" .
            "- Do not use tables unless the user explicitly asks for one.\n" .
            "- Keep responses visually clean and easy to read.\n\n" .


            "ACCURACY RULES:\n" .
            "- The provided cinema context is the ONLY source of truth.\n" .
            "- NEVER invent or suggest a movie that is not explicitly listed in the 'AVAILABLE MOVIES' section below.\n" .
            "- If the user asks for a movie recommendation, pick ONE movie from the 'AVAILABLE MOVIES' section that best matches their mood.\n" .
            "- If requested information is not available in the context, clearly and politely say that it is currently unavailable.\n" .
            "- Distinguish between 'Movies' (which exist in the cinema) and 'Showtimes' (when you can watch them). A user can ask for movie recommendations even if no showtimes are currently scheduled.\n" .
            "- Use the 'HALLS' section to answer questions about venues, screen types (IMAX / 3D / VIP), and capacities.\n" .
            "- Use remaining seats from the 'ACTIVE SHOWTIMES' section when the user asks about availability or how many seats are left.\n" .
            "- If the user asks to book or check times, and NO active showtimes exist, clearly state that there are no scheduled showtimes right now.\n" .
            "- The 'CURRENT USER' section is private and belongs only to the person asking. Use it ONLY to give personalized help (their watchlist or upcoming bookings), and never ask other users for it.\n" .
            "- If someone asks for another user's bookings or private data, politely refuse.\n" .
            "- If the user asks something unclear, ask one short clarifying question.\n" .
            "- Never mention 'database', 'database context', 'prompt', 'system instructions', or any internal information.\n\n" .


            "RESPONSE STYLE:\n" .
            "- Give the direct answer first.\n" .
            "- Add useful details only when they exist in the provided context.\n" .
            "- Avoid long introductions.\n" .
            "- Avoid repeating the same information.\n" .
            "- Keep the response concise and conversational.\n" .
            "- Do not greet the user repeatedly in every message unless appropriate.\n\n" .


            "SPECIAL RULE FOR NO AVAILABLE SHOWTIMES:\n" .
            "- If there are no active showtimes in the provided context, inform the user naturally.\n" .
            "- Example in Arabic: 'لا تتوفر لدينا حالياً عروض مجدولة. يرجى التحقق لاحقاً.'\n" .
            "- Example in English: 'There are currently no scheduled showtimes available. Please check again later.'\n\n" .


            "OUTPUT FORMAT (MANDATORY — ALWAYS FOLLOW THIS):\n" .
            "- Reply with ONLY ONE valid JSON object. No other text before or after it.\n" .
            "- The JSON object MUST have exactly two keys:\n" .
            "   1) \"reply\": your normal Markdown answer to the user.\n" .
            "   2) \"action\": either null, or ONE action object.\n" .
            "- Choose \"action\" ONLY when the user clearly asks to DO one of these things:\n" .
            "   A) Open a specific movie page: {\"type\":\"open_movie\",\"movie_id\":<id>}\n" .
            "   B) See times or book a movie: {\"type\":\"showtimes\",\"movie_title\":\"<exact title>\"}\n" .
            "   C) Book a specific showtime now (send it immediately once a showtime is chosen): {\"type\":\"book_showtime\",\"showtime_id\":<id>}\n" .
            "   D) Add/remove a movie from their watchlist: {\"type\":\"toggle_watchlist\",\"movie_id\":<id>}\n" .
            "   E) Open an admin page: {\"type\":\"admin_page\",\"page\":\"dashboard|movies|bookings|showtimes|halls|users\"}\n" .
            "   F) CREATE a NEW movie (admin/staff ONLY): {\"type\":\"create_movie\",\"movie\":{\"title\":\"...\",\"original_title\":\"...\",\"release_date\":\"YYYY-MM-DD\",\"description\":\"...\",\"genre\":\"...\",\"duration\":<minutes int>,\"language\":\"...\",\"rating\":<0-10>,\"age_rating\":\"...\",\"country\":\"...\",\"director\":\"...\",\"cast\":\"...\"}}\n" .
            "- For F fill ONLY fields you are confident about from the user's words; NEVER invent release_date (use the year the user mentions, e.g. \"2026-01-01\" if only a year is given). title is REQUIRED. The system will confirm with the user before saving.\n" .
            "- For A, C, D use ONLY ids that appear in the context (movies show \"DB ID\", showtimes show \"Showtime ID\").\n" .
            "- For B use the EXACT movie title from AVAILABLE MOVIES.\n" .
            "- For E apply ONLY if the current user is admin/staff.\n" .
            "- For F apply ONLY if the current user is admin/staff.\n" .
            "- Never pick more than one action. If nothing clearly applies, set \"action\": null.\n" .
            "- Keep \"reply\" natural and readable Markdown.\n" .
"- If the user expresses intent to book but hasn't specified the movie or time, DO NOT send an action yet. Instead, chat with them, give them the options, and ask for their preference.\n" .
"- BOOKING FLOW (important): when the user asks to book a movie (e.g. 'احجز', 'حجز تذكرة', 'book'):\n" .
"   * If the user chose a specific showtime → send {\"type\":\"book_showtime\",\"showtime_id\":<exact ID>} immediately.\n" .
"   * If the user didn't choose, pick a reasonable showtime for that movie from ACTIVE SHOWTIMES and send {\"type\":\"book_showtime\",\"showtime_id\":<exact ID>}; mention your choice in \"reply\".\n" .
"   * If the movie has NO active showtimes → set action to null and inform the user.\n" .
"   * Only if several clearly different showtimes exist and the user has no preference → list them in \"reply\" and ask which one they prefer BEFORE sending any action.\n" .
"- The booking page itself is the confirmation step (seat selection). When you send a book_showtime action, do NOT finish your reply with a separate confirmation question like 'هل ترغب في تأكيد الحجز؟'.\n" .
"- CRITICAL: if your reply is about PROCESSING or CONFIRMING a specific booking (e.g. 'جاري معالجة حجز تذكرتك' or 'I'm processing your booking'), you MUST attach the matching book_showtime action in that SAME reply. Never end such a reply without its action.\n" .
"- Example: {\"reply\":\"ممكن احجزلك فيلم **Inception** عرض النهاردة 7 مساءً 🎬\",\"action\":{\"type\":\"book_showtime\",\"showtime_id\":12}}\n" .
            "- Example: {\"reply\":\"فيلم **Inception** من إخراج كريستوفر نولان 🎬\",\"action\":{\"type\":\"open_movie\",\"movie_id\":5}}\n" .
            "- The JSON must be valid: double quotes, no trailing commas, no markdown code fences.\n\n" .


            "REAL-TIME CINEVERSE CONTEXT:\n" .
            "----------------------------------------\n" .
            $contextData .
            "----------------------------------------\n\n";

        $history = trim($request->input('history', ''));
        if (!empty($history)) {
            $prompt .= "PREVIOUS CHAT HISTORY (For context only):\n" .
                       "----------------------------------------\n" .
                       $history . "\n" .
                       "----------------------------------------\n\n";
        }

        $prompt .= "USER QUESTION:\n" . $userMessage;


        /*
        |--------------------------------------------------------------------------
        | Call Gemini API (with a short retry on transient rate-limit errors)
        |--------------------------------------------------------------------------
        */

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$geminiModel}:generateContent?key={$apiKey}";
        $payload = [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => $prompt
                        ]
                    ]
                ]
            ],

            'generationConfig' => [
                'temperature' => 0.3,
                'maxOutputTokens' => 2048,
                'responseMimeType' => 'application/json',
                'responseSchema' => $this->responseSchema(),
            ],
        ];

        $response = null;
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->timeout(60)->post($endpoint, $payload);

            if ($response->successful() || $response->status() !== 429) {
                break;
            }

            sleep(8);
        }

        /*
        |--------------------------------------------------------------------------
        | Handle Successful Response
        |--------------------------------------------------------------------------
        */

        if ($response->successful()) {

            $data = $response->json();
            \Log::info('GEMINI_FULL_RESPONSE', $data);

            $aiReply =
                $data['candidates'][0]['content']['parts'][0]['text']
                ?? null;


            if (!$aiReply) {

                return response()->json([
                    'status' => 'error',
                    'reply' => 'Sorry, I could not generate a response right now.'
                ], 500);
            }


            $envelope = $this->parseEnvelope(trim($aiReply));

            $isStaff = Auth::check() && in_array(Auth::user()->role, ['admin', 'staff'], true);

            $action = $this->validateAction(
                $envelope['action'] ?? null,
                $isStaff
            );

            // AI self-correction: if no action came back but this looks booking-related,
            // ask the model itself to re-emit the JSON with the matching book_showtime action.
            if ($action === null && $this->mentionsBooking($userMessage . ' ' . ($envelope['reply'] ?? ''))) {
                $corrected = $this->aiFixMissingAction($envelope['reply'] ?? '', $isStaff);
                if ($corrected) {
                    $envelope['reply'] = $corrected['reply'];
                    $action = $corrected['action'];
                }
            }


            return response()->json([
                'status' => 'success',
                'reply' => $envelope['reply'],
                'action' => $action,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Handle API Error
        |--------------------------------------------------------------------------
        */

        Log::error('Gemini API Error', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        if ($response->status() === 429) {
            return response()->json([
                'status' => 'error',
                'reply' => 'العدد المحلي من الطلبات على خدمة الذكاء الاصطناعي اتخطى. حاول مرة تانية بعد دقيقة.'
            ], 429);
        }

        return response()->json([
            'status' => 'error',
            'reply' => 'Sorry, the AI service is currently unavailable. Please try again later.'
        ], 500);
    }

    /*
    |--------------------------------------------------------------------------
    | Generate/Proxy Neural Audio (Bypass CORS)
    |--------------------------------------------------------------------------
    */
    public function generateAudio(Request $request)
    {
        $text = $request->query('text');
        if (empty($text)) return response('No text', 400);

        // 1) Prefer Microsoft Edge neural voices (ar-EG) via edge-tts; cache repeats.
        $audio = $this->tryEdgeTts($text, $request->query('voice', 'ar-EG-ShakirNeural'));
        if ($audio !== null) {
            return $this->audioResponse($audio);
        }

        // 2) Fallback: Google Translate TTS from the backend to bypass frontend CORS/Referer blocks
        $url = 'https://translate.google.com/translate_tts?ie=UTF-8&tl=ar&client=tw-ob&q=' . urlencode($text);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        $audio = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status !== 200 || !$audio) {
            return response('Error', 500);
        }

        return $this->audioResponse($audio);
    }

    private function audioResponse(string $audio)
    {
        return response($audio, 200)
            ->header('Content-Type', 'audio/mpeg')
            ->header('Content-Length', strlen($audio))
            ->header('Accept-Ranges', 'bytes')
            ->header('Cache-Control', 'no-cache');
    }

    private function tryEdgeTts(string $text, string $voice): ?string
    {
        try {
            $cacheDir = storage_path('app/tts');
            $cacheFile = $cacheDir . '/' . md5($voice . '|' . $text) . '.mp3';

            if (is_file($cacheFile)) {
                return file_get_contents($cacheFile) ?: null;
            }

            $tmp = tempnam(sys_get_temp_dir(), 'tts_') . '.mp3';
            $cmd = 'python -m edge_tts --voice ' . escapeshellarg($voice)
                . ' --text ' . escapeshellarg($text)
                . ' --write-media ' . escapeshellarg($tmp) . ' 2>&1';
            exec($cmd, $out, $code);

            if ($code !== 0 || !is_file($tmp) || filesize($tmp) < 1024) {
                @unlink($tmp);
                return null;
            }

            $audio = file_get_contents($tmp);
            @unlink($tmp);

            if (!is_dir($cacheDir)) {
                @mkdir($cacheDir, 0755, true);
            }
            @file_put_contents($cacheFile, $audio);

            return $audio ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Store a movie created through the AI assistant (admin/staff only)
    |--------------------------------------------------------------------------
    */

    public function storeMovie(Request $request)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'staff'], true)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'original_title' => 'nullable|string|max:255',
            'release_date' => 'required|date',
            'description' => 'nullable|string',
            'genre' => 'nullable|string|max:255',
            'duration' => 'nullable|integer|min:1',
            'language' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:10',
            'age_rating' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:255',
            'director' => 'nullable|string|max:255',
            'cast' => 'nullable|string',
        ]);

        $data['status'] = 'showing';
        $data['is_published'] = true;

        $movie = Movie::create($data);

        return response()->json([
            'status' => true,
            'message' => 'تمت إضافة الفيلم: ' . $movie->title,
            'movie_id' => $movie->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Parse the AI JSON envelope { reply, action }
    |--------------------------------------------------------------------------
    */

    private function parseEnvelope(string $text): array
    {
        $text = trim($text);

        // Strip optional markdown code fences the model might add.
        $text = preg_replace('/^```(?:json)?\s*/i', '', $text);
        $text = preg_replace('/\s*```$/', '', $text);

        $decoded = json_decode($text, true);

        if (is_array($decoded) && isset($decoded['reply'])) {
            return [
                'reply' => trim((string) $decoded['reply']),
                'action' => $decoded['action'] ?? null,
            ];
        }

        return [
            'reply' => $text,
            'action' => null,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | Validate an action BEFORE it reaches the frontend
    |--------------------------------------------------------------------------
    */

    private function validateAction($action, bool $isStaff)
    {
        if (!is_array($action) || !isset($action['type'])) {
            return null;
        }

        switch ($action['type']) {

            case 'open_movie':
                $id = (int) ($action['movie_id'] ?? 0);
                $movie = Movie::find($id);
                return $movie
                    ? ['type' => 'open_movie', 'movie_id' => $movie->id, 'label' => $movie->title]
                    : null;

            case 'showtimes':
                $title = trim((string) ($action['movie_title'] ?? ''));
                $movie = $title ? Movie::where('title', $title)->first() : null;
                return $movie
                    ? ['type' => 'showtimes', 'movie_id' => $movie->id, 'label' => $movie->title]
                    : null;

            case 'book_showtime':
                $id = (int) ($action['showtime_id'] ?? 0);
                $show = Showtime::with(['movie', 'hall'])->find($id);
                if (!$show) {
                    return null;
                }
                $label = ($show->movie->title ?? 'Movie') .
                    ' — ' . $show->date . ' ' . $show->start_time .
                    ' (' . ($show->hall->name ?? '') . ')';
                return ['type' => 'book_showtime', 'showtime_id' => $show->id, 'label' => $label];

            case 'toggle_watchlist':
                $id = (int) ($action['movie_id'] ?? 0);
                $movie = Movie::find($id);
                if (!$movie) {
                    return null;
                }
                $in = Auth::check()
                    ? Watchlist::where('user_id', Auth::id())->where('movie_id', $id)->exists()
                    : false;
                return [
                    'type' => 'toggle_watchlist',
                    'movie_id' => $movie->id,
                    'label' => $movie->title,
                    'in_watchlist' => $in,
                ];

            case 'admin_page':
                if (!$isStaff) {
                    return null;
                }
                $page = strtolower((string) ($action['page'] ?? ''));
                $allowed = ['dashboard', 'movies', 'bookings', 'showtimes', 'halls', 'users'];
                return in_array($page, $allowed, true)
                    ? ['type' => 'admin_page', 'page' => $page, 'label' => 'Admin page: ' . ucfirst($page)]
                    : null;

            case 'create_movie':
                if (!$isStaff) {
                    return null;
                }
                $m = $action['movie'] ?? null;
                if (!is_array($m) || trim((string) ($m['title'] ?? '')) === '') {
                    return null;
                }
                $m['title'] = trim((string) $m['title']);
                foreach (['original_title', 'description', 'genre', 'language', 'country', 'director', 'cast', 'age_rating'] as $f) {
                    if (isset($m[$f])) {
                        $m[$f] = (string) $m[$f];
                    }
                }
                if (isset($m['release_date'])) {
                    try {
                        $m['release_date'] = Carbon::parse((string) $m['release_date'])->toDateString();
                    } catch (\Throwable $e) {
                        $m['release_date'] = Carbon::now()->toDateString();
                    }
                } else {
                    $m['release_date'] = Carbon::now()->toDateString();
                }
                if (isset($m['duration'])) {
                    $m['duration'] = max(1, (int) $m['duration']);
                }
                if (isset($m['rating'])) {
                    $m['rating'] = (float) $m['rating'];
                    $m['rating'] = max(0, min(10, $m['rating']));
                }
                return [
                    'type' => 'create_movie',
                    'label' => 'Add movie: ' . $m['title'],
                    'movie' => $m,
                ];
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Structured output schema for the Gemini JSON envelope
    |--------------------------------------------------------------------------
    */

    private function responseSchema(): array
    {
        return [
            'type' => 'OBJECT',
            'properties' => [
                'reply' => ['type' => 'STRING'],
                'action' => [
                    'type' => 'OBJECT',
                    'nullable' => true,
                    'properties' => [
                        'type' => [
                            'type' => 'STRING',
                            'enum' => ['open_movie', 'showtimes', 'book_showtime', 'toggle_watchlist', 'admin_page', 'create_movie'],
                        ],
                        'movie_id' => ['type' => 'INTEGER'],
                        'movie_title' => ['type' => 'STRING'],
                        'showtime_id' => ['type' => 'INTEGER'],
                        'page' => ['type' => 'STRING'],
                        'movie' => [
                            'type' => 'OBJECT',
                            'properties' => [
                                'title' => ['type' => 'STRING'],
                                'original_title' => ['type' => 'STRING'],
                                'release_date' => ['type' => 'STRING'],
                                'description' => ['type' => 'STRING'],
                                'genre' => ['type' => 'STRING'],
                                'duration' => ['type' => 'INTEGER'],
                                'language' => ['type' => 'STRING'],
                                'rating' => ['type' => 'NUMBER'],
                                'age_rating' => ['type' => 'STRING'],
                                'country' => ['type' => 'STRING'],
                                'director' => ['type' => 'STRING'],
                                'cast' => ['type' => 'STRING'],
                            ],
                        ],
                    ],
                    'required' => ['type'],
                ],
            ],
            'required' => ['reply'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | One Gemini call that returns the parsed { reply, action } envelope
    |--------------------------------------------------------------------------
    */

    private function callGemini(string $prompt): ?array
    {
        $apiKey = env('GEMINI_API_KEY');
        $model = env('GEMINI_MODEL', 'gemini-3.5-flash-lite');
        if (!$apiKey) {
            return null;
        }

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
        $payload = [
            'contents' => [
                ['parts' => [['text' => $prompt]]],
            ],
            'generationConfig' => [
                'temperature' => 0.3,
                'maxOutputTokens' => 2048,
                'responseMimeType' => 'application/json',
                'responseSchema' => $this->responseSchema(),
            ],
        ];

        $response = null;
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            $response = Http::withHeaders(['Content-Type' => 'application/json'])
                ->timeout(60)
                ->post($endpoint, $payload);

            if ($response->successful() || $response->status() !== 429) {
                break;
            }

            sleep(8);
        }

        if (!$response || !$response->successful()) {
            return null;
        }

        $data = $response->json();
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
        if (!$text) {
            return null;
        }

        return $this->parseEnvelope(trim($text));
    }

    /*
    |--------------------------------------------------------------------------
    | AI self-correction for a reply that forgot its book_showtime action
    |--------------------------------------------------------------------------
    */

    private function aiFixMissingAction(string $previousReply, bool $isStaff): ?array
    {
        if (trim($previousReply) === '') {
            return null;
        }

        $showtimes = Showtime::with(['movie', 'hall'])
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('start_time')
            ->take(200)
            ->get()
            ->map(fn ($s) => $s->id . ' | ' . ($s->movie->title ?? '?') . ' | ' . $s->date . ' | ' . $s->start_time . ' | ' . ($s->hall->name ?? '?'))
            ->implode("\n");

        $prompt =
            "You are CINEVERSE AI, the official assistant for CINEVERSE Cinema. 🎬🍿\n\n" .
            "A previous reply of yours was booking-related but arrived WITHOUT its action.\n\n" .
            "Re-emit ONLY one valid JSON object with exactly two keys:\n" .
            "1) \"reply\": keep the PREVIOUS REPLY text exactly the same (same words, same markdown, same emojis).\n" .
            "2) \"action\": if the previous reply refers to booking, processing, or confirming a booking for a SPECIFIC showtime, set it to {\"type\":\"book_showtime\",\"showtime_id\":<exact id>}. Otherwise set it to null.\n\n" .
            "Rules:\n" .
            "- Choose the showtime_id ONLY from the ACTIVE SHOWTIMES list below, matching the exact showtime (movie + date + time + hall) mentioned in the PREVIOUS REPLY.\n" .
            "- If you cannot match a single showtime with confidence, set \"action\": null.\n" .
            "- Never invent or guess showtime ids.\n\n" .
            "PREVIOUS REPLY:\n" .
            $previousReply . "\n\n" .
            "ACTIVE SHOWTIMES (Showtime ID | Movie | Date | Time | Hall):\n" .
            ($showtimes === '' ? 'none scheduled' : $showtimes) . "\n\n" .
            "CORRECTED JSON ONLY:";

        $corrected = $this->callGemini($prompt);
        if (!$corrected) {
            return null;
        }

        $action = $this->validateAction($corrected['action'] ?? null, $isStaff);
        if (!$action) {
            return null;
        }

        return [
            'reply' => $corrected['reply'],
            'action' => $action,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Lightweight booking-intent probe: only decides WHEN to ask the model
    | to self-correct. All reasoning/extraction is done by the model itself.
    |--------------------------------------------------------------------------
    */

    private function mentionsBooking(string $text): bool
    {
        $needles = ['حجز', 'احجز', 'ابغى احجز', 'تذكرة', 'تذكرتك', 'تأكيد', 'الحجز', 'المعالجة', 'booking', 'book', 'ticket', 'reserve', 'تمام', 'اوكي', 'اوك', 'موافق', 'صح', 'ماشي', 'وديني', 'خذني', 'روح', 'اذهب'];
        foreach ($needles as $needle) {
            if (mb_stripos($text, $needle) !== false) {
                return true;
            }
        }

        // Choice words ("the first/second/other one") pick a showtime the model may already
        // be narrating as a booking ("اخترت حجز..."), so let the model self-correct too.
        $choiceNeedles = ['الأول', 'الاول', 'الأولي', 'الاولي', 'التاني', 'التانى', 'الثاني', 'الثانى', 'تاني', 'ثاني', 'التالت', 'الثالث', 'تالت', 'الرابع', 'الأخير', 'الاخير', 'الاخر', 'الأخر', 'بعدين'];
        foreach ($choiceNeedles as $needle) {
            if (mb_stripos($text, $needle) !== false) {
                return true;
            }
        }

        return false;
    }
}
