<?php

namespace App\Core;

use Illuminate\Support\Str;
use Input;
use Exception;

class MediaLib
{
    public static function generateImageBase64($data, $type = 'png')
    {
        try {
            $filename  = Str::uuid() . '.' . $type;

            file_put_contents('./uploads/'. $filename, base64_decode(explode(',', $data)[1]));

            return $filename;
        }catch (Exception $e) {
            report($e);
            return '';
        }
    }

    public static function generateFileBase64($data, $ext)
    {
        try {
            $filename  = Str::uuid() . '.' . $ext;

            file_put_contents('./uploads/'.$filename, base64_decode(explode(',', $data)[1]));

            return $filename;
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
