<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Class NotificationController.
 */
class NotificationController extends Controller
{
    /**
     * @var UserRepository
     */

    /**
     * @param UserRepository $users
     */

    /**
     * @param ManageUserRequest $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function get(Request $request)
    {
        $type = $request->get('type');

        if ($type == 'unread') {
            $notifications = DB::table('notifications')->select(['id', 'data', 'read_at', 'created_at', 'updated_at'])->where('notifiable_id', $request->user()->getKey())->where('read_at', '=', null)->orderByDesc('created_at')->paginate(10);
        } elseif ($type == 'read') {
            $notifications = DB::table('notifications')->select(['id', 'data', 'read_at', 'created_at', 'updated_at'])->where('notifiable_id', $request->user()->getKey())->where('read_at', '!=', null)->orderByDesc('created_at')->paginate(10);
        } else {
            $notifications = DB::table('notifications')->select(['id', 'data', 'read_at', 'created_at', 'updated_at'])->where('notifiable_id', $request->user()->getKey())->orderByDesc('created_at')->paginate(10);
        }

        return response()->json($notifications);
    }

    /**
     * @param ManageUserRequest $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function toolbarData(Request $request)
    {
        $notifications = DB::table('notifications')->select(['id', 'data', 'read_at', 'created_at', 'updated_at'])->where('notifiable_id', $request->user()->getKey())->orderByDesc('created_at')->get()->take(5);
        $arr_notification = [];

        $key = 0;

        if ($notifications != null) {
            foreach ($notifications as $value) {
                $data = json_decode($value->data);
                $arr_notification[$key]['subject'] = $data->subject;
                $arr_notification[$key]['message'] = $data->message;
                $arr_notification[$key]['icon'] = $data->icon;
                $arr_notification[$key]['user'] = $data->user;
                $arr_notification[$key]['subject'] = $data->subject;
                $arr_notification[$key]['date'] = \Carbon\Carbon::parse($value->created_at)->diffForHumans();
                $arr_notification[$key]['id'] = $value->id;

                if ($value->read_at == null) {
                    $arr_notification[$key]['class_name'] = 'notif-unread';
                } else {
                    $arr_notification[$key]['class_name'] = '';
                }

                $arr_notification[$key]['link'] = route('frontend.notification.show', ['id' => $value->id]);

                $key++;
            }
        }

        $read_count = DB::table('notifications')->where('notifiable_id', $request->user()->getKey())->where('read_at', '!=', null)->count();
        $unread_count = DB::table('notifications')->where('notifiable_id', $request->user()->getKey())->where('read_at', null)->count();
        $total_count = $read_count + $unread_count;

        return response()->json(['data' => $arr_notification, 'read' => $read_count, 'unread' => $unread_count, 'count' => $total_count]);
    }

    /**
     * @param ManageUserRequest $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function markAsRead(Request $request)
    {
        $ids = $request->get('id');

        if (is_array($ids)) {
            try {
                $notifications = DB::table('notifications')->where('notifiable_id', $request->user()->getKey())->whereIn('id', $ids)->update(['read_at' => Carbon::now()]);

                return response()->json(['status' => 'success', 'message' => count($ids).' notification(s) marked as read.']);
            } catch (\Exception $e) {
                return response()->json(['status' => 'failed', 'message' => 'failed.']);
            }
        }
        abort(404);
    }

    /**
     * @param ManageUserRequest $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function markAsReadGet(Request $request, $id = null)
    {
        if ($id != null) {
            try {
                $notification = DB::table('notifications')->where('notifiable_id', $request->user()->getKey())->where('id', $id)->update(['read_at' => Carbon::now()]);

                return response()->json(['status' => 'success', 'message' => ' notification marked as read.']);
            } catch (\Exception $e) {
                return response()->json(['status' => 'failed', 'message' => 'failed.']);
            }
        }

        abort(404);
    }

    /**
     * @param ManageUserRequest $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function delete(Request $request)
    {
        $ids = $request->get('id');

        if (is_array($ids)) {
            try {
                $notifications = DB::table('notifications')->where('notifiable_id', $request->user()->getKey())->whereIn('id', $ids)->delete();

                return response()->json(['status' => 'success', 'message' => count($ids).' notification(s) deleted.']);
            } catch (\Exception $e) {
                return response()->json(['status' => 'failed', 'message' => 'failed.']);
            }
        }
        abort(404);
    }

    /**
     * @param ManageUserRequest $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Request $request)
    {
        $notifications = DB::table('notifications')->where('notifiable_id', $request->user()->getKey())->orderByDesc('created_at')->paginate(5);

        // return response()->json($notifications);
        $count = DB::table('notifications')->where('notifiable_id', $request->user()->getKey())->count();

        return view('frontend.pages.notifications.index', [
            'notifications' => $notifications,
            'count' => $count,
        ]);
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

            return renderMarkdownApi($data['details']);
        }

        abort(404);
    }

    /**
     * @param User              $user
     * @param ManageUserRequest $request
     *
     * @return mixed
     */
    public function destroy(Request $request, $id)
    {
        try {
            $notification_destroy = DB::table('notifications')
                ->where('id', '=', $id)
                ->delete();

            if ($notification_destroy != null) {
                return redirect()->route('frontend.notification.index')->withFlashSuccess(trans('strings.notifications.deleted'));
            }
        } catch (\Exception $e) {
            return redirect()->route('frontend.notification.index')->withFlashWarning(trans('strings.notifications.delete_failed'));
        }
    }
}
