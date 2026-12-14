<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseCapacitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::where('code','!=','SE300')->update(['capacity'=>40]);
        Course::where('code','SE300')
        ->update(['capacity'=>3]);
    }
}
