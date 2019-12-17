<?php

namespace App\Core\Api;

class ErrorMessage
{
    /**
     * return array with key error_message
     *
     * @param $message
     * @return array
     */
    public static function returnErrorMessage($message)
    {
        return [
            'error_message' => $message
        ];
    }

    /**
     * check error_message exit or not
     *
     * @param $data
     * @return bool
     */
    public static function checkErrorMessage($data)
    {
        return isset($data['error_message']);
    }

    /**
     * this function use after checkErrorMessage = true
     *
     * return error message
     *
     * @param $data
     * @return string
     */
    public static function getErrorMessage($data)
    {
        return $data['error_message'];
    }
}
