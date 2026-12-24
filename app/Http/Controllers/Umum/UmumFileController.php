<?php

namespace App\Http\Controllers\Umum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Pelayan berkas upload modul umum (templates/anjab, templates/pengelolaan,
 * uploads/anjab di disk public).
 *
 * Padanan view_file.php (folder anjab, wajib login) plus endpoint publik
 * untuk berkas statis yang dulu diakses langsung di bawah docroot lama.
 * Semua akses dibatasi basename + realpath di dalam folder whitelist.
 */
class UmumFileController extends Controller
{
    /** Folder yang boleh disajikan. */
    private const ALLOWED_FOLDERS = ['anjab', 'pengelolaan'];

    /**
     * Direktori root berkas upload modul umum.
     * Urutan kandidat: env UMUM_TEMPLATES_PATH → storage/app/umum/templates
     * → folder templates milik repo lama (sim_dishub/modules/umum/templates).
     */
    public static function templatesBase(): ?string
    {
        $candidates = array_filter([
            env('UMUM_TEMPLATES_PATH'),
            storage_path('app/umum/templates'),
            base_path('../sim_dishub/modules/umum/templates'),
        ]);

        foreach ($candidates as $dir) {
            if (is_dir($dir)) {
                return $dir;
            }
        }

        return null;
    }

    /** view_file.php — sajikan PDF anjab (wajib login via route middleware). */
    public function viewFile(Request $request): BinaryFileResponse
    {
        $real = $this->resolveFile('anjab', (string) $request->query('file', ''));
        abort_if($real === null, 404, 'File tidak ditemukan.');

        return response()->file($real, [
            'Content-Type'              => 'application/pdf',
            'Content-Disposition'       => 'inline; filename="' . basename($real) . '"',
            'Content-Transfer-Encoding' => 'binary',
            'Accept-Ranges'             => 'bytes',
        ]);
    }

    /**
     * Sajikan berkas dari folder whitelist (anjab/pengelolaan) secara publik —
     * setara file statis di bawah docroot lama.
     */
    public function templateFile(string $folder, string $file): BinaryFileResponse
    {
        $real = $this->resolveFile($folder, $file);
        abort_if($real === null, 404, 'File tidak ditemukan.');

        return response()->file($real, [
            'Content-Disposition' => 'inline; filename="' . basename($real) . '"',
        ]);
    }

    /**
     * Resolve nama file ke path absolut yang dijamin berada di dalam salah
     * satu direktori kandidat untuk folder tsb. Tolak traversal & karakter
     * mencurigakan.
     *
     * Kandidat per folder:
     *  - <templatesBase>/<folder>          (templates lama / env override)
     *  - storage/app/public/uploads/<folder> (upload baru via disk public,
     *    mis. alur upload anjab Umum\Admin\FileController)
     */
    private function resolveFile(string $folder, string $name): ?string
    {
        if (! in_array($folder, self::ALLOWED_FOLDERS, true)) {
            return null;
        }

        $name = basename($name);
        if ($name === '' || ! preg_match('/^[\w.\- ]+$/u', $name)) {
            return null;
        }

        foreach ($this->candidateDirs($folder) as $dir) {
            $baseReal = realpath($dir);
            if ($baseReal === false) {
                continue;
            }

            $real = realpath($dir . DIRECTORY_SEPARATOR . $name);
            if ($real === false || ! is_file($real)) {
                continue;
            }

            $prefix = $baseReal . DIRECTORY_SEPARATOR;
            if ($real !== $baseReal && ! str_starts_with($real, $prefix)) {
                continue;
            }

            return $real;
        }

        return null;
    }

    /** @return array<int, string> */
    private function candidateDirs(string $folder): array
    {
        $dirs = [];
        $base = self::templatesBase();
        if ($base !== null) {
            $dirs[] = $base . DIRECTORY_SEPARATOR . $folder;
        }
        $dirs[] = storage_path('app/public/uploads/' . $folder);

        return $dirs;
    }
}
