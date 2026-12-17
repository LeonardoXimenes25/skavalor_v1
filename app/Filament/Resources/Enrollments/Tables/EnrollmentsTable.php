<?php

namespace App\Filament\Resources\Enrollments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EnrollmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->searchable(),
                
                TextColumn::make('student.student_id')
                    ->label('Estudante')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('student.name')
                    ->label('Estudante')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('program.name')
                    ->label('Programa')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('academicPeriod.name')
                    ->label('Tinan Akademiku')
                    ->sortable()
                    ->searchable(),
                    
                TextColumn::make('enrollment_date')
                    ->label('Data Matrikula')
                    ->date('d-M-Y')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('is_active')
                    ->label('Ativu')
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
