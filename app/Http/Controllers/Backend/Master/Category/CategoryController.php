<?php

namespace App\Http\Controllers\Backend\Master\Category;

use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Master\Category\CreateCategoryRequest;
use App\Http\Requests\Backend\Master\Category\DeleteCategoryRequest;
use App\Http\Requests\Backend\Master\Category\EditCategoryRequest;
use App\Http\Requests\Backend\Master\Category\ListCategoryRequest;
use App\Http\Requests\Backend\Master\Category\StoreCategoryRequest;
use App\Http\Requests\Backend\Master\Category\UpdateCategoryRequest;
use App\Models\Main\Category\Category;
use App\Repositories\Backend\Master\Category\CategoryRepository;

/**
 * Class CategoryController.
 */
class CategoryController extends Controller
{
    /**
     * @var CategoryRepository
     */
    protected $category;

    /**
     * @param CategoryRepository       $category
     */
    public function __construct(CategoryRepository $category)
    {
        $this->category = $category;
    }

    /**
     * @param ListCategoryRequest $request
     *
     * @return mixed
     */
    public function index(ListCategoryRequest $request)
    {
        return view('backend.pages.master.category.index');
    }

    /**
     * @param CreateCategoryRequest $request
     *
     * @return mixed
     */
    public function create(CreateCategoryRequest $request)
    {
        $check = true;
        return view('backend.pages.master.category.create')
            ->with('count', $this->category->count())
            ->with('check', $check);
    }

    /**
     * @param StoreCategoryRequest $request
     *
     * @return mixed
     */
    public function store(StoreCategoryRequest $request)
    {
        try {
            //override creator
            $request->merge(array('created_by' => request()->user()->id));
            if ($request->category_status == null) {
                $request->merge(array('category_status' => 0));
            }

            $this->category->create($request->only('category_id', 'category_name', 'category_status', 'created_by', 'updated_by'));
            $_saved = true;
        } catch (GeneralException $e) {
            $_saved = false;
        }

        if (! $_saved) {
            return redirect()->route('admin.master.category.index')->withFlashDanger(trans('category.alert.create_error'));
        } else {
            return redirect()->route('admin.master.category.index')->withFlashSuccess(trans('category.alert.created'));
        }
    }

    /**
     * @param Category              $category
     * @param EditCategoryRequest $request
     *
     * @return mixed
     */
    public function edit(Category $category, EditCategoryRequest $request)
    {
        $check = $category->category_status == 1 ? true : false;
        return view('backend.pages.master.category.edit')
            ->with('check', $check)
            ->with('category', $category);
    }

    /**
     * @param DeleteCategoryRequest $request
     *
     * @return mixed
     */
    public function batchDestroy(DeleteCategoryRequest $request)
    {
        if ($request->wantsJson()) {
            $ids = json_decode($request->get('ids'));
            if (is_array($ids)) {
                $_count = 0;
                foreach ($ids as $id) {
                    try {
                        $model = Category::find($id);
                        if ($model) {
                            $this->category->delete($model);
                            $_count = $_count + 1;
                        }
                    } catch (\Exception $e) {
                        //$_unpublished = false;
                    }
                }

                if ($_count > 0) {
                    return response()->json(['status' => 'ok', 'message' => $_count.' '.trans('category.alert.deleted')]);
                } else {
                    return response()->json(['status' => 'ok', 'message' => trans('category.alert.delete_none')]);
                }
            }

            return response()->json(['status' => 'error', 'message' => trans('category.alert.delete_error')], 422);
        } else {
            abort(404);
        }
    }

    /**
     * @param Category              $category
     * @param UpdateCategoryRequest $request
     *
     * @return mixed
     */
    public function update(Category $category, UpdateCategoryRequest $request)
    {
        try {
            //override updater
            $request->merge(array('updated_by' => request()->user()->getKey()));
            if ($request->category_status == null) {
                $request->merge(array('category_status' => 0));
            }
            
            $this->category->update($category, $request->only('category_id', 'category_name', 'category_status', 'created_by', 'updated_by'));
            $_updated = true;
        } catch (GeneralException $e) {
            $_updated = false;
        }

        if (! $_updated) {
            return redirect()->route('admin.master.category.index')->withFlashDanger(trans('category.alert.update_error'));
        } else {
            return redirect()->route('admin.master.category.index')->withFlashSuccess(trans('category.alert.updated'));
        }
    }

    /**
     * @param Category   $category
     * @param DeleteCategoryRequest $request
     *
     * @return mixed
     */
    public function destroy(Category $category, DeleteCategoryRequest $request)
    {
        if ($request->wantsJson()) {
            try {
                $this->category->delete($category);
                $_deleted = true;
            } catch (GeneralException $e) {
                $_deleted = false;
            }

            if (! $_deleted) {
                return response()->json(['status'=>'error', 'message'=> trans('category.alert.delete_error')], 422);
            } else {
                return response()->json(['status'=>'ok', 'message'=>trans('category.alert.deleted')]);
            }
        } else {
            abort(404);
        }
    }

    /**
     * @param Category              $category
     * @param ListCategoryRequest $request
     *
     * @return mixed
     */
    public function show(Category $category, ListCategoryRequest $request)
    {
        return view('backend.pages.master.category.show')
            ->with('category', $category);
    }

    /**
     * @param Category              $category
     * @param ListCategoryRequest $request
     *
     * @return mixed
     */
    public function print(Category $category, ListCategoryRequest $request)
    {
        return view('backend.pages.master.category.print')
            ->with('category', $category);
    }

    /**
     * @param ListCategoryRequest $request
     *
     * @return mixed
     */
    public function select(ListCategoryRequest $request)
    {
        if ($request->has('id')) {
            $id = intval($request->id);

            $query = Category::where('status', '=', 1)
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
     * @param ListCategoryRequest $request
     *
     * @return mixed
     */
    public function getDetail(ListCategoryRequest $request)
    {
        if ($request->has('id')) {
            $id = intval($request->id);
            $category = $this->category->getById($id);
            if ($category != null) {
                return  $category;
            } else {
                return response()->json(['status'=>'error', 'message'=> 'not found.'], 404);
            }
        } else {
            abort(404);
        }
    }
}
