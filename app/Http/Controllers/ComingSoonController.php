<?php

namespace App\Http\Controllers;

class ComingSoonController extends Controller
{
    /**
     * Show the coming soon page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('coming-soon');
    }
}
