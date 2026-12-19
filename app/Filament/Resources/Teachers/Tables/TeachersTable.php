<?php

namespace App\Filament\Resources\Teachers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TeachersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('teacher_id')->label('ID Formador')->sortable()->searchable(),
                TextColumn::make('program_id')->label('ID Programa')->sortable()->searchable(),
                TextColumn::make('name')->label('Naran')->sortable()->searchable(),
                TextColumn::make('gender')->label('Sexu')->sortable(),
                TextColumn::make('enrollement_date')->label('Data Rejistu')->sortable()->date('d-m-Y'),
                TextColumn::make('is_active')->label('Observasaun')->sortable(),
                TextColumn::make('created_at')->label('Data Kria')->sortable()->since(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
