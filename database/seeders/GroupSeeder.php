<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory(3)->create();

        for ($i = 0; $i < 10; $i++) {
            Group::factory()->hasAttached($user)->create([
                'owner_user_id' => $user->random()->id,
            ]);
        }



        // Group::factory(5)->hasAttached($user)->create();

    }
}
