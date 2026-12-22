<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AttendanceStatus;

class AttendanceStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AttendanceStatus::create(['name' => '勤務外']);
        AttendanceStatus::create(['name' => '出勤中']);
        AttendanceStatus::create(['name' => '休憩中']);
        AttendanceStatus::create(['name' => '退勤済']);
    }
}
