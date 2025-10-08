<?php

namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Resources\ArticleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    // Disable create page since students upload articles, not admins
    public function mount(): void
    {
        abort(403, 'Articles can only be uploaded by students.');
    }
}
