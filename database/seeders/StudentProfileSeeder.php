<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\StudentProfile;
use Illuminate\Database\Seeder;

class StudentProfileSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Student::all() as $student) {
            StudentProfile::create([
                'student_id' => $student->id,
                'full_name' => 'Siswa ' . $student->nis,
                'rombel' => 'RPL X-1',
                'rayon' => 'Ciawi',
                'jurusan' => 'Rekayasa Perangkat Lunak',
            ]);
        }
    }
}
