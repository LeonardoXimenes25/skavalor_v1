<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Students\StudentResource;
use App\Models\Student;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StudentStat extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            // Stat::make('Total Estudante Komputador',
            //         Student::whereHas('programs', function ($query) {
            //             $query->where('id', '1');
            //         })->count()
            //     )->url(StudentResource::getUrl('index')),

            // Stat::make('Total Estudante English',
            //         Student::whereHas('programs', function ($query) {
            //             $query->where('id', '2');
            //         })->count()
            //     )->url(StudentResource::getUrl('index')),

            // Stat::make('Total Estudante Korea',
            //         Student::whereHas('programs', function ($query) {
            //             $query->where('id', '3');
            //         })->count()
            //     ),

            // Stat::make('Total Estudante Ekivalensia',
            //         Student::whereHas('programs', function ($query) {
            //             $query->where('id', '4');
            //         })->count()
            //     ),
        ];
    }
}
