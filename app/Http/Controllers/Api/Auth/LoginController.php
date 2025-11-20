<?php

namespace App\Http\Controllers\Api\Auth;

use App\Events\Api\Auth\UserLoggedOut;
use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Repositories\Api\Auth\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Class LoginController.
 */
class LoginController extends Controller
{
    protected $user;

    protected $account_type = 'email';

    /**
     * change default credentials column.
     * @return string
     */
    public function username()
    {
        return 'account';
    }

    /**
     * RegisterController constructor.
     *
     * @param UserRepository $user
     */
    public function __construct(UserRepository $user)
    {
        $this->user = $user;
    }

    /**
     * Log the user out of the application.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        $token = $user->token();

        try {
            if (config('access.single_login')) {
                //revoke from all devices
                DB::table('oauth_access_tokens')
                    ->where('user_id', $user->id)
                    ->update([
                        'revoked' => true,
                    ]);
            } else {
                //just this token
                $token->revoke();
            }

            event(new UserLoggedOut($user));

            return jsonResponse(620, trans('auth.confirmation.logged_out'), null, 200);
        } catch (\Exception $e) {
            //failed to revoke user
            return jsonResponse(650, trans('api.http_code.650'), null, 200);
        }
    }
}
