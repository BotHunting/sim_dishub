<?php

namespace App\Http\Controllers\Terminal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TerminalContactController extends Controller
{
    /**
     * Endpoint form kontak publik (AJAX).
     * Port dari modules/terminal/forms/contact.php — pengganti PHP_Email_Form.
     * Publik: tidak memerlukan login.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $to = env('TERMINAL_CONTACT_EMAIL', config('mail.from.address'));

        $body = "From: {$validated['name']} <{$validated['email']}>\n"
            . "Email: {$validated['email']}\n"
            . "Subject: " . ($validated['subject'] ?? '(tanpa subjek)') . "\n\n"
            . $validated['message'];

        try {
            Mail::raw($body, function ($message) use ($to, $validated) {
                $message->to($to)
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject('[Kontak Terminal] ' . ($validated['subject'] ?: $validated['name']));
            });
        } catch (\Throwable $e) {
            report($e);
            return response('Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.', 500);
        }

        return response('Thank you for contacting us! We will get back to you as soon as possible.');
    }
}
