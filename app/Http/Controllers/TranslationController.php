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
     * Body: { "text": "...", "to": "ar" }
     */
    public function translate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:500'],
            'to'   => ['nullable', 'string', 'size:2'],
        ]);

        $locale     = app()->getLocale();
        $targetLang = $validated['to'] ?? ($locale === 'ar' ? 'en' : 'ar');
        $sourceLang = $locale === 'ar' ? 'ar' : 'en';

        $translation = $this->translator->translate($validated['text'], $targetLang, $sourceLang);

        return response()->json([
            'translation' => $translation,
            'source'      => $sourceLang,
            'target'      => $targetLang,
        ]);
    }
}
