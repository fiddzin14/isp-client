<?php

namespace App\Repositories\Api\Auth;

use App\Events\Api\Auth\UserActivated;
use App\Events\Api\Auth\UserActivatedBroadcastToAdminEvent;
use App\Events\Api\Auth\UserConfirmed;
use App\Events\Api\Auth\UserPhoneConfirmed;
// use App\Models\Auth\SocialAccount;
use App\Events\Api\Auth\UserRegistered;
use App\Events\Api\Auth\UserRegisteredBroadcastToAdminEvent;
use App\Exceptions\GeneralException;
use App\Models\Auth\User;
use App\Notifications\Api\Auth\UserActivatedNotification;
use App\Notifications\Api\Auth\UserNeedsMailConfirmation;
use App\Notifications\Api\Auth\UserNeedsPhoneConfirmation;
use App\Notifications\Api\Auth\UserNeedsSmsConfirmation;
use App\Notifications\Api\Auth\UserRegisteredNotification;
use App\Notifications\Api\Auth\UserWelcomeMessage;
// use App\Events\Frontend\Auth\UserProviderRegistered;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Notification;

/**
 * Class UserRepository.
 */
class UserRepository extends BaseRepository
{
    /**
     * UserRepository constructor.
     *
     * @param  User  $model
     */
    public function __construct(User $model)
    {
        $this->model = $model;
    }

    /**
     * @param $token
     *
     * @return bool|\Illuminate\Database\Eloquent\Model
     */
    public function findByPasswordResetToken($token)
    {
        foreach (DB::table(config('auth.passwords.users.table'))->get() as $row) {
            if (password_verify($token, $row->token)) {
                return $this->getByColumn($row->email, 'email');
            }
        }

        return false;
    }

    /**
     * @param $uuid
     *
     * @throws GeneralException
     * @return mixed
     */
    public function findByUuid($uuid)
    {
        $user = $this->model
            ->uuid($uuid)
            ->first();

        if ($user instanceof $this->model) {
            return $user;
        }

        throw new GeneralException(__('exceptions.backend.access.users.not_found'));
    }

    /**
     * @param $code
     *
     * @throws GeneralException
     * @return mixed
     */
    public function findByConfirmationCode($code)
    {
        $user = $this->model
            ->where('confirmation_code', $code)
            ->first();

        if ($user instanceof $this->model) {
            return $user;
        }

        // throw new GeneralException(__('exceptions.backend.access.users.not_found'));
        throw new GeneralException(__('exceptions.frontend.auth.confirmation.mismatch'));
    }

    /**
     * @param $code
     *
     * @throws GeneralException
     * @return mixed
     */
    public function findByEmail($email)
    {
        $user = $this->model
            ->where('email', $email)
            ->first();

        if ($user instanceof $this->model) {
            return $user;
        }

        throw new GeneralException(__('exceptions.backend.access.users.not_found'));
    }

    /**
     * @param $code
     *
     * @throws GeneralException
     * @return mixed
     */
    public function findByPhone($phone)
    {
        $user = $this->model
            ->where('phone', $phone)
            ->first();

        if ($user instanceof $this->model) {
            return $user;
        }

        throw new GeneralException(__('exceptions.backend.access.users.not_found'));
    }

    /**
     * @param $code
     *
     * @throws GeneralException
     * @return mixed
     */
    public function findByUsername($username)
    {
        $user = $this->model
            ->where('username', $username)
            ->first();

        if ($user instanceof $this->model) {
            return $user;
        }

        throw new GeneralException(__('exceptions.backend.access.users.not_found'));
    }

