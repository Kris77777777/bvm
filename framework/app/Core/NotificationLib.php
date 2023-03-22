<?php

namespace App\Core;

use DB;
use Log;
use App\Model\User;
use App\Model\Driver;
use App\Model\Booking;
use App\Model\Customer;
use App\Model\Delivery;
use App\Model\Notification;
use App\Model\NotificationUser;

class NotificationLib
{
    protected $appId;
    protected $apiKey;
    protected $appUrl;

    public static function oneSignalSend($user_type, $filters, $data, $lang = 'en')
    {
        $notification = new NotificationLib;
        $notification->appUrl = config('broadcasting.onesignal.app_url');
        if($user_type == 'user') {
            $notification->appId = config('broadcasting.onesignal.user.app_id');
            $notification->apiKey = config('broadcasting.onesignal.user.app_key');
        }else {
            $notification->appId = config('broadcasting.onesignal.driver.app_id');
            $notification->apiKey = config('broadcasting.onesignal.driver.app_key');
        }

        $fields = [
            'app_id' => $notification->appId,
            'filters' => $filters,
            'data' => $data,
            'contents' => [
                'en' => ($lang == 'en')? $data['message']: $data['message_kh']
            ],
            'ios_badgeCount' => 1,
            'ios_badgeType' => 'Increase',
            'small_icon' => 'ic_noti_logo',
            'headings' => [
                'en' => ($lang == 'en')? $data['title']: $data['title_kh']
            ],
            'priority' => 10,
            'android_channel_id' => env('ONESIGNAL_ANDROID_CHANNEL_ID', 'a1801355-6b87-4798-962f-bf9c4268d019')
        ];

        if (filled($data)) {
            $fields['data'] = $data;
        }

        $fields['url'] = (empty($data['url']) ? '' : $data['url']);

        $fields = json_encode($fields);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $notification->appUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8',
            'Authorization: Basic ' . $notification->apiKey));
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
        foreach (['en', 'km'] as $lang) {
            foreach ($user_ids as $index => $user_id) {
                $temp_filter = [
                    'field' => 'tag',
                    'key' => 'private',
                    'relation' => '=',
                    'value' => $user_type. ':' . $user_id . ':' . $lang,
                ];
    
                if ($index > 0) {
                    array_push($filters, ["operator" => "OR"]);
                }
    
                array_push($filters, $temp_filter);
            }
            self::oneSignalSend($user_type, $filters, $data, $lang);
            $filters = array();
            $temp_filter = array();
        }
        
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
            'title_en' => isset($data['title']['en']) ? $data['title']['en'] : '',
            'title_kh' => isset($data['title']['kh']) ? $data['title']['kh'] : '',
            'content_en' => isset($data['message']['en']) ? $data['message']['en'] : '',
            'content_kh' => isset($data['message']['kh']) ? $data['message']['kh'] : '',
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

        $status = '';
        if($notification->type == 'delivery') {
            $status = Delivery::find($notification->type_id)->status;
        }

        if($notification->type == 'booking') {
            $status = Booking::find($notification->type_id)->status;
        }

        $notification_data = [
            'contents' => $data,
            'status' => $status,
            'type_id' => $notification->type_id,
            'type' => $notification->type,
            'notification_id' => $notification->id 
        ];

        $notification_data['title'] = $notification->title_en ? $notification->title_en : $notification->title_kh;
        $notification_data['message'] = $notification->content_en ? $notification->content_en : $notification->content_kh;
        $notification_data['title_kh'] = $notification->title_kh ? $notification->title_kh : $notification->title_en;
        $notification_data['message_kh'] = $notification->content_kh ? $notification->content_kh : $notification->content_en;

        self::send($user_type, $user_ids, $notification_data);
    }

    public static function createAndSend($user_type, $user_ids, $data, $type = null, $type_id = null)
    {
        self::create($user_type, $user_ids, $data, $type, $type_id);
    }
}
