<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Mostrar página de inicio (landing)
     */
    public function index(): View
    {
        return view('landing');
    }
}
