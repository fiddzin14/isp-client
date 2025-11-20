<?php

namespace App\Http\Controllers\Api\Notification;

use App\Http\Controllers\Controller;
use App\Repositories\Api\Auth\UserRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Validator;

/**
 * Class NotificationController.
 */
class NotificationController extends Controller
{
    /**
     * @var UserRepository
     */
    protected $user;

    /**
     * NotificationController constructor.
     *
     * @param UserRepository $user
     */
    public function __construct(UserRepository $user)
    {
        $this->user = $user;
    }

    /**
     * @param Illuminate\Http\Request $request
     *
     * @return json
     */
    public function index(Request $request)
    {
        $count = 10;
        $type = $request->get('type');

        if ($type == 'unread') {
            $notifications = DB::table('notifications')->select(['id', 'data', 'read_at', 'created_at', 'updated_at'])->where('notifiable_id', $request->user()->getKey())->where('read_at', '=', null)->orderByDesc('created_at')->paginate($count);
        } elseif ($type == 'read') {
            $notifications = DB::table('notifications')->select(['id', 'data', 'read_at', 'created_at', 'updated_at'])->where('notifiable_id', $request->user()->getKey())->where('read_at', '!=', null)->orderByDesc('created_at')->paginate($count);
        } else {
            $notifications = DB::table('notifications')->select(['id', 'data', 'read_at', 'created_at', 'updated_at'])->where('notifiable_id', $request->user()->getKey())->orderByDesc('created_at')->paginate($count);
        }

        return jsonResponse(620, trans('api.http_code.620'), $notifications, 200);
    }

    /**
     * @param ManageUserRequest $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function summary(Request $request)
    {
        $notifications = DB::table('notifications')->select(['id', 'data', 'read_at', 'created_at', 'updated_at'])->where('notifiable_id', $request->user()->getKey())->orderByDesc('created_at')->get()->take(5);
        $arr_notification = [];

        $key = 0;

        if ($notifications != null) {
            foreach ($notifications as $value) {
                $data = json_decode($value->data);
                $arr_notification[$key]['message_title'] = $data->subject;
                $arr_notification[$key]['message_text'] = $data->message;
                $arr_notification[$key]['message_class_name'] = $data->icon;
                $arr_notification[$key]['message_date'] = Carbon::parse($value->created_at)->format('Y-m-d H:i:s');
                $arr_notification[$key]['message_id'] = $value->id;

                if ($value->read_at == null) {
                    $arr_notification[$key]['message_read_class'] = 'notif-unread';
                } else {
                    $arr_notification[$key]['message_read_class'] = '';
                }

                $arr_notification[$key]['message_link'] = '';
                $arr_notification[$key]['message_count'] = 0;
                $arr_notification[$key]['message_unread'] = 0;

                $key++;
            }
        }

        $read_count = DB::table('notifications')->where('notifiable_id', $request->user()->getKey())->where('read_at', '!=', null)->count();
        $unread_count = DB::table('notifications')->where('notifiable_id', $request->user()->getKey())->where('read_at', null)->count();
        $total_count = $read_count + $unread_count;

        return jsonResponse(620, trans('api.http_code.620'), ['messages' => $arr_notification, 'read' => $read_count, 'unread' => $unread_count, 'count' => $total_count], 200);
    }

    /**
     * @param Illuminate\Http\Request $request
     *
     * @return json
     */
    public function unread(Request $request)
    {
        $user = $request->user();
        $data = $user->unreadNotifications()->get(['id', 'data', 'read_at', 'created_at', 'updated_at']);

        $returns = [];

        if ($data != null) {
            foreach ($data as $key => $value) {
                $returns[$key]['id'] = $value['id'];
                $returns[$key]['subject'] = $value['data']['subject'];
                $returns[$key]['message'] = $value['data']['message'];
                $returns[$key]['summary'] = $value['data']['details']['introLines'][0];

                if ($value['read_at'] != null) {
                    $returns[$key]['read_at'] = $value['read_at']->format('Y-m-d H:i:s');
                } else {
                    $returns[$key]['read_at'] = null;
                }
                $returns[$key]['created_at'] = $value['created_at']->format('Y-m-d H:i:s');
                $returns[$key]['updated_at'] = $value['updated_at']->format('Y-m-d H:i:s');
            }
        }

        return jsonResponse(620, trans('api.http_code.620'), $returns, 200);
    }

