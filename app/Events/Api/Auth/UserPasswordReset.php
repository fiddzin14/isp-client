<?php

namespace App\Events\Api\Auth;

use Illuminate\Queue\SerializesModels;

/**
 * Class UserPasswordReset.
 */
class UserPasswordReset
{
    use SerializesModels;

    /**
     * @var
     */
    public $user;

    /**
     * @param $user
     */
    public function __construct($user)
    {
        $this->user = $user;
    }
}
