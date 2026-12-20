<?php

namespace Database\Seeders;

use App\Models\Demo;
use App\Models\Song;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::factory(5)->create();

        $songs = Song::factory(5)->create();

        for ($i = 0; $i < 10; $i++) {
            Demo::factory()->create([
                'song_id' => $songs->random()->id,
                'user_id' => $user->random()->id,
            ]);
        }

        $this->call(GroupSeeder::class);
    }
}
