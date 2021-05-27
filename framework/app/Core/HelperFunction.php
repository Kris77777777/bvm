<?php

use Carbon\Carbon;
use App\Core\MediaLib;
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
    return \Carbon\Carbon::parse($date)->format('d-m-Y');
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
