<?php

namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Resources\ArticleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete Article')
                ->modalDescription('Are you sure you want to delete this article? This action cannot be undone.'),
        ];
    }

    // Disable editing since articles should be managed by students
    public function mount(int | string $record): void
    {
        abort(403, 'Articles cannot be edited. Students should upload new versions if needed.');
    }
}
