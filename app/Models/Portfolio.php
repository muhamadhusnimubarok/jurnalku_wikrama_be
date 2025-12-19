<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'student_id',
        'headline',
        'description',
        'image',
        'duration',
        'link'
    ];

     public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
