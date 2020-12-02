<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VehicleInspection extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vehicle_id', 
        'registration_number', 
        'meter_reading_outgoing', 
        'meter_reading_incoming', 
        'created_by', 
        'approved_by', 
        'checked_by', 
        'approved_at', 
        'checked_at', 
        'note',
        'status'
    ];

    public function questions()
    {
        return $this->belongsToMany(InspectionQuestion::class, 'vehicle_inspection_questions')->withPivot(['answer', 'note']);
    }

    public function vehicle()
    {
        return $this->belongsTo(VehicleModel::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function checker()
    {
        return $this->belongsTo(User::class, 'checked_by')->withTrashed();
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

    public function maintenance_inspection()
    {
        return $this->morphOne(MaintenanceInspection::class, 'inspection');
    }
}
