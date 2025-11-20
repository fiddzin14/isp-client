<?php

namespace App\Http\Controllers\Backend\Master\Customer;

use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Master\Customer\CreateCustomerRequest;
use App\Http\Requests\Backend\Master\Customer\DeleteCustomerRequest;
use App\Http\Requests\Backend\Master\Customer\EditCustomerRequest;
use App\Http\Requests\Backend\Master\Customer\ListCustomerRequest;
use App\Http\Requests\Backend\Master\Customer\StoreCustomerRequest;
use App\Http\Requests\Backend\Master\Customer\UpdateCustomerRequest;
use App\Models\Main\Customer\Customer;
use App\Repositories\Backend\Master\Customer\CustomerRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Class CustomerController.
 */
class CustomerController extends Controller
{
    /**
     * @var CustomerRepository
     */
    protected $customer;

    /**
     * @param CustomerRepository       $customer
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
    public function index(ListCustomerRequest $request)
    {
        return view('backend.pages.master.customer.index');
    }

    /**
     * @param CreateCustomerRequest $request
     *
     * @return mixed
     */
    public function create(CreateCustomerRequest $request)
    {
        $check = true;
        return view('backend.pages.master.customer.create')
            ->with('count', $this->customer->count())
            ->with('check', $check);
    }

    /**
     * @param StoreCustomerRequest $request
     *
     * @return mixed
     */
    public function store(StoreCustomerRequest $request)
    {
        try {
            //override creator
            $request->merge(array('created_by' => request()->user()->id));
            if ($request->is_active == null) {
                $request->merge(array('is_active' => 0));
            }

            $this->customer->create($request->only('cust_code', 'cust_name', 'is_active', 'created_by', 'updated_by','contact','email','address','province','city','kecamatan','kelurahan','kode_pos','longitude','latitude','description','reff_code','foto'));
            $_saved = true;
        } catch (GeneralException $e) {
            $_saved = false;
        }

        if (! $_saved) {
            return redirect()->route('admin.master.customer.index')->withFlashDanger(trans('customer.alert.create_error'));
        } else {
            return redirect()->route('admin.master.customer.index')->withFlashSuccess(trans('customer.alert.created'));
        }
    }

    /**
     * @param Customer              $customer
     * @param EditCustomerRequest $request
     *
     * @return mixed
     */
    public function edit(Customer $customer, EditCustomerRequest $request)
    {
        $check = $customer->is_active == 1 ? true : false;
        return view('backend.pages.master.customer.edit')
            ->with('check', $check)
            ->with('customer', $customer);
    }

    /**
     * @param DeleteCustomerRequest $request
     *
     * @return mixed
     */
    public function batchDestroy(DeleteCustomerRequest $request)
    {
        if ($request->wantsJson()) {
            $ids = json_decode($request->get('ids'));
            if (is_array($ids)) {
                $_count = 0;
                foreach ($ids as $id) {
                    try {
                        $model = Customer::find($id);
                        if ($model) {
                            $this->customer->delete($model);
                            $_count = $_count + 1;
                        }
                    } catch (\Exception $e) {
                        //$_unpublished = false;
                    }
                }

                if ($_count > 0) {
                    return response()->json(['status' => 'ok', 'message' => $_count.' '.trans('customer.alert.deleted')]);
                } else {
                    return response()->json(['status' => 'ok', 'message' => trans('customer.alert.delete_none')]);
                }
            }

            return response()->json(['status' => 'error', 'message' => trans('customer.alert.delete_error')], 422);
        } else {
            abort(404);
        }
    }

    /**
     * @param Customer              $customer
     * @param UpdateCustomerRequest $request
     *
     * @return mixed
     */
    public function update(Customer $customer, UpdateCustomerRequest $request)
    {
        try {
            //override updater
            $request->merge(array('updated_by' => request()->user()->getKey()));
            if ($request->is_active == null) {
                $request->merge(array('is_active' => 0));
            }
            
            $this->customer->update($customer, $request->only('cust_code', 'cust_name', 'is_active', 'created_by', 'updated_by','contact','email','address','province','city','kecamatan','kelurahan','kode_pos','longitude','latitude','description','reff_code','foto'));
            $_updated = true;
        } catch (GeneralException $e) {
            $_updated = false;
        }

        if (! $_updated) {
            return redirect()->route('admin.master.customer.index')->withFlashDanger(trans('customer.alert.update_error'));
        } else {
            return redirect()->route('admin.master.customer.index')->withFlashSuccess(trans('customer.alert.updated'));
        }
    }