    /**
     * @param       $id
     * @param array $input
     * @param bool|UploadedFile  $image
     *
     * @throws GeneralException
     * @return array|bool
     */
    public function update($id, array $input, $image = false)
    {
        $user = $this->getById($id);
        $user->first_name = $input['first_name'];
        $user->last_name = $input['last_name'];
        $user->avatar_type = $input['avatar_type'];

        // Upload profile image if necessary
        if ($image) {
            $user->avatar_location = $image->store('/avatars', 'public');
        } else {
            // No image being passed
            if ($input['avatar_type'] === 'storage') {
                // If there is no existing image
                if (auth()->user()->avatar_location === '') {
                    throw new GeneralException('You must supply a profile image.');
                }
            } else {
                // If there is a current image, and they are not using it anymore, get rid of it
                if (auth()->user()->avatar_location !== '') {
                    Storage::disk('public')->delete(auth()->user()->avatar_location);
                }

                $user->avatar_location = null;
            }
        }

        if ($user->canChangeEmail()) {
            //Address is not current address so they need to reconfirm
            if ($user->email !== $input['email']) {
                //Emails have to be unique
                if ($this->getByColumn($input['email'], 'email')) {
                    throw new GeneralException(__('exceptions.frontend.auth.email_taken'));
                }

                // Force the user to re-verify his email address if config is set
                if (config('access.users.confirm_email')) {
                    $user->confirmation_code = md5(uniqid(mt_rand(), true));
                    $user->confirmed = false;
                    $user->notify(new UserNeedsMailConfirmation($user->confirmation_code));
                }
                $user->email = $input['email'];
                $updated = $user->save();

                // Send the new confirmation e-mail

                return [
                    'success' => $updated,
                    'email_changed' => true,
                ];
            }
        }

        return $user->save();
    }

    /**
     * @param      $input
     * @param bool $expired
     *
     * @throws GeneralException
     * @return bool
     */
    public function updatePassword($input, $expired = false)
    {
        $user = $this->getById(auth()->id());

        if (Hash::check($input['old_password'], $user->password)) {
            if ($expired) {
                $user->password_changed_at = now()->toDateTimeString();
            }

            return $user->update(['password' => $input['password']]);
        }

        throw new GeneralException(__('exceptions.frontend.auth.password.change_mismatch'));
    }

    /**
     * @param $fullName
     *
     * @return array
     */
    protected function getNameParts($fullName)
    {
        $parts = array_values(array_filter(explode(' ', $fullName)));
        $size = count($parts);
        $result = [];

        if (empty($parts)) {
            $result['first_name'] = null;
            $result['last_name'] = null;
        }

        if (! empty($parts) && $size === 1) {
            $result['first_name'] = $parts[0];
            $result['last_name'] = null;
        }

        if (! empty($parts) && $size >= 2) {
            $result['first_name'] = $parts[0];
            $result['last_name'] = $parts[1];
        }

        return $result;
    }

