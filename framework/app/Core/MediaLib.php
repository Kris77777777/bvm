<?php

namespace App\Core;

use Illuminate\Support\Str;
use Input;
use Exception;

class MediaLib
{
    public static function generateImageBase64($data, $type = 'png')
    {
        $media_id = null;
        try {
            $filename  = Str::uuid() . '.' . $type;
            $temp = 'uploads/';

            file_put_contents($temp. $filename, base64_decode(explode(',', $data)[1]));

            return $temp.$filename;
        }catch (Exception $e) {
            report($e);
            return '';
        }
    }

    public static function generateFileBase64($data, $ext)
    {
        try {
            $filename  = Str::uuid() . '.' . $ext;
            $temp = 'uploads/';

            file_put_contents($temp.$filename, base64_decode(preg_replace('#^data:\w+/\w+;base64,#i', '', $data)));

            // file_put_contents($temp.$filename, base64_decode(explode(',', $data)[1]));

            return $temp.$filename;
        }catch (Exception $e) {
            report($e);
            return '';
        }
    }

    public static function getFileNameFromInput($key)
    {
        $fileName1 = null;
        if (Input::hasFile($key) && Input::file($key)->isValid()) {
            $file = Input::file($key);
            $destinationPath = './uploads'; // upload path
            $extension = $file->getClientOriginalExtension();
            $fileName1 = Str::uuid() . '.' . $extension;

            $file->move($destinationPath, $fileName1);
        }

        return $fileName1;
    }
}
