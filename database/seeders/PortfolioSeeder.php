<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\Student;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Student::all() as $student) {
            Portfolio::create([
                'student_id' => $student->id,
                'headline' => 'Aplikasi Laravel',
                'description' => 'Project backend Laravel API',
                'image' => 'uploads/portfolios/dummy.png',
                'duration' => '3 bulan',
                'link' => 'https://github.com/example',
            ]);
        }
    }
}
