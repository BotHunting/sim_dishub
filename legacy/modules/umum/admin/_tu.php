<?php
/**
 * Helper tampilan bersama modul Tata Usaha (admin).
 * Include setelah header.php/footer tersedia.
 */

if (!function_exists('tu_badge')) {
    /** Badge status konsisten Admin Workspace. */
    function tu_badge(?string $status): string
    {
        $s = strtolower(trim((string)$status));
        $map = [
            'pending' => 'warning', 'draft' => 'warning', 'belum dikembalikan' => 'warning',
            'diproses' => 'info', 'sent' => 'info', 'dalam proses' => 'info', 'progress' => 'info',
            'approved' => 'success', 'selesai' => 'success', 'disetujui' => 'success',
            'dikembalikan' => 'success', 'baik' => 'success', 'hadir' => 'success',
            'rejected' => 'danger', 'ditolak' => 'danger', 'rusak' => 'danger', 'rusak berat' => 'danger',
            'cancelled' => 'secondary', 'batal' => 'secondary',
        ];
        $cls = $map[$s] ?? 'secondary';
        return '<span class="badge bg-' . $cls . '">' . e($status) . '</span>';
    }
}

if (!function_exists('tu_aksi_hapus')) {
    /**
     * Handler hapus terpadu untuk halaman daftar TU.
     * Panggil setelah config.php di-include, sebelum query/output:
     *   tu_aksi_hapus('nama_tabel', 'halaman_ini.php');
     * Link hapus: halaman_ini.php?aksi=hapus&id=X&csrf_token=...
     */
    function tu_aksi_hapus(string $tabel, string $tujuan): void
    {
        if (($_GET['aksi'] ?? '') !== 'hapus') {
            return;
        }
        csrf_verify_request();
        global $koneksi;
        $id = (int)($_GET['id'] ?? 0);
        $ok = false;
        if ($id > 0) {
            $stmt = $koneksi->prepare("DELETE FROM `{$tabel}` WHERE id = ?");
            $stmt->bind_param('i', $id);
            $ok = (bool)$stmt->execute();
            $stmt->close();
            if ($ok && function_exists('sim_audit_log')) {
                sim_audit_log($koneksi, 'umum', 'hapus', $tabel, $id, 'Hapus data ' . $tabel);
            }
        }
        $_SESSION['flash_' . ($ok ? 'success' : 'error')] = $ok
            ? 'Data berhasil dihapus.'
            : 'Gagal menghapus data.';
        header('Location: ' . $tujuan);
        exit;
    }
}

if (!function_exists('tu_cari_script')) {
    /** JS pencarian instan untuk tabel (filter baris real-time tanpa reload). */
    function tu_cari_script(string $input_id, string $table_id): void
    {
        ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById(<?= json_encode($input_id) ?>);
    var rows = document.querySelectorAll('#<?= $table_id ?> tbody tr[data-teks]');
    if (!input) return;
    input.addEventListener('input', function () {
        var q = input.value.toLowerCase();
        rows.forEach(function (tr) {
            tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : '';
        });
    });
});
</script>
        <?php
    }
}
