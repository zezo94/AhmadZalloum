<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessage;
use App\Services\ActivityLogger;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required','string','max:255'],
            'email'   => ['required','string','email','max:255'],
            'phone'   => ['nullable','regex:/^\+[1-9]\d{7,14}$/'], // E.164
            'message' => ['required','string','max:2000'],
        ], [
            'phone.regex' => 'Phone must be in international format, e.g. +9627XXXXXXXX',
        ]);

        $to = config('mail.contact_to') ?? env('CONTACT_TO') ?? env('MAIL_FROM_ADDRESS');

        try {
            Mail::to($to)->send(new ContactMessage($data));
        } catch (\Throwable $e) {
            return back()->withErrors(['email' => 'Failed to send email: '.$e->getMessage()])->withInput();
        }

        try {
            if (class_exists(ActivityLogger::class)) {
                ActivityLogger::log([
                    'user_id'    => $request->user()?->id,   // يدعم الضيف (null)
                    'action'     => 'contact',
                    'message'    => 'Contact form submitted',
                    'properties' => [
                        'name'  => $data['name'],
                        'email' => $data['email'],
                        'phone' => $data['phone'] ?? null,
                        // ممكن تضيف meta مفيدة:
                        'referer' => $request->headers->get('referer'),
                    ],
                    'is_api'     => false,
                    'path'       => $request->path(),
                    'method'     => $request->getMethod(),
                    'status'     => 200,
                ]);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', 'Your message has been sent. Thank you!');
    }
}
