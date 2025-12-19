<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'student_id','name','description','file_url'
    ];
        public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