    /**
     * @param array $data
     * @param bool  $provider
     *
     * @return static
     */
    public function register(array $data, $provider = false)
    {
        $user = $this->model::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'username' => $data['username'],
            'phone' => $data['phone'],
            'confirmation_code' => md5(uniqid(mt_rand(), true)),
            'active' => true,
            'password' => $data['password'],
            // If users require approval or needs to confirm email
            'confirmed' => ! (config('access.users.requires_approval') || config('access.users.confirm_email')),
            'phone_confirmed' => ! (config('access.users.requires_approval') || config('access.users.confirm_phone')),
        ]);

        if ($user) {
            // Add the default site role to the new user
            $user->assignRole(config('access.users.default_role'));
        }

        $confirm_email = false; // Whether or not they get an e-mail to confirm their account
        $confirm_phone = false;

        // If users require approval, confirmed is false regardless of account type
        if (config('access.users.requires_approval')) {
            $user->confirmed = 0; // No confirm e-mail sent, that defeats the purpose of manual approval
            $user->phone_confirmed = 0;
        } elseif (config('access.users.confirm_email') || config('access.users.confirm_phone')) { // If user must confirm email
            if (config('access.users.confirm_email')) {
                $user->confirmed = 0;
                $confirm_email = true;
            }

            if (config('access.users.confirm_phone')) {
                $user->phone_confirmed = 0;
                $user->phone_confirmation_code = $this->generatePin(6);
                $user->phone_confirmation_expired_at = Carbon::now()->addMinutes((int) config('access.users.confirm_phone_time'));

                $confirm_phone = true;
            } else {
                $user->phone_confirmed = 1;
                $confirm_phone = false;
            }
        } else {
            // Otherwise both are off and confirmed is default
            $user->confirmed = 1;
            $user->phone_confirmed = 1;
        }

        DB::transaction(function () use ($user) {
            try {
                $user->save();

                try {
                    event(new UserRegistered($user));

                    if (config('main.use_notifications')) {
                        $this->broadcastUserRegistrationToAdmin($user);
                    }
                } catch (\Exception $e) {
                    Log::debug('Tidak dapat memanggil event UserRegistered.'.$e->getMessage());
                }

                if (($user->confirmed == 1) && ($user->phone_confirmed == 1)) {
                    $this->pin_tmp = $this->generatePin(6);   //change this
                    $user->pin = Hash::make($this->pin_tmp);
                    $user->phone_confirmation_code = null;
                    $user->phone_confirmation_expired_at = null;

                    $user->save();

                    try {
                        event(new UserActivated($user));

                        if (config('main.use_notifications')) {
                            $this->broadcastUserActivationToAdmin($user);
                        }
                    } catch (\Exception $e) {
                        Log::debug('Tidak dapat memanggil event UserActivated.'.$e->getMessage());
                    }
                }
            } catch (\Exception $e) {
                Log::debug('Tidak dapat menyimpan registrasi user baru.'.$e->getMessage());

                throw new GeneralException(trans('exceptions.frontend.auth.unable_to_create_user'));
            }
        });

        /*
         * If users have to confirm their email and this is not a social account,
         * and the account does not require admin approval
         * send the confirmation email
         *
         * If this is a social account they are confirmed through the social provider by default
         */
        if ($confirm_email) {
            // Pretty much only if account approval is off, confirm email is on, and this isn't a social account.
            try {
                $user->notify(new UserNeedsMailConfirmation($user->confirmation_code));
            } catch (\Exception $e) {
                Log::debug('Tidak dapat memanggil notification.'.$e->getMessage());
            }
        }

        if ($confirm_phone) {
            try {
                $user->notify(new UserNeedsPhoneConfirmation($user->phone_confirmation_code, $user->phone, $user->phone_confirmation_expired_at));
            } catch (\Exception $e) {
                Log::debug('Tidak dapat memanggil notification.'.$e->getMessage());
            }
        }

        // Return the user object
        return $user;
    }

    public function broadcastUserRegistrationToAdmin($user)
    {
        // send notifications only to Web Admin
        // change this when necessary
        // $recipients = User::where('id',1)->get(['id','uuid','email','first_name','last_name']);
        $recipients = User::where('id', 1)->get();

        //send notification & broadcast
        foreach ($recipients as $recipient) {
            $recipient->notify(new UserRegisteredNotification($user));
            event(new UserRegisteredBroadcastToAdminEvent($recipient, $user)); //new one
        }
    }

    public function broadcastUserActivationToAdmin($user)
    {
        // NOTIFICATIONS
        // send notifications only to Web Admin
        // change this when necessary
        $recipients = User::where('id', 1)->get(['id', 'email']);

        //send notification & broadcast
        foreach ($recipients as $recipient) {
            $recipient->notify(new UserActivatedNotification($user));
            event(new UserActivatedBroadcastToAdminEvent($recipient, $user)); //new one
        }
    }

    /**
     * @param int $length
     *
     * @return string
     */
    public function generatePin($length = 6)
    {
        $characters = '1234567890';
        $characters_length = strlen($characters);
        $random_string = '';
        for ($i = 0; $i < $length; $i++) {
            $random_string .= $characters[rand(0, $characters_length - 1)];
        }

        return $random_string;
    }

    /**
     * @param $token
     *
     * @throws GeneralException
     *
     * @return bool
     */
    public function confirmAccount($token)
    {
        $user = $this->findByConfirmationCode($token);

        if ($user != null) {
            if ($user->confirmed == 1) {
                throw new GeneralException(trans('auth.confirmation.already_confirmed'));
            }

            if ($user->confirmation_code == $token) {
                $user->confirmed = 1;

                try {
                    $this->pin_tmp = $this->generatePin(4);
                    $user->pin = Hash::make($this->pin_tmp);
                    $user->save();

                    if ($user->phone_confirmed == 1) {
                        event(new UserActivated($user));

                        $user->notify(new UserWelcomeMessage($user, $this->pin_tmp));

                        if (config('main.use_notifications')) {
                            $this->broadcastUserActivationToAdmin($user);
                        }
                    } else {
                        event(new UserConfirmed($user));
                    }

                    return true;
                } catch (\Exception $e) {
                    return false;
                }
            }
        }

        throw new GeneralException(trans('auth.confirmation.mismatch'));
    }

    /**
     * @param Model $user
     *
     * @throws GeneralException
     * @return bool
     */
    public function confirmPhone($phone, $code)
    {
        $user = $this->findByPhone($phone);

        if ($user != null) {
            //cek expired
            $now = Carbon::now();

            if ($user->phone_confirmed == 1) {
                throw new GeneralException(trans('auth.confirmation.already_confirmed'));
            }

            if ($user->phone_confirmation_code == $code) {
                if ($now <= $user->phone_confirmation_expired_at) {
                    //belum expired

                    $user->phone_confirmed = 1;
                    $user->phone_confirmation_code = '';
                    $user->phone_confirmation_expired_at = null;

                    try {
                        $this->pin_tmp = $this->generatePin(4);
                        $user->pin = Hash::make($this->pin_tmp);
                        $user->save();

                        if ($user->confirmed == 1) {
                            event(new UserActivated($user));

                            if (config('main.use_notifications')) {
                                $this->broadcastUserActivationToAdmin($user);
                            }

                            $user->notify(new UserWelcomeMessage($user, $this->pin_tmp));
                        } else {
                            event(new UserPhoneConfirmed($user));
                        }

                        return true;
                    } catch (\Exception $e) {
                        return false;
                    }
                } else {
                    //code sudah expired
                    throw new GeneralException(trans('auth.confirmation.expired'));
                }
            }
        }

        throw new GeneralException(trans('auth.confirmation.mismatch'));
    }

    /**
     * @param $id
     * @param $input
     *
     * @throws GeneralException
     *
     * @return mixed
     */
    public function updateProfile($id, $input)
    {
        $user = User::find($id);

        $user->first_name = $input['first_name'];
        $user->last_name = $input['last_name'];

        $email_changed = false;
        $username_changed = false;
        $phone_changed = false;

        if ($user->canChangeEmail() || $user->canChangeUsername() || $user->canChangePhone()) {
            if ($user->canChangeEmail()) {
                //Address is not current address
                if (($user->email != $input['email']) && ($input['email'] != null)) {
                    //Emails have to be unique

                    try {
                        $other_user = $this->findByEmail($input['email']);
                    } catch (GeneralException $e) {
                        $email_changed = true;
                    }
                }
            }

            if ($user->canChangeUsername()) {
                //Username is not current username
                if (($user->username != $input['username']) && ($input['username'] != null)) {
                    //username have to be unique

                    try {
                        $this->findByUsername($input['username']);
                    } catch (GeneralException $e) {
                        $username_changed = true;
                    }
                }
            }

            if ($user->canChangePhone()) {
                //Phone is not current phone
                if (($user->phone != $input['phone']) && ($input['phone'] != null)) {
                    //phone have to be unique
                    try {
                        $this->findByPhone($input['phone']);
                    } catch (GeneralException $e) {
                        $phone_changed = true;
                        // throw new GeneralException(trans('auth.email_taken'));
                    }
                }
            }

            if ($email_changed == true || $username_changed == true || $phone_changed == true) {
                if ($email_changed == true) {
                    $user->email = $input['email'];
                    //reset api token

                    //cek apakah harus konfirmasi email?
                    if (config('access.users.confirm_email')) {
                        //force user to reauthenticate
                        $user->confirmation_code = md5(uniqid(mt_rand(), true));
                        $user->confirmed = 0;
                        // Send the new confirmation e-mail
                        $user->notify(new UserNeedsMailConfirmation($user->confirmation_code));
                    }
                }

                if ($username_changed == true) {
                    $user->username = $input['username'];
                }

                if ($phone_changed == true) {
                    $user->phone = $input['phone'];

                    //cek apakah harus konfirmasi telepon?
                    if (config('access.users.confirm_phone')) {
                        //force user to reauthenticate
                        $pin = $this->generatePin(6);
                        $user->phone_confirmation_code = $pin; //pin di hash dengan md5 ?
                        $user->phone_confirmation_expired_at = Carbon::now()->addMinutes((int) config('access.users.confirm_phone_time'));
                        $user->notify(new UserNeedsSmsConfirmation($pin, $user->phone, $user->phone_confirmation_expired_at));
                    }
                }
            }
        }

        try {
            $updated = $user->save();
        } catch (\Exception $e) {
            Log::debug('User Repository tidak bisa save user');

            throw new GeneralException(trans('auth.unknown'));
        }

        if ($updated) {
            return [
                'success' => $updated,
                'username_changed' => $username_changed,
                'email_changed' => $email_changed,
                'phone_changed' => $phone_changed,
            ];
        }
    }
}
