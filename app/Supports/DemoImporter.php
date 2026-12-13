<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use ZipArchive;

class DemoImporter
{
    private const ALLOWED_EXT = [
        'html', 'css', 'js', 'json', 'png', 'jpg', 'jpeg',
        'gif', 'webp', 'svg', 'woff', 'woff2', 'ttf',
    ];

    public static function apply(array $data): array
    {
        $upload = $data['demo_zip'] ?? null;
        unset($data['demo_zip']);

        if (! $upload) {
            return $data;
        }

        $zipPath = Storage::disk('local')->path($upload);
        $target = public_path("demos/{$data['slug']}");

        [$html, $css, $js] = self::extract($zipPath, $target);

        $data['code_html'] = $html;
        $data['code_css'] = $css;
        $data['code_js'] = $js;

        Storage::disk('local')->delete($upload);

        return $data;
    }

    private static function extract(string $zipPath, string $target): array
    {
        $zip = new ZipArchive();

        if ($zip->open($zipPath) !== true) {
            throw ValidationException::withMessages(['demo_zip' => 'File ZIP tidak bisa dibuka.']);
        }

        $names = [];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);

            if (str_ends_with($name, '/')) {
                continue;
            }

            if (str_contains($name, '..') || str_starts_with($name, '/') || str_contains($name, '\\')) {
                $zip->close();
                throw ValidationException::withMessages(['demo_zip' => "Path tidak aman di dalam ZIP: {$name}"]);
            }

            if (! in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), self::ALLOWED_EXT, true)) {
                $zip->close();
                throw ValidationException::withMessages(['demo_zip' => "Jenis file tidak diizinkan: {$name}"]);
            }

            $names[] = $name;
        }

        if (! in_array('index.html', $names, true)) {
            $zip->close();
            throw ValidationException::withMessages([
                'demo_zip' => 'ZIP harus berisi index.html langsung di root. Jangan zip folder-nya, tapi file-file di dalamnya.',
            ]);
        }

        File::deleteDirectory($target);
        File::makeDirectory($target, 0755, true);
        $zip->extractTo($target, $names);
        $zip->close();

        return [
            File::get("{$target}/index.html"),
            self::readFirst($target, ['styles.css', 'style.css']),
            self::readFirst($target, ['script.js']),
        ];
    }

    private static function readFirst(string $dir, array $files): ?string
    {
        foreach ($files as $file) {
            if (File::exists("{$dir}/{$file}")) {
                return File::get("{$dir}/{$file}");
            }
        }

        return null;
    }
}