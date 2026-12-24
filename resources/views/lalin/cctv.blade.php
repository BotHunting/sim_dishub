@extends('layouts.admin', ['activeMenu' => 'lalin-kelola', 'breadcrumb' => 'Kelola Kamera CCTV'])

@section('title', 'Manajemen Kamera CCTV')

@section('content')
<div class="container-fluid">

    @if (session('status') === 'added')
        <div class="alert alert-success alert-dismissible fade show">Video berhasil ditambahkan. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @elseif (session('status') === 'deleted')
        <div class="alert alert-success alert-dismissible fade show">Video berhasil dihapus. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            {{ $errors->first() }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Form Tambah Kamera -->
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-camera-video me-2"></i>Tambah Kamera CCTV</h5>
                    <a href="{{ url('/lalin/live') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Publik
                    </a>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('lalin.video.store') }}">@csrf
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" id="lokasi" class="form-control" value="{{ old('lokasi') }}" required>
                            @error('lokasi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="link_embed" class="form-label">Link Embed Video</label>
                            <input type="url" name="link_embed" id="link_embed" class="form-control" placeholder="https://www.youtube.com/embed/..." value="{{ old('link_embed') }}" required>
                            <div class="form-text">Bisa link YouTube embed, stream .m3u8, atau URL iframe lainnya.</div>
                            @error('link_embed')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Preview Video</label>
                            <div id="video-preview" class="ratio ratio-16x9 border rounded bg-light"></div>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i> Simpan Kamera</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Daftar Kamera CCTV -->
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-grid-3x3 me-2"></i>Daftar Kamera ({{ $videos->count() }})</h5>
                </div>
                <div class="card-body">
                    @if ($videos->isNotEmpty())
                        <div class="row g-3">
                            @foreach($videos as $video)
                                <div class="col-md-6">
                                    <div class="border rounded overflow-hidden h-100">
                                        <div class="ratio ratio-16x9 bg-dark">
                                            <iframe src="{{ $video->link_embed }}" title="{{ $video->lokasi }}" allowfullscreen loading="lazy"></iframe>
                                        </div>
                                        <div class="p-2 d-flex justify-content-between align-items-center">
                                            <span class="small fw-semibold text-truncate">{{ $video->lokasi }}</span>
                                            <span class="text-nowrap">
                                                <a href="{{ url('/lalin/edit_video?id=' . $video->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                                <form method="POST" action="{{ url('/lalin/hapus_video') }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kamera ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="id" value="{{ $video->id }}">
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-4 mb-0">Belum ada kamera CCTV yang didaftarkan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
<script>
    function updatePreview() {
        const url = document.getElementById('link_embed').value;
        const preview = document.getElementById('video-preview');

        if (!url) {
            preview.innerHTML = '';
            return;
        }

        if (url.includes("youtube.com") || url.includes("youtu.be")) {
            preview.innerHTML = `<iframe src="${url.replace('watch?v=', 'embed/')}" frameborder="0" allowfullscreen class="w-100 h-100"></iframe>`;
        } else if (url.endsWith(".m3u8")) {
            preview.innerHTML = `<video id="hls-video" controls autoplay class="w-100 h-100"></video>`;
            const videoElement = document.getElementById('hls-video');
            if (Hls.isSupported()) {
                const hls = new Hls();
                hls.loadSource(url);
                hls.attachMedia(videoElement);
                hls.on(Hls.Events.MANIFEST_PARSED, function () { videoElement.play(); });
            } else if (videoElement.canPlayType('application/vnd.apple.mpegurl')) {
                videoElement.src = url;
            }
        } else {
            preview.innerHTML = `<iframe src="${url}" frameborder="0" allowfullscreen class="w-100 h-100"></iframe>`;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        updatePreview();
        document.getElementById('link_embed').addEventListener('input', updatePreview);
    });
</script>
@endpush
