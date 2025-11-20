<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

/**
 * Class HomeController.
 */
class HomeController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
    public function index()
    {
        //redirect to home route
        if (config('main.force_login') == true) {
            return redirect()->route(home_route());
        }

        return view('index');
    }

    /**
     * @return \Illuminate\View\View
     */
    public function privacy()
    {
        return view('frontend.pages.privacy-policy');
    }

    /**
     * @return \Illuminate\View\View
     */
    public function termOfServices()
    {
        return view('frontend.pages.term-of-services');
    }

    /**
     * @return \Illuminate\View\View
     */
    public function cookiePolicy()
    {
        return view('frontend.pages.cookie-policy');
    }
}
