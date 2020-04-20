<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceVendor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vendor_id', 'amount', 'note', 'status'
    ];

    public function files()
    {
        return $this->hasMany(MaintenanceVendor::class);
    }
}
