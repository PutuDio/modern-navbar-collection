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

    public static function apply(array $data, bool $isNew = false): array
    {
        $upload = $data['demo_zip'] ?? null;
        unset($data['demo_zip']);
    
        if (is_array($upload)) {
            $upload = reset($upload) ?: null;
        }
    
        if (! $upload) {
            if ($isNew) {
                throw ValidationException::withMessages([
                    'data.demo_zip' => 'Navbar baru wajib punya ZIP demo.',
                ]);
            }
        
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
            throw ValidationException::withMessages(['data.demo_zip' => 'File ZIP tidak bisa dibuka.']);
        }

        $entries = [];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);

            if (str_ends_with($name, '/')) {
                continue;
            }

            if (str_contains($name, '..') || str_starts_with($name, '/') || str_contains($name, '\\')) {
                $zip->close();
                throw ValidationException::withMessages(['data.demo_zip' => "Path tidak aman di dalam ZIP: {$name}"]);
            }

            if (self::isSystemJunk($name)) {
                continue;
            }

            if (! in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), self::ALLOWED_EXT, true)) {
                $zip->close();
                throw ValidationException::withMessages(['data.demo_zip' => "Jenis file tidak diizinkan: {$name}"]);
            }

            $entries[$name] = $i;
        }

        $prefix = self::detectRootPrefix(array_keys($entries));

        if (! array_key_exists("{$prefix}index.html", $entries)) {
            $zip->close();
            throw ValidationException::withMessages([
                'data.demo_zip' => 'ZIP harus berisi index.html (di root ZIP atau di dalam satu folder utama).',
            ]);
        }

        File::deleteDirectory($target);
        File::makeDirectory($target, 0755, true);

        foreach ($entries as $name => $index) {
            $relative = $prefix !== '' ? substr($name, strlen($prefix)) : $name;
            $content = $zip->getFromIndex($index);

            if ($content === false) {
                $zip->close();
                File::deleteDirectory($target);
                throw ValidationException::withMessages(['data.demo_zip' => "Gagal membaca file di dalam ZIP: {$name}"]);
            }

            $destination = "{$target}/{$relative}";
            File::ensureDirectoryExists(dirname($destination));
            File::put($destination, $content);
        }

        $zip->close();

        return [
            File::get("{$target}/index.html"),
            self::readFirst($target, ['styles.css', 'style.css']),
            self::readFirst($target, ['script.js']),
        ];
    }

    private static function isSystemJunk(string $name): bool
    {
        return str_starts_with($name, '__MACOSX/')
            || in_array(basename($name), ['.DS_Store', 'Thumbs.db'], true);
    }

    private static function detectRootPrefix(array $names): string
    {
        if (in_array('index.html', $names, true) || $names === []) {
            return '';
        }

        $roots = [];

        foreach ($names as $name) {
            $slashPos = strpos($name, '/');
            if ($slashPos === false) {
                return '';
            }
            $roots[substr($name, 0, $slashPos)] = true;
        }

        if (count($roots) !== 1) {
            return '';
        }

        $root = array_key_first($roots);

        return in_array("{$root}/index.html", $names, true) ? "{$root}/" : '';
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