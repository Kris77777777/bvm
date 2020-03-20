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

function formatDate($date){
    if(empty($date)){
        return '';
    }
    return \Carbon\Carbon::parse($date)->format('d-m-Y');
}
