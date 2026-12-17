<?php

namespace App\Filament\Resources\AcademicPeriods\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AcademicPeriodsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('academicYear.name')
                    ->label('Tinan Akademiku')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('name')
                    ->label('Periudu Akademiku')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('start_date')
                    ->label('Data Inisiu')
                    ->date('d-M-Y')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('end_date')
                    ->label('Data Remata')
                    ->date('d-M-Y')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('is_active')
                    ->label('Observasaun')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
