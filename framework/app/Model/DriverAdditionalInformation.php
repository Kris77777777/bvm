<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DriverAdditionalInformation extends Model
{
    protected $table = 'driver_additional_informations';
    protected $fillable = [
        'driver_id',
        'additional_value',
        'type'
    ];
    public $timestamps = false;

    /** ================ Static Method ============= */

    public static function store($requests, $driver_id = null, $type = null)
    {
        self::where('driver_id', $driver_id)->where('type', $type)->delete();
        foreach($requests as $request) {
            self::create([
                'driver_id' => $driver_id,
                'additional_value' => $request['additional_value'],
                'type' => $request['type']
            ]);
        }
    }
}
