<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        Contact::truncate();

        Contact::create([
            'phone' => '09317796379 - TNT',
            'personal_email' => 'johnpaultuhao11@usls.edu.ph',
            'school_email' => 's2100802@usls.edu.ph',
            'facebook' => 'John Paul Tuhao',
            'messenger' => 'itssmejaype',
            'instagram' => 'jaypeeeeeeeee',
            'address' => 'Bacolod City, Philippines'
        ]);
    }
}