<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('123');

        for ($i = 1; $i <= 10; $i++) {
            Student::create([
                'nis' => '12309' . str_pad($i, 3, '0', STR_PAD_LEFT),
                // hasil: 12309001, 12309002, ...
                'password' => $password,
                'status' => 'aktif',
                'last_login_at' => now(),
            ]);
        }
    }
}
