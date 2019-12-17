<?php

namespace App\Core;

use DB;
use Log;
use Exception;

class NotificationLib
{

    /**
     * log notification
     *
     * @param $token
     * @param $result
     */
    public static function log($token, $result = null)
    {
        $log = '(push token: ' . $token . ') ';
        $action = " app-sent-push \n";
        Log::info($log . $action, [
            'response' => $result,
        ]);
    }

    /**
     * send notification
     *
     * @param $tokens
     * @param $message
     * @param $data
     * @return mixed|string
     */
    public static function send($user_type, $user_ids, $data)
    {
        try {
            $ONE_SIGNAL_API_KEY = config('broadcasting.onesignal.app_key');

            Log::info('Notification Onesignal: ' . json_encode([
                    'user_type' => $user_type,
                    'user_ids' => $user_ids
                ]));
            foreach ($user_ids as $index => $id) {
                $filter = [];
                array_push($filter,
                    [
                        'field' => 'tag',
                        'key' => 'key',
                        'relation' => '=',
                        'value' => $user_type . ':' . $id
                    ]
                );

                $fields = array(
                    'app_id' => config('broadcasting.onesignal.app_id'),
                    'filters' => $filter,
                    'data' => $data,
                    'contents' => $data['message'],
                    'ios_badgeCount' => 1,
                    'ios_badgeType' => 'Increase',
                    'small_icon' => 'ic_noti_logo',
                    'headings' => $data['title'],
                );
                $fields['url'] = (empty($data['url']) ? '' : $data['url']);
                $fields = json_encode($fields);

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, config('broadcasting.onesignal.app_url'));
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8',
                    'Authorization: Basic ' . $ONE_SIGNAL_API_KEY,));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HEADER, false);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

                $response = curl_exec($ch);
                Log::info("One Signal Response", [
                    'response' => $response,
                ]);
                curl_close($ch);
            }

            return "data";
        } catch (Exception $e) {
            self::log('Sent Error: ' . $e->getMessage());

            return $e->getMessage();
        }
    }
}