<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;  
use Illuminate\Database\Seeder;

class WeaknessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('weaknesses')->insert([
            [
                'name' => 'Piercing Damage',
                'description' => 'Highly effective against segmented or multi-part bosses where a single attack can hit multiple sections.',
                'best_strategy' => 'Use sustained attacks that can pass through multiple segments while keeping distance and controlling movement.',
            ],
            [
                'name' => 'Mobility & Evasion',
                'description' => 'Bosses with predictable attack patterns are vulnerable to high player mobility and positioning.',
                'best_strategy' => 'Focus on movement speed, vertical mobility, and arena preparation to avoid damage while attacking safely.',
            ],
            [
                'name' => 'Crowd Control',
                'description' => 'Some bosses spawn minions or overwhelm the player with multiple threats.',
                'best_strategy' => 'Prioritise area control, clear minions quickly, and prevent being surrounded during the fight.',
            ],
            [
                'name' => 'Sustained Damage',
                'description' => 'Bosses with large health pools are vulnerable to consistent damage over time rather than burst attacks.',
                'best_strategy' => 'Maintain continuous pressure, avoid greedy attacks, and focus on survival while steadily dealing damage.',
            ],
            [
                'name' => 'Fire Damage',
                'description' => 'Early-game bosses and organic enemies are often weak to fire-based damage over time.',
                'best_strategy' => 'Apply burn effects early and maintain pressure to maximise damage over time while staying mobile.',
            ],
            [
                'name' => 'Light / Holy Damage',
                'description' => 'Dark or corruption-aligned bosses are vulnerable to light-based or holy effects.',
                'best_strategy' => 'Use light-based attacks and focus on consistent hits while avoiding aggressive close-range encounters.',
            ],
            [
                'name' => 'High Defence Reduction',
                'description' => 'Late-game bosses often rely on high defence rather than evasion.',
                'best_strategy' => 'Focus on strategies that reduce defence or increase armour penetration while maintaining safe positioning.',
            ],
            [
                'name' => 'Arena Preparation',
                'description' => 'Many bosses are significantly easier when fought in a properly prepared arena.',
                'best_strategy' => 'Build arenas with platforms, lighting, and regeneration sources to gain a tactical advantage before the fight begins.',
            ],
        ]);
    }
}
