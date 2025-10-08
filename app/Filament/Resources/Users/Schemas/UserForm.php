<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\CheckboxList;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->password()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state)),
                TextInput::make('phone')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('referral_code')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('status')
                    ->options(['active' => 'active', 'inactive' => 'inactive'])
                    ->required()
                    ->default('active'),
                CheckboxList::make('roles')
                    ->label('User Roles')
                    ->relationship('roles', 'name')
                    ->options(Role::all()->pluck('name', 'id'))
                    ->columns(2)
                    ->required(),
            ]);
    }
}
