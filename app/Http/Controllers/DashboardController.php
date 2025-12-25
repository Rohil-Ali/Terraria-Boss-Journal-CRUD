<?php

namespace App\Http\Controllers;

use App\Models\Boss;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $totalBosses = Boss::count();
        $defeatedBosses = $user->defeatedBossesCount();

        return view('pages.dashboard', [
            'stats' => [
                'total' => $totalBosses,
                'defeated' => $defeatedBosses,
                'not_defeated' => $totalBosses - $defeatedBosses,
                'completion' => $totalBosses > 0 ? round(($defeatedBosses / $totalBosses) * 100) : 0,
            ],
            'favourites' => $user->favouriteBosses(3),
        ]);
    }
}
