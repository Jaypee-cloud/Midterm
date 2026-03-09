<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
       
        Profile::truncate();

        Profile::create([
            'name' => 'John Paul Tuhao',
            'title' => 'Computer Science Student',
            'bio' => 'I am John Paul Tuhao, a 20-year-old Computer Science student in my 3rd year at the University of St. La Salle. A native of Bacolod City, I am driven by a passion for technology, programming, and creative problem-solving. I am dedicated to continuous learning and building projects that showcase my technical skills and creativity.',
            
           
            'hobbies' => [
                [
                    'name' => 'Playing Volleyball',
                    'image' => 'Volleyball.jpg'
                ],
                [
                    'name' => 'Listening to Music',
                    'image' => 'music.jpg'
                ],
                [
                    'name' => 'Eating',
                    'image' => 'Eating.jpg'
                ],
            ],

            'education' => [
                [
                    'level' => 'Elementary',
                    'school' => 'Mandalagan Elementary School',
                    'year' => '2011 – 2017',
                    'note' => 'Graduated with good moral character.'
                ],
                [
                    'level' => 'Junior High School',
                    'school' => 'Mandalagan National High School',
                    'year' => '2017 – 2021',
                    'note' => 'Graduated with an award of "With Honors"'
                ],
                [
                    'level' => 'Senior High School',
                    'school' => 'Liceo De La Salle (USLS)',
                    'year' => '2021 – 2023',
                    'extra_label' => 'Strand:',
                    'extra_val' => 'STEM',
                    'note' => 'Awarded With Honors'
                ],
                [
                    'level' => 'College',
                    'school' => 'University of St. La Salle',
                    'year' => '2023 – Present',
                    'extra_label' => 'Course:',
                    'extra_val' => 'BS Computer Science',
                    'note' => 'Currently a 3rd-year student, Dean’s Lister.'
                ],
            ],
            'achievements' => [
                [
                    'title' => 'Dean’s Lister',
                    'description' => 'Recognized for outstanding academic performance AY 2023 – 2025.'
                ],
                [
                    'title' => 'Best in C++ Concept',
                    'description' => 'Certificate received during Computer Science Night.'
                ],
                [
                    'title' => 'With Honors',
                    'description' => 'Awarded With Honors during Senior High School.'
                ],
                [
                    'title' => 'Certification',
                    'description' => 'Got a Certificate of participation during AWS Community Day.'
                ],
            ],
            'seminars' => [
                [
                    'title' => 'CSS Talk',
                    'description' => 'I attended "CSS Talks 2024: Creative Direction & Introduction to 2D Game Asset Creation."'
                ],
                [
                    'title' => 'Teambuilding',
                    'description' => 'Participated in the teambuilding organized by the ASAO for all Student Assistants in the university.'
                ],
                [
                    'title' => 'WSA In-Service Training',
                    'description' => 'A gathering focused on the professional etiquette and responsibilities of being a Student Assistant.'
                ],
                [
        'title' => 'Basic First Aid Training',
        'description' => 'A safety and emergency response workshop held by the SK Council in Brgy. Mandalagan.'
    ],
    [
        'title' => 'MOOC Online Course',
        'description' => 'Completed via American Corner at the University of St. La Salle, Bacolod.'
    ],
            ],
            
            'image' => 'me.jpg'
        ]);
    }
}