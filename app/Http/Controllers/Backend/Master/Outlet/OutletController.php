<?php

namespace App\Http\Controllers\Backend\Master\Outlet;

use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Master\Outlet\CreateOutletRequest;
use App\Http\Requests\Backend\Master\Outlet\DeleteOutletRequest;
use App\Http\Requests\Backend\Master\Outlet\EditOutletRequest;
use App\Http\Requests\Backend\Master\Outlet\ListOutletRequest;
use App\Http\Requests\Backend\Master\Outlet\StoreOutletRequest;
use App\Http\Requests\Backend\Master\Outlet\UpdateOutletRequest;
use App\Models\Main\Outlet\Outlet;
use App\Repositories\Backend\Master\Outlet\OutletRepository;

/**
 * Class OutletController.
 */
class OutletController extends Controller
{
    /**
     * @var OutletRepository
     */
    protected $outlet;

    /**
     * @param OutletRepository       $outlet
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
    public function index(ListOutletRequest $request)
    {
        return view('backend.pages.master.outlet.index');
    }

    /**
     * @param CreateOutletRequest $request
     *
     * @return mixed
     */
    public function create(CreateOutletRequest $request)
    {
        $check = true;
        return view('backend.pages.master.outlet.create')
            ->with('count', $this->outlet->count())
            ->with('check', $check);
    }

    /**
     * @param StoreOutletRequest $request
     *
     * @return mixed
     */
    public function store(StoreOutletRequest $request)
    {
        try {
            //override creator
            $request->merge(array('created_by' => request()->user()->id));
            if ($request->is_active == null) {
                $request->merge(array('is_active' => 0));
            }

            $this->outlet->create($request->only('outlet_code', 'outlet_name', 'is_active', 'created_by', 'updated_by','pic','email','address','province','city','kecamatan','kelurahan','kode_pos','longitude','latitude','description','pic_contact','manager', 'no_telp', 'outlet_type'));
            $_saved = true;
        } catch (GeneralException $e) {
            $_saved = false;
        }

        if (! $_saved) {
            return redirect()->route('admin.master.outlet.index')->withFlashDanger(trans('outlet.alert.create_error'));
        } else {
            return redirect()->route('admin.master.outlet.index')->withFlashSuccess(trans('outlet.alert.created'));
        }
    }

    /**
     * @param Outlet              $outlet
     * @param EditOutletRequest $request
     *
     * @return mixed
     */
    public function edit(Outlet $outlet, EditOutletRequest $request)
    {
        $check = $outlet->is_active == 1 ? true : false;
        return view('backend.pages.master.outlet.edit')
            ->with('check', $check)
            ->with('outlet', $outlet);
    }

    /**
     * @param DeleteOutletRequest $request
     *
     * @return mixed
     */
    public function batchDestroy(DeleteOutletRequest $request)
    {
        if ($request->wantsJson()) {
            $ids = json_decode($request->get('ids'));
            if (is_array($ids)) {
                $_count = 0;
                foreach ($ids as $id) {
                    try {
                        $model = Outlet::find($id);
                        if ($model) {
                            $this->outlet->delete($model);
                            $_count = $_count + 1;
                        }
                    } catch (\Exception $e) {
                        //$_unpublished = false;
                    }
                }

                if ($_count > 0) {
                    return response()->json(['status' => 'ok', 'message' => $_count.' '.trans('outlet.alert.deleted')]);
                } else {
                    return response()->json(['status' => 'ok', 'message' => trans('outlet.alert.delete_none')]);
                }
            }

            return response()->json(['status' => 'error', 'message' => trans('outlet.alert.delete_error')], 422);
        } else {
            abort(404);
        }
    }

    /**
     * @param Outlet              $outlet
     * @param UpdateOutletRequest $request
     *
     * @return mixed
     */
    public function update(Outlet $outlet, UpdateOutletRequest $request)
    {
        try {
            //override updater
            $request->merge(array('updated_by' => request()->user()->getKey()));
            if ($request->is_active == null) {
                $request->merge(array('is_active' => 0));
            }
            
            $this->outlet->update($outlet, $request->only('outlet_code', 'outlet_name', 'is_active', 'created_by', 'updated_by','pic','email','address','province','city','kecamatan','kelurahan','kode_pos','longitude','latitude','description','pic_contact','manager', 'no_telp', 'outlet_type'));
            $_updated = true;
        } catch (GeneralException $e) {
            $_updated = false;
        }

        if (! $_updated) {
            return redirect()->route('admin.master.outlet.index')->withFlashDanger(trans('outlet.alert.update_error'));
        } else {
            return redirect()->route('admin.master.outlet.index')->withFlashSuccess(trans('outlet.alert.updated'));
        }
    }

    /**
     * @param Outlet   $outlet
     * @param DeleteOutletRequest $request
     *
     * @return mixed
     */
    public function destroy(Outlet $outlet, DeleteOutletRequest $request)
    {
        if ($request->wantsJson()) {
            try {
                $this->outlet->delete($outlet);
                $_deleted = true;
            } catch (GeneralException $e) {
                $_deleted = false;
            }

            if (! $_deleted) {
                return response()->json(['status'=>'error', 'message'=> trans('outlet.alert.delete_error')], 422);
            } else {
                return response()->json(['status'=>'ok', 'message'=>trans('outlet.alert.deleted')]);
            }
        } else {
            abort(404);
        }
    }

    /**
     * @param Outlet              $outlet
     * @param ListOutletRequest $request
     *
     * @return mixed
     */
    public function show(Outlet $outlet, ListOutletRequest $request)
    {
        return view('backend.pages.master.outlet.show')
            ->with('outlet', $outlet);
    }

    /**
     * @param Outlet              $outlet
     * @param ListOutletRequest $request
     *
     * @return mixed
     */
    public function print(Outlet $outlet, ListOutletRequest $request)
    {
        return view('backend.pages.master.outlet.print')
            ->with('outlet', $outlet);
    }

    /**
     * @param ListOutletRequest $request
     *
     * @return mixed
     */
    public function select(ListOutletRequest $request)
    {
        if ($request->has('id')) {
            $id = intval($request->id);

            $query = Outlet::where('status', '=', 1)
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
     * @param ListOutletRequest $request
     *
     * @return mixed
     */
    public function getDetail(ListOutletRequest $request)
    {
        if ($request->has('id')) {
            $id = intval($request->id);
            $outlet = $this->outlet->getById($id);
            if ($outlet != null) {
                return  $outlet;
            } else {
                return response()->json(['status'=>'error', 'message'=> 'not found.'], 404);
            }
        } else {
            abort(404);
        }
    }
}
