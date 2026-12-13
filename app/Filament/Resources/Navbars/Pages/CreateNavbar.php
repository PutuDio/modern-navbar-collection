<?php

namespace App\Filament\Resources\Navbars\Pages;

use App\Filament\Resources\Navbars\NavbarResource;
use App\Support\DemoImporter;
use Filament\Resources\Pages\CreateRecord;

class CreateNavbar extends CreateRecord
{
    protected static string $resource = NavbarResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return DemoImporter::apply($data);
    }
}