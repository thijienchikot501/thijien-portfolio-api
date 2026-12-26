<?php

namespace App\Services;

use App\Mail\ContactAcknowledged;
use App\Mail\ContactReceived;
use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    /**
     * Store a validated contact submission.
     *
     * - Duplicate guard: same email + subject within 1 hour is rejected
     * - After saving, dispatches two emails:
     *     1. ContactReceived → notification to portfolio owner
     *     2. ContactAcknowledged → auto-reply to visitor
     *
     * Email failures are logged but do NOT abort the request —
     * the contact is still saved. This keeps the API resilient.
     */
    public function store(array $data): ?Contact
    {
        // Duplicate guard: reject same email + subject within 1 hour
        $recent = Contact::where('email', $data['email'])
            ->where('subject', $data['subject'])
            ->where('created_at', '>', now()->subHour())
            ->exists();

        if ($recent) {
            Log::info('Duplicate contact submission suppressed', [
                'email' => $data['email'],
                'subject' => $data['subject'],
            ]);
            return null;
        }

        // Persist the submission
        $contact = Contact::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'new',
        ]);

        // Dispatch emails — non-blocking, failures logged only
        $this->dispatchNotifications($contact);

        return $contact;
    }

    /**
     * Send notification + acknowledgement emails.
     *
     * Failures are caught and logged — they never prevent the
     * contact from being saved or the API from returning 201.
     */
    private function dispatchNotifications(Contact $contact): void
    {
        // 1. Notify portfolio owner
        $recipient = config('mail.contact_recipient');
        if ($recipient) {
            try {
                Mail::to($recipient)->send(new ContactReceived($contact));
            } catch (\Throwable $e) {
                Log::error('ContactReceived email failed', [
                    'contact_id' => $contact->id,
                    'recipient' => $recipient,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // 2. Acknowledge to visitor
        try {
            Mail::to($contact->email)->send(new ContactAcknowledged($contact));
        } catch (\Throwable $e) {
            Log::error('ContactAcknowledged email failed', [
                'contact_id' => $contact->id,
                'recipient' => $contact->email,
                'error' => $e->getMessage(),
            ]);
        }
    }
}