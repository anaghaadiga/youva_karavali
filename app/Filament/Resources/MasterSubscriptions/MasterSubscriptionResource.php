<?php

namespace App\Filament\Resources\MasterSubscriptions;

use App\Filament\Resources\MasterSubscriptions\Pages\CreateMasterSubscription;
use App\Filament\Resources\MasterSubscriptions\Pages\EditMasterSubscription;
use App\Filament\Resources\MasterSubscriptions\Pages\ListMasterSubscriptions;
use App\Filament\Resources\MasterSubscriptions\Schemas\MasterSubscriptionForm;
use App\Filament\Resources\MasterSubscriptions\Tables\MasterSubscriptionsTable;
use App\Models\MasterSubscription;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MasterSubscriptionResource extends Resource
{
    protected static ?string $model = MasterSubscription::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyRupee;

    protected static ?string $navigationLabel = 'Master Subscriptions';

    protected static ?string $modelLabel = 'Master Subscription';

    protected static ?string $pluralModelLabel = 'Master Subscriptions';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return MasterSubscriptionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MasterSubscriptionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\SubscriptionPapersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMasterSubscriptions::route('/'),
            'create' => CreateMasterSubscription::route('/create'),
            'edit' => EditMasterSubscription::route('/{record}/edit'),
        ];
    }
}
