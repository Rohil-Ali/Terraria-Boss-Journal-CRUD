<?php 

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WeaknessSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('weaknesses')->insert([
            [
                'name' => 'Piercing Damage',
                'description' => 'Piercing damage works especially well against bosses made up of multiple segments or body parts. Weapons that pass through enemies can deal damage to several sections at once, making fights much shorter and more manageable.',
                'best_strategy' => 'Use weapons or projectiles that can travel through enemies and aim to line up multiple segments. Keep a safe distance and focus on positioning so attacks hit as many parts of the boss as possible.',
            ],
            [
                'name' => 'Mobility & Evasion',
                'description' => 'Some bosses rely on simple or predictable attack patterns, which makes player movement one of the most important factors in the fight. Being able to dodge attacks consistently reduces damage taken and increases survivability.',
                'best_strategy' => 'Invest in movement accessories and build arenas that allow vertical and horizontal mobility. Focus on dodging attacks first and attacking when it is safe rather than trying to trade damage.',
            ],
            [
                'name' => 'Crowd Control',
                'description' => 'Certain bosses summon minions or create multiple threats on screen at the same time. These extra enemies can quickly overwhelm the player if they are not dealt with properly.',
                'best_strategy' => 'Use weapons with area coverage and prioritise clearing summoned enemies before focusing fully on the boss. Keeping the arena clear reduces pressure and makes the main fight more manageable.',
            ],
            [
                'name' => 'Sustained Damage',
                'description' => 'Bosses with large health pools are often better handled with consistent damage rather than short bursts. Long fights reward players who can survive while steadily lowering the boss’s health.',
                'best_strategy' => 'Choose weapons that deal reliable damage over time and focus on staying alive throughout the fight. Avoid unnecessary risks and maintain pressure whenever there is a safe opening.',
            ],
            [
                'name' => 'Fire Damage',
                'description' => 'Many early game bosses and organic enemies take extra damage from fire based attacks. Burn effects can continue to deal damage even while the player focuses on movement and defence.',
                'best_strategy' => 'Apply fire effects early in the fight and keep them active whenever possible. Stay mobile and let the damage over time contribute while you focus on dodging attacks.',
            ],
            [
                'name' => 'Light / Holy Damage',
                'description' => 'Bosses associated with darkness or corruption are often weaker against light or holy themed attacks. These damage types are particularly effective when used consistently rather than in short bursts.',
                'best_strategy' => 'Use light based weapons and maintain steady attacks while keeping distance. Focus on positioning and avoid getting trapped in close range situations where damage can quickly add up.',
            ],
            [
                'name' => 'High Defence Reduction',
                'description' => 'Late game bosses often have very high defence values which reduce the effectiveness of standard attacks. Reducing defence can significantly increase overall damage output.',
                'best_strategy' => 'Use equipment or strategies that lower enemy defence or improve armour penetration. Combine this with careful positioning to maximise damage while avoiding heavy hits.',
            ],
            [
                'name' => 'Arena Preparation',
                'description' => 'A well prepared arena can make a major difference in boss fights. Proper spacing, lighting, and regeneration sources give the player more control during difficult encounters.',
                'best_strategy' => 'Build arenas in advance with multiple platforms, good lighting, and regeneration items. Preparing the environment before summoning the boss greatly improves survivability and consistency.',
            ],
        ]);
    }
}
