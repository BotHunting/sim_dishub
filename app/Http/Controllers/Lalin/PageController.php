<?php

namespace App\Http\Controllers\Lalin;

use App\Http\Controllers\Controller;
use App\Models\VideoCctv;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('lalin.index', [
            'total_cctv' => VideoCctv::count(),
        ]);
    }

    public function live(Request $request)
    {
        // Port logika hapus inline di live.php lama (?hapus=<id>&csrf_token=<token>)
        if ($request->user() && $request->filled('hapus') && is_numeric($request->query('hapus'))) {
            $token = (string) $request->query('csrf_token', '');
            if ($token !== '' && hash_equals(csrf_token(), $token)) {
                $video = VideoCctv::find((int) $request->query('hapus'));
                if ($video) {
                    $id = $video->id;
                    $video->delete();
                    \App\Services\AuditService::log('lalin', 'hapus', 'video_cctv', $id, 'Hapus video CCTV via halaman live');
                    return redirect()->route('lalin.live')->with('status', 'Video berhasil dihapus.');
                }
            }
        }

        return view('lalin.live', [
            'videos' => VideoCctv::orderBy('id')->get(),
        ]);
    }

    public function layanan()
    {
        return view('lalin.layanan');
    }

    public function kontak(Request $request)
    {
        return view('lalin.kontak', [
            'message' => session('message') ?? $request->query('message', ''),
        ]);
    }

    public function tentangAtcs()
    {
        return view('lalin.tentang_atcs');
    }
}
