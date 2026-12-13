<?php

namespace App\Filament\Resources\Navbars\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NavbarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Utama')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('slug')
                            ->label('Slug (nama folder demo)')
                            ->helperText('Huruf, angka, dan tanda hubung saja. Contoh: velocita-navbar')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->rules(['alpha_dash'])
                            ->maxLength(255),

                        TextInput::make('category')
                            ->label('Kategori')
                            ->helperText('Contoh: floating-island, sidebar, dock')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('category_label')
                            ->label('Label Kategori')
                            ->maxLength(255),

                        TextInput::make('tech')
                            ->label('Teknologi')
                            ->placeholder('HTML · CSS · JS')
                            ->maxLength(255),

                        Select::make('preview_mode')
                            ->label('Tampilan preview')
                            ->options([
                                'desktop' => 'Desktop (navbar atas, dock, island)',
                                'mobile' => 'Mobile (sidebar / menu hamburger)',
                            ])
                            ->default('desktop')
                            ->required(),

                        TextInput::make('preview_width')
                            ->label('Lebar area preview (px)')
                            ->helperText('Hanya untuk Desktop. Kecilkan untuk memotong sisi kosong. Contoh: 1000')
                            ->numeric()
                            ->default(1280)
                            ->required(),

                        TextInput::make('preview_height')
                            ->label('Tinggi area preview (px)')
                            ->helperText('Hanya untuk Desktop. Navbar atas: 300–400. Dock di bawah: 800.')
                            ->numeric()
                            ->default(800)
                            ->required(),

                        TextInput::make('order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0)
                            ->dehydrateStateUsing(fn ($state): int => filled($state) ? (int) $state : 0),

                        Toggle::make('is_featured')
                            ->label('Featured'),

                        Toggle::make('is_published')
                            ->label('Tampilkan di katalog')
                            ->default(true),
                    ]),

                Section::make('File Demo')
                    ->description('Upload ZIP berisi index.html, styles.css, dan script.js (langsung di root ZIP atau di dalam 1 folder). Sistem akan menyalin file dan mengisi kode otomatis.')
                    ->schema([
                        FileUpload::make('demo_zip')
                            ->label('ZIP demo')
                            ->disk('local')
                            ->directory('tmp-demos')
                            ->acceptedFileTypes([
                                'application/zip',
                                'application/x-zip-compressed',
                                'application/octet-stream',
                            ])
                            ->maxSize(10240)
                            ->helperText('Saat edit, kosongkan jika tidak ingin mengganti demo.'),
                    ]),

                Section::make('Deskripsi & Kata Kunci')
                    ->schema([
                        Textarea::make('description_short')
                            ->label('Deskripsi singkat')
                            ->rows(2),

                        Textarea::make('description_long')
                            ->label('Deskripsi lengkap')
                            ->rows(4),

                        TagsInput::make('keywords')
                            ->label('Kata kunci')
                            ->helperText('Ketik lalu tekan Enter'),
                    ]),

                Section::make('Kode')
                    ->description('Terisi otomatis dari ZIP. Bisa juga diedit manual.')
                    ->schema([
                        Textarea::make('code_html')->label('HTML')->rows(10),
                        Textarea::make('code_css')->label('CSS')->rows(10),
                        Textarea::make('code_js')->label('JavaScript')->rows(10),
                    ]),
            ]);
    }
}