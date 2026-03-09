<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Experience;
use Illuminate\Support\Facades\Schema;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        // Only try to truncate if the table actually exists
        if (Schema::hasTable('experiences')) {
            Experience::truncate();
        }

        // Student Assistant Role
        Experience::create([
            'position' => 'Student Assistant',
            'company' => 'University of St. La Salle',
            'location' => 'Bacolod City',
            'duration' => '2023 – Current',
            'description' => 'Serving as a Student Assistant at USLS, balancing academic commitments while supporting university operations and gaining professional administrative experience.',
            'is_current' => true
        ]);

        // Batch Council Role
        Experience::create([
            'position' => '3rd Year Batch Council',
            'company' => 'College of Computing Studies',
            'location' => 'University of St. La Salle',
            'duration' => 'A.Y. 2025 – 2026',
            'description' => 'Serving as a student leader for the College of Computing Studies, representing the 3rd-year batch and organizing college-wide initiatives.',
            'is_current' => true
        ]);
    }
}