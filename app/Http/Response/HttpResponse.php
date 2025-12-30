<?php

namespace App\Http\Response;

class HttpResponse
{
    public static $status = true;

    public static $message = '';
    public static $appended_data = [];

    /**
     * return status , errors and message.
     */
    public static function getResponse(): array
    {
        return [
            'status' => static::$status,
            'message' => static::$message,
            'appended_data' => (object) static::$appended_data,
        ];
    }

    /**
     *  Addtion data send with response
     *
     * @param  bool  $status
     * @param  string  $message
     * @param  array  $errors
     * @return void
     */
    public static function setResponse($status = true, $message = '',$appended_data = [])
    {
        static::$status = $status;
        static::$message = $message;
        static::$appended_data = $appended_data;
    }
}
