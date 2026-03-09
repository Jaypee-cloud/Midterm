<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data to avoid duplicates
        Project::truncate();

        // 1. 3D Character Project
        Project::create([
            'title' => '3D Character',
            'description' => 'A low-poly 3D character model of a female warrior in a T-pose. Features medium-length brown hair, a tattered outfit, armored boots, and a red cape. Designed with a minimalist, game-ready aesthetic.',
            'tech_stack' => '3D Modeling, Stylized Design',
            'image' => 'Portfolio/Tuhao_Activit4.png', // Reference from file [cite: 560]
            'link' => null
        ]);

        // 2. ABC Library System
        Project::create([
            'title' => 'ABC Library System',
            'description' => 'A digital platform designed to manage books, members, and transactions efficiently. It streamlines borrowing, returning, and cataloging to make library operations faster and more accessible.',
            'tech_stack' => 'Information Management',
            'image' => 'ABC.png', // Reference from file [cite: 589]
            'link' => null
        ]);

        // 3. Online Banking System
        Project::create([
            'title' => 'Online Banking System',
            'description' => 'A major project for Computer Programming 2 that simulates essential banking operations, including account management, deposits, withdrawals, and transaction history to strengthen OOP concepts.',
            'tech_stack' => 'Java, OOP',
            'image' => 'Picture.png', // Reference from file [cite: 613]
            'link' => 'https://www.canva.com/design/DAGGIRIPADU/LSdttHt3TBr3sV11PdwDgA/edit' // Reference from file [cite: 630]
        ]);

        // 4. 3D Weapon (Katana)
        Project::create([
            'title' => '3D Weapon (Katana)',
            'description' => 'A stylized fantasy sword with a curved black blade, fiery red handle, and molten-like texture. Created for 3D Animation to suggest a mystical or cursed power through its rugged, ancient design.',
            'tech_stack' => '3D Animation, Texturing',
            'image' => 'Tuhao_Activity3.png', // Reference from file [cite: 630]
            'link' => null
        ]);
    }
}