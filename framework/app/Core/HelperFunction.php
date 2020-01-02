<?php
function mediaSize($name, $type){
    return config('media_size.'.$name.'.'.$type);
}