<?php

namespace App\Repositories\Backend\Master\Category;

use App\Exceptions\GeneralException;
use App\Models\Main\Category\Category;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class CategoryRepository.
 */
class CategoryRepository extends BaseRepository
{
    /**
     * Associated Repository Model.
     */
    public const MODEL = Category::class;

    /**
     * CategoryRepository constructor.
     *
     * @param  Category  $model
     */
    public function __construct(Category $model)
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

        return $data->select(['id','category_id', 'category_name', 'category_status', 'created_at', 'updated_at']);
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
            $category = self::MODEL;
            $category = new $category();

            $category->category_id = $input['category_id'];
            $category->category_name = $input['category_name'];
            $category->category_status = $input['category_status'];

            $category->created_by = (isset($input['created_by']) ? $input['created_by'] : auth()->user->id);
            unset($category->updated_by);

            try {
                $category->save();

                return true;
            } catch (\Exception $e) {
                Log::debug('Category Repository Create Error! '.$e->getMessage());
                throw new GeneralException(trans('category.alert.create_error'));
            }
        });
    }

    /**
     * @param Model $category
     * @param  $input
     *
     * @throws GeneralException
     *
     * @return bool
     */
    public function update(Model $category, array $input)
    {
        // $category->id = $input['id'];
        $category->category_id = $input['category_id'];
        $category->category_name = $input['category_name'];
        $category->category_status = $input['category_status'];

        $category->updated_by = (isset($input['updated_by']) ? (int) $input['updated_by'] : auth()->user->getKey());
        unset($category->created_by);

        DB::transaction(function () use ($category, $input) {
            try {
                $category->save();

                return true;
            } catch (\Exception $e) {
                Log::debug('Category Repository Update Error! '.$e->getMessage());
                throw new GeneralException(trans('category.alert.update_error'));
            }
        });
    }

    /**
     * @param Model $category
     *
     * @throws GeneralException
     *
     * @return bool
     */
    public function delete(Model $category)
    {
        DB::transaction(function () use ($category) {
            try {
                $category->delete();

                return true;
            } catch (\Exception $e) {
                Log::debug('Category Repository Delete Error! '.$e->getMessage());
                throw new GeneralException(trans('category.alert.delete_error'));
            }
        });
    }
}
