<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompetitionResource\Pages;
use App\Models\Competition;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
// use Filament\Infolists\Components\BadgeEntry; // not available in this Filament version


class CompetitionResource extends Resource
{
    protected static ?string $model = Competition::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTrophy;

    protected static ?string $navigationLabel = 'Competitions';

    protected static ?string $modelLabel = 'Competition';

    protected static ?string $pluralModelLabel = 'Competitions';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                            // ->columnSpanFull(),

                        Textarea::make('description')
                            ->rows(4),
                            // ->columnSpanFull(),

                        TextInput::make('type')
                            ->label('Competition Type')
                            ->placeholder('e.g., Essay, Drawing, Story')
                            ->maxLength(100),

                        Select::make('target_role')
                            ->label('Target Role')
                            ->options([
                                'above_puc' => 'Above PUC',
                                'below_puc' => 'Below PUC',
                                'subscriber' => 'Others',
                                'both' => 'All',
                            ])
                            ->required()
                            ->default('both'),

                        DatePicker::make('start_date')
                            ->label('Start Date')
                            // ->beforeOrEqual('end_date')
                            ->required(),

                        DatePicker::make('end_date')
                            ->label('End Date')
                            ->required()
                            ->afterOrEqual('start_date'),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->default('inactive')
                            ->required()
                            ->helperText('Inactive means hidden; activate to make it visible.'),
                
            ]) ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('type')
                    ->searchable()
                    ->sortable()
                    ->badge(),

                BadgeColumn::make('target_role')
                    ->label('Target')
                    ->colors([
                        'primary' => 'above_puc',
                        'success' => 'below_puc',
                        'warning' => 'both',
                        // default => 'gray',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'above_puc' => 'Above PUC',
                        'below_puc' => 'Below PUC',
                        'both' => 'Both',
                    }),

                TextColumn::make('start_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('end_date')
                    ->date()
                    ->sortable(),

                IconColumn::make('status')
                    ->label('Active')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                IconColumn::make('submission_status')
                    ->label('Submissions')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                TextColumn::make('submissions_count')
                    ->label('Submissions')
                    ->counts('submissions')
                    ->badge(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('view_submissions')
                    ->label('View Submissions')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Competition $record): string => route('filament.admin.resources.competitions.submissions', $record))
                    ->color('info'),

                Action::make('toggle_status')
                    ->label(fn (Competition $record): string => $record->status === 'active' ? 'Deactivate' : 'Activate')
                    ->icon(fn (Competition $record): string => $record->status === 'active' ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                    ->color(fn (Competition $record): string => $record->status === 'active' ? 'danger' : 'success')
                    ->action(function (Competition $record) {
                        $record->update([
                            'status' => $record->status === 'active' ? 'inactive' : 'active'
                        ]);
                    })
                    ->requiresConfirmation(),

            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                
                        TextEntry::make('title')
                            ->size('lg')
                            ->weight('bold'),

                        TextEntry::make('description')
                            ->columnSpanFull(),

                        TextEntry::make('type')
                            ->badge(),

                        TextEntry::make('target_role')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'above_puc' => 'Above PUC',
                                'below_puc' => 'Below PUC',
                                'both' => 'Both',
                            }),

                        TextEntry::make('start_date')
                            ->date(),

                        TextEntry::make('end_date')
                            ->date(),

                        IconEntry::make('status')
                            ->label('Active')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('danger'),

                        IconEntry::make('submission_status')
                            ->label('Submissions Open')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('danger'),
                    
                    
            ])->columns(2);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompetitions::route('/'),
            'create' => Pages\CreateCompetition::route('/create'),
            'view' => Pages\ViewCompetition::route('/{record}'),
            'edit' => Pages\EditCompetition::route('/{record}/edit'),
            'submissions' => Pages\ViewCompetitionSubmissions::route('/{record}/submissions'),
        ];
    }
}
