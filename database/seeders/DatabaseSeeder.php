<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Interests first
        $this->call([
            InterestSeeder::class,
        ]);

        // Create a teacher
        User::factory()->create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'role' => 'teacher',
        ]);

        // Create some additional teachers for random course distribution
        User::factory(3)->create(['role' => 'teacher']);

        // Create Courses (depends on teachers and interests)
        $this->call([
            CourseSeeder::class,
        ]);

        // Create a student
        $student = User::factory()->create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'role' => 'student',
        ]);

        // Assign some random interests to the student
        $interests = \App\Models\Interest::all();
        $student->interests()->attach($interests->random(3)->pluck('id'));
    }
}
