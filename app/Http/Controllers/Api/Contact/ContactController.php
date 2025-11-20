<?php

namespace App\Http\Controllers\Api\Contact;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Notifications\Api\Contact\AdminMessageReceived;
use Illuminate\Http\Request;
use Validator;

/**
 * Class FaqController.
 */
class ContactController extends Controller
{
    public function __construct()
    {
        //
    }

    /**
     * @param Request $request
     *
     * @return mixed
     */
    public function send(Request $request)
    {
        $rules = [
            'message_type' => ['required'],
            'subject' => ['required'],
            'body' => ['required'],
        ];
        $messages = [
            //
        ];
        $validation = Validator::make($request->all(), $rules, $messages);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $data = [];

        $data['user_name'] = $request->user()->name;
        $data['user_email'] = $request->user()->email;
        $data['phone'] = $request->user()->phone;
        $data['message_type'] = $request->get('message_type');
        $data['subject'] = $request->get('subject');
        $data['body'] = $request->get('body');

        $recipients = User::where('id', 1)->get(['id', 'email', 'phone']);

        //send notification & broadcast
        foreach ($recipients as $recipient) {
            $recipient->notify(new AdminMessageReceived($data, $recipient));
        }

        return jsonResponse(620, trans('contact.sent'), null, 200);
    }

    /**
     * @param Request $request
     *
     * @return mixed
     */
    public function sendUnauth(Request $request)
    {
        $rules = [
            'message_type' => ['required'],
            'subject' => ['required'],
            'body' => ['required'],
            'name' => ['required'],
            'phone' => ['required'],
            'email' => ['required', 'email'],
        ];
        $messages = [
            //
        ];
        $validation = Validator::make($request->all(), $rules, $messages);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $data = [];

        $data['user_name'] = $request->get('name');
        $data['user_email'] = $request->get('email');
        $data['message_type'] = $request->get('message_type');
        $data['subject'] = $request->get('subject');
        $data['body'] = $request->get('body');
        $data['phone'] = $request->get('phone');

        $recipients = User::where('id', 1)->get(['id', 'email', 'phone']);

        //send notification & broadcast
        foreach ($recipients as $recipient) {
            $recipient->notify(new AdminMessageReceived($data, $recipient));
        }

        return jsonResponse(620, trans('contact.sent'), null, 200);
    }
}
