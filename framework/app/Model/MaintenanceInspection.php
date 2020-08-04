<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MaintenanceInspection extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'maintenance_id', 'inspection_id', 'inspection_type'
    ];

    public function getValueIdAttribute()
    {
        return ($this->inspection_type == DailyInspection::class ? 'DI' : 'VI') . '-' . $this->inspection_id;
    }

    public function inspection()
    {
        return $this->morphTo();
    }
}
