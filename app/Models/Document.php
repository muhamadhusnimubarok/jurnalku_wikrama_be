<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'student_id',
        'type',
        'file_url',
    ];
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
