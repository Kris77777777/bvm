<?php

namespace App\Core;

use Illuminate\Support\Str;

class MediaLib
{
    public static function generateImageBase64($data, $type = 'png')
    {
        $filename  = Str::uuid() . '.' . $type;

        file_put_contents('./uploads/'. $filename, base64_decode(explode(',', $data)[1]));

        return $filename;
    }
}
