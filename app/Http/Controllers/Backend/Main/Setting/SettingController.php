<?php

namespace App\Http\Controllers\Backend\Main\Setting;

use App\Exceptions\GeneralException;
use App\Helpers\General\UtilityHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Main\Setting\EditSettingRequest;
use App\Http\Requests\Backend\Main\Setting\ListSettingRequest;
use App\Http\Requests\Backend\Main\Setting\UpdateSettingRequest;
use App\Models\Main\WebSetting\WebSetting as Setting;
use App\Repositories\Backend\Main\Setting\SettingRepository;

/**
 * Class SettingController.
 */
class SettingController extends Controller
{
    /**
     * @var SettingRepository
     */
    protected $settings;

    /**
     * @param SettingRepository       $settings
     */
    public function __construct(SettingRepository $settings)
    {
        $this->settings = $settings;
    }

    /**
     * @param ListSettingRequest $request
     *
     * @return mixed
     */
    public function index(ListSettingRequest $request)
    {
        //By category
        $company = Setting::where('setting_category', 'company')->orderBy('sort', 'asc')->get();
        $ttd = Setting::where('setting_category', 'ttd')->orderBy('sort', 'asc')->get();

        return view('backend.pages.main.setting.show')
            ->with('company', $company)
            ->with('ttd', $ttd);
    }

    /**
     * @param Setting              $setting
     * @param EditSettingRequest $request
     *
     * @return mixed
     */
    public function edit(EditSettingRequest $request)
    {
        //By category
        $company = Setting::where('setting_category', 'company')->orderBy('sort', 'asc')->get();
        $ttd = Setting::where('setting_category', 'ttd')->orderBy('sort', 'asc')->get();

        return view('backend.pages.main.setting.edit')
        ->with('company', $company)
        ->with('ttd', $ttd);
    }

    /**
     * @param UpdateSettingRequest $request
     *
     * @return mixed
     */
    public function update(UpdateSettingRequest $request)
    {
        $setting = Setting::orderBy('sort', 'asc')->get();

        //override updater
        $request->merge(['updated_by' => request()->user()->getKey()]);

        try {
            foreach ($setting as $key) {
                if ($key->type == 'file') {
                    if ($request[$key->setting_name] != null) {
                        $imgFile = $request->file($key->setting_name);
                        $destination_path = storage_path('app/public/img');
                        $name = $key->setting_name;
                        $upload = UtilityHelper::uploadImage($imgFile, $destination_path, $name);
                        if ($upload['error'] > 0) {
                            return redirect()->route('admin.main.setting.index')->withFlashWarning($upload['message']);
                        }
                
                        $new_name = $upload['new_name'];
                        $image_save = '/storage/img/' . $new_name;

                        Setting::where('setting_name', $key->setting_name)->update([
                            'setting_value' => $image_save
                        ]);
                    }
                }else{
                    Setting::where('setting_name', $key->setting_name)->update([
                        'setting_value' => $request[$key->setting_name] == null ? '' : $request[$key->setting_name]
                    ]);
                }
            }

            $_updated = true;
        } catch (GeneralException $e) {
            $_updated = false;
        }

        if (! $_updated) {
            return redirect()->route('admin.main.setting.index')->withFlashDanger(trans('settings.alert.update_error'));
        }

        return redirect()->route('admin.main.setting.index')->withFlashSuccess(trans('settings.alert.updated'));
    }
}
