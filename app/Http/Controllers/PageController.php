<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Show the landing page.
     *
     * @return \Illuminate\View\View
     */
    public function landing()
    {
        return view('landing');
    }
}
