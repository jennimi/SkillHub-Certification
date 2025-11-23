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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create 10 participants
        $participants = \App\Models\Participant::factory(10)->create();

        // Create 5 courses
        $courses = \App\Models\Course::factory(5)->create();

        // Create 20 random enrollments
        foreach (range(1, 20) as $i) {
            \App\Models\Enrollment::create([
                'participant_id' => $participants->random()->id,
                'course_id'      => $courses->random()->id,
                'enrolled_at'    => now()->subDays(rand(0, 30)),
            ]);
        }
    }
}
