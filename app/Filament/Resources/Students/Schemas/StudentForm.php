<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasaun Estudante ')
                    ->schema([
                        TextInput::make('student_id')
                            ->label('ID Estudante')
                            ->placeholder('Prenxe ID Estudante')
                            ->required(),
                        ])
                        ->columnSpanFull(),
                        
                Section::make('Informasaun Pessoal')
                    ->schema([
                        TextInput::make('name')
                            ->label('Naran')
                            ->placeholder('Prenxe Naran Estudante')
                            ->required(),

                        Select::make('gender')
                            ->label('Sexu')
                            ->options([
                                'male' => 'Mane',
                                'female' => 'Feto',
                            ])
                            ->required(),

                        TextInput::make('place_of_birth')
                            ->placeholder('Prenxe Fatin Moris')
                            ->label('Fatin Moris'),
        
                        DatePicker::make('date_of_birth')
                            ->label('Data Moris'),
        
                        TextInput::make('phone_number')
                            ->placeholder('Prenxe Nu. Telemovel')
                            ->label('Nu. Telemovel'),
        
                        TextInput::make('address')
                            ->placeholder('Prenxe Hela Fatin')
                            ->label('Hela Fatin'),
                ])
                ->columns(2)
                ->columnSpanFull(),


                Select::make('programs')
                    ->label('Programa')
                    ->relationship('programs', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->required(),

                    
                TextInput::make('education')
                    ->placeholder('Prenxe Nivel Edukasaun')
                    ->label('Nivel Edukasaun'),

                DatePicker::make('enrollment_date')
                    ->label('Data Matricula'),
            ]);
    }
}
