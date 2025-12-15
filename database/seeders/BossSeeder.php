<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class BossSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user1 = User::first();
        $user2 = User::skip(1)->first();

         // Fetch weaknesses
        $piercing = DB::table('weaknesses')->where('name', 'Piercing Damage')->first();
        $mobility = DB::table('weaknesses')->where('name', 'Mobility & Evasion')->first();
        $crowd = DB::table('weaknesses')->where('name', 'Crowd Control')->first();
        $sustained = DB::table('weaknesses')->where('name', 'Sustained Damage')->first();
        $fire = DB::table('weaknesses')->where('name', 'Fire Damage')->first();
        $defence = DB::table('weaknesses')->where('name', 'High Defence Reduction')->first();
        $arena = DB::table('weaknesses')->where('name', 'Arena Preparation')->first();

        DB::table('bosses')->insert([
            [
                'boss_name' => 'Eye of Cthulhu',
                'biome' => 'forest',
                'boss_health' => 2800,
                'notes' => 'Often the first major boss encountered.',
                'defeated' => true,
                'user_id' => $user1->id,
                'weakness_id' => $mobility->id,
                'difficulty_rating' => 'easy',
            ],
            [
                'boss_name' => 'Eater of Worlds',
                'biome' => 'corruption',
                'boss_health' => 4200,
                'notes' => 'Segmented worm-like boss.',
                'defeated' => true,
                'user_id' => $user1->id,
                'weakness_id' => $piercing->id,
                'difficulty_rating' => 'easy',
            ],
            [
                'boss_name' => 'Brain of Cthulhu',
                'biome' => 'crimson',
                'boss_health' => 3200,
                'notes' => 'Summoned by destroying Crimson Hearts.',
                'defeated' => true,
                'user_id' => $user1->id,
                'weakness_id' => $crowd->id,
                'difficulty_rating' => 'easy',
            ],
            [
                'boss_name' => 'Queen Bee',
                'biome' => 'jungle',
                'boss_health' => 3400,
                'notes' => 'Found in underground Jungle hives.',
                'defeated' => false,
                'user_id' => $user1->id,
                'weakness_id' => $crowd->id,
                'difficulty_rating' => 'medium',
            ],
            [
                'boss_name' => 'King Slime',
                'biome' => 'forest',
                'boss_health' => 2000,
                'notes' => 'Can spawn during Slime Rain.',
                'defeated' => true,
                'user_id' => $user1->id,
                'weakness_id' => $fire->id,
                'difficulty_rating' => 'easy',
            ],
            [
                'boss_name' => 'Skeletron',
                'biome' => 'dungeon',
                'boss_health' => 4400,
                'notes' => 'Must be fought at night.',
                'defeated' => true,
                'user_id' => $user1->id,
                'weakness_id' => $mobility->id,
                'difficulty_rating' => 'medium',
            ],
            [
                'boss_name' => 'Wall of Flesh',
                'biome' => 'underworld',
                'boss_health' => 8000,
                'notes' => 'Final pre-Hardmode boss.',
                'defeated' => false,
                'user_id' => $user1->id,
                'weakness_id' => $sustained->id,
                'difficulty_rating' => 'medium',
            ],
            [
                'boss_name' => 'Queen Slime',
                'biome' => 'hallow',
                'boss_health' => 9000,
                'notes' => 'Hardmode version of King Slime.',
                'defeated' => false,
                'user_id' => $user2->id,
                'weakness_id' => $mobility->id,
                'difficulty_rating' => 'medium',
            ],
            [
                'boss_name' => 'The Destroyer',
                'biome' => 'underground-desert',
                'boss_health' => 80000,
                'notes' => 'Mechanical worm boss.',
                'defeated' => true,
                'user_id' => $user2->id,
                'weakness_id' => $piercing->id,
                'difficulty_rating' => 'hard',
            ],
            [
                'boss_name' => 'The Twins',
                'biome' => 'sky',
                'boss_health' => 43000,
                'notes' => 'Mechanical version of the Eye of Cthulhu.',
                'defeated' => false,
                'user_id' => $user2->id,
                'weakness_id' => $mobility->id,
                'difficulty_rating' => 'hard',
            ],
            [
                'boss_name' => 'Skeletron Prime',
                'biome' => 'sky',
                'boss_health' => 28000,
                'notes' => 'Mechanical Skeletron.',
                'defeated' => true,
                'user_id' => $user2->id,
                'weakness_id' => $defence->id,
                'difficulty_rating' => 'hard',
            ],
            [
                'boss_name' => 'Plantera',
                'biome' => 'jungle',
                'boss_health' => 30000,
                'notes' => 'Summoned by breaking a Plantera Bulb.',
                'defeated' => false,
                'user_id' => $user2->id,
                'weakness_id' => $arena->id,
                'difficulty_rating' => 'hard',
            ],
            [
                'boss_name' => 'Golem',
                'biome' => 'temple',
                'boss_health' => 34000,
                'notes' => 'Found in the Jungle Temple.',
                'defeated' => true,
                'user_id' => $user2->id,
                'weakness_id' => $defence->id,
                'difficulty_rating' => 'medium',
            ],
            [
                'boss_name' => 'Duke Fishron',
                'biome' => 'ocean',
                'boss_health' => 50000,
                'notes' => 'Powerful ocean boss.',
                'defeated' => false,
                'user_id' => $user2->id,
                'weakness_id' => $mobility->id,
                'difficulty_rating' => 'hard',
            ],
            [
                'boss_name' => 'Lunatic Cultist',
                'biome' => 'dungeon',
                'boss_health' => 32000,
                'notes' => 'First phase of the Lunar Events.',
                'defeated' => false,
                'user_id' => $user2->id,
                'weakness_id' => $sustained->id,
                'difficulty_rating' => 'medium',
            ],
            [
                'boss_name' => 'Moon Lord',
                'biome' => 'event-solar-eclipse',
                'boss_health' => 145000,
                'notes' => 'Final boss of Terraria.',
                'defeated' => false,
                'user_id' => $user2->id,
                'weakness_id' => $arena->id,
                'difficulty_rating' => 'hard',
            ],
            [
                'boss_name' => 'Empress of Light',
                'biome' => 'hallow',
                'boss_health' => 70000,
                'notes' => 'Extremely fast and deadly.',
                'defeated' => false,
                'user_id' => $user2->id,
                'weakness_id' => $mobility->id,
                'difficulty_rating' => 'hard',
            ],
        ]);
    }
}
