<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class VehicleInspectionQuestion extends Model
{
    protected $fillable = [
        'vehicle_inspection_id',
        'inspection_question_group_id',
        'inspection_question_id',
        'answer',
        'note'
    ];

    public $timestamps = false;
}
