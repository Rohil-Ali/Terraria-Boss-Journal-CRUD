<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Boss;

class BossUserSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::first();
        $user2 = User::skip(1)->first();

        $eye = Boss::where('boss_name', 'Eye of Cthulhu')->first();
        $skeletron = Boss::where('boss_name', 'Skeletron')->first();
        $moonLord = Boss::where('boss_name', 'Moon Lord')->first();

        DB::table('boss_user')->insert([
            [
                'user_id' => $user1->id,
                'boss_id' => $eye->id,
                'defeated' => true,
                'favourite' => true,
                'difficulty_rating' => 'Easy',
                'notes' => 'First boss, not too bad.',
            ],
            [
                'user_id' => $user1->id,
                'boss_id' => $skeletron->id,
                'defeated' => true,
                'favourite' => true,
                'difficulty_rating' => 'Medium',
                'notes' => 'Dungeon fight was intense.',
            ],
            [
                'user_id' => $user2->id,
                'boss_id' => $moonLord->id,
                'defeated' => false,
                'favourite' => true,
                'difficulty_rating' => 'Hard',
                'notes' => 'Still struggling with this one.',
            ],
        ]);
    }
}
