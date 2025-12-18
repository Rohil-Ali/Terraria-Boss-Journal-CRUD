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
                'boss_name' => 'King Slime',
                'biome' => 'forest',
                'boss_health' => 2000,
                'weakness_id' => $fire->id,
                'description' => 'A huge slime that appears to rule over the others. It is often seen during Slime Rain events, but can also be summoned using a Slime Crown.'
            ],
            [
                'boss_name' => 'Eye of Cthulhu',
                'biome' => 'forest',
                'boss_health' => 2800,
                'weakness_id' => $mobility->id,
                'description' => 'A giant, aggressive eye that hunts players at night. It can be summoned using a Suspicious Looking Eye, or it may spawn naturally once certain conditions are met.'
            ],
            [
                'boss_name' => 'Eater of Worlds',
                'biome' => 'corruption',
                'boss_health' => 4200,
                'weakness_id' => $piercing->id,
                'description' => 'A massive worm made from the Corruption itself. It lives underground and is summoned by breaking Shadow Orbs or by using Worm Food.'
            ],
            [
                'boss_name' => 'Brain of Cthulhu',
                'biome' => 'crimson',
                'boss_health' => 3200,
                'weakness_id' => $crowd->id,
                'description' => 'A disturbing brain protected by floating eyes. It is found in the Crimson and can be summoned by destroying Crimson Hearts or using a Bloody Spine.'
            ],
            [
                'boss_name' => 'Queen Bee',
                'biome' => 'jungle',
                'boss_health' => 3400,
                'weakness_id' => $crowd->id,
                'description' => 'A fast and aggressive boss that guards the Jungle hives. She is summoned by breaking a Larva found inside underground Bee Hives.'
            ],
            [
                'boss_name' => 'Skeletron',
                'biome' => 'dungeon',
                'boss_health' => 4400,
                'weakness_id' => $mobility->id,
                'description' => 'A cursed skeleton that protects the Dungeon. It is summoned at night by talking to the Old Man at the Dungeon entrance.'
            ],
            [
                'boss_name' => 'Wall of Flesh',
                'biome' => 'underworld',
                'boss_health' => 8000,
                'weakness_id' => $sustained->id,
                'description' => 'A huge wall of flesh that marks the end of Pre-Hardmode. It is summoned by throwing a Guide Voodoo Doll into lava in the Underworld.'
            ],
            [
                'boss_name' => 'Queen Slime',
                'biome' => 'hallow',
                'boss_health' => 9000,
                'weakness_id' => $mobility->id,
                'description' => 'A fast-moving slime boss found in the Hallow. It is summoned by using a Gelatin Crystal discovered underground.'
            ],
            [
                'boss_name' => 'The Destroyer',
                'biome' => 'underground',
                'boss_health' => 80000,
                'weakness_id' => $piercing->id,
                'description' => 'A mechanical version of the Eater of Worlds. It can be summoned at night using a Mechanical Worm or may spawn naturally in Hardmode.'
            ],
            [
                'boss_name' => 'The Twins',
                'biome' => 'sky',
                'boss_health' => 43000,
                'weakness_id' => $mobility->id,
                'description' => 'Two mechanical eyes that attack together. They are summoned at night using a Mechanical Eye.'
            ],
            [
                'boss_name' => 'Skeletron Prime',
                'biome' => 'sky',
                'boss_health' => 28000,
                'weakness_id' => $defence->id,
                'description' => 'A stronger mechanical version of Skeletron, equipped with multiple weapons. It is summoned at night using a Mechanical Skull.'
            ],
            [
                'boss_name' => 'Plantera',
                'biome' => 'jungle',
                'boss_health' => 30000,
                'weakness_id' => $arena->id,
                'description' => 'A powerful plant boss found in the Underground Jungle. It is summoned by breaking a glowing Plantera’s Bulb after the mechanical bosses are defeated.'
            ],
            [
                'boss_name' => 'Golem',
                'biome' => 'temple',
                'boss_health' => 34000,
                'weakness_id' => $defence->id,
                'description' => 'An ancient guardian found inside the Jungle Temple. It is summoned by placing a Lihzahrd Power Cell on the temple altar.'
            ],
            [
                'boss_name' => 'Duke Fishron',
                'biome' => 'ocean',
                'boss_health' => 50000,
                'weakness_id' => $mobility->id,
                'description' => 'A very aggressive boss fought in the Ocean. It is summoned by fishing with a Truffle Worm.'
            ],
            [
                'boss_name' => 'Empress of Light',
                'biome' => 'hallow',
                'boss_health' => 70000,
                'weakness_id' => $mobility->id,
                'description' => 'A fast and extremely dangerous boss found in the Hallow. It is summoned by killing a Prismatic Lacewing at night.'
            ],
            [
                'boss_name' => 'Lunatic Cultist',
                'biome' => 'dungeon',
                'boss_health' => 32000,
                'weakness_id' => $sustained->id,
                'description' => 'The leader of a group trying to summon something powerful. It is summoned by defeating the cultists outside the Dungeon.'
            ],
            [
                'boss_name' => 'Moon Lord',
                'biome' => 'cosmic',
                'boss_health' => 145000,
                'weakness_id' => $arena->id,
                'description' => 'The final boss of Terraria and the source of many earlier threats. It appears after the Lunar Events or can be summoned using a Celestial Sigil.'
            ],
            [
                'boss_name' => 'Deerclops',
                'biome' => 'snow',
                'boss_health' => 7000,
                'weakness_id' => $sustained->id,
                'description' => 'A crossover boss that appears during blizzards in the Snow biome. It can also be summoned using a Deer Thing.'
            ],
        ]);
    }
}
