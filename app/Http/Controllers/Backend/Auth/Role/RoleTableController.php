<?php

namespace App\Http\Controllers\Backend\Auth\Role;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Auth\Role\ManageRoleRequest;
use App\Repositories\Backend\Auth\RoleRepository;
use Yajra\DataTables\Facades\DataTables;

/**
 * Class RoleTableController.
 */
class RoleTableController extends Controller
{
    /**
     * @var RoleRepository
     */
    protected $roles;

    /**
     * @param RoleRepository $roles
     */
    public function __construct(RoleRepository $roles)
    {
        $this->roles = $roles;
    }

    /**
     * @param ManageRoleRequest $request
     *
     * @return mixed
     */
    public function __invoke(ManageRoleRequest $request)
    {
        return Datatables::of($this->roles->getForDataTable())
            ->escapeColumns(['name'])
            ->editColumn('name', function ($role) {
                return str_replace('-', ' ', ucwords($role->name, ' -'));
            })
            ->addColumn('permissions', function ($role) {
                if ($role->id === 1) {
                    return '<span class="label label-success">'.trans('labels.general.all').'</span>';
                }

                if ($role->permissions->count()) {
                    $permission_list = [];
                    foreach ($role->permissions as $permission) {
                        $permission_list[] = str_replace('-', ' ', ucwords($permission->name, ' -'));
                    }
                    $permission_string = implode(',', $permission_list);

                    return $permission_string;
                }

                return '<span class="label label-danger">'.trans('labels.general.none').'</span>';
            })
            ->addColumn('users', function ($role) {
                return $role->users->count();
            })
            ->addColumn('actions', function ($role) {
                // return $role->action_buttons;
                if ($role->id !== 1) {
                    return "
                    <div class='btn-group' role='group' aria-label='".__('labels.backend.access.users.user_actions')."'>
                        <a href='".route('admin.auth.role.edit', $role)."' class='btn btn-primary' data-toggle='tooltip' data-placement='top' title='".__('buttons.general.crud.edit')."'>
                            <i class='fas fa-edit'></i>
                        </a>

                        <a href='".route('admin.auth.role.destroy', $role)."'
                           data-method='delete' id='delete-link' data-id='".$role->id."'
                           class='btn btn-danger' data-toggle='tooltip' data-placement='top' title='@lang('buttons.general.crud.delete')'>
                            <i class='fas fa-trash'></i>
                        </a>
                    </div>
                    ";
                }

                return '';
            })
            ->addColumn('index', function ($role) {
                return $role->getKey();
            })
            ->make(true);
    }

    public function get(ManageRoleRequest $request)
    {
        return Datatables::of($this->roles->getForDataTable())
            ->escapeColumns(['name'])
            ->editColumn('name', function ($role) {
                return str_replace('-', ' ', ucwords($role->name, ' -'));
            })
            ->addColumn('permissions', function ($role) {
                if ($role->id === 1) {
                    return '<span class="label label-success">'.trans('labels.general.all').'</span>';
                }

                if ($role->permissions->count()) {
                    $permission_list = [];
                    foreach ($role->permissions as $permission) {
                        $permission_list[] = str_replace('-', ' ', ucwords($permission->name, ' -'));
                    }
                    $permission_string = implode(',', $permission_list);

                    return $permission_string;
                }

                return '<span class="label label-danger">'.trans('labels.general.none').'</span>';
            })
            ->addColumn('users', function ($role) {
                return $role->users->count();
            })
            ->addColumn('actions', function ($role) {
                if ($role->id !== 1) {
                    return "
                    <div class='btn-group btn-group-sm' role='group' aria-label='".__('labels.backend.access.users.user_actions')."'>
                        <a href='".route('admin.auth.role.edit', $role)."' class='btn btn-primary' data-toggle='tooltip' data-placement='top' title='".__('buttons.general.crud.edit')."'>
                            <i class='fas fa-edit'></i>
                        </a>

                        <a href='".route('admin.auth.role.destroy', $role)."'
                           data-method='delete' id='delete-link' data-id='".$role->id."'
                           class='btn btn-danger' data-toggle='tooltip' data-placement='top' title='@lang('buttons.general.crud.delete')'>
                            <i class='fas fa-trash'></i>
                        </a>
                    </div>
                    ";
                }

                return '';
            })
            ->make(true);
    }
}
