<?php

use Carbon\Carbon;
use App\Core\MediaLib;
use App\Model\Settings;
function mediaSize($name, $type){
    return config('media_size.'.$name.'.'.$type);
}

function formatDateTime($date){
    if(empty($date)){
        return '';
    }
    return \Carbon\Carbon::parse($date)->format('d-m-y H:i:s');
}

function formatDateBack($date){
    if(empty($date)){
        return "";
    }

    return \Carbon\Carbon::parse($date)->format('Y-m-d');
}
function formatDateTimeBack($date){
    if(empty($date)){
        return "";
    }
    return \Carbon\Carbon::parse($date)->format('Y-m-d H:i:s');
}

function formatDate($date){
    if(empty($date)){
        return '';
    }
    return \Carbon\Carbon::parse($date)->format('d-m-y');
}

function checkUserPermissionOr($user_per, $modules)
{
    foreach($modules as $module){
        if(checkUserPermission($user_per, $module)){
            return true;
        }
    }

    return false;
}

function checkUserPermission($user_per, $module)
{
    if(isset($user_per[$module])){
        return $user_per[$module];
    }

    return false;
}

function checkUserPermissionAnd($user_per, $modules)
{
    foreach ($modules as $module)
    {
        if(!checkUserPermission($user_per, $module))
        {
            return false;
        }
    }

    return true;
}

function getUrlOrderAndSort($name, $order, $sort)
{
    return request()->url() .
        '?search=' . request()->get('search') .
        '&order=' . $name . '&sort=' . ($order != $name ? 'desc' : ($sort == 'desc' ? 'asc' : 'desc')) .
        '&page=' . request()->get('page');
}

function getClassSorting($name, $order, $sort)
{
    return $order == $name ? ($sort == 'desc' ? 'original_sorting_desc' : 'original_sorting_asc') : 'original_sorting';
}

function generateReference($base64)
{
    $file_ext = '';
    if(explode('/', $base64)[0] == 'data:image') {
        $file_ext = MediaLib::generateImageBase64($base64);
    }else {
        $file_ext = MediaLib::generateFileBase64($base64, 'pdf');
    }

    return $file_ext;
}

function checkValidDate($date)
{
    if(strtotime($date)) {
        return true;
    }

    return false;
}

/**
 * Sort list of data
 *
 * @param  $data
 * @return Illuminate\Database\Eloquent\Builder
 */
function sortList($data, $params)
{
    if (filled($params['order'])) {
        return $data->orderBy($params['order'], $params['sort']);
    }

    return $data->orderBy('created_at', 'desc');
}

/**
 * Count total data in a list
 *
 * @param  $data
 * @return Illuminate\Database\Eloquent\Builder
 */
function countList($data)
{
    return $data
        ->count();
}

/**
 * set offset & limit for list of data
 *
 * @param  $data
 * @param $params
 * @return Illuminate\Database\Eloquent\Collection
 */
function offsetLimit($data, $params)
{
    return $data
        ->offset($params['offset'])
        ->limit($params['limit'])
        ->get();
}

/**
 * set offset & limit for list of data
 *
 * @param  $list
 * @param $params
 * @return array
 */
function listLimit($list, $params)
{
    $list = sortList($list, $params);

    $total = countList($list);

    $list = offsetLimit($list, $params);

    return compact('list', 'total');
}

/**
 * Generate currency format
 *
 * @param  $amount
 * @return decimal
 */
function currency_format($amount)
{
    return number_format($amount, '2','.',',');
}

function numeric_format($amount)
{
    return number_format($amount, '2','.',',');
}

/**
 * Calculate distance
 *
 * @param  $from_lat
 * @param  $from_lng
 * @param  $to_lat
 * @param  $to_lng
 * @return integer
 */
function calculateDistance(
    $from_lat, $from_lng, $to_lat, $to_lng, $unit = 'K')
{
    $distance = 0;
    if (($from_lat == $to_lat) && ($from_lng == $to_lng)) {
        return 0;
    }
    $theta = $from_lng - $to_lng;
    $dist = sin(deg2rad($from_lat)) * sin(deg2rad($to_lat)) + cos(deg2rad($from_lat)) * cos(deg2rad($to_lat)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $distance = $dist * 60 * 1.1515;
    $unit = strtoupper($unit);

    if ($unit == "K") {
        return ($distance * 1.609344);
    } else if ($unit == "N") {
        return ($distance * 0.8684);
    }

    return $distance;
}

function replaceAttributes($content, $replace_attrs = []) {
    foreach($replace_attrs as $key => $replace_attr) {
        $content = str_replace($key, $replace_attrs[$key], $content);
    }

    return $content;
}

function getSettingName($name) {
    $setting = Settings::where('name', $name)->first();

    return $setting ? $setting->value : null;
}

function removeBaseUrl($link)
{
    return parse_url($link, PHP_URL_PATH);
}

function currency($amount)
{
    if(!$amount) return 0.00;
    
    return @money_format('%i', $amount);
}

function convertKmToMile($num = 0)
{
    return $num * 0.621371;
}