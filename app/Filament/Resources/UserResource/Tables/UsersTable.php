<?php

namespace App\Filament\Resources\UserResource\Tables;

use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\EditAction;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),

                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),

                TextColumn::make('roles.name')
                    ->label('الأدوار')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('phone')->searchable(),

                TextColumn::make('email_verified_at')->dateTime()->sortable(),

                TextColumn::make('two_factor_confirmed_at')->dateTime()->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(), // هنا أضفنا الحذف

            ]);
    }
}
