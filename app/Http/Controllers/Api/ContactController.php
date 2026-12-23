<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ContactInquiryMail;
use App\Models\ContactInquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Store a new contact inquiry submitted via the public API.
     *
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80|min:3',
            'email' => 'required|email|max:120',
            'phone' => 'nullable|string|max:15',
            'service' => 'nullable|string|max:100',
            'budget' => 'nullable|string|max:100',
            'message' => 'required|string|min:10|max:2000',
        ]);

        $validated['ip_address'] = $request->ip();
        $validated['user_agent'] = $request->userAgent();

        $inquiry = ContactInquiry::create($validated);

        // Best-effort email notification; a mail configuration issue must never
        // cause the API submission to fail.
        try {
            $adminEmail = config('anprix.email', config('mail.from.address', 'info@anprix.com'));
            Mail::to($adminEmail)->send(new ContactInquiryMail($inquiry));
        } catch (\Exception $e) {
            Log::error('Failed to send contact inquiry email: '.$e->getMessage(), [
                'inquiry_id' => $inquiry->id,
                'error' => $e,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your message! We will get back to you within 24 hours.',
            'data' => [
                'id' => $inquiry->id,
                'name' => $inquiry->name,
                'email' => $inquiry->email,
                'created_at' => $inquiry->created_at,
            ],
        ], 201);
    }
}
