<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Interest;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = User::where('role', 'teacher')->get();

        if ($teachers->isEmpty()) {
            return;
        }

        $interests = Interest::all();

        foreach ($teachers as $teacher) {
            $courses = [
                [
                    'title' => 'Introduction to ' . $interests->random()->name,
                    'description' => 'A comprehensive guide for beginners.',
                    'price' => rand(20, 100),
                ],
                [
                    'title' => 'Advanced ' . $interests->random()->name,
                    'description' => 'Mastering the complex topics.',
                    'price' => rand(100, 200),
                ]
            ];

            foreach ($courses as $courseData) {
                $course = Course::create(array_merge($courseData, ['teacher_id' => $teacher->id]));
                
                // Attach 1-3 random interests
                $randomInterests = $interests->random(rand(1, 3))->pluck('id');
                $course->interests()->attach($randomInterests);
            }
        }
    }
}
