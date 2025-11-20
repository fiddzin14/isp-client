<?php

namespace App\Http\Controllers\Backend\Master\Outlet;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Master\Outlet\ListOutletRequest;
use App\Repositories\Backend\Master\Outlet\OutletRepository;
use Yajra\DataTables\Facades\DataTables;

/**
 * Class OutletTableController.
 */
class OutletTableController extends Controller
{
    /**
     * @var OutletRepository
     */
    protected $outlet;

    /**
     * @param OutletRepository $outlet
     */
    public function __construct(OutletRepository $outlet)
    {
        $this->outlet = $outlet;
    }

    /**
     * @param ListOutletRequest $request
     *
     * @return mixed
     */
    public function get(ListOutletRequest $request)
    {
        return Datatables::of($this->outlet->getForDataTable($request->get('status')))
            ->rawColumns(['actions','is_active'])
            ->addColumn('actions', function ($outlet) {
                return $outlet->action_buttons;
            })
            ->addColumn('index', function ($outlet) {
                return $outlet->getKey();
            })
            ->editColumn('is_active', function ($outlet) {
                return $outlet->status_label;
            })
            ->make(true);
    }
}
