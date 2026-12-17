<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;


#[Fillable(['teacher_id', 'name', 'gender', 'enrollement_date', 'is_active'])]
class Teacher extends Model
{
   public function casts(): array
   {
        return [
            'enrollement_date' => 'date',
            'is_active' => 'boolean'
        ];
   }
}
