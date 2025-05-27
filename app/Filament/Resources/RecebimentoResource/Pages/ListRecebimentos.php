<?php

namespace App\Filament\Resources\RecebimentoResource\Pages;

use App\Filament\Resources\RecebimentoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecebimentos extends ListRecords
{
    protected static string $resource = RecebimentoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
