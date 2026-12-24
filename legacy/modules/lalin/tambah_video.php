<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
require_once '../../assets/config.php';

$error = "";
$status = $_GET['status'] ?? '';

// Proses POST sebelum output HTML (admin_header) dicetak
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_verify();
    $lokasi = filter_input(INPUT_POST, 'lokasi', FILTER_SANITIZE_STRING);
    $link_embed = filter_input(INPUT_POST, 'link_embed', FILTER_SANITIZE_URL);

    if (!empty($lokasi) && !empty($link_embed)) {
        $stmt = $koneksi->prepare("INSERT INTO video_cctv (lokasi, link_embed) VALUES (?, ?)");
        $stmt->bind_param("ss", $lokasi, $link_embed);
        if ($stmt->execute()) {
            header("Location: tambah_video.php?status=added");
            exit;
        } else {
            error_log("tambah_video error: " . $stmt->error);
            $error = "Gagal menambahkan video.";
        }
        $stmt->close();
    } else {
        $error = "Harap isi semua kolom.";
    }
}

// Daftar seluruh kamera CCTV untuk grid manajemen
$videos = $koneksi->query("SELECT * FROM video_cctv ORDER BY id ASC");

$page_title  = 'Manajemen Kamera CCTV';
$active_menu = 'lalin-kelola';
include '../../views/layouts/admin_header.php';
?>
<div class="container-fluid">

    <?php if ($status === 'added'): ?>
        <div class="alert alert-success alert-dismissible fade show">Video berhasil ditambahkan. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($status === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show">Video berhasil dihapus. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo e($error); ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Form Tambah Kamera -->
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-camera-video me-2"></i>Tambah Kamera CCTV</h5>
                    <a href="live.php" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Publik
                    </a>
                </div>
                <div class="card-body">
                    <form method="POST" action=""><?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" id="lokasi" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="link_embed" class="form-label">Link Embed Video</label>
                            <input type="url" name="link_embed" id="link_embed" class="form-control" placeholder="https://www.youtube.com/embed/..." required>
                            <div class="form-text">Bisa link YouTube embed, stream .m3u8, atau URL iframe lainnya.</div>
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
                    <h5 class="mb-0"><i class="bi bi-grid-3x3 me-2"></i>Daftar Kamera (<?php echo $videos ? $videos->num_rows : 0; ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if ($videos && $videos->num_rows > 0): ?>
                        <div class="row g-3">
                            <?php while ($video = $videos->fetch_assoc()): ?>
                                <div class="col-md-6">
                                    <div class="border rounded overflow-hidden h-100">
                                        <div class="ratio ratio-16x9 bg-dark">
                                            <iframe src="<?php echo e($video['link_embed']); ?>" title="<?php echo e($video['lokasi']); ?>" allowfullscreen loading="lazy"></iframe>
                                        </div>
                                        <div class="p-2 d-flex justify-content-between align-items-center">
                                            <span class="small fw-semibold text-truncate"><?php echo e($video['lokasi']); ?></span>
                                            <span class="text-nowrap">
                                                <a href="edit_video.php?id=<?php echo (int)$video['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                                <a href="hapus_video.php?id=<?php echo (int)$video['id']; ?>&csrf_token=<?php echo e(csrf_token()); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus kamera ini?')"><i class="bi bi-trash"></i></a>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-4 mb-0">Belum ada kamera CCTV yang didaftarkan.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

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

<?php include '../../views/layouts/admin_footer.php'; ?>
