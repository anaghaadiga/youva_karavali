<?php

namespace App\Filament\Resources\MasterSubscriptions\Pages;

use App\Filament\Resources\MasterSubscriptions\MasterSubscriptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMasterSubscriptions extends ListRecords
{
    protected static string $resource = MasterSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
