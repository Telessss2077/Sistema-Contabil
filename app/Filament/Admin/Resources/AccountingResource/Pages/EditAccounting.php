<?php

namespace App\Filament\Admin\Resources\AccountingResource\Pages;

use App\Filament\Admin\Resources\AccountingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAccounting extends EditRecord
{
    protected static string $resource = AccountingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
