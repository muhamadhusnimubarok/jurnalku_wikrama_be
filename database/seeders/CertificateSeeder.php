<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Student;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Student::all() as $student) {
            Certificate::create([
                'student_id' => $student->id,
                'name' => 'Sertifikat Backend',
                'description' => 'Pelatihan Laravel',
                'file_url' => 'uploads/certificates/dummy.pdf',
            ]);
        }
    }
}
