<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Student::all() as $student) {
            Document::create([
                'student_id' => $student->id,
                'type' => 'cv',
                'file_url' => 'uploads/documents/cv_dummy.pdf',
            ]);
        }
    }
}
