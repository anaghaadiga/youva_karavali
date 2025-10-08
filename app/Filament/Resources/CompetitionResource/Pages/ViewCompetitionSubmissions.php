<?php

namespace App\Filament\Resources\CompetitionResource\Pages;

use App\Filament\Resources\CompetitionResource;
use App\Models\Competition;
use App\Models\CompetitionSubmission;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
// use Filament\Tables\Actions\Action;
use Filament\Actions\DeleteAction;;
use Filament\Actions\Action;

class ViewCompetitionSubmissions extends ListRecords implements HasTable
{
    use InteractsWithTable;

    protected static string $resource = CompetitionResource::class;

    public Competition $competition;

    public function mount(): void
    {
        // Get the competition record from the route parameter
        $recordId = request()->route('record');
        $this->competition = $this->resolveRecord($recordId);
    }

    protected function resolveRecord(int|string $key): Competition
    {
        return static::getResource()::resolveRecordRouteBinding($key);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(CompetitionSubmission::query()->where('competition_id', $this->competition->id))
            ->columns([
                TextColumn::make('user.name')
                    ->label('Student Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('file_name')
                    ->label('File Name')
                    ->getStateUsing(fn (CompetitionSubmission $record): string => $record->file_name),

                BadgeColumn::make('file_type')
                    ->label('File Type')
                    ->colors([
                        'primary' => 'pdf',
                        'success' => 'image',
                        'warning' => 'document',
                    ]),

                TextColumn::make('formatted_file_size')
                    ->label('File Size')
                    ->getStateUsing(fn (CompetitionSubmission $record): string => $record->formatted_file_size),

                TextColumn::make('submitted_date')
                    ->label('Submitted Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Uploaded At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function (CompetitionSubmission $record) {
                        if ($record->fileExists()) {
                            $filePath = storage_path('app/public/' . $record->file_path);
                            $fileName = basename($record->file_path);
                            return response()->download($filePath, $fileName);
                        } else {
                            \Filament\Notifications\Notification::make()
                                ->title('File not found')
                                ->body('The submission file could not be found at: ' . $record->file_path)
                                ->danger()
                                ->send();
                        }
                    }),

                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    protected function getHeaderActions(): array
    {
        return [
            // Actions\Action::make('back')
            //     ->label('Back to Competition')
            //     ->icon('heroicon-o-arrow-left')
            //     ->url(fn (): string => static::getResource()::getUrl('view', ['record' => $this->competition])),
        ];
    }
}