    /**
     * @param string $id
     *
     * @return json
     */
    public function read($id)
    {
        $data['id'] = $id;
        $rules = [
            'id' => 'required',
        ];
        $messages = [
            //
        ];
        $validation = Validator::make($data, $rules, $messages);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $user = request()->user();

        try {
            $notification = $user->notifications()->find($id);

            if ($notification != null) {
                if ($notification->read_at == null) {
                    $notification->markAsRead();
                }

                $returns = [];
                $returns['id'] = $notification->id;
                $returns['data'] = $notification->data;

                if ($notification->read_at != null) {
                    $returns['read_at'] = $notification->read_at->format('Y-m-d H:i:s');
                } else {
                    $returns['read_at'] = null;
                }
                $returns['created_at'] = $notification->created_at->format('Y-m-d H:i:s');
                $returns['updated_at'] = $notification->updated_at->format('Y-m-d H:i:s');

                return jsonResponse(620, trans('api.http_code.620'), $returns, 200);
            }

            return jsonResponse(644, trans('api.http_code.644'), null, 200);
        } catch (\Exception $e) {
            \Log::debug('error while fetching notification.'.$e->getMessage());

            return jsonResponse(644, trans('api.http_code.644'), null, 200);
        }
    }

    /**
     * @param string $id
     *
     * @return json
     */
    public function readPost(Request $request)
    {
        $data['id'] = request()->get('id');

        $rules = [
            'id' => 'required',
        ];
        $messages = [
            //
        ];
        $validation = Validator::make($data, $rules, $messages);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $user = request()->user();
        $ids = $data['id'];

        if (is_array($ids)) {
            try {
                $notifications = DB::table('notifications')->where('read_at', null)->where('notifiable_id', $request->user()->getKey())->whereIn('id', $ids)->update(['read_at' => Carbon::now()]);

                if ($notifications <= 0) {
                    return jsonResponse(644, 'Messages already read.', null, 200);
                }

                return jsonResponse(620, $notifications.' messages marked as read.', null, 200);
            } catch (\Exception $e) {
                return jsonResponse(650, trans('api.http_code.650'), null, 200);
            }
        } else {
            try {
                $notifications = DB::table('notifications')->where('read_at', null)->where('notifiable_id', $request->user()->getKey())->where('id', $ids)->update(['read_at' => Carbon::now()]);

                if ($notifications <= 0) {
                    return jsonResponse(644, 'Message already read.', null, 200);
                }

                return jsonResponse(620, 'Message marked as read.', null, 200);
            } catch (\Exception $e) {
                return jsonResponse(650, trans('api.http_code.650'), null, 200);
            }
        }

        return jsonResponse(650, trans('api.http_code.650'), null, 200);
    }

    /**
     * @return json
     */
    public function readAll()
    {
        $user = request()->user();
        $user->unreadNotifications->markAsRead();

        return jsonResponse(620, trans('api.http_code.620'), null, 200);
    }

    /**
     * @param Request $request
     *
     * @return json
     */
    public function destroy(Request $request)
    {
        $rules = [
            'id' => 'required',
        ];
        $messages = [
            //
        ];
        $validation = Validator::make($request->all(), $rules, $messages);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $user = request()->user();
        $ids = $request->get('id');

        if (is_array($ids)) {
            try {
                $notifications = DB::table('notifications')->where('notifiable_id', $request->user()->getKey())->whereIn('id', $ids)->delete();

                if ($notifications <= 0) {
                    return jsonResponse(644, 'No message deleted.', null, 200);
                } elseif ($notifications == 1) {
                    return jsonResponse(620, 'Message deleted.', null, 200);
                }

                return jsonResponse(620, $notifications.' messages deleted.', null, 200);
            } catch (\Exception $e) {
                return jsonResponse(650, trans('api.http_code.650'), null, 200);
            }
        } else {
            try {
                $notifications = DB::table('notifications')->where('notifiable_id', $request->user()->getKey())->where('id', $ids)->delete();

                if ($notifications <= 0) {
                    return jsonResponse(644, 'No message deleted.', null, 200);
                }

                return jsonResponse(620, 'Message deleted.', null, 200);
            } catch (\Exception $e) {
                return jsonResponse(650, trans('api.http_code.650'), null, 200);
            }
        }

        return jsonResponse(644, trans('api.http_code.644'), null, 200);
    }

    /**
     * @param Illuminate\Http\Request $request
     *
     * @return json
     */
    public function destroyAll()
    {
        $user = request()->user();
        $user->notifications()->delete();

        return jsonResponse(620, trans('api.http_code.620'), null, 200);
    }

    /**
     * @param Request           $request
     * @param id              string
     *
     * @return mixed
     */
    public function show(Request $request, $id)
    {
        $notification = DB::table('notifications')
            ->where('notifiable_id', $request->user()->getKey())
            ->where('id', '=', trim($id))
            ->first();

        if ($notification != null) {
            if ($notification->read_at == null) {
                $notification_update = DB::table('notifications')
                    ->where('id', '=', $notification->id)
                    ->update(['read_at' => Carbon::now()]);
            }
            $data = json_decode($notification->data, 1);

            //Force rendering using default app locale
            \App::setlocale(config('app.locale'));

            $markdown = renderMarkdownApi($data['details'])->toHtml();

            return jsonResponse(620, trans('api.http_code.620'), $markdown, 200);
        }

        abort(404);
    }
}
