<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create authors with firstOrCreate to avoid duplicates
        Author::firstOrCreate(
            ['name' => 'Saroj Joshi'],
            [
            'bio' => 'I am a software developer with a passion for writing and technology. I enjoy creating applications that make life easier and more enjoyable.',
            ]
        );

        Author::firstOrCreate(
            ['name' => 'Bijay Kumar'],
            [
            'bio' => 'Experienced author with multiple bestsellers with over 10 years of publishing experience.',
            ]
        );

    }
}
