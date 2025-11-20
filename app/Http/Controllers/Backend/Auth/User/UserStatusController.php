<?php

namespace App\Http\Controllers\Backend\Auth\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Auth\User\ManageUserRequest;
use App\Models\Auth\User;
use App\Repositories\Backend\Auth\UserRepository;

/**
 * Class UserStatusController.
 */
class UserStatusController extends Controller
{
    /**
     * @var UserRepository
     */
    protected $userRepository;

    /**
     * @param UserRepository $userRepository
     */
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * @param ManageUserRequest $request
     *
     * @return mixed
     */
    public function getDeactivated(ManageUserRequest $request)
    {
        return view('backend.pages.auth.user.deactivated')
            ->withUsers($this->userRepository->getInactivePaginated(25, 'id', 'asc'));
    }

    /**
     * @param ManageUserRequest $request
     *
     * @return mixed
     */
    public function getDeleted(ManageUserRequest $request)
    {
        return view('backend.pages.auth.user.deleted')
            ->withUsers($this->userRepository->getDeletedPaginated(25, 'id', 'asc'));
    }

    /**
     * @param ManageUserRequest $request
     * @param User              $user
     * @param                   $status
     *
     * @throws \App\Exceptions\GeneralException
     * @return mixed
     */
    public function mark(ManageUserRequest $request, User $user, $status)
    {
        $_changed = false;

        try {
            $this->userRepository->mark($user, (int) $status);
            $_changed = true;
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }

        if ($request->wantsJson()) {
            if ($_changed) {
                return response()->json(['status' => 'success', 'message' => __('alerts.backend.users.updated')]);
            }

            return response()->json(['status' => 'error', 'message' => $message], 422);
        }

        abort(404);
    }

    /**
     * @param ManageUserRequest $request
     * @param User              $deletedUser
     *
     * @throws \App\Exceptions\GeneralException
     * @throws \Throwable
     * @return mixed
     */
    public function delete(ManageUserRequest $request, User $deletedUser)
    {
        $_deleted = false;

        try {
            $this->userRepository->forceDelete($deletedUser);
            $_deleted = true;
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }

        if ($request->wantsJson()) {
            if ($_deleted) {
                return response()->json(['status' => 'success', 'message' => __('alerts.backend.users.deleted_permanently')]);
            }

            return response()->json(['status' => 'error', 'message' => $message], 422);
        }

        abort(404);
    }

    /**
     * @param ManageUserRequest $request
     * @param User              $deletedUser
     *
     * @throws \App\Exceptions\GeneralException
     * @return mixed
     */
    public function restore(ManageUserRequest $request, User $deletedUser)
    {
        $_restored = false;

        try {
            $this->userRepository->restore($deletedUser);
            $_restored = true;
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }

        if ($request->wantsJson()) {
            if ($_restored) {
                return response()->json(['status' => 'success', 'message' => __('alerts.backend.users.restored')]);
            }

            return response()->json(['status' => 'error', 'message' => $message], 422);
        }

        abort(404);
    }
}
