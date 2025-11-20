<?php

namespace App\Http\Controllers\Backend\Master\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Master\Category\ListCategoryRequest;
use App\Repositories\Backend\Master\Category\CategoryRepository;
use Yajra\DataTables\Facades\DataTables;

/**
 * Class CategoryTableController.
 */
class CategoryTableController extends Controller
{
    /**
     * @var CategoryRepository
     */
    protected $category;

    /**
     * @param CategoryRepository $category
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
    public function get(ListCategoryRequest $request)
    {
        return Datatables::of($this->category->getForDataTable($request->get('status')))
            ->rawColumns(['actions','category_status'])
            ->addColumn('actions', function ($category) {
                return $category->action_buttons;
            })
            ->addColumn('index', function ($category) {
                return $category->getKey();
            })
            ->editColumn('category_status', function ($category) {
                return $category->status_label;
            })
            ->make(true);
    }
}
