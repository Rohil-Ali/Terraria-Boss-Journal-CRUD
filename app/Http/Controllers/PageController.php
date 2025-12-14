<?php

namespace App\Http\Controllers;

use App\Models\Weakness;
use Illuminate\Http\Request;

class PageController extends Controller
{


    function Dashboard()
    {

    }

   

    function about()
    {
        return view('pages.about');
    }
}
