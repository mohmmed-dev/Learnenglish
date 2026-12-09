<?php

namespace App\Http\Controllers;

use App\Services\TranslationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function __construct(private readonly TranslationService $translator) {}

    /**
     * POST {locale}/translate
     * Body: { "text": "...", "to": "ar|en|es|pt", "from": "en|ar|es|pt" }
     */
    public function translate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:500'],
            'to'   => ['nullable', 'string', 'in:en,ar,es,pt'],
            'from' => ['nullable', 'string', 'in:en,ar,es,pt'],
        ]);

        $locale     = app()->getLocale();
        $sourceLang = $validated['from'] ?? 'en';
        $targetLang = $validated['to'] ?? ($locale === 'en' ? 'ar' : $locale);

        if ($sourceLang === $targetLang) {
            $targetLang = $sourceLang === 'en' ? 'ar' : 'en';
        }

        $translation = $this->translator->translate($validated['text'], $targetLang, $sourceLang);

        return response()->json([
            'translation' => $translation,
            'source'      => $sourceLang,
            'target'      => $targetLang,
        ]);
    }
}
