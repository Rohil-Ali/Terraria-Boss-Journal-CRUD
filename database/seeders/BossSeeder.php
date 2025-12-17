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
                'boss_name' => 'Eye of Cthulhu',
                'biome' => 'forest',
                'boss_health' => 2800,
                'weakness_id' => $mobility->id,
                'description' => 'A giant demonic eye that watches over the world. It can be summoned at night using a Suspicious Looking Eye or may spawn naturally after certain conditions are met.'
            ],
            [
                'boss_name' => 'Eater of Worlds',
                'biome' => 'corruption',
                'boss_health' => 4200,
                'weakness_id' => $piercing->id,
                'description' => 'A massive worm made of Corruption itself. Found in Corruption worlds and summoned by destroying Shadow Orbs or using Worm Food.'
            ],
            [
                'boss_name' => 'Brain of Cthulhu',
                'biome' => 'crimson',
                'boss_health' => 3200,
                'weakness_id' => $crowd->id,
                'description' => 'The grotesque brain of an ancient god. Resides in the Crimson and is summoned by destroying Crimson Hearts or using a Bloody Spine.'
            ],
            [
                'boss_name' => 'Queen Bee',
                'biome' => 'jungle',
                'boss_health' => 3400,
                'weakness_id' => $crowd->id,
                'description' => 'A furious guardian of the Jungle hives. Found deep underground in the Jungle and summoned by breaking a Larva.'
            ],
            [
                'boss_name' => 'King Slime',
                'biome' => 'forest',
                'boss_health' => 2000,
                'weakness_id' => $fire->id,
                'description' => 'The ruler of all slimes. Can spawn during Slime Rain events or be summoned using a Slime Crown.'
            ],
            [
                'boss_name' => 'Skeletron',
                'biome' => 'dungeon',
                'boss_health' => 4400,
                'weakness_id' => $mobility->id,
                'description' => 'A cursed dungeon guardian bound to an old man. Summoned at night by speaking to the Old Man at the Dungeon entrance.'
            ],
            [
                'boss_name' => 'Wall of Flesh',
                'biome' => 'underworld',
                'boss_health' => 8000,
                'weakness_id' => $sustained->id,
                'description' => 'The living barrier between pre-Hardmode and Hardmode. Summoned by throwing a Guide Voodoo Doll into lava in the Underworld.'
            ],
            [
                'boss_name' => 'Queen Slime',
                'biome' => 'hallow',
                'boss_health' => 9000,
                'weakness_id' => $mobility->id,
                'description' => 'A gelatinous ruler of the Hallow. Summoned by using a Gelatin Crystal found underground in the Hallow.'
            ],
            [
                'boss_name' => 'The Destroyer',
                'biome' => 'underground-desert',
                'boss_health' => 80000,
                'weakness_id' => $piercing->id,
                'description' => 'A mechanical reconstruction of the Eater of Worlds. Summoned at night using a Mechanical Worm or may spawn naturally.'
            ],
            [
                'boss_name' => 'The Twins',
                'biome' => 'sky',
                'boss_health' => 43000,
                'weakness_id' => $mobility->id,
                'description' => 'Two mechanical eyes created to replace the Eye of Cthulhu. Summoned using a Mechanical Eye at night.'
            ],
            [
                'boss_name' => 'Skeletron Prime',
                'biome' => 'sky',
                'boss_health' => 28000,
                'weakness_id' => $defence->id,
                'description' => 'An upgraded mechanical version of Skeletron with multiple weapons. Summoned using a Mechanical Skull at night.'
            ],
            [
                'boss_name' => 'Plantera',
                'biome' => 'jungle',
                'boss_health' => 30000,
                'weakness_id' => $arena->id,
                'description' => 'A powerful plant guardian awakened after Hardmode. Found in the Underground Jungle and summoned by breaking a Plantera\'s Bulb.'
            ],
            [
                'boss_name' => 'Golem',
                'biome' => 'temple',
                'boss_health' => 34000,
                'weakness_id' => $defence->id,
                'description' => 'An ancient stone construct protecting the Jungle Temple. Summoned by placing a Lihzahrd Power Cell on the temple altar.'
            ],
            [
                'boss_name' => 'Duke Fishron',
                'biome' => 'ocean',
                'boss_health' => 50000,
                'weakness_id' => $mobility->id,
                'description' => 'A ferocious mutant sea creature. Summoned by fishing with a Truffle Worm in the Ocean.'
            ],
            [
                'boss_name' => 'Lunatic Cultist',
                'biome' => 'dungeon',
                'boss_health' => 32000,
                'weakness_id' => $sustained->id,
                'description' => 'Leader of a mysterious cult attempting to resurrect an ancient god. Summoned by defeating the Cultists outside the Dungeon.'
            ],
            [
                'boss_name' => 'Moon Lord',
                'biome' => 'event-solar-eclipse',
                'boss_health' => 145000,
                'weakness_id' => $arena->id,
                'description' => 'The true final boss of Terraria and a cosmic entity of immense power. Summoned after defeating the Lunar Events or using a Celestial Sigil.'
            ],
            [
                'boss_name' => 'Empress of Light',
                'biome' => 'hallow',
                'boss_health' => 70000,
                'weakness_id' => $mobility->id,
                'description' => 'A radiant but deadly fae guardian of the Hallow. Summoned by killing a Prismatic Lacewing at night.'
            ],
        ]);

    }
}
