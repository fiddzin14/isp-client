<?php

namespace App\Http\Controllers\Backend\Auth\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Auth\User\ManageUserRequest;
use App\Repositories\Backend\Auth\UserRepository;
use Yajra\DataTables\Facades\DataTables;

/**
 * Class UserTableController.
 */
class UserTableController extends Controller
{
    /**
     * @var UserRepository
     */
    protected $users;

    /**
     * @param UserRepository $users
     */
    public function __construct(UserRepository $users)
    {
        $this->users = $users;
    }

    /**
     * @param ManageUserRequest $request
     *
     * @return mixed
     */
    public function __invoke(ManageUserRequest $request)
    {
        return Datatables::of($this->users->getForDataTable($request->get('type')))
            ->escapeColumns(['first_name', 'last_name', 'email'.'username'])
            ->editColumn('confirmed', function ($user) {
                return $user->confirmed_label;
            })
            ->addColumn('roles', function ($user) {
                return $user->roles_label;
            })
            ->addColumn('permissions', function ($user) {
                return $user->permissions_label;
            })
            ->editColumn('updated_at', function ($user) {
                return $user->updated_at->diffForHumans();
            })
            ->editColumn('confirmed', function ($user) {
                if ($user->isConfirmed()) {
                    if ($user->id !== 1 && $user->id !== auth()->id()) {
                        return "<a href='".route('admin.auth.user.unconfirm', $user)."' data-toggle='tooltip' data-placement='top' title='".__('buttons.backend.access.users.unconfirm')."' name='confirm_item' id='confirm-link' data-id='".$user->id."'>
                    <span class='badge bg-success rounded-pill' style='cursor:pointer'>".__('labels.general.yes').'</span></a>';
                    }

                    return "<span class='badge bg-success rounded-pill'>".__('labels.general.yes').'</span>';
                }

                return "<a href='".route('admin.auth.user.confirm', $user)."' data-toggle='tooltip' data-placement='top' title='".__('buttons.backend.access.users.confirm')." name='confirm_item' id='unconfirm-link' data-id='".$user->id."'>
                <span class='badge bg-danger rounded-pill' style='cursor:pointer'>".__('labels.general.no').'</span>
                </a>';
            })
            ->addColumn('social', function ($user) {
                $accounts = [];
                foreach ($user->providers as $social) {
                    $accounts[] = '<a href="'.route(
                        'admin.auth.user.social.unlink',
                        [$user, $social]
                    ).'" data-toggle="tooltip" data-placement="top" title="'.trans('buttons.backend.access.users.unlink').'" data-method="delete" id="social-unlink"><i class="fab fa-'.$social->provider.'"></i></a>';
                }

                return count($accounts) ? implode(' ', $accounts) : __('labels.general.none');
            })
            ->addColumn('actions', function ($user) {
                return $this->getActions($user);
            })
            ->setRowClass(function ($user) use ($request) {
                if ($request->get('status') == 1) {
                    if (! $user->isConfirmed() && (config('access.users.requires_approval') == true)) {
                        return 'bg-red-transparent-2';
                    }
                }

                return '';
            })
            ->make(true);
    }

    private function getActions($user)
    {
        $actions = '';

        if ($user->trashed()) {
            $actions .= "<div class='btn-group' role='group' aria-label='".__('labels.backend.access.users.user_actions')."'>
                <a href='".route('admin.auth.user.restore', $user)."' name='confirm_item' class='btn btn-info' data-toggle='tooltip' data-placement='top' id='restore-link' title='".__('buttons.backend.access.users.restore_user')."'>
                    <i class='fas fa-sync'></i>
                </a>

                <a href='".route('admin.auth.user.delete-permanently', $user)."' name='confirm_item' class='btn btn-danger' data-toggle='tooltip' data-placement='top' id='delete-link' data-id='".$user->id."' title='".__('buttons.backend.access.users.delete_permanently')."'>
                    <i class='fas fa-trash'></i>
                </a>
            </div>";
        } else {
            $actions .= "<div class='btn-group' role='group' aria-label='".__('labels.backend.access.users.user_actions')."'>
                <a href='".route('admin.auth.user.show', $user)."' data-toggle='tooltip' data-placement='top' title='".__('buttons.general.crud.view')."' class='btn btn-info'>
                    <i class='fas fa-eye'></i>
                </a>

                <a href='".route('admin.auth.user.edit', $user)."' data-toggle='tooltip' data-placement='top' title='".__('buttons.general.crud.edit')."' class='btn btn-primary'>
                    <i class='fas fa-edit'></i>
                </a>

                <div class='dropdown btn-group' role='group'>
                    <button id='userActions' type='button' class='btn btn-secondary dropdown-toggle' data-bs-toggle='dropdown' aria-expanded='false'>
                        ".__('labels.general.more')."
                    </button>
                    <div class='dropdown-menu' aria-labelledby='userActions'>";

            if ($user->id !== auth()->id()) {
                $actions .= "<a href='".route('admin.auth.user.clear-session', $user)."'
                                id='session-link' data-id='".$user->id."'
                               class='dropdown-item' name='session_item'>".__('buttons.backend.access.users.clear_session').'</a>';
            }

            if ($user->canBeImpersonated()) {
                $actions .= "<a href='".route('impersonate', $user->id)."' class='dropdown-item'>".__('buttons.backend.access.users.login_as', ['user' => $user->full_name]).'</a>';
            }

            $actions .= "<a href='".route('admin.auth.user.change-password', $user)."' class='dropdown-item'>".__('buttons.backend.access.users.change_password').'</a>';

            if ($user->id !== auth()->id()) {
                switch ($user->active) {
                    case 0:
                    $actions .= "<a href='".route('admin.auth.user.mark', [$user, 1])."' class='dropdown-item' id='activate-link'>".__('buttons.backend.access.users.activate').'</a>';
                    break;
                    case 1:
                    $actions .= "<a href='".route('admin.auth.user.mark', [$user, 0])."' class='dropdown-item' id='deactivate-link'>".__('buttons.backend.access.users.deactivate').'</a>';
                    break;
                }
            }

            if (! $user->isConfirmed() && ! config('access.users.requires_approval')) {
                $actions .= "<a href='".route('admin.auth.user.account.confirm.resend', $user)."' class='dropdown-item' id='resend-link' data-id='".$user->id."'>".__('buttons.backend.access.users.resend_email').'</a>';
            }

            if ($user->id !== 1 && $user->id !== auth()->id()) {
                $actions .= "<a href='".route('admin.auth.user.destroy', $user)."'
                               data-method='delete' id='delete-link' data-id='".$user->id."'
                               class='dropdown-item'>".__('buttons.general.crud.delete').'</a>';
            }
            $actions .= '</div>
                </div>
            </div>';
        }

        return $actions;
    }
}
