<?php

namespace App\Repositories\Backend\Master\Outlet;

use App\Exceptions\GeneralException;
use App\Models\Main\Outlet\Outlet;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class OutletRepository.
 */
class OutletRepository extends BaseRepository
{
    /**
     * Associated Repository Model.
     */
    public const MODEL = Outlet::class;

    /**
     * OutletRepository constructor.
     *
     * @param  Outlet  $model
     */
    public function __construct(Outlet $model)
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

        return $data->with(['typeRelation'])->select(['id','outlet_code', 'outlet_name','pic','email','address','province','city','kecamatan','kelurahan','kode_pos','longitude','latitude','description','pic_contact','manager' , 'no_telp', 'outlet_type', 'is_active', 'created_at', 'updated_at']);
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
            $outlet = self::MODEL;
            $outlet = new $outlet();

            $outlet->outlet_code = $input['outlet_code'];
            $outlet->outlet_name = $input['outlet_name'];
            $outlet->is_active = $input['is_active'];
            $outlet->pic = $input['pic'];
            $outlet->email = $input['email'];
            $outlet->address = $input['address'];
            $outlet->province = $input['province'];
            $outlet->city = $input['city'];
            $outlet->kecamatan = $input['kecamatan'];
            $outlet->kelurahan = $input['kelurahan'];
            $outlet->kode_pos = $input['kode_pos'];
            $outlet->longitude = $input['longitude'];
            $outlet->latitude = $input['latitude'];
            $outlet->description = $input['description'];
            $outlet->pic_contact = $input['pic_contact'];
            $outlet->manager = $input['manager'];
            $outlet->outlet_type = $input['outlet_type'];
            $outlet->no_telp = $input['no_telp'];

            $outlet->created_by = (isset($input['created_by']) ? $input['created_by'] : auth()->user->id);
            unset($outlet->updated_by);

            try {
                $outlet->save();

                return true;
            } catch (\Exception $e) {
                Log::debug('Outlet Repository Create Error! '.$e->getMessage());
                throw new GeneralException(trans('outlet.alert.create_error'));
            }
        });
    }

    /**
     * @param Model $outlet
     * @param  $input
     *
     * @throws GeneralException
     *
     * @return bool
     */
    public function update(Model $outlet, array $input)
    {
        // $outlet->id = $input['id'];
        $outlet->outlet_code = $input['outlet_code'];
        $outlet->outlet_name = $input['outlet_name'];
        $outlet->is_active = $input['is_active'];
        $outlet->pic = $input['pic'];
        $outlet->email = $input['email'];
        $outlet->address = $input['address'];
        $outlet->province = $input['province'];
        $outlet->city = $input['city'];
        $outlet->kecamatan = $input['kecamatan'];
        $outlet->kelurahan = $input['kelurahan'];
        $outlet->kode_pos = $input['kode_pos'];
        $outlet->longitude = $input['longitude'];
        $outlet->latitude = $input['latitude'];
        $outlet->description = $input['description'];
        $outlet->pic_contact = $input['pic_contact'];
        $outlet->manager = $input['manager'];
        $outlet->outlet_type = $input['outlet_type'];
        $outlet->no_telp = $input['no_telp'];

        $outlet->updated_by = (isset($input['updated_by']) ? (int) $input['updated_by'] : auth()->user->getKey());
        unset($outlet->created_by);

        DB::transaction(function () use ($outlet, $input) {
            try {
                $outlet->save();

                return true;
            } catch (\Exception $e) {
                Log::debug('Outlet Repository Update Error! '.$e->getMessage());
                throw new GeneralException(trans('outlet.alert.update_error'));
            }
        });
    }

    /**
     * @param Model $outlet
     *
     * @throws GeneralException
     *
     * @return bool
     */
    public function delete(Model $outlet)
    {
        DB::transaction(function () use ($outlet) {
            try {
                $outlet->delete();

                return true;
            } catch (\Exception $e) {
                Log::debug('Outlet Repository Delete Error! '.$e->getMessage());
                throw new GeneralException(trans('outlet.alert.delete_error'));
            }
        });
    }
}
