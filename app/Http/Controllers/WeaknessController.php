<?php

namespace App\Http\Controllers;

use App\Models\Weakness;
use Illuminate\Http\Request;

class WeaknessController extends Controller
{
     function weaknessesIndex()
    {
        $weaknesses = Weakness::all();
        return view('weaknesses.index', ['weaknesses' => $weaknesses]);
    }

    function weaknessesShow($id)
    {
        $weakness = Weakness::findOrFail($id);
        return view('weaknesses.show', ['weakness' => $weakness]);
    }
}
