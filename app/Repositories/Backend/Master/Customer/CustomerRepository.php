<?php

namespace App\Repositories\Backend\Master\Customer;

use App\Exceptions\GeneralException;
use App\Models\Main\Customer\Customer;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class CustomerRepository.
 */
class CustomerRepository extends BaseRepository
{
    /**
     * Associated Repository Model.
     */
    public const MODEL = Customer::class;

    /**
     * CustomerRepository constructor.
     *
     * @param  Customer  $model
     */
    public function __construct(Customer $model)
    {
        $this->model = $model;
    }

    /**
     * @param string $order_by
     * @param string $sort
     *
     * @return mixed
     */
    public function getAll($order_by = 'id', $sort = 'asc')
    {
        return $this->newQuery()
            ->orderBy($order_by, $sort)
            ->get();
    }

    /**
     * @return mixed
     */
    public function getForDataTable($status = -1)
    {
        $data = $this->model;

        return $data->select(['id','cust_code', 'cust_name','contact','email','address','province','city','kecamatan','kelurahan','kode_pos','longitude','latitude','description','reff_code','foto' , 'is_active', 'created_at', 'updated_at']);
    }

    /**
     * @param array $input
     *
     * @throws GeneralException
     *
     * @return bool
     */
    public function create(array $input)
    {
        DB::transaction(function () use ($input) {
            $customer = self::MODEL;
            $customer = new $customer();

            $customer->cust_code = $input['cust_code'];
            $customer->cust_name = $input['cust_name'];
            $customer->is_active = $input['is_active'];
            $customer->contact = $input['contact'];
            $customer->email = $input['email'];
            $customer->address = $input['address'];
            $customer->province = $input['province'];
            $customer->city = $input['city'];
            $customer->kecamatan = $input['kecamatan'];
            $customer->kelurahan = $input['kelurahan'];
            $customer->kode_pos = $input['kode_pos'];
            $customer->longitude = $input['longitude'];
            $customer->latitude = $input['latitude'];
            $customer->description = $input['description'];
            $customer->reff_code = $input['reff_code'];
            $customer->cust_status = 1;
            // $customer->foto = $input['foto'];

            $customer->created_by = (isset($input['created_by']) ? $input['created_by'] : auth()->user->id);
            unset($customer->updated_by);

            try {
                $customer->save();

                return true;
            } catch (\Exception $e) {
                Log::debug('Customer Repository Create Error! '.$e->getMessage());
                throw new GeneralException(trans('customer.alert.create_error'));
            }
        });
    }

    /**
     * @param Model $customer
     * @param  $input
     *
     * @throws GeneralException
     *
     * @return bool
     */
    public function update(Model $customer, array $input)
    {
        // $customer->id = $input['id'];
        $customer->cust_code = $input['cust_code'];
        $customer->cust_name = $input['cust_name'];
        $customer->is_active = $input['is_active'];
        $customer->contact = $input['contact'];
        $customer->email = $input['email'];
        $customer->address = $input['address'];
        $customer->province = $input['province'];
        $customer->city = $input['city'];
        $customer->kecamatan = $input['kecamatan'];
        $customer->kelurahan = $input['kelurahan'];
        $customer->kode_pos = $input['kode_pos'];
        $customer->longitude = $input['longitude'];
        $customer->latitude = $input['latitude'];
        $customer->description = $input['description'];
        $customer->reff_code = $input['reff_code'];
        $customer->cust_status = 1;
        // $customer->foto = $input['foto'];

        $customer->updated_by = (isset($input['updated_by']) ? (int) $input['updated_by'] : auth()->user->getKey());
        unset($customer->created_by);

        DB::transaction(function () use ($customer, $input) {
            try {
                $customer->save();

                return true;
            } catch (\Exception $e) {
                Log::debug('Customer Repository Update Error! '.$e->getMessage());
                throw new GeneralException(trans('customer.alert.update_error'));
            }
        });
    }

    /**
     * @param Model $customer
     *
     * @throws GeneralException
     *
     * @return bool
     */
    public function delete(Model $customer)
    {
        DB::transaction(function () use ($customer) {
            try {
                $customer->delete();

                return true;
            } catch (\Exception $e) {
                Log::debug('Customer Repository Delete Error! '.$e->getMessage());
                throw new GeneralException(trans('customer.alert.delete_error'));
            }
        });
    }
}
