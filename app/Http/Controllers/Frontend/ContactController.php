<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Contact\SendContactRequest;
use App\Models\Auth\User;
use App\Notifications\Frontend\Contact\AdminMessageReceived;

/**
 * Class ContactController.
 */
class ContactController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('frontend.pages.contact');
    }

    /**
     * @param SendContactRequest $request
     *
     * @return mixed
     */
    public function send(SendContactRequest $request)
    {
        $data = [];

        if ($request->user != null) {
            $data['user_name'] = $request->user()->name;
            $data['user_email'] = $request->user()->email;
            $data['phone'] = $request->user()->phone;
            $data['message_type'] = $request->get('message_type');
            $data['subject'] = $request->get('subject');
            $data['body'] = $request->get('message');
        } else {
            $data = [];
            $data['user_name'] = $request->get('name');
            $data['user_email'] = $request->get('email');
            $data['message_type'] = $request->get('message_type');
            $data['subject'] = $request->get('subject');
            $data['body'] = $request->get('message');
            $data['phone'] = $request->get('phone');
        }

        try {
            $recipients = User::where('id', 1)->get(['id', 'email', 'phone']);

            //send notification
            foreach ($recipients as $recipient) {
                $recipient->notify(new AdminMessageReceived($data, $recipient));
            }
        } catch (\Exception $e) {
            \Log::debug('Send Contact Failed: '.$e->getMessage());

            return redirect()->back()->withFlashWarning(__('alerts.frontend.contact.unsent'));
        }

        return redirect()->back()->withFlashSuccess(__('alerts.frontend.contact.sent'));
    }
}
