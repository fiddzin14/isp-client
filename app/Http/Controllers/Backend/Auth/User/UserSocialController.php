<?php

namespace App\Http\Controllers\Backend\Auth\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Auth\User\ManageUserRequest;
use App\Models\Auth\SocialAccount;
use App\Models\Auth\User;
use App\Repositories\Backend\Auth\SocialRepository;

/**
 * Class UserSocialController.
 */
class UserSocialController extends Controller
{
    /**
     * @param ManageUserRequest $request
     * @param SocialRepository  $socialRepository
     * @param User              $user
     * @param SocialAccount     $social
     *
     * @throws \App\Exceptions\GeneralException
     * @return mixed
     */
    public function unlink(ManageUserRequest $request, SocialRepository $socialRepository, User $user, SocialAccount $social)
    {
        $_unlinked = false;

        try {
            $socialRepository->delete($user, $social);
            $_unlinked = true;
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }

        if ($request->wantsJson()) {
            if ($_unlinked) {
                return response()->json(['status' => 'success', 'message' => __('alerts.backend.users.social_deleted')]);
            }

            return response()->json(['status' => 'error', 'message' => $message], 422);
        }

        abort(404);
    }
}
