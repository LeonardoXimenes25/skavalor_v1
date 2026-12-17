<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

#[Fillable(['name'])]
class Program extends Model
{
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class);
    }
    
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function getColorAttribute(): string
    {
        return match ($this->id) {
            1 => 'info',
            2 => 'success',
            3 => 'warning',
            4 => 'danger',
            default => 'gray',
        };
    }
}
