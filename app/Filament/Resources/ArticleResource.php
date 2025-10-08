<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocument;

    protected static ?string $navigationLabel = 'Articles';

    protected static ?string $modelLabel = 'Article';

    protected static ?string $pluralModelLabel = 'Articles';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                \Filament\Forms\Components\Section::make('Article Information')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        
                        Textarea::make('description')
                            ->maxLength(1000)
                            ->columnSpanFull(),
                        
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabled(), // Admin shouldn't be able to change the user
                        
                        DateTimePicker::make('uploaded_date')
                            ->required()
                            ->disabled(), // Admin shouldn't be able to change the upload date
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(fn ($state, $rowLoop): string => (string) $rowLoop->iteration),
                
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(50),
                
                TextColumn::make('user.name')
                    ->label('Name')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),
                
                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                
                TextColumn::make('user.roles.name')
                    ->label('Role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'above_puc' => 'success',
                        'below_puc' => 'warning',
                        default => 'info',
                    }),
                
                // TextColumn::make('file_type')
                //     ->label('File Type')
                //     ->badge()
                //     ->color(fn (?Article $record): string => $record && $record->isPdf() ? 'danger' : 'info')
                //     ->formatStateUsing(fn (?Article $record): string => $record && $record->isPdf() ? 'PDF' : 'Image'),
                
                // TextColumn::make('file_size')
                //     ->label('File Size')
                //     ->sortable(),
                
                TextColumn::make('uploaded_date')
                    ->label('Upload Date')
                    ->date()
                    ->sortable(),
                
                ImageColumn::make('file_path')
                    ->label('Preview')
                    ->circular()
                    ->size(40)
                    ->visible(fn (?Article $record): bool => $record && !$record->isPdf()),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'name', fn (\Illuminate\Database\Eloquent\Builder $query) => $query->whereHas('roles', fn ($q) => $q->whereIn('name', ['above_puc', 'below_puc','subscriber'])))
                    ->searchable()
                    ->preload()
                    ->label('Name'),
                
                \Filament\Tables\Filters\SelectFilter::make('file_type')
                    ->options([
                        'pdf' => 'PDF Files',
                        'image' => 'Image Files',
                    ])
                    ->query(function (\Illuminate\Database\Eloquent\Builder $query, array $data): \Illuminate\Database\Eloquent\Builder {
                        return match ($data['value'] ?? null) {
                            'pdf' => $query->where('file_path', 'like', '%.pdf'),
                            'image' => $query->where(function ($q) {
                                $q->where('file_path', 'like', '%.jpg')
                                  ->orWhere('file_path', 'like', '%.jpeg')
                                  ->orWhere('file_path', 'like', '%.png');
                            }),
                            default => $query,
                        };
                    }),
                
                \Filament\Tables\Filters\Filter::make('uploaded_date')
                    ->form([
                            \Filament\Forms\Components\DatePicker::make('from')
                                ->label('From Date'),
                               
                            \Filament\Forms\Components\DatePicker::make('until')
                                ->label('Until Date')
                    ])
                    ->query(function (\Illuminate\Database\Eloquent\Builder $query, array $data): \Illuminate\Database\Eloquent\Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (\Illuminate\Database\Eloquent\Builder $query, $date): \Illuminate\Database\Eloquent\Builder => $query->whereDate('uploaded_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (\Illuminate\Database\Eloquent\Builder $query, $date): \Illuminate\Database\Eloquent\Builder => $query->whereDate('uploaded_date', '<=', $date),
                            );
                    }),
                
            ],layout: FiltersLayout::AboveContent)
            ->actions([
                // Action::make('view')
                //     ->label('View Details')
                //     ->icon('heroicon-o-eye')
                //     ->color('info')
                //     ->infolist([
                //         TextEntry::make('title')
                //             ->label('Title')
                //             ->weight('bold')
                //             ->size('lg'),
                        
                //         TextEntry::make('description')
                //             ->label('Description')
                //             ->columnSpanFull(),
                        
                //         TextEntry::make('user.name')
                //             ->label('Student Name')
                //             ->weight('medium'),
                        
                //         TextEntry::make('user.email')
                //             ->label('Student Email')
                //             ->copyable(),
                        
                //         TextEntry::make('user.phone')
                //             ->label('Student Phone')
                //             ->placeholder('Not provided'),
                        
                //         TextEntry::make('user.roles.name')
                //             ->label('Student Role')
                //             ->badge()
                //             ->color(fn (string $state): string => match ($state) {
                //                 'above_puc' => 'success',
                //                 'below_puc' => 'warning',
                //                 default => 'gray',
                //             }),
                        
                //         TextEntry::make('file_type')
                //             ->label('File Type')
                //             ->badge()
                //             ->color(fn (?Article $record): string => $record && $record->isPdf() ? 'danger' : 'info')
                //             ->formatStateUsing(fn (?Article $record): string => $record && $record->isPdf() ? 'PDF Document' : 'Image File'),
                        
                //         TextEntry::make('file_size')
                //             ->label('File Size'),
                        
                //         TextEntry::make('uploaded_date')
                //             ->label('Upload Date')
                //             ->dateTime(),
                        
                //         ImageEntry::make('file_path')
                //             ->label('File Preview')
                //             ->height(200)
                //             ->visible(fn (?Article $record): bool => $record && !$record->isPdf()),
                //     ]),
                
                Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function (Article $record) {
                        if (!\Storage::disk('public')->exists($record->file_path)) {
                            \Filament\Notifications\Notification::make()
                                ->title('File not found')
                                ->danger()
                                ->send();
                            return;
                        }
                
                        // Sanitize name and email for file system & headers
                        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $record->user->name);
                        $safeEmail = preg_replace('/[^A-Za-z0-9_\-]/', '_', $record->user->email);
                
                        $fileName = $safeName . '_' . $safeEmail . '.' . $record->file_extension;
                
                        // Use Laravel's response()->download for safe headers
                        return response()->download(
                            \Storage::disk('public')->path($record->file_path),
                            $fileName,
                            [
                                'Content-Type' => \Storage::disk('public')->mimeType($record->file_path),
                            ]
                        );
                    }),
                
                DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete Article')
                    ->modalDescription('Are you sure you want to delete this article? This action cannot be undone.')
                    ->modalSubmitActionLabel('Yes, delete it'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->requiresConfirmation(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('uploaded_date', 'desc');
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
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'view' => Pages\ViewArticle::route('/{record}'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                \Illuminate\Database\Eloquent\SoftDeletingScope::class,
            ]);
    }
}