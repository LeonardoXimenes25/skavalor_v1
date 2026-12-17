<?php

namespace App\Models;

use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'academic_year_id',
    'name',
    'start_date',
    'end_date',
])]

class AcademicPeriod extends Model
{
    public function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function enrollments():  HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}   
