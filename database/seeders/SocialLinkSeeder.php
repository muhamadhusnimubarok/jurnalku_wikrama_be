<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use App\Models\Student;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Student::all() as $student) {
            SocialLink::create([
                'student_id' => $student->id,
                'platform' => 'github',
                'url' => 'https://github.com/student' . $student->id,
            ]);
        }
    }
}
