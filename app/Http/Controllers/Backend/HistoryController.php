<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Class HistoryController.
 */
class HistoryController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
    public function render(Request $request)
    {
        return history()->render(40, true, 10);
    }

    /**
     * @return \Illuminate\View\View
     */
    public function renderType(Request $request)
    {
        if ($request->has('name')) {
            return history()->renderType($request->get('name'), 40, true, 10);
        }
    }

    /**
     * @return \Illuminate\View\View
     */
    public function renderEntity(Request $request)
    {
        if ($request->has('name') && $request->has('id')) {
            return history()->renderEntity($request->get('name'), $request->get('id'), 40, true, 10);
        }
    }
}
