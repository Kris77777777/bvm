<?php

namespace App\Model;

use App\Core\MediaLib;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'medias';
    protected $fillable = [
        'mediable_id', 
        'mediable_type', 
        'file_type',
        'file_url'
    ];

    public $timestamps = false;

    /*
    |--------------------------------------------------------------------------
    | Relationship 
    |--------------------------------------------------------------------------
    */

    public function media()
    {
        return $this->morphTo(__FUNCTION__, 'mediable_type', 'mediable_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Database Access Function 
    |--------------------------------------------------------------------------
    */

    public static function store($medias, $model, $id, $is_document = false) {
        self::where('mediable_id', $id)->where('mediable_type', $model)->where('file_type', $is_document ? 'file' : 'image')->delete();

        if (filled($medias)) {
            foreach ($medias as $key => $media) {
                if(!$is_document) {
                    $media['file_url'] = !filled($media['media_id']) ? MediaLib::generateImageBase64($media['content']) : removeBaseUrl($media['content']);
                    $media['file_type'] = 'image';
                }

                if($is_document) {
                    $media['file_url'] = !filled($media['media_id']) ? generateReference($media['content']) : removeBaseUrl($media['content']);
                    $media['file_type'] = 'file';
                }

                self::create([
                    'mediable_id' => $id,
                    'mediable_type' => $model,
                    'file_url' => $media['file_url'],
                    'file_type' => $media['file_type']
                ]);
            }
        }
    }
}
