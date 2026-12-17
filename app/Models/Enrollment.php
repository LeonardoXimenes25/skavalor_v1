<?php

namespace App\Models;

use App\Models\Student;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'student_id',
    'academic_period_id',
    'program_id',
    'enrollment_date',
    'status',
])]

class Enrollment extends Model
{
    public function casts(): array
    {
        return [
            'enrollment_date' => 'date',
        ];
    }

    // relationships with student, academic year, and program
    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
