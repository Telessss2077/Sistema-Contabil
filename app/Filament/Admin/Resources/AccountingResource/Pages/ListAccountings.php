<?php

namespace App\Filament\Admin\Resources\AccountingResource\Pages;

use App\Filament\Admin\Resources\AccountingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAccountings extends ListRecords
{
    protected static string $resource = AccountingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
