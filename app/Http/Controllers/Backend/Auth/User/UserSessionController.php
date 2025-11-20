<?php

namespace App\Http\Controllers\Backend\Auth\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Auth\User\ManageUserRequest;
use App\Models\Auth\User;

/**
 * Class UserSessionController.
 */
class UserSessionController extends Controller
{
    /**
     * @param ManageUserRequest $request
     * @param User              $user
     *
     * @return mixed
     */
    public function clearSession(ManageUserRequest $request, User $user)
    {
        if ($user->id === auth()->id()) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => __('exceptions.backend.access.users.cant_delete_own_session')]);
            }

            return redirect()->back()->withFlashDanger(__('exceptions.backend.access.users.cant_delete_own_session'));
        }

        $_cleared = false;

        try {
            $user->update(['to_be_logged_out' => true]);
            $_cleared = true;
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }

        if ($request->wantsJson()) {
            if ($_cleared) {
                return response()->json(['status' => 'ok', 'message' => 'success']);
            }

            return response()->json(['status' => 'error', 'message' => $message], 422);
        }

        abort(404);
    }
}
