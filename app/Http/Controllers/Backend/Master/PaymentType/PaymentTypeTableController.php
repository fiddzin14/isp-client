<?php

namespace App\Http\Controllers\Backend\Master\PaymentType;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Master\PaymentType\ListPaymentTypeRequest;
use App\Repositories\Backend\Master\PaymentType\PaymentTypeRepository;
use Yajra\DataTables\Facades\DataTables;

/**
 * Class PaymentTypeTableController.
 */
class PaymentTypeTableController extends Controller
{
    /**
     * @var PaymentTypeRepository
     */
    protected $paymenttype;

    /**
     * @param PaymentTypeRepository $paymenttype
     */
    public function __construct(PaymentTypeRepository $paymenttype)
    {
        $this->paymenttype = $paymenttype;
    }

    /**
     * @param ListPaymentTypeRequest $request
     *
     * @return mixed
     */
    public function get(ListPaymentTypeRequest $request)
    {
        return Datatables::of($this->paymenttype->getForDataTable($request->get('status')))
            ->rawColumns(['actions', 'is_active_label', 'is_confirm_label'])
            ->addColumn('actions', function ($paymenttype) {
                return $paymenttype->action_buttons;
            })
            ->addColumn('index', function ($paymenttype) {
                return $paymenttype->getKey();
            })
            ->addColumn('type_label', function ($paymenttype) {
                return $paymenttype->type_label;
            })
            ->addColumn('is_active_label', function ($paymenttype) {
                return $paymenttype->is_active_label;
            })
            ->addColumn('is_confirm_label', function ($paymenttype) {
                return $paymenttype->is_confirm_label;
            })
            ->make(true);
    }
}
