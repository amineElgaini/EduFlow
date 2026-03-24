<?php

namespace Database\Seeders;

use App\Models\Interest;
use Illuminate\Database\Seeder;

class InterestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $interests = [
            'Web Development',
            'Data Science',
            'Mobile Development',
            'Machine Learning',
            'Cybersecurity',
            'Cloud Computing',
            'UI/UX Design',
            'Digital Marketing',
            'Game Development',
            'Blockchain'
        ];

        foreach ($interests as $interest) {
            Interest::firstOrCreate(['name' => $interest]);
        }
    }
}
