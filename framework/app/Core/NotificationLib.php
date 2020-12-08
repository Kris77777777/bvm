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
        $fields = array(
            'app_id' => config('broadcasting.onesignal.'. $user_type .'.app_id'),
            'filters' => $filters,
            'data' => $data,
            'contents' => $data['message'],
            'ios_badgeCount' => 1,
            'ios_badgeType' => 'Increase',
            'small_icon' => 'ic_noti_logo',
            'headings' => $data['title'],
            'content_available' => 1
        );

        $fields['url'] = (empty($data['url']) ? '' : $data['url']);

        $fields = json_encode($fields);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, config('broadcasting.onesignal.app_url'));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8',
            'Authorization: Basic ' . config('broadcasting.onesignal.'. $user_type .'.app_key'),));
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

    public static function send($user_type, $user_ids, $data)
    {
        $user_ids = (array) $user_ids;

        if(!in_array($user_type, ['user', 'customer', 'driver'])) return false;

        $user_ids = array_unique($user_ids);

        Log::info('Notification Onesignal: ' . json_encode(['user_type' => $user_type, 'user_ids' => $user_ids]));

        $filter = [];

        if($user_type == 'customer' || $user_type == 'driver') {
            $filter[] = [
                'field' => 'tag',
                'key' => 'language',
                'relation' => '=',
                'value' => 'km'
            ];

            $filter[] = [
                "operator" => "AND",
            ];
        }

        foreach ($user_ids as $id) {
            $temp_filter = $filter;
            $temp_data = $data;

            $temp_filter[] = [
                'field' => 'tag',
                'key' => 'id',
                'relation' => '=',
                'value' => $id
            ];

            if($user_type == 'customer' || $user_type == 'driver') {
                $temp_data['message'] = null;
                $temp_data['message'] = [
                    'en' => $data['message']['kh'] ??  $data['message']
                ];
                $temp_data['title'] = null;
                $temp_data['title'] = [
                    'en' => $data['title']['kh'] ??  $data['title']
                ];
                self::oneSignalSend($user_type, $temp_filter, $temp_data);

                $temp_filter[0]['value'] = 'en';
                $temp_data['message'] = null;
                $temp_data['message'] = [
                    'en' => $data['message']['en'] ??  $data['message']
                ];
                $temp_data['title'] = null;
                $temp_data['title'] = [
                    'en' => $data['title']['en'] ??  $data['title']
                ];
            }

            self::oneSignalSend($user_type, $temp_filter, $temp_data);
        }

        return true;
    }

    public static function create($user_type, $user_ids, $data, $type = null, $type_id = null)
    {
        if(!is_array($user_ids))
            $user_ids = $user_ids->toArray();

        switch ($user_type) {
            case 'user':
                $user_class = User::class;
                break;
            case 'customer':
                $user_class = Customer::class;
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
