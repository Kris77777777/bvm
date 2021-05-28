<?php

namespace App\Core;

use App\Model\Customer;
use App\Model\Driver;
use App\Model\Notification;
use App\Model\NotificationUser;
use App\Model\User;
use DB;
use Log;

class NotificationLib
{
    public static function oneSignalSend($user_type, $filters, $data)
    {
        $fields = [
            'app_id' => config('broadcasting.onesignal.user.app_id'),
            'filters' => $filters,
            'data' => $data,
            'contents' => $data['message'],
            'ios_badgeCount' => 1,
            'ios_badgeType' => 'Increase',
            'small_icon' => 'ic_noti_logo',
            'headings' => $data['title']
        ];

        $fields['url'] = (empty($data['url']) ? '' : $data['url']);

        $fields = json_encode($fields);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, config('broadcasting.onesignal.app_url'));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8',
            'Authorization: Basic ' . config('broadcasting.onesignal.user.app_key')));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);

        Log::info("Sent", [
            'response' => $response,
        ]);

        curl_close($ch);

        return $response;
    }

    public static function send($user_type, $user_ids, $data, $lang = 'en')
    {
        $user_ids = (array) $user_ids;

        if(!in_array($user_type, ['user', 'driver'])) return false;

        $user_ids = array_unique($user_ids);

        Log::info('Notification Onesignal: ' . json_encode(['user_type' => $user_type, 'user_ids' => $user_ids]));

        $filters = array();

        foreach ($user_ids as $id => $index) {
            $user_type == 'user' ? $lang = 'en' : 'km';
            $temp_filter = [
                'field' => 'tag',
                'key' => 'private',
                'relation' => '=',
                'value' => $user_type. ':' . $id . ':' . $lang,
            ];

            if ($index > 0) {
                array_push($filters, ["operator" => "OR"]);
            }

            array_push($filters, $temp_filter);
        }

        self::oneSignalSend($user_type, $filters, $data);
    }

    public static function create($user_type, $user_ids, $data, $type = null, $type_id = null)
    {
        if(!is_array($user_ids))
            $user_ids = $user_ids->toArray();

        switch ($user_type) {
            case 'user':
                $user_class = User::class;
                break;
            case 'driver':
                $user_class = Driver::class;
                break;
        }

        if(!isset($user_class)) return false;

        $user_ids = array_unique($user_ids);
        $notification = Notification::create([
            'title_en' => $data['title']['en'] ?? (is_string($data['title']) ? $data['title'] : ''),
            'title_kh' => $data['title']['kh'] ?? (is_string($data['title']) ? $data['title'] : ''),
            'content_en' => $data['message']['en'] ?? (is_string($data['message']) ? $data['message'] : ''),
            'content_kh' => $data['message']['kh'] ?? (is_string($data['message']) ? $data['message'] : ''),
            'data' => json_encode($data),
            'type' => $type,
            'type_id' => $type_id
        ]);

        foreach ($user_ids as $user_id) {
            NotificationUser::create([
                'not_id' => $notification->id,
                'user_id' => $user_id,
                'user_type' => $user_class
            ]);
        }

        return true;
    }

    public static function createAndSend($user_type, $user_ids, $data, $type = null, $type_id = null)
    {
        self::create($user_type, $user_ids, $data, $type, $type_id);

        self::send($user_type, $user_ids, $data);
    }
}
