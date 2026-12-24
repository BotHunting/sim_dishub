<?php

namespace App\Http\Controllers\Lalin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Port dari process_contact.php — form kontak halaman /lalin/kontak.
     * Mengirim email notifikasi ke alamat Dishub (MAIL_MAILER=log di dev).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email:rfc', 'max:255'],
            'subjek' => ['required', 'string', 'max:255'],
            'pesan'  => ['required', 'string', 'max:5000'],
        ]);

        // Strip CRLF agar tidak bisa injeksi header email (Reply-To)
        $emailClean = str_replace(["\r", "\n"], '', $validated['email']);

        $body = "Nama: {$validated['nama']}\n"
            . "Email: {$validated['email']}\n"
            . "Subjek: {$validated['subjek']}\n\n"
            . "Pesan:\n{$validated['pesan']}";

        $message = 'Terima kasih atas pesan Anda. Kami akan segera menghubungi Anda.';

        try {
            Mail::raw($body, function ($mail) use ($validated, $emailClean) {
                $mail->to('dishubfakfak.lalulintas@gmail.com')
                    ->subject('Pesan dari Kontak ATCS')
                    ->replyTo($emailClean);
            });
        } catch (\Throwable $e) {
            report($e);
            $message = 'Maaf, terjadi kesalahan saat mengirim pesan. Silahkan coba lagi nanti.';
        }

        return redirect()
            ->route('lalin.kontak')
            ->with('message', $message);
    }
}
