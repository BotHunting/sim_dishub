@extends('layouts.admin', ['activeMenu' => 'lalin-kelola', 'breadcrumb' => 'Edit Video CCTV'])

@section('title', 'Edit Video CCTV')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Video CCTV</h5>
                    <a href="{{ url('/lalin/cctv') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <form method="POST" action="{{ route('lalin.video.update', ['id' => $video->id]) }}">
                    @csrf
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                        @endif
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="lokasi" class="form-label fw-semibold">Lokasi</label>
                                <input type="text" name="lokasi" id="lokasi" class="form-control"
                                    value="{{ old('lokasi', $video->lokasi) }}" required>
                                @error('lokasi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="link_embed" class="form-label fw-semibold">Link Embed Video</label>
                                <input type="url" name="link_embed" id="link_embed" class="form-control"
                                    value="{{ old('link_embed', $video->link_embed) }}"
                                    placeholder="https://www.youtube.com/embed/..." required>
                                <div class="form-text">Bisa berupa link YouTube embed, link .m3u8, atau URL blob/iframe lainnya.</div>
                                @error('link_embed')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Preview Video</label>
                                <div id="video-preview" class="ratio ratio-16x9 border rounded bg-light"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Perbarui</button>
                        <a href="{{ url('/lalin/cctv') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg me-1"></i>Batal</a>
                    </div>
                </form>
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
        let videoElement;

        if (!url) {
            preview.innerHTML = '';
            return;
        }

        if (url.includes("youtube.com") || url.includes("youtu.be")) {
            preview.innerHTML = `<iframe class="embed-responsive-item" src="${url.replace('watch?v=', 'embed/')}" frameborder="0" allowfullscreen></iframe>`;
        } else if (url.endsWith(".m3u8")) {
            preview.innerHTML = `<video id="hls-video" controls autoplay class="w-100 h-100"></video>`;
            videoElement = document.getElementById('hls-video');
            if (Hls.isSupported()) {
                var hls = new Hls();
                hls.loadSource(url);
                hls.attachMedia(videoElement);
                hls.on(Hls.Events.MANIFEST_PARSED, function () {
                    videoElement.play();
                });
            } else if (videoElement.canPlayType('application/vnd.apple.mpegurl')) {
                videoElement.src = url;
                videoElement.addEventListener('loadedmetadata', function () {
                    videoElement.play();
                });
            }
        } else {
            preview.innerHTML = `<iframe class="embed-responsive-item" src="${url}" frameborder="0" allowfullscreen></iframe>`;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        updatePreview();
        document.getElementById('link_embed').addEventListener('input', updatePreview);
    });
</script>
@endpush
