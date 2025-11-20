<?php

if (! function_exists('jsonResponse')) {
    function jsonResponse($status, $message, $data = null, $response_code = 404)
    {
        $return = [];
        $return['status'] = $status;
        $return['message'] = $message;

        if ($data != null) {
            $return['data'] = $data;
        }

        return response()->json(
            $return,
            $response_code
        );
    }
}

if (! function_exists('formatNumber')) {
    function formatNumber($number, $comma = 0)
    {
        $data = (int) $number;

        return number_format($number, $comma, ',', '.');
    }
}

if (! function_exists('generatePin')) {
    function generatePin($length = 6)
    {
        $characters = '123456789';
        $characters_length = strlen($characters);
        $random_string = '';
        for ($i = 0; $i < $length; $i++) {
            $random_string .= $characters[rand(0, $characters_length - 1)];
        }

        return $random_string;
    }
}
