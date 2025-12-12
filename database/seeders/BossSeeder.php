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

         DB::table('bosses')->insert([
            [
                'boss_name' => 'Eye of Cthulhu',
                'biome' => 'forest',
                'boss_health' => 2800,
                'notes' => 'Often the first major boss encountered. Appears at night or can be summoned using the Suspicious Looking Eye.',
                'defeated' => true,
                'user_id' => $user1->id,

            ],
            [
                'boss_name' => 'Eater of Worlds',
                'biome' => 'corruption',
                'boss_health' => 4200,
                'notes' => 'Segmented worm-like boss that splits into multiple parts when damaged.',
                'defeated' => true,
                'user_id' => $user1->id,
            ],
            [
                'boss_name' => 'Brain of Cthulhu',
                'biome' => 'crimson',
                'boss_health' => 3200,
                'notes' => 'Summoned by destroying Crimson Hearts or using a Bloody Spine.',
                'defeated' => true,
                'user_id' => $user1->id,
            ],
            [
                'boss_name' => 'Queen Bee',
                'biome' => 'jungle',
                'boss_health' => 3400,
                'notes' => 'Found in underground Jungle hives by breaking Larva. Drops Bee-themed items.',
                'defeated' => false,
                'user_id' => $user1->id,
            ],
            [
                'boss_name' => 'King Slime',
                'biome' => 'forest',
                'boss_health' => 2000,
                'notes' => 'Can spawn randomly during Slime Rain or be summoned with a Slime Crown.',
                'defeated' => true,
                'user_id' => $user1->id,
            ],
            [
                'boss_name' => 'Skeletron',
                'biome' => 'dungeon',
                'boss_health' => 4400,
                'notes' => 'Must be fought at night after talking to the Old Man at the Dungeon entrance.',
                'defeated' => true,
                'user_id' => $user1->id,
            ],
            [
                'boss_name' => 'Wall of Flesh',
                'biome' => 'underworld',
                'boss_health' => 8000,
                'notes' => 'Final pre-Hardmode boss. Defeating it unlocks Hardmode.',
                'defeated' => false,
                'user_id' => $user1->id,
            ],
            [
                'boss_name' => 'Queen Slime',
                'biome' => 'hallow',
                'boss_health' => 9000,
                'notes' => 'Hardmode version of King Slime. Summoned in the Hallow using a Gelatin Crystal.',
                'defeated' => false,
                'user_id' => $user2->id,
            ],
            [
                'boss_name' => 'The Destroyer',
                'biome' => 'underground-desert',
                'boss_health' => 80000,
                'notes' => 'Mechanical worm boss similar to the Eater of Worlds but much tougher.',
                'defeated' => true,
                'user_id' => $user2->id,
            ],
            [
                'boss_name' => 'The Twins',
                'biome' => 'sky',
                'boss_health' => 43000,
                'notes' => 'Mechanical version of the Eye of Cthulhu. Two eyes attack simultaneously.',
                'defeated' => false,
                'user_id' => $user2->id,
            ],
            [
                'boss_name' => 'Skeletron Prime',
                'biome' => 'sky',
                'boss_health' => 28000,
                'notes' => 'Mechanical Skeletron with four deadly arms. Summoned with a Mechanical Skull.',
                'defeated' => true,
                'user_id' => $user2->id,
            ],
            [
                'boss_name' => 'Plantera',
                'biome' => 'jungle',
                'boss_health' => 30000,
                'notes' => 'Grows after defeating all mechanical bosses. Summoned by breaking a Plantera Bulb.',
                'defeated' => false,
                'user_id' => $user2->id,
            ],
            [
                'boss_name' => 'Golem',
                'biome' => 'temple',
                'boss_health' => 34000,
                'notes' => 'Found in the Jungle Temple after Plantera. Drops strong melee weapons.',
                'defeated' => true,
                'user_id' => $user2->id,
            ],
            [
                'boss_name' => 'Duke Fishron',
                'biome' => 'ocean',
                'boss_health' => 50000,
                'notes' => 'Powerful ocean boss summoned using a Truffle Worm while fishing.',
                'defeated' => false,
                'user_id' => $user2->id,
            ],
            [
                'boss_name' => 'Moon Lord',
                'biome' => 'event-solar-eclipse',
                'boss_health' => 145000,
                'notes' => 'Final boss of Terraria. Summoned after defeating the Lunar Events.',
                'defeated' => false,
                'user_id' => $user2->id,
            ],
            [
                'boss_name' => 'Lunatic Cultist',
                'biome' => 'dungeon',
                'boss_health' => 32000,
                'notes' => 'Summoned after defeating the cultists outside the Dungeon. First phase of the Lunar Events.',
                'defeated' => false,
                'user_id' => $user2->id,
            ],
            [
                'boss_name' => 'Empress of Light',
                'biome' => 'hallow',
                'boss_health' => 70000,
                'notes' => 'A powerful Hardmode boss found in the Hallow. Deals extremely high damage during daytime.',
                'defeated' => false,
                'user_id' => $user2->id,
            ],
        ]);
    }
}
