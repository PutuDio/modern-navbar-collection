<?php

namespace Database\Seeders;

use App\Models\Navbar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class NavbarSeeder extends Seeder
{
    public function run(): void
    {
        $folders = File::directories(public_path('demos'));
        $slugs = [];

        foreach ($folders as $folder) {
            $slug = basename($folder);
            $cardPath = "{$folder}/card.json";

            if (! File::exists($cardPath)) {
                $this->command->warn("Lewati {$slug}: card.json tidak ada");
                continue;
            }

            $card = json_decode(File::get($cardPath), true);
            [$html, $css, $js] = $this->extractCode("{$folder}/NAVBAR_CODE.md");

            Navbar::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $card['title'] ?? $slug,
                    'category' => $card['category'] ?? 'uncategorized',
                    'category_label' => $card['categoryLabel'] ?? null,
                    'tech' => $card['tech'] ?? null,
                    'description_short' => $card['descriptionShort'] ?? null,
                    'description_long' => $card['descriptionLong'] ?? null,
                    'keywords' => $card['keywords'] ?? [],
                    'code_html' => $html,
                    'code_css' => $css,
                    'code_js' => $js,
                    'order' => $card['order'] ?? 0,
                    'is_featured' => $card['featured'] ?? false,
                    'is_published' => true,
                ]
            );

            $slugs[] = $slug;
        }

        // Komponen yang ada di database tapi foldernya sudah tidak ada: nonaktifkan
        Navbar::whereNotIn('slug', $slugs)->update(['is_published' => false]);
    }

    /**
     * Mengambil blok kode html, css, dan js dari NAVBAR_CODE.md.
     */
    private function extractCode(string $path): array
    {
        if (! File::exists($path)) {
            return [null, null, null];
        }

        $content = File::get($path);
        $result = [];

        foreach (['html', 'css', 'javascript|js'] as $lang) {
            preg_match("/```(?:{$lang})\s*\n(.*?)```/is", $content, $match);
            $result[] = isset($match[1]) ? trim($match[1]) : null;
        }

        return $result;
    }
}