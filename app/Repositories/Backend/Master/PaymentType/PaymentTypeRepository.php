<?php

namespace App\Repositories\Backend\Master\PaymentType;

use App\Exceptions\GeneralException;
use App\Models\Main\PaymentType\PaymentType;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class PaymentTypeRepository.
 */
class PaymentTypeRepository extends BaseRepository
{
    /**
     * Associated Repository Model.
     */
    public const MODEL = PaymentType::class;

    /**
     * PaymentTypeRepository constructor.
     *
     * @param  PaymentType  $model
     */
    public function __construct(PaymentType $model)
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

        return $data->select(['id','type','type_name', 'is_active', 'is_confirm', 'is_debt', 'created_at', 'updated_at']);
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
            $paymenttype = self::MODEL;
            $paymenttype = new $paymenttype();

            $paymenttype->type = $input['type'];
            $paymenttype->is_active = $input['is_active'] ?? 0;
            $paymenttype->is_confirm = $input['is_confirm'] ?? 0;
            $paymenttype->type_name = $input['type_name'];

            $paymenttype->created_by = (isset($input['created_by']) ? $input['created_by'] : auth()->user->id);
            unset($paymenttype->updated_by);

            try {
                $paymenttype->save();

                return true;
            } catch (\Exception $e) {
                Log::debug('PaymentType Repository Create Error! '.$e->getMessage());
                throw new GeneralException(trans('payment-type.alert.create_error'));
            }
        });
    }

    /**
     * @param Model $paymenttype
     * @param  $input
     *
     * @throws GeneralException
     *
     * @return bool
     */
    public function update(Model $paymenttype, array $input)
    {
        $paymenttype->type = $input['type'];
        $paymenttype->is_active = $input['is_active'] ?? 0;
        $paymenttype->is_confirm = $input['is_confirm'] ?? 0;
        $paymenttype->type_name = $input['type_name'];

        $paymenttype->updated_by = (isset($input['updated_by']) ? (int) $input['updated_by'] : auth()->user->getKey());
        unset($paymenttype->created_by);

        DB::transaction(function () use ($paymenttype, $input) {
            try {
                $paymenttype->save();

                return true;
            } catch (\Exception $e) {
                Log::debug('PaymentType Repository Update Error! '.$e->getMessage());
                throw new GeneralException(trans('payment-type.alert.update_error'));
            }
        });
    }

    /**
     * @param Model $paymenttype
     *
     * @throws GeneralException
     *
     * @return bool
     */
    public function delete(Model $paymenttype)
    {
        DB::transaction(function () use ($paymenttype) {
            try {
                $paymenttype->delete();

                return true;
            } catch (\Exception $e) {
                Log::debug('PaymentType Repository Delete Error! '.$e->getMessage());
                throw new GeneralException(trans('payment-type.alert.delete_error'));
            }
        });
    }
}
