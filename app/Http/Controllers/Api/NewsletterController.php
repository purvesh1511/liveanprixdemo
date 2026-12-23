<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    /**
     * Subscribe an email to the newsletter.
     *
     * @return JsonResponse
     */
    public function subscribe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:120',
        ]);

        $subscriber = NewsletterSubscriber::updateOrCreate(
            ['email' => $validated['email']],
            ['ip_address' => $request->ip(), 'is_active' => true]
        );

        return response()->json([
            'success' => true,
            'message' => $subscriber->wasRecentlyCreated
                ? 'You have been subscribed to our newsletter!'
                : 'You are already subscribed to our newsletter.',
            'data' => [
                'id' => $subscriber->id,
                'email' => $subscriber->email,
                'is_active' => $subscriber->is_active,
                'created_at' => $subscriber->created_at,
            ],
        ], 201);
    }
}
