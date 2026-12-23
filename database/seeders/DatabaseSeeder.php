<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['1001', 'Alya Putri', 'alya@example.com', 'X IPA 1'], ['1002', 'Rafi Akbar', 'rafi@example.com', 'X IPA 2'], ['1003', 'Nadia Zahra', 'nadia@example.com', 'XI IPS 1']] as $s) Student::create(['nis' => $s[0], 'name' => $s[1], 'email' => $s[2], 'class_name' => $s[3]]);
    }
}
