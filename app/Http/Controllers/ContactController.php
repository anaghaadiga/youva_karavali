<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:120'],
            'email' => ['required','email','max:190'],
            'message' => ['required','string','max:2000'],
        ], [], [
            'message' => 'Message',
        ]);

        // ✅ Rename message to avoid conflict with $message in mail views
        $validated['user_message'] = $validated['message'];
        unset($validated['message']);

        try {
            // ✅ Define $toAddress before using it
            $toAddress = env('MAIL_TO_ADDRESS', config('mail.from.address'));

            Mail::send('emails.contact', $validated, function ($m) use ($validated, $toAddress) {
                $fromAddress = config('mail.from.address');
                $fromName = config('mail.from.name');

                if (!empty($fromAddress)) {
                    $m->from($fromAddress, $fromName);
                }

                $m->to($toAddress);
                $m->replyTo($validated['email'], $validated['name']);
                $m->subject('New contact form message from ' . $validated['name']);
            });
        } catch (\Throwable $e) {
            Log::error('Mail send failed: ' . $e->getMessage());
            return back()->withErrors(['contact_form' => 'Could not send message. Please try again.']);
        }

        return back()->with('contact_success', 'Thank you! Your message has been sent.');
    }
}


