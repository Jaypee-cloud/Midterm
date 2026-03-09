<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        Skill::truncate();

        $skills = [
            // Technical Skills [cite: 299-312]
            ['name' => 'Programming Languages', 'description' => 'C++, Java, PHP, JavaScript', 'category' => 'Technical'],
            ['name' => 'Web Development', 'description' => 'HTML, CSS, Bootstrap', 'category' => 'Technical'],
            ['name' => 'Tools & Frameworks', 'description' => 'VS Code, XAMPP, Figma', 'category' => 'Technical'],
            ['name' => 'Design & Creativity', 'description' => 'UI/UX Design, Canva, Adobe Photoshop (basic)', 'category' => 'Technical'],

            // Soft Skills [cite: 315]
            ['name' => 'Communication', 'description' => 'Clear and effective communication with peers and teams.', 'category' => 'Soft'],
            ['name' => 'Teamwork & Collaboration', 'description' => 'Works efficiently in groups, contributing ideas and effort.', 'category' => 'Soft'],
            ['name' => 'Problem-Solving', 'description' => 'Ability to analyze, troubleshoot, and create innovative solutions.', 'category' => 'Soft'],
            ['name' => 'Leadership', 'description' => 'Capable of leading small projects and guiding team members.', 'category' => 'Soft'],

            // Personal Skills [cite: 315]
            ['name' => 'Adaptability', 'description' => 'Can easily adjust to new environments and technologies.', 'category' => 'Personal'],
            ['name' => 'Creativity', 'description' => 'Strong imagination and innovative thinking in projects.', 'category' => 'Personal'],
            ['name' => 'Time Management', 'description' => 'Efficiently balancing academics, projects, and personal life.', 'category' => 'Personal'],
            ['name' => 'Quick Learner', 'description' => 'Eager to learn and apply new skills in a short time.', 'category' => 'Personal'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}