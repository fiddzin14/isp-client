<?php

namespace App\Models\Auth;

use App\Exceptions\TokenException;
use App\Models\Auth\Traits\Attribute\UserAttribute;
use App\Models\Auth\Traits\Method\UserMethod;
use App\Models\Auth\Traits\Relationship\UserRelationship;
use App\Models\Auth\Traits\Scope\UserScope;
use Illuminate\Support\Facades\Hash;
use Kodeine\Metable\Metable;
use NotificationChannels\WebPush\HasPushSubscriptions;


/**
 * Class User.
 */
class User extends BaseUser
{
    use UserAttribute,
    UserMethod,
    UserRelationship,
    HasPushSubscriptions,
    UserScope,
    Metable;

    private $field_type = 'username';

    /**
     * User Meta Table.
     *
     * @var string
     */
    protected $metaTable = 'users_meta';
    
    public function findAndValidateForPassport($username, $password)
    {
        if (filter_var($username, FILTER_VALIDATE_EMAIL) == true) {
            $this->field_type = 'email';
        } elseif (preg_match('/\+(62)8[0-9]{8,12}$/', $username) == 1) {
            $this->field_type = 'phone';
        } else {
            $this->field_type = 'username';
        }

        $user = $this->where($this->field_type, $username)->first();
        $failed = false;

        if ($user) {
            if ($user->isActive() != 1) {
                $failed = true;
                $message = 'auth.deactivated';
            } elseif (($this->field_type == 'username') && (config('access.users.enable_login_by_username') == false)) {
                $failed = true;
                $message = 'auth.login_by_username_is_disabled';
            } elseif (! $user->isConfirmed()) {
                $failed = true;

                if ($user->isPending()) {
                    $message = 'auth.confirmation.pending';
                } else {
                    $message = 'auth.confirmation.resend';
                }
            } elseif ((! $user->isPhoneConfirmed()) && config('access.users.confirm_phone') && $this->field_type == 'phone') {
                $failed = true;

                if ($user->isPhonePending()) {
                    $message = 'auth.confirmation.pending';
                } else {
                    $message = 'auth.confirmation.resend_sms';
                }
            }

            if (! $failed) {
                $_match = Hash::check($password, $user->password);

                if ($_match) {
                    return $user;
                }

                throw new TokenException('auth.failed');
                // return false;
            }

            throw new TokenException($message);
        }

        throw new TokenException('auth.failed');
    }

    /**
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        // $this->connection = 'satu';
    }
}
