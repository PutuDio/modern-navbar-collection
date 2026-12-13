<?php

namespace Tests\Feature;

use App\Filament\Resources\Navbars\Pages\CreateNavbar;
use App\Filament\Resources\Navbars\Pages\EditNavbar;
use App\Models\Navbar;
use App\Models\User;
use App\Support\DemoImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;
use ZipArchive;

class NavbarDemoUploadTest extends TestCase
{
    use RefreshDatabase;

    private array $createdDemoDirs = [];

    protected function tearDown(): void
    {
        foreach ($this->createdDemoDirs as $dir) {
            File::deleteDirectory($dir);
        }

        parent::tearDown();
    }

    public function test_demo_importer_supports_root_files_and_single_wrapper_folder(): void
    {
        Storage::fake('local');

        $zipPath = Storage::disk('local')->path('tmp-demos/nested.zip');
        File::ensureDirectoryExists(dirname($zipPath));

        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addEmptyDir('Adaptive navbar');
        $zip->addFromString('Adaptive navbar/index.html', '<h1>Nested</h1>');
        $zip->addFromString('Adaptive navbar/styles.css', 'body { color: red; }');
        $zip->addFromString('Adaptive navbar/script.js', 'console.log(1);');
        $zip->addFromString('__MACOSX/Adaptive navbar/._index.html', 'junk');
        $zip->close();

        $slug = 'test-nested-' . uniqid();
        $this->createdDemoDirs[] = public_path("demos/{$slug}");

        $result = DemoImporter::apply([
            'slug' => $slug,
            'demo_zip' => 'tmp-demos/nested.zip',
        ]);

        $this->assertArrayNotHasKey('demo_zip', $result);
        $this->assertSame('<h1>Nested</h1>', $result['code_html']);
        $this->assertSame('body { color: red; }', $result['code_css']);
        $this->assertSame('console.log(1);', $result['code_js']);
        $this->assertFileExists(public_path("demos/{$slug}/index.html"));
        $this->assertFileExists(public_path("demos/{$slug}/styles.css"));
        $this->assertFileExists(public_path("demos/{$slug}/script.js"));
        Storage::disk('local')->assertMissing('tmp-demos/nested.zip');
    }

    public function test_demo_importer_throws_validation_error_with_filament_data_prefix(): void
    {
        Storage::fake('local');

        $zipPath = Storage::disk('local')->path('tmp-demos/missing-index.zip');
        File::ensureDirectoryExists(dirname($zipPath));

        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('styles.css', 'body {}');
        $zip->close();

        $slug = 'test-invalid-' . uniqid();
        $this->createdDemoDirs[] = public_path("demos/{$slug}");

        try {
            DemoImporter::apply([
                'slug' => $slug,
                'demo_zip' => 'tmp-demos/missing-index.zip',
            ]);
            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('data.demo_zip', $e->errors());
        }
    }

    public function test_filament_create_and_edit_save_nested_zip_and_surface_errors(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $this->actingAs($user);

        $slug = 'test-adaptive-navbar-' . uniqid();
        $this->createdDemoDirs[] = public_path("demos/{$slug}");

        $tmpZip = tempnam(sys_get_temp_dir(), 'navzip');
        $zip = new ZipArchive();
        $zip->open($tmpZip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('Adaptive navbar/index.html', '<nav>Adaptive</nav>');
        $zip->addFromString('Adaptive navbar/styles.css', 'nav { display: flex; }');
        $zip->addFromString('Adaptive navbar/script.js', 'console.log("ok");');
        $zip->close();

        $uploadedZip = UploadedFile::fake()->createWithContent(
            'Adaptive navbar.zip',
            file_get_contents($tmpZip),
        );

        Livewire::test(CreateNavbar::class)
            ->fillForm([
                'title' => 'Adaptive Navbar',
                'slug' => $slug,
                'category' => 'floating-island',
                'preview_mode' => 'desktop',
                'preview_width' => 1280,
                'preview_height' => 800,
            ])
            ->set('data.demo_zip', $uploadedZip)
            ->call('create')
            ->assertHasNoFormErrors();

        $navbar = Navbar::where('slug', $slug)->first();
        $this->assertNotNull($navbar);
        $this->assertSame('<nav>Adaptive</nav>', $navbar->code_html);
        $this->assertSame('nav { display: flex; }', $navbar->code_css);
        $this->assertSame('console.log("ok");', $navbar->code_js);
        $this->assertFileExists(public_path("demos/{$slug}/index.html"));

        // Now verify invalid ZIP surfaces validation error on demo_zip in EditNavbar
        $badTmpZip = tempnam(sys_get_temp_dir(), 'badzip');
        $badZip = new ZipArchive();
        $badZip->open($badTmpZip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $badZip->addFromString('styles.css', 'body {}');
        $badZip->close();

        $badUploaded = UploadedFile::fake()->createWithContent(
            'bad.zip',
            file_get_contents($badTmpZip),
        );

        Livewire::test(EditNavbar::class, ['record' => $navbar->getKey()])
            ->set('data.demo_zip', $badUploaded)
            ->call('save')
            ->assertHasFormErrors(['demo_zip']);

        @unlink($tmpZip);
        @unlink($badTmpZip);
    }
}
