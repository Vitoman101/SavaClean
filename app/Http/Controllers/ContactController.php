<?php

namespace App\Http\Controllers;

use App\Notifications\ContactFormSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
            'honeypot' => 'nullable|size:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if ($request->filled('honeypot')) {
            return back()->with('success', 'Thank you for your message. We will get back to you soon.');
        }

        try {
            Notification::route('mail', 'viktor.lekic@savaclean.com')
                ->notify(new ContactFormSubmission(
                    $request->name,
                    $request->email,
                    $request->subject,
                    $request->message
                ));

            return back()->with('success', 'Thank you for your message. We will get back to you soon.');
        } catch (\Exception $e) {
            Log::error('Contact form error: ' . $e->getMessage());
            return back()->with('error', 'Sorry, there was an error sending your message. Please try again.');
        }
    }
}
