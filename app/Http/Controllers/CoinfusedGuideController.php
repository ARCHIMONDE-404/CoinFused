<?php

namespace App\Http\Controllers;

use App\Services\CoinfusedGuideService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class CoinfusedGuideController extends Controller
{
    private const PAGE_CONTEXTS = [
        'dashboard',
        'income.add',
        'income.view',
        'expenses.add',
        'expenses.view',
        'monthly_money',
        'savings',
        'reports',
        'login',
        'register',
        'verification',
        'profile',
        'password_recovery',
        'settings',
    ];

    public function __invoke(Request $request, CoinfusedGuideService $guide): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'page_context' => ['sometimes', 'nullable', 'string', Rule::in(self::PAGE_CONTEXTS)],
        ]);

        try {
            return response()->json($guide->answer(
                $validated['question'],
                $validated['page_context'] ?? null,
            ));
        } catch (Throwable) {
            return response()->json([
                'matched' => false,
                'topic' => null,
                'answer' => 'The Coinfused Guide could not process that question. Please try again.',
                'steps' => [],
                'links' => [],
                'suggestions' => [
                    'How do I add income?',
                    'How do I view my expenses?',
                    'How do I set Monthly Money?',
                ],
            ], 500);
        }
    }
}
