<?php

namespace App\Filament\Resources\Teachers\Schemas;

use App\Models\Program;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('teacher_id')->label('ID Formador'),
                Select::make('program_id')
                    ->options(Program::query()->pluck('name', 'id')),

                TextInput::make('name')->label('Naran'),
                Select::make('gender')
                ->label('Sexu')
                ->options([
                    'male' => 'Mane',
                    'female' => 'Feto',
                ]),
                DatePicker::make('enrollement_date')->label('Data Rejistu'),
                Toggle::make('is_active')->label('Observasaun'),
            ]);
    }
}
