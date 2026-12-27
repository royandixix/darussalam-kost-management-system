<?php

namespace App\Filament\Resources\KostRules\Pages;

use App\Filament\Resources\KostRules\KostRuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageKostRules extends ManageRecords
{
    protected static string $resource = KostRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Aturan')
                ->modalHeading('Tambah Aturan Kos'),
        ];
    }
}
