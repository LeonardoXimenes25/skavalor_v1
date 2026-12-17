<?php

namespace App\Filament\Resources\Students\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportHeaderAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->searchable(),
                    
                TextColumn::make('student_id')
                    ->label('ID Estudante')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('name')
                    ->label('Naran')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('gender')
                    ->label('Sexu')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('programs.name')
                    ->label('Programa')
                    ->badge()
                    ->color(fn ($state, $record) =>
                        $record->programs->firstWhere('name', $state)?->color ?? 'gray'
                    )
                    ->sortable()
                    ->searchable(),

                TextColumn::make('address')
                    ->label('Hela Fatin')
                    ->sortable()
                    ->searchable()
                    ->default('dadus mamuk'),

                TextColumn::make('phone_number')
                    ->label('Nu. Telefone')
                    ->sortable()
                    ->searchable()
                    ->default('dadus mamuk'),

                TextColumn::make('enrollment_date')
                    ->label('Data Rejistu')
                    ->date('d-m-Y')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Data Kria')
                    ->date('d-m-Y')
                    ->sortable()
                    ->since()
            ])
            ->headerActions([
                FilamentExportHeaderAction::make('export')
            ])
            ->filters([
                SelectFilter::make('programs')
                    ->relationship('programs', 'name')
                    ->preload()
            ])
            ->recordActions([
                EditAction::make()->label('Edita'),

                DeleteAction::make()->label('Apaga')
                    ->successNotification(
                    Notification::make()
                            ->success()
                            ->title('Apaga dadus')
                            ->body('Dadus estudante susesu apaga.'),
                            )
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ;
    }
}