    /**
     * @param Customer   $customer
     * @param DeleteCustomerRequest $request
     *
     * @return mixed
     */
    public function destroy(Customer $customer, DeleteCustomerRequest $request)
    {
        if ($request->wantsJson()) {
            try {
                $this->customer->delete($customer);
                $_deleted = true;
            } catch (GeneralException $e) {
                $_deleted = false;
            }

            if (! $_deleted) {
                return response()->json(['status'=>'error', 'message'=> trans('customer.alert.delete_error')], 422);
            } else {
                return response()->json(['status'=>'ok', 'message'=>trans('customer.alert.deleted')]);
            }
        } else {
            abort(404);
        }
    }

    /**
     * @param Customer              $customer
     * @param ListCustomerRequest $request
     *
     * @return mixed
     */
    public function show(Customer $customer, ListCustomerRequest $request)
    {
        //get Debt
        $query = "select
            transaction_id,
            DATE_FORMAT(date, '%d-%m-%Y %H-%i') as date,
            customer,
            outlet,
            grand_total,
            DATE_FORMAT(due_date, '%d-%m-%Y') as due_date,
            is_debt,
            cast_debt,
            coalesce(t.payment_amount, 0) as payment_amount,
            cast_debt - coalesce(t.payment_amount, 0) as current_debt
        from
            sales_order s
        left join(
            select
                sales_transaction,
                sum(payment_amount) as payment_amount
            from
                sales_payment_detail
            group by
                sales_transaction) as t on
            t.sales_transaction = s.transaction_id
        where
            customer = :customer
            and is_debt = '1'
            and cast_debt > 0
        order by
            date asc";

        $debts = DB::select($query, [
            'customer' => $customer->cust_code
        ]);

        return view('backend.pages.master.customer.show')
            ->with('debts', $debts)
            ->with('customer', $customer);
    }

    /**
     * @param Customer              $customer
     * @param ListCustomerRequest $request
     *
     * @return mixed
     */
    public function print(Customer $customer, ListCustomerRequest $request)
    {
        return view('backend.pages.master.customer.print')
            ->with('customer', $customer);
    }

    /**
     * @param ListCustomerRequest $request
     *
     * @return mixed
     */
    public function select(ListCustomerRequest $request)
    {
        if ($request->has('id')) {
            $id = intval($request->id);

            $query = Customer::where('status', '=', 1)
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
     * @param ListCustomerRequest $request
     *
     * @return mixed
     */
    public function getDetail(ListCustomerRequest $request)
    {
        if ($request->has('id')) {
            $id = $request->id;
            $customer = Customer::where('cust_code', $id)->first();
            if ($customer != null) {
                //check pembayaran jatuh tempo                
                return response()->json(['status'=>'success', 'message'=> 'customer found.', 'data' => $customer], 200);
            } else {
                return response()->json(['status'=>'error', 'message'=> 'not found.'], 200);
            }
        } else {
            abort(404);
        }
    }

    /**
     * @param Request $request
     *
     * @return mixed
     */
    public function getDetailDebt(Request $request)
    {
        if ($request->has('id')) {
            $id = $request->id;
            $customer = Customer::where('cust_code', $id)->first();
            if ($customer != null) {
                //get Debt
                $query = "select
                    transaction_id,
                    date,
                    customer,
                    outlet,
                    grand_total,
                    DATE_FORMAT(due_date, '%d-%m-%Y') as due_date,
                    is_debt,
                    cast_debt,
                    coalesce(t.payment_amount, 0) as payment_amount,
                    cast_debt - coalesce(t.payment_amount, 0) as current_debt
                from
                    sales_order s
                left join(
                    select
                        sales_transaction,
                        sum(payment_amount) as payment_amount
                    from
                        sales_payment_detail
                    group by
                        sales_transaction) as t on
                    t.sales_transaction = s.transaction_id
                where
                    customer = :customer
                    and is_debt = '1'
                    and cast_debt > 0
                order by
                    date asc";

                $detail = DB::select($query, [
                    'customer' => $id
                ]);

                //check pembayaran jatuh tempo                
                return response()->json(['status'=>'success', 'message'=> 'customer found.', 'data' => $customer, 'detail' => $detail], 200);
            } else {
                return response()->json(['status'=>'error', 'message'=> 'not found.'], 200);
            }
        } else {
            abort(404);
        }
    }
}
