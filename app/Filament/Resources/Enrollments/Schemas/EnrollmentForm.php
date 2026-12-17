<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use App\Models\AcademicPeriod;
use App\Models\Program;
use App\Models\Student;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('academic_period_id')
                    ->label('Tinan Akademiku')
                    ->options(AcademicPeriod::query()->pluck('name', 'id'))
                    ->required(),

                Select::make('student_id')
                    ->label('Estudante')
                    ->options(Student::query()->pluck('name', 'id'))
                    ->required(),

                Select::make('program_id')
                    ->label('Programa')
                    ->options(Program::query()->pluck('name', 'id'))
                    ->required(),

                DatePicker::make('enrollment_date')
                    ->label('Data Matrikula')
                    ->required(),

                Toggle::make('is_active')
                    ->label('Ativu'),
            ]);
    }
}
