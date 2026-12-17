<?php

namespace App\Filament\Resources\Certificates\Schemas;

use App\Models\Program;
use App\Models\Student;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->label('Naran')
                    ->options(Student::query()->pluck('name', 'id'))
                    ->searchable(),

                Select::make('program_id')
                    ->label('Programa')
                    ->options(Program::query()->pluck('name', 'id'))
                    ->searchable(),
                    
                DatePicker::make('issued_date')
                    ->label('Data Sai')
                    ->required(),
            ]);
    }
}
