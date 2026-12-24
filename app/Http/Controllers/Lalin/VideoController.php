<?php

namespace App\Http\Controllers\Lalin;

use App\Http\Controllers\Controller;
use App\Models\VideoCctv;
use App\Services\AuditService;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    /**
     * Halaman manajemen kamera CCTV — padanan tambah_video.php.
     * URL kanonis: /lalin/cctv (sidebar admin). /lalin/tambah_video -> redirect.
     */
    public function index()
    {
        return view('lalin.cctv', [
            'videos' => VideoCctv::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateVideo($request);

        $video = new VideoCctv();
        $video->lokasi = $data['lokasi'];
        $video->link_embed = $data['link_embed'];
        $video->save();

        AuditService::log('lalin', 'tambah', 'video_cctv', $video->id, "Tambah kamera CCTV: {$video->lokasi}");

        return redirect()->route('lalin.cctv')->with('status', 'added');
    }

    public function edit(Request $request)
    {
        $video = VideoCctv::find((int) $request->query('id'));

        if (! $video) {
            return redirect()->route('lalin.cctv');
        }

        return view('lalin.edit', ['video' => $video]);
    }

    public function update(Request $request)
    {
        $video = VideoCctv::find((int) $request->query('id'));

        if (! $video) {
            return redirect()->route('lalin.cctv');
        }

        $data = $this->validateVideo($request);

        $video->lokasi = $data['lokasi'];
        $video->link_embed = $data['link_embed'];
        $video->save();

        AuditService::log('lalin', 'edit', 'video_cctv', $video->id, "Edit kamera CCTV: {$video->lokasi}");

        return redirect()->route('lalin.cctv');
    }

    /**
     * Padanan hapus_video.php — GET /lalin/hapus_video?id=&csrf_token=
     * CSRF diverifikasi manual via hash_equals karena metode lama memakai GET.
     */
    public function destroy(Request $request)
    {
        $id = (int) $request->query('id');
        $token = (string) $request->query('csrf_token', '');

        if (! $id || $token === '' || ! hash_equals(csrf_token(), $token)) {
            return redirect()->route('lalin.cctv');
        }

        $video = VideoCctv::find($id);
        if ($video) {
            $lokasi = $video->lokasi;
            $video->delete();
            AuditService::log('lalin', 'hapus', 'video_cctv', $id, "Hapus kamera CCTV: {$lokasi}");
        }

        return redirect()->route('lalin.cctv')->with('status', 'deleted');
    }

    /**
     * Padanan proses_edit_embed.php — di kode lama belum diimplementasikan
     * (hanya set pesan sesi + redirect). Dipertahankan apa adanya.
     */
    public function updateEmbed(Request $request)
    {
        $request->validate([
            'index' => ['nullable', 'string', 'max:255'],
            'link'  => ['nullable', 'string', 'max:2048'],
        ]);

        return redirect()
            ->route('lalin.live')
            ->with('pesan', 'Link berhasil diperbarui.');
    }

    private function validateVideo(Request $request): array
    {
        return $request->validate([
            // Hanya izinkan embed http/https (YouTube, .m3u8, iframe eksternal)
            'lokasi'      => ['required', 'string', 'max:255'],
            'link_embed'  => ['required', 'string', 'max:2048', 'regex:#^https?://#i'],
        ]);
    }
}
