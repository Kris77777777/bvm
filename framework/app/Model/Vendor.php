<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model {
	use SoftDeletes;
	protected $table = 'vendors';
	protected $fillable = [
		'image',
		'name', 
		'website', 
		'phone_number',
		'address1', 
		'address2', 
		'email', 
		'description',
		'status',
		'approved_by',
		'created_by',
		'updated_by'
	];

	/*
    |--------------------------------------------------------------------------
    | Events
    |--------------------------------------------------------------------------
    */

    public static function boot()
    {
        parent::boot();

        static::updating(function ($table) {
            $table->updated_by = auth()->user()->id ?? null;
        });

        static::creating(function ($table) {
            $table->created_by = auth()->user()->id ?? null;
        });
	}
	
	/*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */
	
    public function scopeApproved($q)
    {
        return $q->where('status', 'approved');
    }

    public function scopePending($q)
    {
        return $q->where('status', 'pending');
	}
	
	/*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
	public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    public function images()
    {
        return $this->morphMany(Media::class, 'media', 'mediable_type', 'mediable_id')->where('file_type', 'image');
    }

    public function documents()
    {
        return $this->morphMany(Media::class, 'media', 'mediable_type', 'mediable_id')->where('file_type', 'file');
    }
}
