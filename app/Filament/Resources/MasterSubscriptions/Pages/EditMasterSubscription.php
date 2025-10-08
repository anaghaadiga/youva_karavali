<?php

namespace App\Filament\Resources\MasterSubscriptions\Pages;

use App\Filament\Resources\MasterSubscriptions\MasterSubscriptionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Components\Tab;

class EditMasterSubscription extends EditRecord
{
    protected static string $resource = MasterSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'details' => Tab::make('Subscription Details')
                ->icon('heroicon-o-information-circle'),
            
            'papers' => Tab::make('Papers')
                ->icon('heroicon-o-document-text')
                ->badge($this->record->papers()->count()),
        ];
    }
}
