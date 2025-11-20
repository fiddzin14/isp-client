<?php

namespace App\Http\Controllers\Backend\Master\PaymentType;

use App\Exceptions\GeneralException;
use App\Helpers\General\UtilityHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Master\PaymentType\CreatePaymentTypeRequest;
use App\Http\Requests\Backend\Master\PaymentType\DeletePaymentTypeRequest;
use App\Http\Requests\Backend\Master\PaymentType\EditPaymentTypeRequest;
use App\Http\Requests\Backend\Master\PaymentType\ListPaymentTypeRequest;
use App\Http\Requests\Backend\Master\PaymentType\StorePaymentTypeRequest;
use App\Http\Requests\Backend\Master\PaymentType\UpdatePaymentTypeRequest;
use App\Models\Main\PaymentType\PaymentType;
use App\Repositories\Backend\Master\PaymentType\PaymentTypeRepository;

/**
 * Class PaymentTypeController.
 */
class PaymentTypeController extends Controller
{
    /**
     * @var PaymentTypeRepository
     */
    protected $paymenttype;

    /**
     * @param PaymentTypeRepository       $paymenttype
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
    public function index(ListPaymentTypeRequest $request)
    {
        return view('backend.pages.master.payment-type.index');
    }

    /**
     * @param CreatePaymentTypeRequest $request
     *
     * @return mixed
     */
    public function create(CreatePaymentTypeRequest $request)
    {
        $check = true;
        return view('backend.pages.master.payment-type.create')
            ->with('count', $this->paymenttype->count())
            ->with('check', $check);
    }

    /**
     * @param StorePaymentTypeRequest $request
     *
     * @return mixed
     */
    public function store(StorePaymentTypeRequest $request)
    {
        try {
            //override creator
            $request->merge(array('created_by' => request()->user()->id));
            $this->paymenttype->create($request->only('type', 'type_name', 'is_active', 'is_confirm', 'created_by', 'updated_by'));
            $_saved = true;
        } catch (GeneralException $e) {
            $_saved = false;
        }

        if (! $_saved) {
            return redirect()->route('admin.master.payment-type.index')->withFlashDanger(trans('payment-type.alert.create_error'));
        } else {
            return redirect()->route('admin.master.payment-type.index')->withFlashSuccess(trans('payment-type.alert.created'));
        }
    }

    /**
     * @param PaymentType              $paymenttype
     * @param EditPaymentTypeRequest $request
     *
     * @return mixed
     */
    public function edit(PaymentType $paymenttype, EditPaymentTypeRequest $request)
    {
        $check = $paymenttype->paymenttype_status == 1 ? true : false;
        return view('backend.pages.master.payment-type.edit')
            ->with('check', $check)
            ->with('paymenttype', $paymenttype);
    }

    /**
     * @param DeletePaymentTypeRequest $request
     *
     * @return mixed
     */
    public function batchDestroy(DeletePaymentTypeRequest $request)
    {
        if ($request->wantsJson()) {
            $ids = json_decode($request->get('ids'));
            if (is_array($ids)) {
                $_count = 0;
                foreach ($ids as $id) {
                    try {
                        $model = PaymentType::find($id);
                        if ($model) {
                            $this->paymenttype->delete($model);
                            $_count = $_count + 1;
                        }
                    } catch (\Exception $e) {
                        //$_unpublished = false;
                    }
                }

                if ($_count > 0) {
                    return response()->json(['status' => 'ok', 'message' => $_count.' '.trans('payment-type.alert.deleted')]);
                } else {
                    return response()->json(['status' => 'ok', 'message' => trans('payment-type.alert.delete_none')]);
                }
            }

            return response()->json(['status' => 'error', 'message' => trans('payment-type.alert.delete_error')], 422);
        } else {
            abort(404);
        }
    }

    /**
     * @param PaymentType              $paymenttype
     * @param UpdatePaymentTypeRequest $request
     *
     * @return mixed
     */
    public function update(PaymentType $paymenttype, UpdatePaymentTypeRequest $request)
    {
        try {
            //override updater
            $request->merge(array('updated_by' => request()->user()->getKey()));
            
            $this->paymenttype->update($paymenttype, $request->only('type', 'type_name', 'is_active', 'is_confirm', 'created_by', 'updated_by'));
            $_updated = true;
        } catch (GeneralException $e) {
            $_updated = false;
        }

        if (! $_updated) {
            return redirect()->route('admin.master.payment-type.index')->withFlashDanger(trans('payment-type.alert.update_error'));
        } else {
            return redirect()->route('admin.master.payment-type.index')->withFlashSuccess(trans('payment-type.alert.updated'));
        }
    }

    /**
     * @param PaymentType   $paymenttype
     * @param DeletePaymentTypeRequest $request
     *
     * @return mixed
     */
    public function destroy(PaymentType $paymenttype, DeletePaymentTypeRequest $request)
    {
        if ($request->wantsJson()) {
            try {
                $this->paymenttype->delete($paymenttype);
                $_deleted = true;
            } catch (GeneralException $e) {
                $_deleted = false;
            }

            if (! $_deleted) {
                return response()->json(['status'=>'error', 'message'=> trans('payment-type.alert.delete_error')], 422);
            } else {
                return response()->json(['status'=>'ok', 'message'=>trans('payment-type.alert.deleted')]);
            }
        } else {
            abort(404);
        }
    }

    /**
     * @param PaymentType              $paymenttype
     * @param ListPaymentTypeRequest $request
     *
     * @return mixed
     */
    public function show(PaymentType $paymenttype, ListPaymentTypeRequest $request)
    {
        return view('backend.pages.master.payment-type.show')
            ->with('paymenttype', $paymenttype);
    }

    /**
     * @param PaymentType              $paymenttype
     * @param ListPaymentTypeRequest $request
     *
     * @return mixed
     */
    public function print(PaymentType $paymenttype, ListPaymentTypeRequest $request)
    {
        return view('backend.pages.master.payment-type.print')
            ->with('paymenttype', $paymenttype);
    }

    /**
     * @param ListPaymentTypeRequest $request
     *
     * @return mixed
     */
    public function select(ListPaymentTypeRequest $request)
    {
        if ($request->has('id')) {
            $id = intval($request->id);

            $query = PaymentType::where('status', '=', 1)
            ->where('parent_id', '=', $id)  //change this necessary
            ->select(['id', 'name'])
            ->orderBy('id');

            if ($request->has('excluded')) {
                $excludeId = intval($request->excluded);
                $query->where('id', '<>', $excludeId);
            }

            $items = $query->orderBy('name', 'asc')->get()->toArray();

            return $items;
        }
    }

    /**
     * @param ListPaymentTypeRequest $request
     *
     * @return mixed
     */
    public function getDetail(ListPaymentTypeRequest $request)
    {
        if ($request->has('id')) {
            $id = intval($request->id);
            $paymenttype = $this->paymenttype->getById($id);
            if ($paymenttype != null) {
                return  $paymenttype;
            } else {
                return response()->json(['status'=>'error', 'message'=> 'not found.'], 404);
            }
        } else {
            abort(404);
        }
    }
}
