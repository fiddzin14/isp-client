<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Main\Customer\Customer;
use App\Models\Main\SalesOrder\SalesOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Class DashboardController.
 */
class DashboardController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        //Get Data
        $start_date = Carbon::parse($request->get('start_date')) ?? Carbon::now();
        $end_date = Carbon::parse($request->get('end_date')) ?? Carbon::now();
        
        $start_date_formatter = $start_date->clone()->format('Y-m-d 00:00:00');
        $end_date_formatter = $end_date->clone()->format('Y-m-d 23:59:59');
        
        //Total summary
        $customer = Customer::count();

        return view('backend.pages.dashboard')->with([
            'total_order' => 0,
            'customer' => $customer,
            'total_sales' => 0,
            'total_hpp' => 0,
            'total_discount' => 0,
            'top_products' => 0,
            'total_profit' => 0,
            'total_by_payments' => 0,
            'start_date' => $start_date->format('Y-m-d'),
            'end_date' => $end_date->format('Y-m-d'),
        ]);
    }
}
