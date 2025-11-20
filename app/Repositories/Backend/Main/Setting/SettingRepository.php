<?php

namespace App\Repositories\Backend\Main\Setting;

use App\Events\Backend\Main\Setting\SettingUpdated;
use App\Exceptions\GeneralException;
use App\Models\Main\Setting\Setting;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class SettingRepository.
 */
class SettingRepository extends BaseRepository
{
    /**
     * Associated Repository Model.
     */
    public const MODEL = Setting::class;

    /**
     * SettingRepository constructor.
     *
     * @param  Setting  $model
     */
    public function __construct(Setting $model)
    {
        $this->model = $model;
    }

    /**
     * @param Model $setting
     * @param  $input
     *
     * @throws GeneralException
     *
     * @return bool
     */
    public function update(Model $setting, array $input)
    {
        // $setting->name = $input['name'];
        // $setting->uuid = $input['uuid'];

        $setting->updated_by = (isset($input['updated_by']) ? (int) $input['updated_by'] : auth()->user()->id);
        unset($setting->created_by);

        DB::transaction(function () use ($setting, $input) {
            try {
                $setting->save();
                event(new SettingUpdated($setting));

                return true;
            } catch (\Exception $e) {
                Log::debug('Setting Repository Update Error! '.$e->getMessage());

                throw new GeneralException(trans('settings.alert.update_error'));
            }
        });
    }
}
