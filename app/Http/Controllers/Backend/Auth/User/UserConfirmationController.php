<?php

namespace App\Http\Controllers\Backend\Auth\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Auth\User\ManageUserRequest;
use App\Models\Auth\User;
use App\Notifications\Frontend\Auth\UserNeedsConfirmation;
use App\Repositories\Backend\Auth\UserRepository;

/**
 * Class UserConfirmationController.
 */
class UserConfirmationController extends Controller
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
     * @param User              $user
     *
     * @return mixed
     */
    public function sendConfirmationEmail(ManageUserRequest $request, User $user)
    {
        // Shouldn't allow users to confirm their own accounts when the application is set to manual confirmation
        if (config('access.users.requires_approval')) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => __('alerts.backend.users.cant_resend_confirmation')], 422);
            }

            abort(404);
            // return redirect()->back()->withFlashDanger(__('alerts.backend.users.cant_resend_confirmation'));
        }

        if ($user->isConfirmed()) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => __('exceptions.backend.access.users.already_confirmed')], 422);
            }

            abort(404);
            // return redirect()->back()->withFlashSuccess(__('exceptions.backend.access.users.already_confirmed'));
        }

        $_sent = false;

        try {
            $user->notify(new UserNeedsConfirmation($user->confirmation_code));
            $_sent = true;
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }

        if ($request->wantsJson()) {
            if ($_sent) {
                return response()->json(['status' => 'success', 'message' => __('alerts.backend.users.confirmation_email')]);
            }

            return response()->json(['status' => 'error', 'message' => $message], 422);
        }

        abort(404);
        // return redirect()->back()->withFlashSuccess(__('alerts.backend.users.confirmation_email'));
    }

    /**
     * @param ManageUserRequest $request
     * @param User              $user
     *
     * @throws \App\Exceptions\GeneralException
     * @return mixed
     */
    public function confirm(ManageUserRequest $request, User $user)
    {
        $_confirmed = false;

        try {
            $this->userRepository->confirm($user);
            $_confirmed = true;
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }

        if ($request->wantsJson()) {
            if ($_confirmed) {
                return response()->json(['status' => 'success', 'message' => __('alerts.backend.users.confirmed')]);
            }

            return response()->json(['status' => 'error', 'message' => $message], 422);
        }

        abort(404);
    }

    /**
     * @param ManageUserRequest $request
     * @param User              $user
     *
     * @throws \App\Exceptions\GeneralException
     * @return mixed
     */
    public function unconfirm(ManageUserRequest $request, User $user)
    {
        $_unconfirmed = false;

        try {
            $this->userRepository->unconfirm($user);
            $_unconfirmed = true;
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }

        if ($request->wantsJson()) {
            if ($_unconfirmed) {
                return response()->json(['status' => 'success', 'message' => __('alerts.backend.users.unconfirmed')]);
            }

            return response()->json(['status' => 'error', 'message' => $message], 422);
        }

        abort(404);
    }
}
