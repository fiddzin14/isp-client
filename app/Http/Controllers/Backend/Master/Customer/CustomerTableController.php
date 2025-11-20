<?php

namespace App\Http\Controllers\Backend\Master\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Master\Customer\ListCustomerRequest;
use App\Repositories\Backend\Master\Customer\CustomerRepository;
use Yajra\DataTables\Facades\DataTables;

/**
 * Class CustomerTableController.
 */
class CustomerTableController extends Controller
{
    /**
     * @var CustomerRepository
     */
    protected $customer;

    /**
     * @param CustomerRepository $customer
     */
    public function __construct(CustomerRepository $customer)
    {
        $this->customer = $customer;
    }

    /**
     * @param ListCustomerRequest $request
     *
     * @return mixed
     */
    public function get(ListCustomerRequest $request)
    {
        return Datatables::of($this->customer->getForDataTable($request->get('status')))
            ->rawColumns(['actions','is_active'])
            ->addColumn('actions', function ($customer) {
                return $customer->action_buttons;
            })
            ->addColumn('index', function ($customer) {
                return $customer->getKey();
            })
            ->editColumn('is_active', function ($customer) {
                return $customer->status_label;
            })
            ->make(true);
    }
}
