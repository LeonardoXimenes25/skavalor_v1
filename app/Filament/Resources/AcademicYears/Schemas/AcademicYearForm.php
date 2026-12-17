<?php

namespace App\Filament\Resources\AcademicYears\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AcademicYearForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Tinan Akademiku')
                    ->required(),

                DatePicker::make('start_date')
                    ->label('Data Inisiu')
                    ->required(),

                DatePicker::make('end_date')
                    ->label('Data Remata')
                    ->required(),

                Toggle::make('is_active')
                    ->label('Observasaun')
                    ->required(),
            ]);
    }
}
