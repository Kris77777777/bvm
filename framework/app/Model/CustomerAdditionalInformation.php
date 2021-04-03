<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CustomerAdditionalInformation extends Model
{
    protected $table = 'customer_additional_informations';
    protected $fillable = [
        'customer_id',
        'additional_value',
        'type'
    ];
    public $timestamps = false;

    /** ================ Static Method ============= */

    public static function store($requests, $customer_id = null, $type = null)
    {
        self::where('customer_id', $customer_id)->where('type', $type)->delete();
        foreach($requests as $request) {
            self::create([
                'customer_id' => $customer_id,
                'additional_value' => $request['additional_value'],
                'type' => $request['type']
            ]);
        }
    }
}
