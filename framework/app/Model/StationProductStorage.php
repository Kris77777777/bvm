<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StationProductStorage extends Model
{
    protected $fillable = [
        'station_id',
        'product_id',
        'maximum_storage',
        'storage_type'
    ];

    public $timestamps = false;

    /** ============= Static Functions ================== */

    public static function store($storages, $station_id = null)
    {
        self::where('station_id', $station_id)->delete();
        foreach($storages as $storage) {
            self::create([
                'station_id' => $station_id,
                'product_id' => $storage['product_id'],
                'maximum_storage' => $storage['maximum_storage'],
                'storage_type' => $storage['storage_type']
            ]);
        }
    }
}
