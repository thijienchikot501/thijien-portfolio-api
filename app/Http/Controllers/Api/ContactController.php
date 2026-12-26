<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Http\Resources\ContactResource;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function __construct(
        private readonly ContactService $contactService
    ) {}

    public function store(StoreContactRequest $request): JsonResponse
    {
        try {
            $contact = $this->contactService->store($request->validated());

            if ($contact === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'It looks like you already sent this message recently. Please wait a moment before trying again.',
                ], 429);
            }

            return response()->json([
                'success' => true,
                'message' => 'Thank you — your message has been received. I will get back to you soon.',
                'data' => new ContactResource($contact),
            ], 201);
        } catch (\Throwable $e) {
            Log::error('Contact submission failed', [
                'error' => $e->getMessage(),
                'input' => $request->only(['name', 'email', 'subject']),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while saving your message. Please try again or email me directly.',
            ], 500);
        }
    }
}