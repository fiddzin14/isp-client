<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;

/**
 * Class MainController.
 */
class MainController extends Controller
{
    /**
     * Get Application version.
     *
     * @return json
     */
    public function version()
    {
        try {
            $data = [
                'app' => config('main.app_name'),
                'version' => config('main.version'),
                'server_time' => Carbon::now()->format('Y-m-d H:i:s'),
                'client_ip' => request()->ip(),
                'browser' => request()->header('User-Agent'),
                'language' => request()->header('X-Language'),
            ];

            return jsonResponse(620, 'ok', $data, 200);
        } catch (\Exception $e) {
            return jsonResponse(620, 'error', null, 200);
        }
    }
}
