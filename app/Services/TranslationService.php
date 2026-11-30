<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TranslationService
{
    /**
     * Translate text using MyMemory free API (no key required for basic usage).
     * Falls back to returning the original text on failure.
     */
    public function translate(string $text, string $to = 'ar', string $from = 'en'): string
    {
        $text = trim($text);
        if (empty($text)) {
            return $text;
        }

        // Limit text length (MyMemory caps at 500 chars free)
        $text = mb_substr($text, 0, 500);

        // Cache translations to avoid repeat API calls for same phrase
        $cacheKey = 'translation:' . md5("{$from}|{$to}|{$text}");

        return Cache::remember($cacheKey, now()->addDays(30), function () use ($text, $from, $to) {
            try {
                $response = Http::timeout(6)->get('https://api.mymemory.translated.net/get', [
                    'q'        => $text,
                    'langpair' => "{$from}|{$to}",
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $translated = $data['responseData']['translatedText'] ?? null;

                    // MyMemory sometimes returns "MYMEMORY WARNING" on overuse
                    if ($translated && !str_starts_with($translated, 'MYMEMORY WARNING')) {
                        return $translated;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('TranslationService error: ' . $e->getMessage());
            }

            return $text; // fallback: return original
        });
    }
}
