<?php
function mediaSize($name, $type){
    return config('media_size.'.$name.'.'.$type);
}

function formatDateTime($date){
    if(empty($date)){
        return '';
    }
    return \Carbon\Carbon::parse($date)->format('d-m-Y H:i');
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