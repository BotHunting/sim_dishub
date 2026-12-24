<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Form kontak publik — port dari modules/forms/contact.php.
     * Endpoint AJAX dipakai assets/vendor/php-email-form/validate.js
     * yang mengharapkan body "OK" saat sukses.
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'name.required'    => 'Semua field harus diisi.',
            'subject.required' => 'Semua field harus diisi.',
            'message.required' => 'Semua field harus diisi.',
            'email.required'   => 'Semua field harus diisi.',
            'email.email'      => 'Alamat email tidak valid.',
        ]);

        $receiving_email_address = 'dishubfakfak@mailnesia.com';

        // Strip CRLF agar tidak bisa injeksi header (setara $clean di kode lama)
        $clean = fn ($s) => str_replace(["\r", "\n"], ' ', $s);

        $mail_message = 'From: ' . $clean($validated['name']) . "\n";
        $mail_message .= 'Email: ' . $clean($validated['email']) . "\n";
        $mail_message .= "Message:\n" . $validated['message'];

        try {
            Mail::raw($mail_message, function ($message) use ($receiving_email_address, $clean, $validated) {
                $message->to($receiving_email_address)
                    ->subject($clean($validated['subject']));
            });
        } catch (\Throwable $e) {
            report($e);

            return response('Gagal mengirim email. Silakan coba lagi.', 500);
        }

        return response('OK');
    }
}
