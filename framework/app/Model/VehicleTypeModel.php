<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VehicleTypeModel extends Model {
	use SoftDeletes;
	protected $dates = ['deleted_at'];
	protected $table = 'vehicle_types';
	protected $fillable = [
		'vehicletype', 
		'displayname', 
		'icon', 
		'isenable', 
		'seats',
		'is_approve',
		'approved_by',
	];
	
    public function scopeApproved($q)
    {
        return $q->where('is_approve', 1);
	}
	
	public function approver(){
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }
}
