<?php

namespace App\Filament\Resources\AcademicPeriods\Schemas;

use App\Models\AcademicYear;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AcademicPeriodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('academic_year_id')
                    ->label('Tinan Akademiku')
                    ->options(AcademicYear::query()->pluck('name', 'id'))
                    ->searchable(),
                    
                TextInput::make('name')
                    ->label('Periudu Akademiku')
                    ->required(),

                DatePicker::make('start_date')
                    ->label('Data Inisiu')
                    ->required(),

                DatePicker::make('end_date')    
                    ->label('Data Remata')
                    ->required(),  
            ]);
    }
}
