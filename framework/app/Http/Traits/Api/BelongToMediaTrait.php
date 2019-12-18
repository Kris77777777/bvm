<?php

namespace App\Http\Traits\Api;

use App\Model\MediaFile;

trait BelongToMediaTrait
{
    public function media()
    {
        return $this->belongsTo(MediaFile::class, 'media_id', 'media_id');
    }
}