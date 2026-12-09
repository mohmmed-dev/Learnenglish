<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * POST {locale}/carts — Save a phrase to the user's flashcard deck
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phrase'        => ['required', 'string', 'max:600'],
            'translation'   => ['nullable', 'string', 'max:800'],
            'lesson_id'     => ['nullable', 'integer', 'exists:lessons,id'],
            'context'       => ['nullable', 'string', 'max:600'],
            'source_locale' => ['nullable', 'string', 'in:en,ar,es,pt'],
            'target_locale' => ['nullable', 'string', 'in:en,ar,es,pt'],
        ]);

        $locale       = app()->getLocale();
        $sourceLocale = $validated['source_locale'] ?? 'en';
        $targetLocale = $validated['target_locale'] ?? ($locale === 'en' ? 'ar' : $locale);

        // Prevent duplicate phrase per user (same phrase + same target locale)
        $existing = Cart::where('user_id', auth()->id())
            ->where('phrase', $validated['phrase'])
            ->where('target_locale', $targetLocale)
            ->first();

        if ($existing) {
            return response()->json([
                'status'  => 'duplicate',
                'message' => __('Already in your flashcards!'),
                'cart'    => $existing,
            ], 200);
        }

        $cart = Cart::create([
            'user_id'       => auth()->id(),
            'lesson_id'     => $validated['lesson_id'] ?? null,
            'phrase'        => $validated['phrase'],
            'translation'   => $validated['translation'] ?? null,
            'source_locale' => $sourceLocale,
            'target_locale' => $targetLocale,
            'context'       => $validated['context'] ?? null,
        ]);

        return response()->json([
            'status'  => 'saved',
            'message' => __('Saved to Flashcards!'),
            'cart'    => $cart,
        ], 201);
    }

    /**
     * DELETE {locale}/carts/{cart} — Remove a flashcard
     */
    public function destroy(Cart $cart): JsonResponse
    {
        abort_if($cart->user_id !== auth()->id(), 403);

        $cart->delete();

        return response()->json(['status' => 'deleted']);
    }

    /**
     * GET {locale}/my-flashcards — The flashcards review page (renders Livewire)
     */
    public function index()
    {
        return view('carts.index');
    }
}
