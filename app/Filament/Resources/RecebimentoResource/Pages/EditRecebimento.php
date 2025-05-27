<?php

namespace App\Filament\Resources\RecebimentoResource\Pages;

use App\Filament\Resources\RecebimentoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRecebimento extends EditRecord
{
    protected static string $resource = RecebimentoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
