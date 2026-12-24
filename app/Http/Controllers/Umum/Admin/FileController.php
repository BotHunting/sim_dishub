<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FileController extends Controller
{
    private const ANJAB_DIR = 'uploads/anjab';
    private const ANJAB_URL = 'assets/uploads/anjab';

    // ── Upload PDF anjab jabatan (upload_file.php) ───────────────────────
    public function uploadFile(Request $request)
    {
        $id = (int) $request->input('id', 0);
        if ($id <= 0) {
            return redirect('/umum/admin/jabatan');
        }

        $jabatan = Jabatan::find($id);
        if (! $jabatan) {
            return redirect('/umum/admin/jabatan');
        }

        $error = '';
        $file  = $request->file('file_pdf');
        if ($file && $file->isValid()) {
            // Validasi: hanya PDF, maks 5MB
            if ($file->getClientOriginalExtension() !== 'pdf' || $file->getMimeType() !== 'application/pdf') {
                $error = 'Upload gagal. Pastikan file PDF (maks 5MB) dan tidak korup.';
            } elseif ($file->getSize() > 5242880) {
                $error = 'Upload gagal. Pastikan file PDF (maks 5MB) dan tidak korup.';
            } else {
                $namaFile = Str::random(40) . '.pdf';
                $file->storeAs(self::ANJAB_DIR, $namaFile, 'public');
                $jabatan->anjab = $namaFile;
                $jabatan->save();

                AuditService::log('umum', 'upload', 'jabatan', $id, 'Upload file anjab jabatan');
                session()->flash('success', 'File berhasil diunggah.');
            }
        } else {
            $error = 'Tidak ada file yang diunggah atau terjadi kesalahan upload.';
        }

        if ($error !== '') {
            session()->flash('error', $error);
        }

        return redirect('/umum/admin/edit-jabatan?id=' . $id);
    }

    // ── Serve file anjab (view_file.php) ─────────────────────────────────
    public function viewFile(Request $request): BinaryFileResponse|string
    {
        $fileName = basename((string) $request->query('file', ''));
        if ($fileName === '' || ! preg_match('/^[\w.\- ]+$/', $fileName)) {
            abort(400, 'Nama file tidak valid.');
        }

        $base = realpath(public_path(self::ANJAB_URL));
        $real = $base ? realpath($base . DIRECTORY_SEPARATOR . $fileName) : false;

        if ($real === false || $base === false || ! str_starts_with($real, $base . DIRECTORY_SEPARATOR) && $real !== $base) {
            abort(404, 'File tidak ditemukan.');
        }

        if (! is_file($real)) {
            abort(404, 'File tidak ditemukan.');
        }

        return response()->file($real, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Content-Transfer-Encoding' => 'binary',
            'Accept-Ranges'       => 'bytes',
        ]);
    }
}
